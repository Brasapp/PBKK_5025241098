<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $returnType    = 'array';
    protected $allowedFields = ['category_id', 'name', 'slug', 'description', 'price', 'old_price', 'stock', 'is_featured'];
    protected $useTimestamps = true;

    protected $beforeInsert = ['prepare'];
    protected $beforeUpdate = ['prepare'];

    protected $validationRules = [
        'id'          => 'permit_empty|is_natural_no_zero',
        'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
        'name'        => 'required|min_length[3]|max_length[120]|is_unique[products.name,id,{id}]',
        'price'       => 'required|is_natural_no_zero|less_than_equal_to[1000000000]',
        'old_price'   => 'permit_empty|is_natural_no_zero|less_than_equal_to[1000000000]',
        'stock'       => 'required|is_natural|less_than_equal_to[1000000]',
        'is_featured' => 'permit_empty|in_list[0,1]',
        'description' => 'permit_empty|max_length[2000]',
    ];

    protected $validationMessages = [
        'category_id' => [
            'required'           => 'Kategori wajib dipilih.',
            'is_natural_no_zero' => 'Kategori tidak valid.',
            'is_not_unique'      => 'Kategori yang dipilih tidak ditemukan.',
        ],
        'name' => [
            'required'   => 'Nama produk wajib diisi.',
            'min_length' => 'Nama produk minimal 3 karakter.',
            'max_length' => 'Nama produk maksimal 120 karakter.',
            'is_unique'  => 'Nama produk sudah dipakai.',
        ],
        'price' => [
            'required'           => 'Harga wajib diisi.',
            'is_natural_no_zero' => 'Harga harus bilangan bulat lebih dari 0.',
            'less_than_equal_to' => 'Harga terlalu besar.',
        ],
        'old_price' => [
            'is_natural_no_zero' => 'Harga coret harus bilangan bulat lebih dari 0.',
            'less_than_equal_to' => 'Harga coret terlalu besar.',
        ],
        'stock' => [
            'required'           => 'Stok wajib diisi.',
            'is_natural'         => 'Stok harus bilangan bulat 0 atau lebih.',
            'less_than_equal_to' => 'Stok terlalu besar.',
        ],
        'description' => ['max_length' => 'Deskripsi maksimal 2000 karakter.'],
    ];

    /** Produk + data kategorinya, siap untuk ditampilkan. */
    public function catalog(): self
    {
        return $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug, categories.icon')
            ->join('categories', 'categories.id = products.category_id');
    }

    public function featured(int $limit = 8): array
    {
        return $this->catalog()->where('products.is_featured', 1)->orderBy('products.name')->findAll($limit);
    }

    public function byCategorySlug(?string $slug): array
    {
        $this->catalog();
        if ($slug !== null && $slug !== '') {
            $this->where('categories.slug', $slug);
        }

        return $this->orderBy('products.name')->findAll();
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->catalog()->where('products.slug', $slug)->first();
    }

    protected function prepare(array $data): array
    {
        if (isset($data['data']['name'])) {
            $data['data']['slug'] = url_title($data['data']['name'], '-', true);
        }
        // Input kosong untuk kolom opsional disimpan sebagai NULL, bukan string kosong
        if (array_key_exists('old_price', $data['data']) && $data['data']['old_price'] === '') {
            $data['data']['old_price'] = null;
        }

        return $data;
    }
}
