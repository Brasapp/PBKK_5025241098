<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class CategoryController extends BaseController
{
    private array $rules = ['category_name' => 'required|max_length[100]', 'description' => 'permit_empty|max_length[255]'];

    public function index()
    {
        return view('admin/categories', ['categories' => model('EventCategoryModel')->findAll()]);
    }

    public function create()
    {
        if (! $this->validate($this->rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        model('EventCategoryModel')->insert($this->request->getPost(['category_name', 'description']));

        return redirect()->back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(int $id)
    {
        if (! $this->validate($this->rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        model('EventCategoryModel')->update($id, $this->request->getPost(['category_name', 'description']));

        return redirect()->back()->with('success', 'Kategori diperbarui.');
    }

    public function delete(int $id)
    {
        model('EventCategoryModel')->delete($id);

        return redirect()->back()->with('success', 'Kategori dihapus.');
    }
}
