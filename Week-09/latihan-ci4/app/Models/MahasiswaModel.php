<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    public const PRODI = ['Teknik Informatika', 'Sistem Informasi', 'Teknologi Informasi', 'Rekayasa Perangkat Lunak'];

    protected $table         = 'mahasiswa';
    protected $returnType    = 'array';
    protected $allowedFields = ['nim', 'nama', 'email', 'prodi', 'angkatan', 'ipk'];
    protected $useTimestamps = true;

    // {id} diganti otomatis saat update, agar NIM milik data sendiri tidak dianggap duplikat
    protected $validationRules = [
        'id'       => 'permit_empty|is_natural_no_zero',
        'nim'      => 'required|exact_length[10]|numeric|is_unique[mahasiswa.nim,id,{id}]',
        'nama'     => 'required|min_length[3]|max_length[100]',
        'email'    => 'required|valid_email|max_length[100]',
        'prodi'    => 'required|in_list[Teknik Informatika,Sistem Informasi,Teknologi Informasi,Rekayasa Perangkat Lunak]',
        'angkatan' => 'required|integer|greater_than_equal_to[2000]|less_than_equal_to[2100]',
        'ipk'      => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[4]',
    ];

    protected $validationMessages = [
        'nim' => [
            'required'     => 'NIM wajib diisi.',
            'exact_length' => 'NIM harus 10 digit.',
            'numeric'      => 'NIM hanya boleh berisi angka.',
            'is_unique'    => 'NIM sudah terdaftar.',
        ],
        'nama'     => ['required' => 'Nama wajib diisi.', 'min_length' => 'Nama minimal 3 karakter.'],
        'email'    => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email tidak valid.'],
        'prodi'    => ['required' => 'Program studi wajib dipilih.', 'in_list' => 'Program studi tidak valid.'],
        'angkatan' => ['required' => 'Angkatan wajib diisi.', 'integer' => 'Angkatan harus berupa tahun.', 'greater_than_equal_to' => 'Angkatan minimal 2000.', 'less_than_equal_to' => 'Angkatan tidak valid.'],
        'ipk'      => ['required' => 'IPK wajib diisi.', 'decimal' => 'IPK harus berupa angka.', 'greater_than_equal_to' => 'IPK minimal 0.', 'less_than_equal_to' => 'IPK maksimal 4.'],
    ];
}
