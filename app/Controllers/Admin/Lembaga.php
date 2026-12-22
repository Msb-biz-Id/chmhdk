<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LembagaModel;

class Lembaga extends BaseController
{
    protected $lembagaModel;

    public function __construct()
    {
        $this->lembagaModel = new LembagaModel();
    }

    /**
     * List all lembaga
     */
    public function index()
    {
        $perPage = 10;
        $lembaga = $this->lembagaModel->orderBy('nama_lembaga', 'ASC')->paginate($perPage);

        return view('admin/lembaga/index', [
            'title' => 'Kelola Lembaga - Admin',
            'lembaga' => $lembaga,
            'pager' => $this->lembagaModel->pager,
        ]);
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin/lembaga/create', [
            'title' => 'Tambah Lembaga - Admin',
        ]);
    }

    /**
     * Store new lembaga
     */
    public function store()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[lembaga.username]',
            'password' => 'required|min_length[6]',
            'nama_lembaga' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'password' => $this->request->getPost('password'),
            'nama_lembaga' => $this->request->getPost('nama_lembaga'),
            'email' => $this->request->getPost('email'),
        ];

        if ($this->lembagaModel->insert($data)) {
            $this->logActivity('LEMBAGA_CREATE', "Membuat akun lembaga baru: {$data['nama_lembaga']}");
            return redirect()->to('/admin/lembaga')->with('success', 'Akun lembaga berhasil dibuat.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal membuat akun lembaga.');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $lembaga = $this->lembagaModel->find($id);

        if (!$lembaga) {
            return redirect()->to('/admin/lembaga')->with('error', 'Lembaga tidak ditemukan.');
        }

        return view('admin/lembaga/edit', [
            'title' => 'Edit Lembaga - Admin',
            'lembaga' => $lembaga,
        ]);
    }

    /**
     * Update lembaga
     */
    public function update($id)
    {
        $rules = [
            'username' => "required|min_length[3]|max_length[50]|is_unique[lembaga.username,id,{$id}]",
            'nama_lembaga' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email',
        ];

        // Add password rule only if provided
        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'nama_lembaga' => $this->request->getPost('nama_lembaga'),
            'email' => $this->request->getPost('email'),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = $this->request->getPost('password');
        }

        if ($this->lembagaModel->update($id, $data)) {
            $this->logActivity('LEMBAGA_UPDATE', "Memperbarui data lembaga: {$data['nama_lembaga']}", ['id' => $id]);
            return redirect()->to('/admin/lembaga')->with('success', 'Lembaga berhasil diperbarui.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui lembaga.');
    }

    /**
     * Delete lembaga
     */
    public function delete($id)
    {
        $lembaga = $this->lembagaModel->find($id);

        if (!$lembaga) {
            return redirect()->to('/admin/lembaga')->with('error', 'Lembaga tidak ditemukan.');
        }

        if ($this->lembagaModel->delete($id)) {
            $this->logActivity('LEMBAGA_DELETE', "Menghapus lembaga: {$lembaga['nama_lembaga']}", ['id' => $id]);
            return redirect()->to('/admin/lembaga')->with('success', 'Lembaga berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'Gagal menghapus lembaga.');
    }
}
