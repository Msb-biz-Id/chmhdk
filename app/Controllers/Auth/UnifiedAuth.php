<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\AdminModel;
use App\Models\LembagaModel;
use App\Models\MahasiswaModel;
use App\Models\RektoratModel;
use App\Models\ActivityLogModel;
use App\Libraries\Turnstile;

class UnifiedAuth extends BaseController
{
    protected $adminModel;
    protected $lembagaModel;
    protected $mahasiswaModel;
    protected $rektoratModel;
    protected $activityLog;
    protected $validation;
    protected $turnstile;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
        $this->lembagaModel = new LembagaModel();
        $this->mahasiswaModel = new MahasiswaModel();
        $this->rektoratModel = new RektoratModel();
        $this->activityLog = new ActivityLogModel();
        $this->validation = \Config\Services::validation();
        $this->turnstile = new Turnstile();
    }

    /**
     * Display unified login page
     */
    public function index()
    {
        if (session()->get('admin_logged_in')) return redirect()->to('/admin/dashboard');
        if (session()->get('lembaga_logged_in')) return redirect()->to('/lembaga/dashboard');
        if (session()->get('mahasiswa_logged_in')) return redirect()->to('/mahasiswa/dashboard');
        if (session()->get('rektorat_logged_in')) return redirect()->to('/rektorat/dashboard');

        return view('auth/unified_login', [
            'title' => 'Login - Pengaduan ITB Tuban',
            'validation' => $this->validation,
            'turnstileSiteKey' => $this->turnstile->getSiteKey(),
        ]);
    }

    /**
     * Process login
     */
    public function authenticate()
    {
        $username = trim($this->request->getPost('username'));
        $password = $this->request->getPost('password');
        $remember = $this->request->getPost('remember') ? true : false;
        $ipAddress = $this->request->getIPAddress();
        $userAgent = $this->request->getUserAgent()->getAgentString();
        $cfToken = $this->request->getPost('cf-turnstile-response');

        $rules = [
            'username' => 'required|min_length[3]',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Verify Turnstile
        if ($this->turnstile->isConfigured() && !$this->turnstile->verify((string)$cfToken)) {
            return redirect()->back()->withInput()->with('error', 'Verifikasi keamanan gagal. Silakan coba lagi.');
        }

        // Detect and Attempt Authentication
        $result = $this->attemptAuthentication($username, $password, $remember, $ipAddress, $userAgent);
        return $result;
    }

    protected function attemptAuthentication($username, $password, $remember, $ipAddress, $userAgent)
    {
        // 1. Try Admin
        $admin = $this->adminModel->where('username', $username)->orWhere('email', $username)->first();
        if ($admin && password_verify($password, $admin['password'])) {
            return $this->handleSuccessfulLogin('admin', $admin, $remember, $ipAddress, $userAgent);
        }

        // 2. Try Lembaga
        $lembaga = $this->lembagaModel->where('username', $username)->orWhere('email', $username)->first();
        if ($lembaga && password_verify($password, $lembaga['password'])) {
            return $this->handleSuccessfulLogin('lembaga', $lembaga, $remember, $ipAddress, $userAgent);
        }

        // 3. Try Mahasiswa
        $mahasiswa = $this->mahasiswaModel->where('nim', $username)->orWhere('email', $username)->first();
        if ($mahasiswa && password_verify($password, $mahasiswa['password'])) {
            return $this->handleSuccessfulLogin('mahasiswa', $mahasiswa, $remember, $ipAddress, $userAgent);
        }

        // 4. Try Rektorat
        $rektorat = $this->rektoratModel->where('username', $username)->orWhere('email', $username)->first();
        if ($rektorat && password_verify($password, $rektorat['password'])) {
            return $this->handleSuccessfulLogin('rektorat', $rektorat, $remember, $ipAddress, $userAgent);
        }

        return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
    }

    protected function handleSuccessfulLogin($role, $user, $remember, $ipAddress, $userAgent)
    {
        session()->regenerate();
        
        $sessionData = [
            'user_role' => $role,
            $role . '_id' => $user['id'],
            $role . '_logged_in' => true,
            'login_time' => time(),
        ];

        if ($role === 'admin') {
            $sessionData['admin_username'] = $user['username'];
            $sessionData['admin_nama'] = $user['nama_lengkap'];
            $redirect = '/admin/dashboard';
        } elseif ($role === 'lembaga') {
            $sessionData['lembaga_username'] = $user['username'];
            $sessionData['lembaga_nama'] = $user['nama_lembaga'];
            $redirect = '/lembaga/dashboard';
        } elseif ($role === 'mahasiswa') {
            $sessionData['mahasiswa_nim'] = $user['nim'];
            $sessionData['mahasiswa_nama'] = $user['nama_lengkap'];
            $redirect = '/mahasiswa/dashboard';
        } else {
            $sessionData['rektorat_username'] = $user['username'];
            $sessionData['rektorat_nama'] = $user['nama_lengkap'];
            $sessionData['rektorat_email'] = $user['email'] ?? '';
            $sessionData['rektorat_jabatan'] = $user['jabatan'] ?? '';
            $redirect = '/rektorat/dashboard';
        }

        session()->set($sessionData);
        $this->activityLog->logLogin($role, $user['id'], $user['username'] ?? $user['nim'], true);

        return redirect()->to($redirect)->with('success', 'Selamat datang kembali!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth/login')->with('success', 'Anda telah logout.');
    }

    public function register()
    {
        $prodiList = MahasiswaModel::getProdiList();
        return view('auth/mahasiswa_register', [
            'title' => 'Daftar Mahasiswa - Pengaduan ITB Tuban',
            'prodiList' => $prodiList,
            'turnstileSiteKey' => $this->turnstile->getSiteKey(),
        ]);
    }

    public function attemptRegister()
    {
        $rules = [
            'nim' => 'required|is_unique[mahasiswa.nim]',
            'nama_lengkap' => 'required|min_length[3]',
            'prodi' => 'required',
            'email' => 'required|valid_email|is_unique[mahasiswa.email]',
            'password' => 'required|min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/]',
            'password_confirm' => 'required|matches[password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Verify Turnstile
        $cfToken = $this->request->getPost('cf-turnstile-response');
        if ($this->turnstile->isConfigured() && !$this->turnstile->verify((string)$cfToken)) {
            return redirect()->back()->withInput()->with('error', 'Verifikasi keamanan gagal.');
        }

        $data = [
            'nim' => $this->request->getPost('nim'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'prodi' => $this->request->getPost('prodi'),
            'email' => $this->request->getPost('email'),
            'password' => (string)$this->request->getPost('password'),
        ];

        if ($this->mahasiswaModel->insert($data)) {
            return redirect()->to('/auth/login')->with('success', 'Pendaftaran berhasil! Silakan login.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal mendaftar.');
    }
}
