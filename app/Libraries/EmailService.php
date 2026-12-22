<?php

namespace App\Libraries;

use Config\Services;

/**
 * Email Service for sending notifications
 */
class EmailService
{
    protected $email;
    protected $settings;

    public function __construct()
    {
        $this->email = Services::email();
        $this->settings = $this->loadSettings();
        $this->configure();
    }

    /**
     * Load email settings from database or defaults
     */
    protected function loadSettings(): array
    {
        $db = \Config\Database::connect();
        
        try {
            $settings = $db->table('settings')
                ->where('category', 'email')
                ->get()
                ->getResultArray();
            
            $config = [];
            foreach ($settings as $setting) {
                $config[$setting['key']] = $setting['value'];
            }
            
            return $config;
        } catch (\Exception $e) {
            // Return defaults if table doesn't exist
            return [
                'smtp_host' => '',
                'smtp_port' => '587',
                'smtp_user' => '',
                'smtp_pass' => '',
                'smtp_crypto' => 'tls',
                'from_email' => 'noreply@itbtuban.ac.id',
                'from_name' => 'Pengaduan ITB Tuban',
            ];
        }
    }

    /**
     * Configure email service
     */
    protected function configure(): void
    {
        $config = [
            'protocol' => 'smtp',
            'SMTPHost' => $this->settings['smtp_host'] ?? '',
            'SMTPPort' => (int)($this->settings['smtp_port'] ?? 587),
            'SMTPUser' => $this->settings['smtp_user'] ?? '',
            'SMTPPass' => $this->settings['smtp_pass'] ?? '',
            'SMTPCrypto' => $this->settings['smtp_crypto'] ?? 'tls',
            'mailType' => 'html',
            'charset' => 'UTF-8',
            'wordWrap' => true,
        ];

        $this->email->initialize($config);
        $this->email->setFrom(
            $this->settings['from_email'] ?? 'noreply@itbtuban.ac.id',
            $this->settings['from_name'] ?? 'Pengaduan ITB Tuban'
        );
    }

    /**
     * Check if email is configured
     */
    public function isConfigured(): bool
    {
        return !empty($this->settings['smtp_host']) && !empty($this->settings['smtp_user']);
    }

    /**
     * Send password reset email
     *
     * @param string $email Recipient email
     * @param string $name Recipient name
     * @param string $resetToken Reset token
     * @param string $resetUrl Full reset URL
     * @return bool Success status
     */
    public function sendPasswordReset(string $email, string $name, string $resetToken, string $resetUrl): bool
    {
        $subject = 'Reset Password - Pengaduan ITB Tuban';
        
        $template = $this->getTemplate('password_reset');
        $body = str_replace(
            ['{{name}}', '{{reset_url}}', '{{token}}', '{{expiry}}'],
            [$name, $resetUrl, $resetToken, '1 jam'],
            $template
        );

        return $this->send($email, $subject, $body);
    }

    /**
     * Send new complaint notification
     */
    public function sendNewComplaintNotification(string $email, string $name, array $complaint): bool
    {
        $subject = 'Pengaduan Baru Diterima - Pengaduan ITB Tuban';
        
        $template = $this->getTemplate('new_complaint');
        $body = str_replace(
            ['{{name}}', '{{complaint_id}}', '{{date}}', '{{status}}'],
            [$name, $complaint['id'], $complaint['tanggal_pengaduan'], 'Dikirim'],
            $template
        );

        return $this->send($email, $subject, $body);
    }

    /**
     * Send new complaint notification to lembaga with details
     */
    public function sendNewComplaintToLembaga(
        string $email, 
        string $lembagaName, 
        string $mahasiswaName, 
        string $nim,
        string $prodi,
        int $complaintId,
        string $tanggal
    ): bool {
        $subject = 'Pengaduan Baru - ' . $mahasiswaName . ' - Pengaduan ITB Tuban';
        
        $template = $this->getTemplate('new_complaint_lembaga');
        $body = str_replace(
            ['{{lembaga_name}}', '{{mahasiswa_name}}', '{{nim}}', '{{prodi}}', '{{complaint_id}}', '{{tanggal}}', '{{login_url}}'],
            [$lembagaName, $mahasiswaName, $nim, $prodi, $complaintId, $tanggal, base_url('auth/login')],
            $template
        );

        return $this->send($email, $subject, $body);
    }

