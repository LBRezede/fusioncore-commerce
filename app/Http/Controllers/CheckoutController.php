<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Seu carrinho está vazio.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('checkout.index', compact('cart', 'total'));
    }

    public function process(Request $request)
    {
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $request->validate([
            'guest_name' => 'required_without:user_id|string|max:255',
            'guest_email' => 'required_without:user_id|email',
            'customer_document' => 'required|string|max:20',
            'customer_phone' => 'required|string|max:20',
            'address_zip' => 'required|string',
            'address_street' => 'required|string',
            'address_number' => 'required|string',
            'address_neighborhood' => 'required|string',
            'address_city' => 'required|string',
            'address_state' => 'required|string|max:2',
        ]);

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Create Order
        $order = Order::create([
            'user_id' => Auth::id(),
            'guest_name' => Auth::user() ? Auth::user()->name : $request->guest_name,
            'guest_email' => Auth::user() ? Auth::user()->email : $request->guest_email,
            'customer_document' => $request->customer_document,
            'customer_phone' => $request->customer_phone,
            'address_zip' => $request->address_zip,
            'address_street' => $request->address_street,
            'address_number' => $request->address_number,
            'address_complement' => $request->address_complement,
            'address_neighborhood' => $request->address_neighborhood,
            'address_city' => $request->address_city,
            'address_state' => $request->address_state,
            'status' => 'pending',
            'total' => $total,
            'payment_method' => 'mercadopago',
        ]);

        // Create Items and Deduct Stock (Optimistic)
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'variant_id' => $item['variant_id'] ?? null,
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'total' => $item['price'] * $item['quantity'],
            ]);
            
            if ($item['variant_id']) {
                $v = ProductVariant::find($item['variant_id']);
                if ($v) $v->decrement('stock', $item['quantity']);
            } else {
                $p = Product::find($item['product_id']);
                if ($p) $p->decrement('stock', $item['quantity']);
            }
        }

        // Create Preference in Mercado Pago
        try {
            $preference = $this->createMercadoPagoPreference($order, $cart);
            
            // Clear Cart
            Session::forget('cart');
            
            if (isset($preference['init_point'])) {
                return redirect($preference['init_point']);
            } else {
                throw new \Exception('Init point não retornado pelo Mercado Pago');
            }
            
        } catch (\Exception $e) {
            // Log error
            return back()->with('error', 'Erro ao processar pagamento: ' . $e->getMessage());
        }
    }

    private function createMercadoPagoPreference($order, $cart)
    {
        $items = [];
        foreach ($cart as $item) {
            $items[] = [
                'title' => $item['name'],
                'quantity' => (int)$item['quantity'],
                'currency_id' => 'BRL',
                'unit_price' => (float)$item['price']
            ];
        }

        $payer = [
            'name' => $order->guest_name,
            'email' => $order->guest_email,
            'identification' => [
                'type' => 'CPF',
                'number' => preg_replace('/[^0-9]/', '', $order->customer_document)
            ]
        ];

        $body = [
            'items' => $items,
            'payer' => $payer,
            'external_reference' => (string)$order->id,
            'back_urls' => [
                'success' => route('checkout.success'),
                'failure' => route('checkout.failure'),
                'pending' => route('checkout.pending'),
            ],
            'auto_return' => 'approved',
        ];

        $response = Http::withToken(env('MERCADO_PAGO_ACCESS_TOKEN'))
            ->post('https://api.mercadopago.com/checkout/preferences', $body);

        if ($response->failed()) {
            throw new \Exception('Falha na comunicação com Mercado Pago: ' . $response->body());
        }

        return $response->json();
    }
    
    public function success() {
        return view('checkout.success');
    }

    public function failure() {
        return view('checkout.failure');
    }

    public function pending() {
        return view('checkout.pending');
    }

    public function history() {
        $orders = Auth::user()->orders()->latest()->get();
        return view('orders.history', compact('orders'));
    }
}
