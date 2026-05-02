<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'variant_id' => 'nullable|exists:product_variants,id',
        ]);

        if ($product->has_variants && !$request->variant_id) {
            return back()->withErrors(['variant_id' => 'Por favor selecione uma opção.']);
        }

        $variant = null;
        if ($request->variant_id) {
            $variant = ProductVariant::find($request->variant_id);
            if ($variant->product_id != $product->id) {
                return back()->withErrors(['variant_id' => 'Opção inválida.']);
            }
        }

        $cart = Session::get('cart', []);
        
        $key = $product->id . ($variant ? '_' . $variant->id : '');
        $price = $variant ? ($variant->price ?? $product->price) : $product->price;
        $name = $product->name . ($variant ? ' (' . ($variant->color ? $variant->color : '') . ($variant->color && $variant->size ? ' / ' : '') . ($variant->size ? $variant->size : '') . ')' : '');

        // Validação de Estoque
        $currentQty = isset($cart[$key]) ? $cart[$key]['quantity'] : 0;
        $newQty = $currentQty + $request->quantity;
        $stockAvailable = $variant ? $variant->stock : $product->stock;

        if ($newQty > $stockAvailable) {
            return back()->withErrors(['quantity' => "Estoque insuficiente. Apenas {$stockAvailable} unidades disponíveis."])->withInput();
        }

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $request->quantity;
        } else {
            $cart[$key] = [
                'product_id' => $product->id,
                'variant_id' => $variant ? $variant->id : null,
                'name' => $name,
                'price' => $price,
                'quantity' => $request->quantity,
                'image' => $product->getFirstMediaUrl('images'),
            ];
        }

        Session::put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Produto adicionado ao carrinho!');
    }

    public function update(Request $request, $key)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        
        $cart = Session::get('cart', []);

        if (isset($cart[$key])) {
            $item = $cart[$key];
            $stockAvailable = 0;

            if ($item['variant_id']) {
                $variant = ProductVariant::find($item['variant_id']);
                $stockAvailable = $variant ? $variant->stock : 0;
            } else {
                $product = Product::find($item['product_id']);
                $stockAvailable = $product ? $product->stock : 0;
            }

            if ($request->quantity > $stockAvailable) {
                return back()->withErrors(['quantity' => "Estoque insuficiente. Apenas {$stockAvailable} unidades disponíveis."]);
            }

            $cart[$key]['quantity'] = $request->quantity;
            Session::put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Carrinho atualizado!');
    }

    public function remove(Request $request, $key)
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$key])) {
            unset($cart[$key]);
            Session::put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Produto removido!');
    }
}
