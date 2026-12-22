<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
    }

    /**
     * List all mahasiswa
     */
    public function index()
    {
        $perPage = 10;
        $mahasiswa = $this->mahasiswaModel->orderBy('nama_lengkap', 'ASC')->paginate($perPage);

        return view('admin/mahasiswa/index', [
            'title' => 'Kelola Mahasiswa - Admin',
            'mahasiswa' => $mahasiswa,
            'pager' => $this->mahasiswaModel->pager,
        ]);
    }

    /**
     * Store new mahasiswa
     */
    public function store()
    {
        $rules = [
            'nim' => 'required|min_length[5]|max_length[20]|is_unique[mahasiswa.nim]',
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'prodi' => 'required|in_list[' . implode(',', MahasiswaModel::getProdiList()) . ']',
            'email' => 'permit_empty|valid_email|max_length[100]',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nim' => $this->request->getPost('nim'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'prodi' => $this->request->getPost('prodi'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
        ];

        if ($this->mahasiswaModel->insert($data)) {
            $this->logActivity('MAHASISWA_CREATE', "Menambah mahasiswa: {$data['nama_lengkap']}");
            return redirect()->to('/admin/mahasiswa')->with('success', 'Mahasiswa berhasil ditambahkan.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambah mahasiswa.');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $mahasiswa = $this->mahasiswaModel->find($id);

        if (!$mahasiswa) {
            return redirect()->to('/admin/mahasiswa')->with('error', 'Mahasiswa tidak ditemukan.');
        }

        return view('admin/mahasiswa/edit', [
            'title' => 'Edit Mahasiswa - Admin',
            'mahasiswa' => $mahasiswa,
            'prodiList' => MahasiswaModel::getProdiList(),
        ]);
    }

    /**
     * Update mahasiswa
     */
    public function update($id)
    {
        $rules = [
            'nim' => "required|min_length[5]|max_length[20]|is_unique[mahasiswa.nim,id,{$id}]",
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'prodi' => 'required|in_list[' . implode(',', MahasiswaModel::getProdiList()) . ']',
            'email' => 'permit_empty|valid_email|max_length[100]',
        ];

        // Add password rule only if provided
        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nim' => $this->request->getPost('nim'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'prodi' => $this->request->getPost('prodi'),
            'email' => $this->request->getPost('email'),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = $this->request->getPost('password');
        }

        if ($this->mahasiswaModel->update($id, $data)) {
            $this->logActivity('MAHASISWA_UPDATE', "Memperbarui data mahasiswa: {$data['nama_lengkap']}", ['id' => $id]);
            return redirect()->to('/admin/mahasiswa')->with('success', 'Mahasiswa berhasil diperbarui.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui mahasiswa.');
    }

    /**
     * Delete mahasiswa
     */
    public function delete($id)
    {
        $mahasiswa = $this->mahasiswaModel->find($id);

        if (!$mahasiswa) {
            return redirect()->to('/admin/mahasiswa')->with('error', 'Mahasiswa tidak ditemukan.');
        }

        if ($this->mahasiswaModel->delete($id)) {
            $this->logActivity('MAHASISWA_DELETE', "Menghapus mahasiswa: {$mahasiswa['nama_lengkap']}", ['id' => $id]);
            return redirect()->to('/admin/mahasiswa')->with('success', 'Mahasiswa berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'Gagal menghapus mahasiswa.');
    }
}
