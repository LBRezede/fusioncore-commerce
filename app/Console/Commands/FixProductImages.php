<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use Illuminate\Support\Str;

class FixProductImages extends Command
{
    protected $signature = 'products:fix-images {--force : Force update existing images}';
    protected $description = 'Download and attach relevant images to products';

    public function handle()
    {
        $products = Product::with('categories')->get();
        $this->info("Found " . count($products) . " products.");

        // Curated Unsplash Image IDs for reliable high-quality images
        $curatedImages = [
            'Vestidos' => [
                '1515886657613-9f3515b0c78f', // classic dress
                '1595777457583-95e059d581b8', // white dress
                '1572804013309-59a88b7e92f1', // floral
                '1496747611176-843222e1e57c', // fashion
                '1612336307429-8a898d10e223', // summer dress
            ],
            'Blusas' => [
                '1551163943-3f6a29412657', // shirt
                '1602810318383-e386cc2a3ccf', // blouse
                '1564257631407-4deb1f99d992', // top
                '1503341504253-dff4815485f1', // fashion top
            ],
            'Calças' => [
                '1541099649105-61d5d1c4f9a9', // jeans
                '1584370848010-d7ccb2843de3', // pants
                '1624378439575-d8705ad7ae80', // denim
            ],
            'Saias' => [
                '1583496661160-dbd976df27ce', // skirt
                '1577900232427-18219b9166a0', // long skirt
            ],
            'Casacos' => [
                '1591047139829-d91aecb6caea', // jacket
                '1559551409-dadc959f76b8', // coat
                '1520975954732-35dd22299614', // blazer
            ],
            'Acessórios' => [
                '1584917865442-de89df76afd3', // bag
                '1590874103328-eac38a683ce7', // handbag
                '1611591437281-460bfbe1220a', // jewelry
            ],
            'Sapatos' => [
                '1543163521-1bf539c55dd2', // heels
                '1560343090-f0409e92791a', // shoes
                '1595950653106-6c9ebd614d3a', // sneakers
            ],
        ];

        // Keywords for LoremFlickr as backup
        $categoryKeywords = [
            'Vestidos' => 'dress,woman',
            'Blusas' => 'blouse,woman',
            'Calças' => 'jeans,woman',
            'Saias' => 'skirt,woman',
            'Casacos' => 'jacket,woman',
            'Acessórios' => 'bag,fashion',
            'Sapatos' => 'heels,shoes',
        ];

        foreach ($products as $index => $product) {
            $this->info("Processing {$product->name} (" . ($index + 1) . "/" . count($products) . ")...");

            if ($product->hasMedia('images') && !$this->option('force')) {
                $this->info("Skipping (already has image).");
                continue;
            }

            if ($this->option('force')) {
                $product->clearMediaCollection('images');
            }

            $category = $product->categories->first();
            $catName = $category ? $category->name : 'General';
            
            $imageContent = null;
            $source = '';

            // 1. Try Curated Unsplash Image
            if (isset($curatedImages[$catName])) {
                $ids = $curatedImages[$catName];
                $randomId = $ids[array_rand($ids)];
                $url = "https://images.unsplash.com/photo-{$randomId}?w=640&q=80&fm=jpg";
                $this->info("Trying Unsplash: $url");
                $imageContent = $this->downloadImage($url);
                if ($imageContent) $source = 'unsplash';
            }

            // 2. Try LoremFlickr if Unsplash failed
            if (!$imageContent) {
                $keywords = $categoryKeywords[$catName] ?? 'fashion,woman';
                $url = "https://loremflickr.com/640/480/" . str_replace(',', '/', $keywords) . "?random=" . rand(1, 100000);
                $this->info("Trying LoremFlickr: $url");
                $imageContent = $this->downloadImage($url);
                if ($imageContent) $source = 'loremflickr';
            }

            // 3. Fallback to Placehold.co
            if (!$imageContent) {
                $url = "https://placehold.co/600x400/png?text=" . urlencode($product->name);
                $this->info("Using fallback: $url");
                $imageContent = $this->downloadImage($url);
                if ($imageContent) $source = 'fallback';
            }

            if ($imageContent) {
                try {
                    $product->addMediaFromString($imageContent)
                        ->usingFileName(Str::slug($product->name) . '.jpg')
                        ->withCustomProperties(['source' => $source])
                        ->toMediaCollection('images');
                    $this->info("Success ($source).");
                } catch (\Exception $e) {
                    $this->error("Failed to attach: " . $e->getMessage());
                }
            } else {
                $this->error("All sources failed for {$product->name}");
            }

            // Minimal delay
            usleep(200000); // 0.2s
        }

        $this->newLine();
        $this->info('Product images updated.');
    }

    private function downloadImage($url)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36');
        
        $data = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($httpCode !== 200 || !$data || strlen($data) < 1000) {
            // echo "Download failed: HTTP $httpCode, Error: $error\n";
            return null;
        }

        return $data;
    }
}
