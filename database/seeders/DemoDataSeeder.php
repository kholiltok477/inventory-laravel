<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\CheckIn;
use App\Models\CheckOut;
use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ensure we have two cashier users (KasirSeeder already creates these)
        $kasir1 = User::where('email', 'kasir1@inventori.local')->first();
        $kasir2 = User::where('email', 'kasir2@inventori.local')->first();
        $admin  = User::where('email', 'admin@example.com')->first();

        if (!$kasir1 || !$kasir2) {
            $this->command->info('Kasir users not found. Run KasirSeeder first.');
        }

        // Create (or update) 10 demo products with deterministic kode_product
        $demoProducts = [
            ['kode' => 'GP-001', 'name' => 'Beras Premium 5kg', 'kategori' => 'Bahan Pokok', 'stock' => 120, 'price' => 120000, 'description' => 'Beras berkualitas tinggi, cocok untuk usaha & rumah tangga.'],
            ['kode' => 'GP-002', 'name' => 'Gula Pasir 1kg', 'kategori' => 'Bahan Pokok', 'stock' => 200, 'price' => 15000, 'description' => 'Gula pasir halus untuk kebutuhan sehari-hari.'],
            ['kode' => 'GP-003', 'name' => 'Minyak Goreng 2L', 'kategori' => 'Bahan Pokok', 'stock' => 80, 'price' => 35000, 'description' => 'Minyak goreng berkualitas, ideal untuk usaha kuliner.'],
            ['kode' => 'GP-004', 'name' => 'Tepung Terigu 1kg', 'kategori' => 'Bahan Pokok', 'stock' => 140, 'price' => 12000, 'description' => 'Tepung terigu serbaguna untuk kue & masak.'],
            ['kode' => 'GP-005', 'name' => 'Susu Kental 560g', 'kategori' => 'Minuman', 'stock' => 60, 'price' => 20000, 'description' => 'Susu kental manis, untuk minuman & olahan.'],
            ['kode' => 'GP-006', 'name' => 'Snack Keripik 100g', 'kategori' => 'Snack', 'stock' => 300, 'price' => 8000, 'description' => 'Camilan ringan, siap saji.' ],
            ['kode' => 'GP-007', 'name' => 'Kopi Sachet 20g', 'kategori' => 'Minuman', 'stock' => 250, 'price' => 3000, 'description' => 'Kopi instan per sachet.'],
            ['kode' => 'GP-008', 'name' => 'Air Mineral 600ml', 'kategori' => 'Minuman', 'stock' => 500, 'price' => 6000, 'description' => 'Air mineral kemasan, minuman siap minum.'],
            ['kode' => 'GP-009', 'name' => 'Sabun Cuci 1L', 'kategori' => 'Rumahtangga', 'stock' => 90, 'price' => 18000, 'description' => 'Sabun cuci cair, pembersih serbaguna.'],
            ['kode' => 'GP-010', 'name' => 'Masker Medik 50pcs', 'kategori' => 'Medis', 'stock' => 40, 'price' => 35000, 'description' => 'Masker medis, box isi 50.']
        ];

        $productModels = [];
        foreach ($demoProducts as $p) {
            $prod = Product::updateOrCreate(
                ['kode_product' => $p['kode']],
                [
                    'name' => $p['name'],
                    'description' => $p['description'],
                    'stock' => $p['stock'],
                    'price' => $p['price'],
                    'kategori' => $p['kategori'] ?? null,
                    'barcode' => Str::upper($p['kode'] . '-' . Str::random(6)),
                ]
            );

            $productModels[] = $prod;
        }

        // Create 10 sample check-ins and 10 sample check-outs
        $now = now();
        $ciFixtures = [];

        // pick some users to assign activity; fallback to admin
        $checkedInBy = $kasir1? $kasir1->id : ($admin? $admin->id : null);
        $checkedOutBy = $kasir2? $kasir2->id : ($admin? $admin->id : null);

        // Create check-in events (close to product list order)
        foreach (array_slice($productModels, 0, 10) as $i => $prod) {
            $qty = rand(5, 50);
            $created = CheckIn::create([
                'product_id' => $prod->id,
                'quantity' => $qty,
                'checked_in_by' => $checkedInBy,
                'check_in_date' => $now->copy()->subDays(12 - $i)->toDateTimeString(),
            ]);

            // increment product stock to reflect check-in
            $prod->increment('stock', $qty);
            $ciFixtures[] = $created;
        }

        $coFixtures = [];
        // Create check-out events (simulate sales/usage)
        foreach (array_slice($productModels, 0, 10) as $i => $prod) {
            $qtyOut = rand(1, min(20, (int) max(1, $prod->stock - 1)));
            $created = CheckOut::create([
                'product_id' => $prod->id,
                'quantity' => $qtyOut,
                'checked_out_by' => $checkedOutBy,
                'check_out_date' => $now->copy()->subDays(10 - $i)->toDateTimeString(),
            ]);

            // decrement product stock to reflect checkout (do not go negative)
            $newStock = max(0, $prod->stock - $qtyOut);
            $prod->stock = $newStock;
            $prod->save();

            $coFixtures[] = $created;
        }

        // Generate basic report rows for the same products (today)
        foreach ($productModels as $prod) {
            $in = CheckIn::where('product_id', $prod->id)->sum('quantity');
            $out = CheckOut::where('product_id', $prod->id)->sum('quantity');
            Report::updateOrCreate(
                ['product_id' => $prod->id, 'date' => now()->toDateString()],
                [
                    'quantity_checked_in' => $in,
                    'quantity_checked_out' => $out,
                    'current_stock' => $prod->stock,
                ]
            );
        }

        $this->command->info('Demo products, checkins, checkouts, and reports added.');

        // Fallback: if there are existing products without kategori, fill using a simple heuristic
        $updated = 0;
        foreach (Product::whereNull('kategori')->orWhere('kategori', '')->get() as $prod) {
            $name = strtolower($prod->name ?? '');
            $guess = null;
            if (str_contains($name, 'beras') || str_contains($name, 'gula') || str_contains($name, 'minyak') || str_contains($name, 'tepung')) {
                $guess = 'Bahan Pokok';
            } elseif (str_contains($name, 'air') || str_contains($name, 'kopi') || str_contains($name, 'susu')) {
                $guess = 'Minuman';
            } elseif (str_contains($name, 'snack') || str_contains($name, 'keripik')) {
                $guess = 'Snack';
            } elseif (str_contains($name, 'sabun') || str_contains($name, 'detergen')) {
                $guess = 'Rumahtangga';
            } elseif (str_contains($name, 'masker') || str_contains($name, 'medik')) {
                $guess = 'Medis';
            }

            if ($guess) {
                $prod->kategori = $guess;
                $prod->save();
                $updated++;
            }
        }

        if ($updated) {
            $this->command->info("Updated kategori for {$updated} existing product(s).");
        }
    }
}
