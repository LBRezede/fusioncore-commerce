<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Disable FK checks to allow truncation
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Truncate tables to start fresh
        OrderItem::truncate();
        Order::truncate();
        DB::table('category_product')->truncate();
        Product::truncate();
        Category::truncate();
        
        // Remove non-admin users
        User::where('email', '!=', 'contato@fusioncore.com.br')->delete();
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Ensure Super Admin exists
        $adminEmail = 'contato@fusioncore.com.br';
        if (!User::where('email', $adminEmail)->exists()) {
            User::factory()->create([
                'name' => 'Super Admin',
                'email' => $adminEmail,
                'password' => Hash::make('password'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]);
        }

        // 2. Create Fashion Categories
        $categoriesData = [
            'Vestidos' => [
                'singular' => 'Vestido',
                'sizes' => ['P', 'M', 'G', 'GG'],
                'images' => [
                    'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=800&q=80',
                    'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=800&q=80',
                    'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=800&q=80',
                    'https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=800&q=80',
                    'https://images.unsplash.com/photo-1612336307429-8a898d10e223?w=800&q=80',
                    'https://images.unsplash.com/photo-1585487000160-6ebcfceb0d03?w=800&q=80',
                    'https://images.unsplash.com/photo-1539008835657-9e8e9680c956?w=800&q=80',
                    'https://images.unsplash.com/photo-1566174053879-31528523f8ae?w=800&q=80',
                    'https://images.unsplash.com/photo-1512413354635-5b7ebf94357c?w=800&q=80',
                    'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=800&q=80',
                ]
            ],
            'Blusas' => [
                'singular' => 'Blusa',
                'sizes' => ['P', 'M', 'G'],
                'images' => [
                    'https://images.unsplash.com/photo-1551163943-3f6a29e3945a?w=800&q=80',
                    'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?w=800&q=80',
                    'https://images.unsplash.com/photo-1521577306547-8058a285ed63?w=800&q=80',
                    'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?w=800&q=80',
                    'https://images.unsplash.com/photo-1564463836141-94ecf50238ae?w=800&q=80',
                    'https://images.unsplash.com/photo-1594179047514-992d55dac77e?w=800&q=80',
                    'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=800&q=80',
                    'https://images.unsplash.com/photo-1589310243389-96a5483213a8?w=800&q=80',
                    'https://images.unsplash.com/photo-1554568218-0f1715e72254?w=800&q=80',
                    'https://images.unsplash.com/photo-1620799140408-ed5341cd2431?w=800&q=80',
                ]
            ],
            'Calças' => [
                'singular' => 'Calça',
                'sizes' => ['36', '38', '40', '42'],
                'images' => [
                    'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=800&q=80',
                    'https://images.unsplash.com/photo-1584370848010-d7cc637703ef?w=800&q=80',
                    'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=800&q=80',
                    'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=800&q=80',
                    'https://images.unsplash.com/photo-1560243563-062bfc001d68?w=800&q=80',
                    'https://images.unsplash.com/photo-1475178626620-a4d074967452?w=800&q=80',
                    'https://images.unsplash.com/photo-1517445312882-5636079c381d?w=800&q=80',
                    'https://images.unsplash.com/photo-1555689502-c4b22b7abc53?w=800&q=80',
                    'https://images.unsplash.com/photo-1548883354-94bcfe321cbb?w=800&q=80',
                    'https://images.unsplash.com/photo-1582552938357-32b906df40cb?w=800&q=80',
                ]
            ],
            'Sapatos' => [
                'singular' => 'Sapato',
                'sizes' => ['35', '36', '37', '38', '39'],
                'images' => [
                    'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=800&q=80',
                    'https://images.unsplash.com/photo-1560343090-f0409e92791a?w=800&q=80',
                    'https://images.unsplash.com/photo-1515347619252-60a6bf4fffce?w=800&q=80',
                    'https://images.unsplash.com/photo-1551107696-a4b0c5a0d9a2?w=800&q=80',
                    'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=800&q=80',
                    'https://images.unsplash.com/photo-1562273138-f46be4ebdf6e?w=800&q=80',
                    'https://images.unsplash.com/photo-1535043934128-cf0b28d52f95?w=800&q=80',
                    'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=800&q=80',
                    'https://images.unsplash.com/photo-1608231387042-66d1773070a5?w=800&q=80',
                    'https://images.unsplash.com/photo-1512374382149-233c42b6a83b?w=800&q=80',
                ]
            ],
            'Acessórios' => [
                'singular' => 'Acessório',
                'sizes' => [], // No sizes
                'images' => [
                    'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=800&q=80',
                    'https://images.unsplash.com/photo-1599643478518-17488fbbcd75?w=800&q=80',
                    'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=800&q=80',
                    'https://images.unsplash.com/photo-1509319117193-518da7277289?w=800&q=80',
                    'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=800&q=80',
                    'https://images.unsplash.com/photo-1576053139778-7e32f2ae3cfd?w=800&q=80',
                    'https://images.unsplash.com/photo-1606760227091-3dd870d97f1d?w=800&q=80',
                    'https://images.unsplash.com/photo-1523293182086-7651a899d37f?w=800&q=80',
                    'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=800&q=80',
                    'https://images.unsplash.com/photo-1516975080664-ed2fc6a32937?w=800&q=80',
                ]
            ]
        ];

        $createdCategories = collect();
        foreach ($categoriesData as $name => $data) {
            $createdCategories->push(Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]));
        }

        // 3. Create Specific Products per Category
        foreach ($createdCategories as $category) {
            $data = $categoriesData[$category->name];
            $singularName = $data['singular'];
            $possibleSizes = $data['sizes'] ?? [];
            $images = $data['images'] ?? [];
            shuffle($images); // Randomize images
            
            // Create products based on available images (up to 8)
            $numProducts = min(count($images), rand(6, 8));

            for ($i = 0; $i < $numProducts; $i++) {
                $productName = $this->generateProductName($singularName);
                
                // Determine if product has variants (if sizes are available)
                $hasVariants = !empty($possibleSizes) && (rand(0, 100) > 20); // 80% chance of variants if sizes exist

                $product = Product::create([
                    'name' => $productName,
                    'slug' => Str::slug($productName) . '-' . Str::random(5),
                    'description' => "Este {$singularName} é uma peça essencial para o seu guarda-roupa. Com design moderno e acabamento impecável, é perfeito para diversas ocasiões. Confeccionado com materiais de alta qualidade para garantir durabilidade e conforto.",
                    'price' => rand(80, 800) + (rand(0, 99) / 100),
                    'stock' => $hasVariants ? 0 : rand(1, 20), // Stock is sum of variants if has_variants
                    'sku' => Str::upper(Str::random(3)) . rand(1000, 9999),
                    'is_active' => true,
                    'has_variants' => $hasVariants,
                ]);

                $product->categories()->attach($category->id);

                // Create Variants if applicable
                if ($hasVariants) {
                    $totalStock = 0;
                    foreach ($possibleSizes as $size) {
                        $variantStock = rand(0, 5); // Some sizes might be out of stock
                        $totalStock += $variantStock;
                        
                        $product->variants()->create([
                            'size' => $size,
                            'price' => $product->price, // Same price for now
                            'stock' => $variantStock,
                            'sku' => $product->sku . '-' . $size,
                            'color' => 'Padrão'
                        ]);
                    }
                    // Update main product stock cache/display
                    $product->update(['stock' => $totalStock]);
                }

                // Add Image via MediaLibrary
                try {
                    // Pick unique image
                    if (!empty($images)) {
                        $imageUrl = array_pop($images); // Get unique image
                        $product->addMediaFromUrl($imageUrl)->toMediaCollection('images');
                    } else {
                        // Fallback
                         $fallbackUrl = "https://placehold.co/600x800/png?text=" . urlencode($product->name);
                         $product->addMediaFromUrl($fallbackUrl)->toMediaCollection('images');
                    }
                } catch (\Exception $e) {
                     // Log or ignore
                }
            }
        }

        // 4. Create Customers and Orders
        $customers = User::factory(10)->create();
        $allProducts = Product::all();

        $customers->each(function ($customer) use ($allProducts) {
            // Create 1-5 orders per customer
            $numOrders = rand(1, 5);
            
            for ($i = 0; $i < $numOrders; $i++) {
                // Randomly assign status
                $status = $this->randomStatus();
                $paymentStatus = $status === 'cancelled' ? 'failed' : ($status === 'pending' ? 'pending' : 'paid');

                $order = Order::factory()->create([
                    'user_id' => $customer->id,
                    'status' => $status,
                    'payment_status' => $paymentStatus,
                ]);

                // Add 1-5 items to order
                $numItems = rand(1, 5);
                $total = 0;

                for ($j = 0; $j < $numItems; $j++) {
                    $product = $allProducts->random();
                    $quantity = rand(1, 3);
                    $price = $product->price;
                    $itemTotal = $price * $quantity;

                    OrderItem::factory()->create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'name' => $product->name,
                        'price' => $price,
                        'quantity' => $quantity,
                        'total' => $itemTotal,
                    ]);

                    $total += $itemTotal;
                }

                // Update order total
                $order->update(['total' => $total]);
            }
        });
    }

    private function generateProductName($baseName)
    {
        $adjectives = [
            'Elegante', 'Casual', 'Floral', 'Clássico', 'Moderno', 
            'Vintage', 'Boho', 'Chic', 'Confortável', 'Premium',
            'de Verão', 'de Inverno', 'Estampado', 'Liso', 'Sofisticado'
        ];
        
        return $baseName . ' ' . $adjectives[array_rand($adjectives)];
    }

    private function randomStatus()
    {
        $statuses = ['pending', 'paid', 'shipped', 'delivered', 'cancelled'];
        return $statuses[array_rand($statuses)];
    }
}
