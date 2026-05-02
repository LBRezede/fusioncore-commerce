<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with(['product', 'variant', 'user'])->latest();

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('product', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }
        
        if ($request->has('type') && $request->type != '') {
             $query->where('type', $request->type);
        }

        $movements = $query->paginate(20);
        
        // Load products for the modal
        // Eager load variants only for products that have them
        $products = Product::with(['variants' => function($q) {
            $q->select('id', 'product_id', 'size', 'color', 'sku', 'stock');
        }])->select('id', 'name', 'sku', 'has_variants', 'stock')->get();

        return view('admin.stock_movements.index', compact('movements', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'product_variant_id' => 'nullable|exists:product_variants,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string|max:255',
        ]);

        $product = Product::findOrFail($request->product_id);
        
        if ($product->has_variants && !$request->product_variant_id) {
            return back()->withErrors(['product_variant_id' => 'Selecione uma variante para este produto.']);
        }

        DB::transaction(function () use ($request, $product) {
            // Create Movement
            StockMovement::create([
                'product_id' => $request->product_id,
                'product_variant_id' => $request->product_variant_id,
                'type' => $request->type,
                'quantity' => $request->quantity,
                'reason' => $request->reason,
                'observation' => $request->observation,
                'user_id' => Auth::id(),
            ]);

            // Update Stock
            $quantity = $request->quantity;
            if ($request->type === 'out') {
                $quantity = -$quantity;
            }

            if ($request->product_variant_id) {
                $variant = ProductVariant::findOrFail($request->product_variant_id);
                $variant->stock += $quantity;
                $variant->save();
                
                // Update main product stock (sum of variants)
                $product->stock = $product->variants()->sum('stock');
                $product->save();
            } else {
                $product->stock += $quantity;
                $product->save();
            }
        });

        return redirect()->route('admin.stock-movements.index')->with('success', 'Movimentação registrada com sucesso.');
    }
}
