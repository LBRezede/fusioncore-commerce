<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('categories')->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categories' => 'array',
            'image' => 'nullable|image|max:2048',
            'has_variants' => 'boolean',
            'variants' => 'array|nullable',
            'variants.*.size' => 'required_if:has_variants,true|string|nullable',
            'variants.*.stock' => 'required_if:has_variants,true|integer|min:0',
            'variants.*.price' => 'nullable|numeric|min:0',
        ]);

        $product = Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'sku' => $request->sku ?? Str::random(8), // Generate SKU if not provided
            'has_variants' => $request->has('has_variants'),
            'is_active' => true,
        ]);

        if ($request->has('categories')) {
            $product->categories()->sync($request->categories);
        }

        if ($request->hasFile('image')) {
            $product->addMediaFromRequest('image')->toMediaCollection('images');
        }

        if ($request->has('has_variants') && $request->has('variants')) {
            foreach ($request->variants as $variantData) {
                if (!empty($variantData['size'])) {
                    $product->variants()->create([
                        'size' => $variantData['size'],
                        'stock' => $variantData['stock'],
                        'price' => $variantData['price'] ?? $product->price,
                        'sku' => $product->sku . '-' . Str::slug($variantData['size']),
                        'color' => 'Padrão' // Default color for now as we focus on size
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produto criado com sucesso!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
         $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categories' => 'array',
            'image' => 'nullable|image|max:2048',
            'variants' => 'array|nullable',
            'variants.*.size' => 'required_if:has_variants,true|string|nullable',
            'variants.*.stock' => 'required_if:has_variants,true|integer|min:0',
            'variants.*.price' => 'nullable|numeric|min:0',
        ]);

        $product->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'sku' => $request->sku ?? $product->sku,
            'has_variants' => $request->has('has_variants'),
        ]);

        if ($request->has('categories')) {
            $product->categories()->sync($request->categories);
        }

        if ($request->hasFile('image')) {
            $product->clearMediaCollection('images');
            $product->addMediaFromRequest('image')->toMediaCollection('images');
        }

        if ($request->has('has_variants') && $request->has('variants')) {
            $submittedIds = [];
            foreach ($request->variants as $variantData) {
                if (empty($variantData['size'])) continue;

                if (!empty($variantData['id'])) {
                    // Update existing
                    $variant = ProductVariant::find($variantData['id']);
                    if ($variant && $variant->product_id == $product->id) {
                        $variant->update([
                            'size' => $variantData['size'],
                            'stock' => $variantData['stock'],
                            'price' => $variantData['price'] ?? $product->price,
                        ]);
                        $submittedIds[] = $variant->id;
                    }
                } else {
                    // Create new
                    $newVariant = $product->variants()->create([
                        'size' => $variantData['size'],
                        'stock' => $variantData['stock'],
                        'price' => $variantData['price'] ?? $product->price,
                        'sku' => $product->sku . '-' . Str::slug($variantData['size']),
                        'color' => 'Padrão'
                    ]);
                    $submittedIds[] = $newVariant->id;
                }
            }
            // Remove missing variants
            $product->variants()->whereNotIn('id', $submittedIds)->delete();
        } elseif (!$request->has('has_variants')) {
             // If variants disabled, delete all
             $product->variants()->delete();
        }

        return redirect()->route('admin.products.index')->with('success', 'Produto atualizado com sucesso!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produto excluído com sucesso!');
    }
}
