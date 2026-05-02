<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Base query with relationships
            $productsQuery = Product::query()
                ->where('is_active', true)
                ->with(['media', 'categories', 'variants']);

            // Category filter
            if ($request->has('category')) {
                $slug = $request->input('category');
                $category = Category::where('slug', $slug)->first();
                
                if ($category) {
                    $productsQuery->whereHas('categories', function($q) use ($category) {
                        $q->where('categories.id', $category->id);
                    });
                }
            }

            // Price range filter
            if ($request->has('price')) {
                $priceRange = $request->input('price');
                if ($priceRange === '0-100') {
                    $productsQuery->where('price', '<=', 100);
                } elseif ($priceRange === '100-200') {
                    $productsQuery->whereBetween('price', [100, 200]);
                } elseif ($priceRange === '200-500') {
                    $productsQuery->whereBetween('price', [200, 500]);
                } elseif ($priceRange === '500-') {
                    $productsQuery->where('price', '>=', 500);
                }
            }

            // Size filter
            if ($request->has('size')) {
                $size = strtoupper($request->input('size'));
                $productsQuery->whereHas('variants', function($q) use ($size) {
                    $q->where('size', $size);
                });
            }

            // Color filter
            if ($request->has('color')) {
                $color = strtolower($request->input('color'));
                $productsQuery->whereHas('variants', function($q) use ($color) {
                    $q->where('color', 'like', $color . '%');
                });
            }

            // Search query
            if ($request->has('search')) {
                $search = $request->input('search');
                $productsQuery->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }

            // Sorting
            $sort = $request->input('sort');
            switch ($sort) {
                case 'price_asc':
                    $productsQuery->orderBy('sale_price', 'asc')->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $productsQuery->orderBy('sale_price', 'desc')->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $productsQuery->latest();
                    break;
                default:
                    // Default sorting by newest first
                    $productsQuery->latest();
            }

            // Get price ranges for filter counts
            $priceRanges = [
                '0-100' => Product::where('is_active', true)->where('price', '<=', 100)->count(),
                '100-200' => Product::where('is_active', true)->whereBetween('price', [100, 200])->count(),
                '200-500' => Product::where('is_active', true)->whereBetween('price', [200, 500])->count(),
                '500-' => Product::where('is_active', true)->where('price', '>=', 500)->count(),
            ];

            // Get all active categories with product count
            $categories = Category::withCount(['products' => function($query) {
                $query->where('is_active', true);
            }])->having('products_count', '>', 0)
              ->orderBy('name')
              ->get();

            // Paginate results
            $products = $productsQuery->paginate(12)->withQueryString();

            return view('products.index', compact('products', 'categories', 'priceRanges'));
            
        } catch (\Exception $e) {
            \Log::error('Erro ao carregar produtos: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            return response()->view('errors.500', ['message' => 'Ocorreu um erro ao carregar os produtos. Por favor, tente novamente mais tarde.'], 500);
        }
    }

    public function show(Product $product)
    {
        if (!$product->is_active) {
            abort(404);
        }

        // Load related products (same category)
        $relatedProducts = Product::whereHas('categories', function($query) use ($product) {
                $query->whereIn('categories.id', $product->categories->pluck('id'));
            })
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->with('media')
            ->inRandomOrder()
            ->take(4)
            ->get();

        // Load all required relationships
        $product->load([
            'media',
            'categories',
            'variants'
        ]);

        return view('products.show', compact(
            'product',
            'relatedProducts'
        ));
    }
}
