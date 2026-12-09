<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'slug', 'icon', 'description'];
    protected $useTimestamps = true;

    protected $beforeInsert = ['makeSlug'];
    protected $beforeUpdate = ['makeSlug'];

    protected $validationRules = [
        'id'          => 'permit_empty|is_natural_no_zero',
        'name'        => 'required|min_length[3]|max_length[60]|is_unique[categories.name,id,{id}]',
        'icon'        => 'permit_empty|regex_match[/^bi-[a-z0-9-]+$/]|max_length[40]',
        'description' => 'permit_empty|max_length[255]',
    ];

    protected $validationMessages = [
        'name' => [
            'required'   => 'Nama kategori wajib diisi.',
            'min_length' => 'Nama kategori minimal 3 karakter.',
            'max_length' => 'Nama kategori maksimal 60 karakter.',
            'is_unique'  => 'Nama kategori sudah ada.',
        ],
        'icon'        => ['regex_match' => 'Ikon harus berupa nama Bootstrap Icon, contoh: bi-tag.'],
        'description' => ['max_length' => 'Deskripsi maksimal 255 karakter.'],
    ];

    /** Kategori beserta jumlah produknya (untuk landing page & tabel admin). */
    public function withProductCount(): array
    {
        return $this->select('categories.*, COUNT(products.id) AS product_count')
            ->join('products', 'products.category_id = categories.id', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.name')
            ->findAll();
    }

    public function hasProducts(int $id): bool
    {
        return $this->db->table('products')->where('category_id', $id)->countAllResults() > 0;
    }

    protected function makeSlug(array $data): array
    {
        if (isset($data['data']['name'])) {
            $data['data']['slug'] = url_title($data['data']['name'], '-', true);
        }
        if (($data['data']['icon'] ?? null) === '') {
            $data['data']['icon'] = 'bi-tag';
        }

        return $data;
    }
}