    /**
     * Send complaint status update
     */
    public function sendStatusUpdate(string $email, string $name, array $complaint, string $newStatus): bool
    {
        $subject = 'Update Status Pengaduan - Pengaduan ITB Tuban';
        
        $template = $this->getTemplate('status_update');
        $body = str_replace(
            ['{{name}}', '{{complaint_id}}', '{{new_status}}'],
            [$name, $complaint['id'], ucfirst($newStatus)],
            $template
        );

        return $this->send($email, $subject, $body);
    }

    /**
     * Send new response notification
     */
    public function sendResponseNotification(string $email, string $name, array $complaint, string $responder): bool
    {
        $subject = 'Tanggapan Baru pada Pengaduan Anda - Pengaduan ITB Tuban';
        
        $template = $this->getTemplate('new_response');
        $body = str_replace(
            ['{{name}}', '{{complaint_id}}', '{{responder}}'],
            [$name, $complaint['id'], $responder],
            $template
        );

        return $this->send($email, $subject, $body);
    }

    /**
     * Send reply to pengaduan (includes full response content)
     */
    public function sendReply(string $email, string $name, array $complaint, string $responder, string $response): bool
    {
        $subject = 'Balasan pada Pengaduan #'.$complaint['id'].' - Pengaduan ITB Tuban';
        
        $template = $this->getTemplate('reply');
        $body = str_replace(
            ['{{name}}', '{{complaint_id}}', '{{responder}}', '{{response}}'],
            [$name, $complaint['id'], $responder, nl2br($response)],
            $template
        );

        return $this->send($email, $subject, $body);
    }

    /**
     * Send reply notification for umum pengaduan
     */
    public function sendReplyUmum(string $email, string $name, int $complaintId, string $response): bool
    {
        $subject = 'Balasan pada Pengaduan #'.$complaintId.' - Pengaduan ITB Tuban';
        
        $template = $this->getTemplate('reply');
        $body = str_replace(
            ['{{name}}', '{{complaint_id}}', '{{responder}}', '{{response}}'],
            [$name, $complaintId, 'Tim Admin', nl2br($response)],
            $template
        );

        return $this->send($email, $subject, $body);
    }

