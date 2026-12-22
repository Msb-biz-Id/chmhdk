<?php

namespace App\Controllers;

use App\Models\PengaduanUmumModel;
use App\Models\PengaduanMahasiswaModel;
use App\Models\SettingsModel;
use App\Libraries\Turnstile;
use App\Libraries\Security;
use App\Libraries\EmailService;

class Home extends BaseController
{
    protected $pengaduanUmumModel;
    protected $pengaduanMahasiswaModel;
    protected $settingsModel;
    protected $turnstile;
    protected $security;
    protected $emailService;

    public function __construct()
    {
        $this->pengaduanUmumModel = new PengaduanUmumModel();
        $this->pengaduanMahasiswaModel = new PengaduanMahasiswaModel();
        $this->settingsModel = new SettingsModel();
        $this->turnstile = new Turnstile();
        $this->security = new Security();
        $this->emailService = new EmailService();
    }

    private function getSiteSettings(): array
    {
        $siteConfig = $this->settingsModel->getSiteSettings();
        
        return [
            'site_name' => $siteConfig['site_name'] ?? 'Pengaduan ITB Tuban',
            'site_description' => $siteConfig['site_description'] ?? 'Sistem Pengaduan Online ITB Tuban',
            'logo_path' => $siteConfig['site_logo'] ?? $siteConfig['logo_path'] ?? 'img/logoitb.png',
            'favicon_path' => $siteConfig['site_favicon'] ?? $siteConfig['favicon_path'] ?? 'img/logoitb.png',
            'primary_color' => $siteConfig['primary_color'] ?? '#10B981',
            'footer_about' => $siteConfig['footer_about'] ?? 'Sistem informasi pengaduan terpadu untuk civitas akademika dan masyarakat umum.',
            'contact_address' => $siteConfig['contact_address'] ?? 'Jl. Raya Perbon, Kec. Tuban, Kabupaten Tuban, Jawa Timur',
            'contact_email' => $siteConfig['contact_email'] ?? 'info@itbtuban.ac.id',
            'contact_website' => $siteConfig['contact_website'] ?? 'https://itbtuban.ac.id',
            'social_facebook' => $siteConfig['social_facebook'] ?? '',
            'social_instagram' => $siteConfig['social_instagram'] ?? '',
            'social_youtube' => $siteConfig['social_youtube'] ?? '',
            'social_twitter' => $siteConfig['social_twitter'] ?? '',
            'copyright' => $siteConfig['copyright'] ?? $siteConfig['institution_name'] ?? 'Institut Teknologi dan Bisnis Tuban',
            'footer_text' => $siteConfig['footer_text'] ?? '',
            // Success message settings
            'success_title' => $siteConfig['success_title'] ?? 'Terima Kasih!',
            'success_message' => $siteConfig['success_message'] ?? 'Pengaduan Anda telah berhasil dikirim. Kami akan memprosesnya secepatnya.',
            'success_promo' => $siteConfig['success_promo'] ?? '',
            'success_button1_text' => $siteConfig['success_button1_text'] ?? 'Kirim Pengaduan Lagi',
            'success_button1_url' => $siteConfig['success_button1_url'] ?? '/#pengaduan-form',
            'success_button2_text' => $siteConfig['success_button2_text'] ?? 'Lihat Statistik',
            'success_button2_url' => $siteConfig['success_button2_url'] ?? '/statistik',
        ];
    }

    /**
     * Homepage
     */
    public function index()
    {
        $statsMahasiswa = $this->pengaduanMahasiswaModel->getStatistics();
        $statsUmum = $this->pengaduanUmumModel->getStatistics();
        
        $stats = [
            'total_all' => $statsMahasiswa['total'] + $statsUmum['total'],
            'total_mahasiswa' => $statsMahasiswa['total'],
            'total_umum' => $statsUmum['total'],
            'total_pending' => $statsMahasiswa['dikirim'] + $statsUmum['dikirim'],
            'total_proses' => $statsMahasiswa['diproses'] + $statsUmum['diproses'],
            'total_selesai' => $statsMahasiswa['selesai'] + $statsUmum['selesai'],
        ];
        
        $siteSettings = $this->getSiteSettings();

        return view('home/index', [
            'title' => 'Beranda - ' . $siteSettings['site_name'],
            'turnstileSiteKey' => $this->turnstile->getSiteKey(),
            'siteSettings' => $siteSettings,
            'stats' => $stats,
        ]);
    }

    /**
     * Lembaga yang ditunjuk untuk menerima pengaduan umum.
     * Jika pengaturan kosong, tidak ada lembaga yang menerima (hanya superadmin & rektorat).
     */
    private function getUmumRecipients(): array
    {
        $recipientIds = $this->settingsModel->getUmumRecipientIds();
        if (empty($recipientIds)) {
            return [];
        }

        $lembagaModel = new \App\Models\LembagaModel();

        return $lembagaModel->whereIn('id', $recipientIds)->orderBy('nama_lembaga', 'ASC')->findAll();
    }

