<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    public const KATEGORI = ['Fashion', 'Elektronik', 'Rumah Tangga', 'Alat Tulis'];

    protected $table         = 'produk';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama', 'kategori', 'harga', 'stok', 'deskripsi'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'nama'      => 'required|min_length[3]|max_length[120]',
        'kategori'  => 'required|in_list[Fashion,Elektronik,Rumah Tangga,Alat Tulis]',
        'harga'     => 'required|is_natural_no_zero',
        'stok'      => 'required|is_natural',
        'deskripsi' => 'permit_empty|max_length[2000]',
    ];

    protected $validationMessages = [
        'nama'     => ['required' => 'Nama produk wajib diisi.', 'min_length' => 'Nama produk minimal 3 karakter.'],
        'kategori' => ['required' => 'Kategori wajib dipilih.', 'in_list' => 'Kategori tidak valid.'],
        'harga'    => ['required' => 'Harga wajib diisi.', 'is_natural_no_zero' => 'Harga harus bilangan bulat lebih dari 0.'],
        'stok'     => ['required' => 'Stok wajib diisi.', 'is_natural' => 'Stok harus bilangan bulat 0 atau lebih.'],
    ];

    /** Pencarian katalog berdasarkan nama/kategori. */
    public function search(?string $keyword, ?string $kategori): array
    {
        if ($keyword !== null && trim($keyword) !== '') {
            $this->like('nama', trim($keyword));
        }
        if ($kategori !== null && in_array($kategori, self::KATEGORI, true)) {
            $this->where('kategori', $kategori);
        }

        return $this->orderBy('nama')->findAll();
    }
}
