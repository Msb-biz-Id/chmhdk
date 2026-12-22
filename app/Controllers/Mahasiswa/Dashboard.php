<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;
use App\Models\PengaduanMahasiswaModel;
use App\Models\TanggapanModel;

class Dashboard extends BaseController
{
    protected $mahasiswaModel;
    protected $pengaduanModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
        $this->pengaduanModel = new PengaduanMahasiswaModel();
    }

    /**
     * Mahasiswa Dashboard
     */
    public function index()
    {
        $mahasiswaId = session()->get('mahasiswa_id');

        $pengaduans = $this->pengaduanModel->getByMahasiswa($mahasiswaId);

        // Count statistics
        $stats = [
            'total' => count($pengaduans),
            'dikirim' => count(array_filter($pengaduans, fn($p) => $p['status'] === 'dikirim')),
            'diproses' => count(array_filter($pengaduans, fn($p) => $p['status'] === 'diproses')),
            'selesai' => count(array_filter($pengaduans, fn($p) => $p['status'] === 'selesai')),
        ];

        return view('mahasiswa/dashboard', [
            'title' => 'Dashboard - Pengaduan ITB Tuban',
            'pengaduans' => array_slice($pengaduans, 0, 5), // Recent 5
            'stats' => $stats,
        ]);
    }

    /**
     * Mahasiswa profile page
     */
    public function profile()
    {
        $mahasiswaId = session()->get('mahasiswa_id');
        $mahasiswa = $this->mahasiswaModel->find($mahasiswaId);

        return view('mahasiswa/profile', [
            'title' => 'Edit Profil - Mahasiswa',
            'mahasiswa' => $mahasiswa,
            'prodiList' => MahasiswaModel::getProdiList(),
        ]);
    }

    /**
     * Update mahasiswa profile
     */
    public function updateProfile()
    {
        $mahasiswaId = session()->get('mahasiswa_id');

        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[100]',
        ];

        // Add password rules only if password is being changed
        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/]';
            $rules['password_confirm'] = 'matches[password]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email' => $this->request->getPost('email'),
        ];

        // Only update password if provided
        if ($this->request->getPost('password')) {
            $data['password'] = $this->request->getPost('password');
        }

        if ($this->mahasiswaModel->update($mahasiswaId, $data)) {
            // Update session
            session()->set('mahasiswa_nama', $data['nama_lengkap']);

            return redirect()->to('/mahasiswa/profile')->with('success', 'Profil berhasil diperbarui.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui profil.');
    }
}