    /**
     * Statistics page
     */
    public function statistik()
    {
        $statsMahasiswa = $this->pengaduanMahasiswaModel->getStatistics();
        $statsUmum = $this->pengaduanUmumModel->getStatistics();

        $stats = [
            'total_all' => $statsMahasiswa['total'] + $statsUmum['total'],
            'total_mahasiswa' => $statsMahasiswa['total'],
            'total_umum' => $statsUmum['total'],
            'total_pending' => $statsMahasiswa['dikirim'] + $statsUmum['dikirim'],
            'total_proses' => $statsMahasiswa['diproses'] + $statsUmum['diproses'],
            'total_selesai' => $statsMahasiswa['selesai'] + $statsUmum['selesai'],
        ];
        
        $siteSettings = $this->getSiteSettings();

        return view('home/statistik', [
            'title' => 'Statistik Pengaduan - ' . $siteSettings['site_name'],
            'stats' => $stats,
            'siteSettings' => $siteSettings,
        ]);
    }

    /**
     * Submit public pengaduan
     */
    public function submitPengaduan()
    {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[100]',
            'no_hp' => 'required|min_length[10]|max_length[20]',
            'isi_pengaduan' => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            return $this->response->setJSON([
                'success' => false,
                'message' => implode(', ', $errors)
            ]);
        }

        // Verify Turnstile (skip if not configured)
        $turnstileToken = $this->request->getPost('cf-turnstile-response');
        if ($this->turnstile->isConfigured()) {
            if (!$this->turnstile->verify($turnstileToken)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Verifikasi keamanan gagal. Silakan coba lagi.'
                ]);
            }
        }

        $upload = (new \App\Libraries\UploadService())->handle($this->request->getFiles()['lampiran'] ?? null, 'pengaduan', $this->security);
        if (!$upload['valid']) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $upload['error'],
            ]);
        }
        $lampiran = \App\Libraries\UploadService::encode($upload['files']);

        $data = [
            'nama_pengirim' => trim(strip_tags((string) $this->request->getPost('nama_lengkap'))),
            'email' => trim(strip_tags((string) $this->request->getPost('email'))),
            'no_telp' => trim(strip_tags((string) $this->request->getPost('no_hp'))),
            'isi_pengaduan' => \App\Libraries\Sanitizer::clean((string) $this->request->getPost('isi_pengaduan')),
            'lampiran' => $lampiran,
            'tanggal_pengaduan' => date('Y-m-d H:i:s'),
            'status' => 'dikirim',
            'target_lembaga_id' => null,
        ];

        try {
            $result = $this->pengaduanUmumModel->insert($data);
            if ($result) {
                // Send confirmation email
                if ($this->emailService->isConfigured()) {
                    $this->emailService->sendNewComplaintNotification(
                        $data['email'],
                        $data['nama_pengirim'],
                        ['id' => $result, 'tanggal_pengaduan' => $data['tanggal_pengaduan']]
                    );

                    foreach ($this->getUmumRecipients() as $lembaga) {
                        if (!empty($lembaga['email'])) {
                            $this->emailService->sendNewComplaintToLembaga(
                                $lembaga['email'],
                                $lembaga['nama_lembaga'],
                                $data['nama_pengirim'],
                                'Umum',
                                '-',
                                $result,
                                date('d M Y H:i', strtotime($data['tanggal_pengaduan']))
                            );
                        }
                    }
                }

                // Log initial status
                $statusLog = new \App\Models\PengaduanStatusLogModel();
                $statusLog->log($result, '', 'dikirim', 'Pengaduan baru dikirim oleh masyarakat umum.', 'umum');

                // Log Activity
                $activityLog = new \App\Models\ActivityLogModel();
                $activityLog->logActivity('umum', 0, $data['nama_pengirim'], 'PENGADUAN_CREATE', 'Mengirim pengaduan umum baru', ['pengaduan_id' => $result]);

                // Return JSON for modal popup
                $siteSettings = $this->getSiteSettings();
                return $this->response->setJSON([
                    'success' => true,
                    'title' => $siteSettings['success_title'],
                    'message' => $siteSettings['success_message'],
                    'promo' => $siteSettings['success_promo'],
                    'button1_text' => $siteSettings['success_button1_text'],
                    'button1_url' => $siteSettings['success_button1_url'],
                    'button2_text' => $siteSettings['success_button2_text'],
                    'button2_url' => $siteSettings['success_button2_url'],
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Pengaduan insert error: ' . $e->getMessage());
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Terjadi kesalahan saat mengirim pengaduan. Silakan coba lagi.'
        ]);
    }
}