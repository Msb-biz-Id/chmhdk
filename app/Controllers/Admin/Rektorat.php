<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RektoratModel;

class Rektorat extends BaseController
{
    protected $rektoratModel;

    public function __construct()
    {
        $this->rektoratModel = new RektoratModel();
    }

    public function index()
    {
        $rektorats = $this->rektoratModel->orderBy('id', 'DESC')->findAll();
        
        return view('admin/rektorat/index', [
            'title' => 'Kelola Rektorat',
            'rektorats' => $rektorats,
        ]);
    }

    public function create()
    {
        // Tampilkan form create (GET request)
        if ($this->request->is('get')) {
            return view('admin/rektorat/create', [
                'title' => 'Tambah Rektorat',
            ]);
        }

        // Proses form create (POST request)
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[rektorat.username]',
            'password' => 'required|min_length[6]',
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'email' => 'permit_empty|valid_email|max_length[100]',
            'jabatan' => 'permit_empty|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username' => trim($this->request->getPost('username')),
            'password' => $this->request->getPost('password'),
            'nama_lengkap' => trim($this->request->getPost('nama_lengkap')),
            'email' => trim($this->request->getPost('email')),
            'jabatan' => trim($this->request->getPost('jabatan')),
        ];

        if ($this->rektoratModel->insert($data)) {
            return redirect()->to('/admin/rektorat')->with('success', 'User rektorat berhasil ditambahkan.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan user rektorat.');
    }

    public function edit($id)
    {
        $rektorat = $this->rektoratModel->find($id);
        
        if (!$rektorat) {
            return redirect()->to('/admin/rektorat')->with('error', 'User tidak ditemukan.');
        }

        // Tampilkan form edit (GET request)
        if ($this->request->is('get')) {
            return view('admin/rektorat/edit', [
                'title' => 'Edit Rektorat',
                'rektorat' => $rektorat,
            ]);
        }

        // Proses form edit (POST request)
        $rules = [
            'username' => "required|min_length[3]|max_length[50]|is_unique[rektorat.username,id,{$id}]",
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'email' => 'permit_empty|valid_email|max_length[100]',
            'jabatan' => 'permit_empty|max_length[100]',
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username' => trim($this->request->getPost('username')),
            'nama_lengkap' => trim($this->request->getPost('nama_lengkap')),
            'email' => trim($this->request->getPost('email')),
            'jabatan' => trim($this->request->getPost('jabatan')),
        ];

        if (!empty($password)) {
            $data['password'] = $password;
        }

        if ($this->rektoratModel->update($id, $data)) {
            return redirect()->to('/admin/rektorat')->with('success', 'User rektorat berhasil diperbarui.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui user rektorat.');
    }

    public function delete($id)
    {
        $rektorat = $this->rektoratModel->find($id);
        
        if (!$rektorat) {
            return redirect()->to('/admin/rektorat')->with('error', 'User tidak ditemukan.');
        }

        $this->rektoratModel->delete($id);

        return redirect()->to('/admin/rektorat')->with('success', 'User rektorat berhasil dihapus.');
    }
}
