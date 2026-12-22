<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\AdminModel;
use App\Models\MahasiswaModel;
use App\Models\LembagaModel;
use App\Models\PasswordResetModel;
use App\Libraries\EmailService;
use App\Libraries\Security;
use App\Libraries\Turnstile;

class ForgotPassword extends BaseController
{
    protected $adminModel;
    protected $mahasiswaModel;
    protected $lembagaModel;
    protected $rektoratModel;
    protected $passwordResetModel;
    protected $emailService;
    protected $security;
    protected $turnstile;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
        $this->mahasiswaModel = new MahasiswaModel();
        $this->lembagaModel = new LembagaModel();
        $this->rektoratModel = new \App\Models\RektoratModel();
        $this->passwordResetModel = new PasswordResetModel();
        $this->emailService = new EmailService();
        $this->security = new Security();
        $this->turnstile = new Turnstile();
    }

    /**
     * Show forgot password form
     */
    public function index()
    {
        return view('auth/forgot_password', [
            'title' => 'Lupa Password - Pengaduan ITB Tuban',
            'turnstileSiteKey' => $this->turnstile->getSiteKey(),
        ]);
    }

    /**
     * Send reset link by email (supports Admin, Mahasiswa, Lembaga)
     */
    public function sendResetLink()
    {
        $rules = [
            'email' => 'required|valid_email',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');

        // Rate limiting
        $rateLimitKey = 'password_reset_' . md5($email);
        if (!$this->security->checkRateLimit($rateLimitKey, 3, 300)) {
            return redirect()->back()->with('error', 'Terlalu banyak permintaan. Silakan coba lagi dalam 5 menit.');
        }

        // Verify Turnstile
        $turnstileToken = $this->request->getPost('cf-turnstile-response');
        if ($this->turnstile->isConfigured() && !$this->turnstile->verify($turnstileToken)) {
            return redirect()->back()->withInput()->with('error', 'Verifikasi keamanan gagal.');
        }

        // Search user in all tables by email
        $user = $this->findUserByEmail($email);

        // Always show success message to prevent email enumeration
        $successMessage = 'Jika email Anda terdaftar di sistem, kami akan mengirimkan link reset password.';

        if (!$user) {
            return redirect()->back()->with('success', $successMessage);
        }

        // Create reset token
        $token = $this->passwordResetModel->createToken($user['type'], $email);
        $resetUrl = base_url("auth/reset-password/{$token}?type=" . $user['type']);

        // Send email
        if ($this->emailService->isConfigured()) {
            $this->emailService->sendPasswordReset(
                $email,
                $user['nama'],
                $token,
                $resetUrl
            );
        }

        return redirect()->back()->with('success', $successMessage);
    }

    /**
     * Find user by email across all user types
     */
    protected function findUserByEmail($email)
    {
        // Check admin
        $admin = $this->adminModel->where('email', $email)->first();
        if ($admin) {
            return [
                'type' => 'admin',
                'id' => $admin['id'],
                'nama' => $admin['nama_lengkap'],
                'email' => $email
            ];
        }

        // Check mahasiswa
        $mahasiswa = $this->mahasiswaModel->where('email', $email)->first();
        if ($mahasiswa) {
            return [
                'type' => 'mahasiswa',
                'id' => $mahasiswa['id'],
                'nama' => $mahasiswa['nama_lengkap'],
                'email' => $email
            ];
        }

        // Check lembaga
        $lembaga = $this->lembagaModel->where('email', $email)->first();
        if ($lembaga) {
            return [
                'type' => 'lembaga',
                'id' => $lembaga['id'],
                'nama' => $lembaga['nama_lembaga'],
                'email' => $email
            ];
        }

        // Check rektorat
        $rektorat = $this->rektoratModel->where('email', $email)->first();
        if ($rektorat) {
            return [
                'type' => 'rektorat',
                'id' => $rektorat['id'],
                'nama' => $rektorat['nama_lengkap'],
                'email' => $email
            ];
        }

        return null;
    }

    /**
     * Find user by ID and type for password reset
     */
    protected function findUserByTypeAndEmail($type, $email)
    {
        switch ($type) {
            case 'admin':
                return $this->adminModel->where('email', $email)->first();
            case 'mahasiswa':
                return $this->mahasiswaModel->where('email', $email)->first();
            case 'lembaga':
                return $this->lembagaModel->where('email', $email)->first();
            case 'rektorat':
                return $this->rektoratModel->where('email', $email)->first();
            default:
                return null;
        }
    }

    /**
     * Update password based on user type
     */
    protected function updatePasswordByType($type, $userId, $password)
    {
        switch ($type) {
            case 'admin':
                return $this->adminModel->update($userId, ['password' => $password]);
            case 'mahasiswa':
                return $this->mahasiswaModel->update($userId, ['password' => $password]);
            case 'lembaga':
                return $this->lembagaModel->update($userId, ['password' => $password]);
            case 'rektorat':
                return $this->rektoratModel->update($userId, ['password' => $password]);
            default:
                return false;
        }
    }

    /**
     * Show reset password form
     */
    public function resetForm(string $token)
    {
        $userType = $this->request->getGet('type') ?? 'mahasiswa';
        
        $reset = $this->passwordResetModel->verifyToken($token, $userType);

        if (!$reset) {
            return redirect()->to('/auth/forgot-password')
                           ->with('error', 'Link reset password tidak valid atau sudah kadaluarsa.');
        }

        return view('auth/reset_password', [
            'title' => 'Reset Password - Pengaduan ITB Tuban',
            'token' => $token,
            'userType' => $userType,
            'turnstileSiteKey' => $this->turnstile->getSiteKey(),
        ]);
    }

    /**
     * Process password reset
     */
    public function resetPassword()
    {
        $rules = [
            'token' => 'required',
            'password' => 'required|min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Verify Turnstile
        $turnstileToken = (string)$this->request->getPost('cf-turnstile-response');
        if ($this->turnstile->isConfigured() && !$this->turnstile->verify($turnstileToken)) {
            return redirect()->back()->withInput()->with('error', 'Verifikasi keamanan gagal. Silakan coba lagi.');
        }

        $token = $this->request->getPost('token');
        $userType = $this->request->getPost('user_type') ?? 'mahasiswa';
        $password = $this->request->getPost('password');

        $reset = $this->passwordResetModel->verifyToken($token, $userType);

        if (!$reset) {
            return redirect()->to('/auth/forgot-password')
                           ->with('error', 'Link reset password tidak valid atau sudah kadaluarsa.');
        }

        // Find and update user based on type
        $user = $this->findUserByTypeAndEmail($reset['user_type'], $reset['user_email']);

        if ($user) {
            $this->updatePasswordByType($reset['user_type'], $user['id'], $password);
            $this->passwordResetModel->markUsed($reset['id']);

            return redirect()->to('/auth/login')
                           ->with('success', 'Password berhasil direset! Silakan login dengan password baru.');
        }

        return redirect()->back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
    }
}