    /**
     * Core send method
     */
    protected function send(string $to, string $subject, string $body): bool
    {
        if (!$this->isConfigured()) {
            log_message('warning', 'EmailService: SMTP not configured');
            return false;
        }

        try {
            $this->email->setTo($to);
            $this->email->setSubject($subject);
            $this->email->setMessage($body);

            if ($this->email->send()) {
                log_message('info', "EmailService: Email sent to {$to}");
                return true;
            }

            log_message('error', 'EmailService: Failed to send - ' . $this->email->printDebugger(['headers', 'subject', 'body']));
            return false;
        } catch (\Exception $e) {
            log_message('error', 'EmailService: Exception - ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get email template
     */
    protected function getTemplate(string $name): string
    {
        $templates = [
            'password_reset' => '
                <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
                    <div style="background: linear-gradient(135deg, #3B82F6, #6366F1); padding: 30px; text-align: center;">
                        <h1 style="color: white; margin: 0;">Pengaduan ITB Tuban</h1>
                    </div>
                    <div style="padding: 30px; background: #fff; border: 1px solid #e5e7eb;">
                        <h2 style="color: #1f2937;">Reset Password</h2>
                        <p>Halo <strong>{{name}}</strong>,</p>
                        <p>Anda telah meminta reset password untuk akun Anda. Klik tombol di bawah untuk melanjutkan:</p>
                        <div style="text-align: center; margin: 30px 0;">
                            <a href="{{reset_url}}" style="background: #3B82F6; color: white; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: bold;">Reset Password</a>
                        </div>
                        <p style="color: #6b7280; font-size: 14px;">Link ini akan kadaluarsa dalam <strong>{{expiry}}</strong>.</p>
                        <p style="color: #6b7280; font-size: 14px;">Jika Anda tidak meminta reset password, abaikan email ini.</p>
                    </div>
                    <div style="padding: 20px; text-align: center; color: #9ca3af; font-size: 12px;">
                        &copy; ' . date('Y') . ' Institut Teknologi dan Bisnis Tuban
                    </div>
                </div>
            ',
            'new_complaint' => '
                <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
                    <div style="background: linear-gradient(135deg, #3B82F6, #6366F1); padding: 30px; text-align: center;">
                        <h1 style="color: white; margin: 0;">Pengaduan ITB Tuban</h1>
                    </div>
                    <div style="padding: 30px; background: #fff; border: 1px solid #e5e7eb;">
                        <h2 style="color: #1f2937;">Pengaduan Berhasil Dikirim</h2>
                        <p>Halo <strong>{{name}}</strong>,</p>
                        <p>Pengaduan Anda telah berhasil dikirim dengan detail berikut:</p>
                        <div style="background: #f9fafb; padding: 15px; border-radius: 6px; margin: 20px 0;">
                            <p><strong>ID Pengaduan:</strong> #{{complaint_id}}</p>
                            <p><strong>Tanggal:</strong> {{date}}</p>
                            <p><strong>Status:</strong> <span style="color: #f59e0b;">{{status}}</span></p>
                        </div>
                        <p>Kami akan memproses pengaduan Anda secepatnya.</p>
                    </div>
                    <div style="padding: 20px; text-align: center; color: #9ca3af; font-size: 12px;">
                        &copy; ' . date('Y') . ' Institut Teknologi dan Bisnis Tuban
                    </div>
                </div>
            ',
            'new_complaint_lembaga' => '
                <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
                    <div style="background: linear-gradient(135deg, #EF4444, #DC2626); padding: 30px; text-align: center;">
                        <h1 style="color: white; margin: 0;">Pengaduan ITB Tuban</h1>
                        <p style="color: white; margin-top: 10px;">Pemberitahuan Pengaduan Baru</p>
                    </div>
                    <div style="padding: 30px; background: #fff; border: 1px solid #e5e7eb;">
                        <h2 style="color: #1f2937;">Ada Pengaduan Baru!</h2>
                        <p>Halo <strong>{{lembaga_name}}</strong>,</p>
                        <p>Anda menerima pengaduan baru dari mahasiswa. Berikut detailnya:</p>
                        <div style="background: #FEF3C7; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #F59E0B;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="padding: 8px 0; color: #6B7280; font-size: 14px;">Mahasiswa</td>
                                    <td style="padding: 8px 0; font-weight: bold; font-size: 14px;">{{mahasiswa_name}}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0; color: #6B7280; font-size: 14px;">NIM</td>
                                    <td style="padding: 8px 0; font-size: 14px;">{{nim}}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0; color: #6B7280; font-size: 14px;">Prodi</td>
                                    <td style="padding: 8px 0; font-size: 14px;">{{prodi}}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0; color: #6B7280; font-size: 14px;">ID Pengaduan</td>
                                    <td style="padding: 8px 0; font-size: 14px;">#{{complaint_id}}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0; color: #6B7280; font-size: 14px;">Tanggal</td>
                                    <td style="padding: 8px 0; font-size: 14px;">{{tanggal}}</td>
                                </tr>
                            </table>
                        </div>
                        <div style="text-align: center; margin: 30px 0;">
                            <a href="{{login_url}}" style="background: #3B82F6; color: white; padding: 14px 30px; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 16px; display: inline-block;">Lihat Detail Pengaduan</a>
                        </div>
                        <p style="color: #6B7280; font-size: 14px;">Silakan login untuk melihat dan menindaklanjuti pengaduan.</p>
                    </div>
                    <div style="padding: 20px; text-align: center; color: #9ca3af; font-size: 12px;">
                        &copy; ' . date('Y') . ' Institut Teknologi dan Bisnis Tuban
                    </div>
                </div>
            ',
            'status_update' => '
                <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
                    <div style="background: linear-gradient(135deg, #3B82F6, #6366F1); padding: 30px; text-align: center;">
                        <h1 style="color: white; margin: 0;">Pengaduan ITB Tuban</h1>
                    </div>
                    <div style="padding: 30px; background: #fff; border: 1px solid #e5e7eb;">
                        <h2 style="color: #1f2937;">Update Status Pengaduan</h2>
                        <p>Halo <strong>{{name}}</strong>,</p>
                        <p>Status pengaduan Anda telah diperbarui:</p>
                        <div style="background: #f9fafb; padding: 15px; border-radius: 6px; margin: 20px 0;">
                            <p><strong>ID Pengaduan:</strong> #{{complaint_id}}</p>
                            <p><strong>Status Baru:</strong> <span style="color: #3B82F6; font-weight: bold;">{{new_status}}</span></p>
                        </div>
                        <p>Login ke akun Anda untuk melihat detail lebih lanjut.</p>
                    </div>
                    <div style="padding: 20px; text-align: center; color: #9ca3af; font-size: 12px;">
                        &copy; ' . date('Y') . ' Institut Teknologi dan Bisnis Tuban
                    </div>
                </div>
            ',
            'new_response' => '
                <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
                    <div style="background: linear-gradient(135deg, #3B82F6, #6366F1); padding: 30px; text-align: center;">
                        <h1 style="color: white; margin: 0;">Pengaduan ITB Tuban</h1>
                    </div>
                    <div style="padding: 30px; background: #fff; border: 1px solid #e5e7eb;">
                        <h2 style="color: #1f2937;">Tanggapan Baru</h2>
                        <p>Halo <strong>{{name}}</strong>,</p>
                        <p>Ada tanggapan baru pada pengaduan Anda:</p>
                        <div style="background: #f9fafb; padding: 15px; border-radius: 6px; margin: 20px 0;">
                            <p><strong>ID Pengaduan:</strong> #{{complaint_id}}</p>
                            <p><strong>Ditanggapi oleh:</strong> {{responder}}</p>
                        </div>
                        <p>Login ke akun Anda untuk melihat tanggapan lengkap.</p>
                    </div>
                    <div style="padding: 20px; text-align: center; color: #9ca3af; font-size: 12px;">
                        &copy; ' . date('Y') . ' Institut Teknologi dan Bisnis Tuban
                    </div>
                </div>
            ',
            'reply' => '
                <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
                    <div style="background: linear-gradient(135deg, #3B82F6, #6366F1); padding: 30px; text-align: center;">
                        <h1 style="color: white; margin: 0;">Pengaduan ITB Tuban</h1>
                    </div>
                    <div style="padding: 30px; background: #fff; border: 1px solid #e5e7eb;">
                        <h2 style="color: #1f2937;">Balasan pada Pengaduan Anda</h2>
                        <p>Halo <strong>{{name}}</strong>,</p>
                        <p>Berikut adalah tanggapan dari <strong>{{responder}}</strong> pada pengaduan Anda:</p>
                        <div style="background: #f9fafb; padding: 15px; border-radius: 6px; margin: 20px 0; border-left: 4px solid #3B82F6;">
                            <p>{{response}}</p>
                        </div>
                        <p>Terima kasih atas pengaduan Anda. Jangan ragu untuk menghubungi kami jika ada pertanyaan lebih lanjut.</p>
                    </div>
                    <div style="padding: 20px; text-align: center; color: #9ca3af; font-size: 12px;">
                        &copy; ' . date('Y') . ' Institut Teknologi dan Bisnis Tuban
                    </div>
                </div>
            ',
        ];

        return $templates[$name] ?? '';
    }
}
