<?php

namespace App\Models;

/**
 * Penyedia data (Model) untuk landing page ShopEase.
 * Pada pertemuan ini data masih statis (array); controller dan view tidak perlu
 * berubah ketika nanti sumbernya diganti dengan tabel database.
 */
class ProductModel
{
    private const CATEGORIES = [
        'fashion'     => ['name' => 'Fashion', 'icon' => 'bi-bag-heart'],
        'electronics' => ['name' => 'Elektronik', 'icon' => 'bi-phone'],
        'home'        => ['name' => 'Rumah Tangga', 'icon' => 'bi-house-heart'],
        'beauty'      => ['name' => 'Kecantikan', 'icon' => 'bi-stars'],
    ];

    private const PRODUCTS = [
        ['slug' => 'kaos-oversize-basic', 'name' => 'Kaos Oversize Basic', 'category' => 'fashion', 'price' => 89000, 'old_price' => 120000, 'rating' => 4.8, 'sold' => 1200, 'featured' => true, 'description' => 'Kaos katun combed 24s dengan potongan oversize yang nyaman untuk aktivitas harian.'],
        ['slug' => 'tws-earbuds-pro', 'name' => 'TWS Earbuds Pro', 'category' => 'electronics', 'price' => 349000, 'old_price' => 499000, 'rating' => 4.7, 'sold' => 860, 'featured' => true, 'description' => 'Earbuds nirkabel dengan ANC, baterai total 30 jam, dan tahan cipratan air.'],
        ['slug' => 'smartwatch-fit-2', 'name' => 'Smartwatch Fit 2', 'category' => 'electronics', 'price' => 599000, 'old_price' => null, 'rating' => 4.6, 'sold' => 430, 'featured' => true, 'description' => 'Pantau detak jantung, langkah, dan kualitas tidur langsung dari pergelangan tangan.'],
        ['slug' => 'set-skincare-glow', 'name' => 'Set Skincare Glow', 'category' => 'beauty', 'price' => 159000, 'old_price' => 199000, 'rating' => 4.9, 'sold' => 2100, 'featured' => true, 'description' => 'Paket facial wash, toner, dan moisturizer untuk kulit lembap dan cerah.'],
        ['slug' => 'rak-dinding-minimalis', 'name' => 'Rak Dinding Minimalis', 'category' => 'home', 'price' => 119000, 'old_price' => null, 'rating' => 4.5, 'sold' => 310, 'featured' => false, 'description' => 'Rak kayu jati belanda tiga susun untuk dekorasi ruang tamu atau kamar.'],
        ['slug' => 'sneakers-urban-run', 'name' => 'Sneakers Urban Run', 'category' => 'fashion', 'price' => 279000, 'old_price' => 350000, 'rating' => 4.7, 'sold' => 640, 'featured' => false, 'description' => 'Sepatu lari ringan dengan sol empuk dan upper mesh yang bernapas.'],
    ];

    public function categories(): array
    {
        $result = [];
        foreach (self::CATEGORIES as $slug => $c) {
            $result[] = $c + ['slug' => $slug, 'count' => count($this->byCategory($slug))];
        }

        return $result;
    }

    public function all(): array
    {
        return array_map($this->withCategory(...), self::PRODUCTS);
    }

    public function featured(): array
    {
        return array_values(array_filter($this->all(), static fn (array $p) => $p['featured']));
    }

    public function byCategory(?string $category): array
    {
        if ($category === null || ! isset(self::CATEGORIES[$category])) {
            return $this->all();
        }

        return array_values(array_filter($this->all(), static fn (array $p) => $p['category'] === $category));
    }

    public function findBySlug(string $slug): ?array
    {
        foreach ($this->all() as $p) {
            if ($p['slug'] === $slug) {
                return $p;
            }
        }

        return null;
    }

    public function testimonials(): array
    {
        return [
            ['name' => 'Rina, Surabaya', 'text' => 'Pengiriman cepat dan produknya sesuai foto. Belanja jadi gampang!'],
            ['name' => 'Dimas, Malang', 'text' => 'Banyak promo menarik, harga bersaing. Sudah langganan dari awal.'],
            ['name' => 'Ayu, Sidoarjo', 'text' => 'CS ramah dan proses retur mudah. Recommended!'],
        ];
    }

    private function withCategory(array $p): array
    {
        $c = self::CATEGORIES[$p['category']];

        return $p + ['category_name' => $c['name'], 'icon' => $c['icon']];
    }
}
