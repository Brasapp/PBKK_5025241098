<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $returnType    = 'array';
    // "password" diizinkan hanya sebagai input; callback hashPassword menggantinya dengan password_hash
    protected $allowedFields = ['name', 'email', 'password', 'password_hash', 'role', 'last_login_at'];
    protected $useTimestamps = true;

    // Kata sandi tidak pernah disimpan apa adanya: field "password" di-hash sebelum insert/update
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected $validationRules = [
        'id'    => 'permit_empty|is_natural_no_zero',
        'name'  => 'required|min_length[3]|max_length[100]',
        'email' => 'required|valid_email|max_length[120]|is_unique[users.email,id,{id}]',
        'role'  => 'permit_empty|in_list[customer,admin]',
    ];

    protected $validationMessages = [
        'name'  => ['required' => 'Nama wajib diisi.', 'min_length' => 'Nama minimal 3 karakter.'],
        'email' => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email tidak valid.', 'is_unique' => 'Email sudah terdaftar. Silakan login.'],
    ];

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', strtolower(trim($email)))->first();
    }

    /** @return array|null Data user tanpa hash jika kredensial benar */
    public function attempt(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);
        // password_verify tetap dijalankan agar waktu respons tidak membocorkan email terdaftar
        $ok = password_verify($password, $user['password_hash'] ?? password_hash('dummy', PASSWORD_DEFAULT));
        if ($user === null || ! $ok) {
            return null;
        }
        $this->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);
        unset($user['password_hash']);

        return $user;
    }

    protected function hashPassword(array $data): array
    {
        if (isset($data['data']['password'])) {
            $data['data']['password_hash'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
            unset($data['data']['password']);
        }
        if (isset($data['data']['email'])) {
            $data['data']['email'] = strtolower(trim($data['data']['email']));
        }

        return $data;
    }
}
