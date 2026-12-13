<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = 'password';

        $admin = User::create([
            'name' => 'Admin Marketplace',
            'email' => 'admin@umkm.test',
            'password' => $password,
            'role' => 'admin',
        ]);

        $budi = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@umkm.test',
            'password' => $password,
            'role' => 'penjual',
        ]);

        $selena = User::create([
            'name' => 'Selena Ananda',
            'email' => 'selena@umkm.test',
            'password' => $password,
            'role' => 'penjual',
        ]);

        $ayu = User::create([
            'name' => 'Ayu Lestari',
            'email' => 'ayu@umkm.test',
            'password' => $password,
            'role' => 'penjual',
        ]);

        $dani = User::create([
            'name' => 'Dani Pramudya',
            'email' => 'dani@umkm.test',
            'password' => $password,
            'role' => 'pembeli',
        ]);

        $dewi = User::create([
            'name' => 'Dewi Anggraini',
            'email' => 'dewi@umkm.test',
            'password' => $password,
            'role' => 'pembeli',
        ]);

        $fitri = User::create([
            'name' => 'Fitri Handayani',
            'email' => 'fitri@umkm.test',
            'password' => $password,
            'role' => 'pembeli',
        ]);

        $kopiShop = Shop::create([
            'user_id' => $budi->id,
            'name' => 'Kopi Nusantara',
            'slug' => 'kopi-nusantara',
            'description' => 'Kopi robusta dalam dan oleh-oleh khas Jawa.',
            'address' => 'Jl. Kopi Nusantara 12',
            'city' => 'Bandung',
            'postal_code' => '40111',
            'phone' => '081234567890',
        ]);

        $batikShop = Shop::create([
            'user_id' => $selena->id,
            'name' => 'Batik Karya',
            'slug' => 'batik-karya',
            'description' => 'Batik tulis dan cap hasil karyawan lokal.',
            'address' => 'Jl. Batik Amanah 8',
            'city' => 'Yogyakarta',
            'postal_code' => '55123',
            'phone' => '081234567891',
        ]);

        $ceramicsShop = Shop::create([
            'user_id' => $ayu->id,
            'name' => 'Lembayung Ceramics',
            'slug' => 'lembayung-ceramics',
            'description' => 'Keramik handmade dan perawatan kulit alami.',
            'address' => 'Jl. Keramik Seni 5',
            'city' => 'Singapadu',
            'postal_code' => '80551',
            'phone' => '081234567892',
        ]);

        $categories = [
            'Elektronik' => 'Aksesori dan alat elektronik.',
            'Fashion' => 'Pakaian, aksesori, dan batik.',
            'Kosmetik' => 'Skincare dan perawatan tubuh.',
            'Kopi & Makanan' => 'Kopi, teh, dan camilan.',
            'Kerajinan' => 'Kerajinan tangan dan home decor.',
        ];

        $categoryIds = [];
        foreach ($categories as $name => $description) {
            $category = Category::create(['name' => $name, 'description' => $description]);
            $categoryIds[$name] = $category->id;
        }

        $productData = [
            ['shop' => $kopiShop, 'category' => 'Kopi & Makanan', 'name' => 'Kopi Robusta 1kg', 'price' => 85000, 'stock' => 40,
             'description' => 'Kopi robusta 100% asli dengan karakter pahit khas dan aroma khas. Sangat cocok untuk seduhan kopi.'],
            ['shop' => $kopiShop, 'category' => 'Kopi & Makanan', 'name' => 'Teh Rosso 100s', 'price' => 45000, 'stock' => 25,
             'description' => 'Teh hitam rosso dengan aroma belahan santan. Kemasan 100 kantung.'],
            ['shop' => $kopiShop, 'category' => 'Kopi & Makanan', 'name' => 'Gula Aren Madu 500g', 'price' => 28000, 'stock' => 60,
             'description' => 'Gula aren blok dengan madu alami, cocok untuk minuman dan kue.'],
            ['shop' => $kopiShop, 'category' => 'Kopi & Makanan', 'name' => 'Box Kue Nastar', 'price' => 45000, 'stock' => 18,
             'description' => 'Box nastar keju dan cokelat dari produksi mingguan.'],
            ['shop' => $batikShop, 'category' => 'Fashion', 'name' => 'Batik Night 230cm', 'price' => 185000, 'stock' => 8,
             'description' => 'Batik tulis night 230cm, selesai satu per satu oleh tangan.'],
            ['shop' => $batikShop, 'category' => 'Fashion', 'name' => 'Batik Cap Poleng', 'price' => 120000, 'stock' => 12,
             'description' => 'Batik cap poleng dengan motif klasik dan warna natural.'],
            ['shop' => $batikShop, 'category' => 'Fashion', 'name' => 'Kaos Katun Batik', 'price' => 95000, 'stock' => 30,
             'description' => 'Kaos katun combed dengan motif batik print.'],
            ['shop' => $batikShop, 'category' => 'Fashion', 'name' => 'Tencel Dress Batik', 'price' => 240000, 'stock' => 5,
             'description' => 'Dress tencel dengan motif batik, sirkulasi udara baik.'],
            ['shop' => $ceramicsShop, 'category' => 'Kerajinan', 'name' => 'Vas Keramik Buatan Tangan', 'price' => 145000, 'stock' => 7,
             'description' => 'Vas keramik buatan tangan dengan glasir unik.'],
            ['shop' => $ceramicsShop, 'category' => 'Kerajinan', 'name' => 'Tumbler Keramik 500ml', 'price' => 95000, 'stock' => 15,
             'description' => 'Tumbler keramik berisi 500ml, cocok untuk gaya hidup sehat.'],
            ['shop' => $ceramicsShop, 'category' => 'Kosmetik', 'name' => 'Sachet Lulur Pijat', 'price' => 35000, 'stock' => 45,
             'description' => 'Lulur pijat tradisional dari bulu belang dan minyak kelapa.'],
            ['shop' => $ceramicsShop, 'category' => 'Elektronik', 'name' => 'Earblu TWS Earphone', 'price' => 149000, 'stock' => 12,
             'description' => 'Earphone true wireless dengan noise cancelling ringan.'],
        ];

        $products = [];
        foreach ($productData as $data) {
            $products[$data['name']] = Product::create([
                'shop_id' => $data['shop']->id,
                'category_id' => $categoryIds[$data['category']],
                'name' => $data['name'],
                'description' => $data['description'],
                'price' => $data['price'],
                'stock' => $data['stock'],
                'is_active' => true,
            ]);
        }

        $makeOrder = function (
            User $buyer,
            Shop $shop,
            array $lines,
            string $status,
            string $paymentStatus,
            string $carrier = 'Simulasi',
            string $service = 'Reguler',
            ?string $resi = null,
            ?\DateTimeInterface $paidAt = null,
            ?\DateTimeInterface $shippedAt = null,
            ?\DateTimeInterface $completedAt = null,
        ) use ($products) {
            $items = [];
            $subtotal = 0;

            foreach ($lines as $name => $qty) {
                $product = $products[$name];
                $subtotal += $product->price * $qty;
                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $qty,
                    'subtotal' => $product->price * $qty,
                ];
            }

            $shipping = 18000;

            $code = Order::generateCode();

            $order = Order::create([
                'user_id' => $buyer->id,
                'shop_id' => $shop->id,
                'code' => $code,
                'status' => $status,
                'payment_status' => $paymentStatus,
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'total' => $subtotal + $shipping,
                'recipient_name' => $buyer->name,
                'phone' => '081300000000',
                'address' => 'Jl. Contoh No. 1, Kelurahan Contoh',
                'city' => 'Bandung',
                'postal_code' => '40123',
                'notes' => null,
                'carrier' => $carrier,
                'service' => $service,
                'tracking_number' => $resi,
                'payment_ref' => $paymentStatus === 'paid' ? 'SBX-SEED'.strtoupper(substr(md5($code), 0, 8)) : null,
                'paid_at' => $paidAt,
                'shipped_at' => $shippedAt,
                'completed_at' => $completedAt,
            ]);

            foreach ($items as $item) {
                $order->items()->create($item);
            }

            $order->histories()->create([
                'from_status' => null,
                'to_status' => $status,
                'note' => 'Data contoh',
            ]);

            return $order;
        };

        $makeOrder($dani, $kopiShop, [
            'Kopi Robusta 1kg' => 2,
            'Gula Aren Madu 500g' => 1,
        ], 'completed', 'paid', 'Simulasi', 'Reguler', 'RESI-COMP-001',
        now()->subDays(5), now()->subDays(4), now()->subDays(2));

        $makeOrder($dani, $batikShop, ['Batik Night 230cm' => 1], 'shipped', 'paid', 'Simulasi', 'Express', 'RESI-SHIP-002',
        now()->subDays(3), now()->subDays(1));

        $makeOrder($dewi, $kopiShop, ['Teh Rosso 100s' => 3], 'processing', 'paid', 'Simulasi', 'Reguler', null, now()->subDay());

        $makeOrder($fitri, $batikShop, ['Tencel Dress Batik' => 1, 'Kaos Katun Batik' => 2], 'pending', 'unpaid', 'Simulasi', 'Reguler', null);

        $makeOrder($dani, $ceramicsShop, ['Vas Keramik Buatan Tangan' => 1], 'cancelled', 'unpaid', 'Simulasi', 'Reguler', null);
    }
}
