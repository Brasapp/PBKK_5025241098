<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/** Latihan 1 — SIAKAD: CRUD data mahasiswa. */
class Mahasiswa extends BaseController
{
    private MahasiswaModel $model;

    public function __construct()
    {
        $this->model = new MahasiswaModel();
    }

    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));
        if ($q !== '') {
            $this->model->groupStart()->like('nim', $q)->orLike('nama', $q)->groupEnd();
        }

        return view('siakad/index', [
            'title'     => 'SIAKAD — Data Mahasiswa',
            'mahasiswa' => $this->model->orderBy('nim')->findAll(),
            'q'         => $q,
        ]);
    }

    public function create(): string
    {
        return view('siakad/form', ['title' => 'Tambah Mahasiswa', 'mhs' => null]);
    }

    public function store(): RedirectResponse
    {
        if (! $this->model->insert($this->formData())) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/siakad')->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        return view('siakad/form', ['title' => 'Ubah Mahasiswa', 'mhs' => $this->findOr404($id)]);
    }

    public function update(int $id): RedirectResponse
    {
        $this->findOr404($id);
        if (! $this->model->update($id, ['id' => $id] + $this->formData())) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/siakad')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $mhs = $this->findOr404($id);
        $this->model->delete($id);

        return redirect()->to('/siakad')->with('success', "Mahasiswa {$mhs['nama']} berhasil dihapus.");
    }

    private function formData(): array
    {
        $data = $this->request->getPost(['nim', 'nama', 'email', 'prodi', 'angkatan', 'ipk']);

        return array_map(static fn ($v) => is_string($v) ? trim($v) : $v, $data);
    }

    private function findOr404(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound("Mahasiswa dengan ID {$id} tidak ditemukan.");
    }
}
