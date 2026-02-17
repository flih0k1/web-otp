<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\OtpModel;
use App\Models\LoginHistoryModel;
use CodeIgniter\Controller;

class Auth extends Controller
{
    protected $userModel;
    protected $otpModel;
    protected $loginHistoryModel;
    protected $session;
    protected $email;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->otpModel = new OtpModel();
        $this->loginHistoryModel = new LoginHistoryModel();
        $this->session = \Config\Services::session();
        $this->email = \Config\Services::email();
    }

    /**
     * Halaman Login (STATE AWAL)
     */
    public function login()
    {
        // Jika sudah login, redirect ke dashboard
        if ($this->session->get('user_id')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    /**
     * Halaman Registrasi
     */
    public function register()
    {
        // Jika sudah login, redirect ke dashboard
        if ($this->session->get('user_id')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/register');
    }

    /**
     * Proses Registrasi
     */
    public function processRegister()
    {
        $validation = \Config\Services::validation();
        
        // Validasi input
        $validation->setRules([
            'username' => [
                'rules' => 'required|min_length[3]|max_length[20]|alpha_numeric|is_unique[users.username]',
                'errors' => [
                    'required' => 'Username harus diisi',
                    'min_length' => 'Username minimal 3 karakter',
                    'max_length' => 'Username maksimal 20 karakter',
                    'alpha_numeric' => 'Username hanya boleh huruf dan angka',
                    'is_unique' => 'Username sudah digunakan'
                ]
            ],
            'email' => [
                'rules' => 'required|valid_email|is_unique[users.email]',
                'errors' => [
                    'required' => 'Email harus diisi',
                    'valid_email' => 'Format email tidak valid',
                    'is_unique' => 'Email sudah terdaftar'
                ]
            ],
            'full_name' => [
                'rules' => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required' => 'Nama lengkap harus diisi',
                    'min_length' => 'Nama lengkap minimal 3 karakter',
                    'max_length' => 'Nama lengkap maksimal 100 karakter'
                ]
            ],
            'password' => [
                'rules' => 'required|min_length[6]',
                'errors' => [
                    'required' => 'Password harus diisi',
                    'min_length' => 'Password minimal 6 karakter'
                ]
            ],
            'confirm_password' => [
                'rules' => 'required|matches[password]',
                'errors' => [
                    'required' => 'Konfirmasi password harus diisi',
                    'matches' => 'Konfirmasi password tidak cocok'
                ]
            ]
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Ambil data dari form
        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'full_name' => $this->request->getPost('full_name'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'is_active' => 1
        ];

        // Simpan ke database
        if ($this->userModel->insert($data)) {
            return redirect()->to('/auth/login')->with('success', 'Registrasi berhasil! Silakan login dengan akun Anda.');
        } else {
            return redirect()->back()->withInput()->with('error', 'Registrasi gagal. Silakan coba lagi.');
        }
    }

    /**
     * Proses Login - Validasi Username & Password
     */
    public function processLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Validasi input
        if (empty($username) || empty($password)) {
            return redirect()->back()->with('error', 'Username dan password harus diisi!');
        }

        // Cek user di database
        $user = $this->userModel->validateUser($username, $password);

        if (!$user) {
            // Log gagal password
            $tempUser = $this->userModel->getUserByUsername($username);
            if ($tempUser) {
                $this->loginHistoryModel->logActivity($tempUser['id'], 'Gagal Password');
            }

            return redirect()->back()->with('error', 'Username atau password salah!');
        }

        // RATE LIMITING: Cek percobaan gagal dalam 15 menit terakhir
        $failedAttempts = $this->loginHistoryModel->getFailedAttempts($user['id'], 15);
        if ($failedAttempts >= 5) {
            $this->loginHistoryModel->logActivity($user['id'], 'Rate Limited');
            return redirect()->back()->with('error', 'Akun terkunci sementara. Coba lagi dalam 15 menit.');
        }

        // Password benar, generate OTP
        $otpCode = $this->otpModel->generateOTP($user['id']);

        // Kirim OTP via email
        if ($this->sendOTPEmail($user['email'], $user['full_name'], $otpCode['otp_code'])) {
            // Set session untuk proses OTP
            $this->session->set([
                'temp_user_id' => $user['id'],
                'otp_attempts' => 0,
                'otp_stage' => true
            ]);

            return redirect()->to('/auth/otp')->with('success', 'OTP telah dikirim ke email Anda.');
        } else {
            return redirect()->back()->with('error', 'Gagal mengirim OTP. Silakan coba lagi.');
        }
    }

    /**
     * Halaman OTP (STATE VERIFIKASI)
     */
    public function otp()
    {
        // Cek apakah user sudah melewati tahap login
        if (!$this->session->get('otp_stage')) {
            return redirect()->to('/auth/login');
        }

        return view('auth/otp');
    }

    /**
     * Proses Verifikasi OTP
     */
    public function verifyOTP()
    {
        $otpCode = $this->request->getPost('otp_code');
        $tempUserId = $this->session->get('temp_user_id');
        $otpAttempts = $this->session->get('otp_attempts') ?? 0;

        // Validasi input
        if (empty($otpCode) || !$tempUserId) {
            return redirect()->back()->with('error', 'Kode OTP harus diisi!');
        }

        // RATE LIMITING OTP: Maksimal 3 kali salah
        if ($otpAttempts >= 3) {
            $this->loginHistoryModel->logActivity($tempUserId, 'Rate Limited');
            $this->resetOTPSession();
            return redirect()->to('/auth/login')->with('error', 'Terlalu banyak percobaan OTP. Silakan login ulang.');
        }

        // Validasi OTP
        if ($this->otpModel->validateOTP($tempUserId, $otpCode)) {
            // OTP benar, login sukses
            $user = $this->userModel->getUserById($tempUserId);
            
            $this->session->set([
                'user_id' => $user['id'],
                'username' => $user['username'],
                'full_name' => $user['full_name'],
                'logged_in' => true
            ]);

            // Hapus session temporary
            $this->resetOTPSession();

            // Log sukses login
            $this->loginHistoryModel->logActivity($user['id'], 'Sukses');

            return redirect()->to('/dashboard')->with('success', 'Login berhasil!');
        } else {
            // OTP salah, increment attempts
            $otpAttempts++;
            $this->session->set('otp_attempts', $otpAttempts);

            // Log gagal OTP
            $this->loginHistoryModel->logActivity($tempUserId, 'Gagal OTP');

            $remainingAttempts = 3 - $otpAttempts;
            return redirect()->back()->with('error', "Kode OTP salah! Sisa percobaan: {$remainingAttempts}");
        }
    }

    /**
     * Kirim ulang OTP
     */
    public function resendOTP()
    {
        $tempUserId = $this->session->get('temp_user_id');
        
        // if (!$tempUserId) {
        //     if ($this->request->isAJAX()) {
        //         return $this->response->setJSON(['success' => false, 'message' => 'Session expired']);
        //     }
        //     return redirect()->to('/auth/login');
        // }

        $user = $this->userModel->getUserById($tempUserId);
        $otpCode = $this->otpModel->generateOTP($user['id']);

        if ($this->sendOTPEmail($user['email'], $user['full_name'], $otpCode['otp_code'])) {
            // Reset attempts saat kirim ulang
            $this->session->set('otp_attempts', 0);
            
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => true, 'message' => 'OTP baru telah dikirim ke email Anda.','expires_at' => $otpCode['expires_at']]);
            }
            return redirect()->back()->with('success', 'OTP baru telah dikirim ke email Anda.');
        } else {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Gagal mengirim OTP. Silakan coba lagi.']);
            }
            return redirect()->back()->with('error', 'Gagal mengirim OTP. Silakan coba lagi.');
        }
    }

    /**
     * Logout
     */
    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/auth/login')->with('success', 'Logout berhasil!');
    }

    /**
     * Kirim OTP via Email menggunakan SMTP Gmail
     */
    private function sendOTPEmail($email, $fullName, $otpCode)
    {
        try {
            $this->email->setFrom(env('email.SMTPUser'), 'Login App UAI');
            $this->email->setTo($email);
            $this->email->setSubject('Kode OTP Login - Simple Note App');
            
            $message = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                <div style='background: #007bff; color: white; padding: 20px; text-align: center;'>
                    <h2>Kode OTP Login</h2>
                </div>
                <div style='padding: 20px; background: #f8f9fa;'>
                    <p>Halo <strong>{$fullName}</strong>,</p>
                    <p>Kode OTP untuk login ke Simple Note App:</p>
                    <div style='background: white; padding: 15px; text-align: center; margin: 20px 0; border: 2px dashed #007bff;'>
                        <h1 style='color: #007bff; margin: 0; font-size: 32px; letter-spacing: 5px;'>{$otpCode}</h1>
                    </div>
                    <p><strong>Kode ini berlaku selama 5 menit.</strong></p>
                    <p>Jika Anda tidak melakukan login, abaikan email ini.</p>
                </div>
                <div style='background: #6c757d; color: white; padding: 10px; text-align: center; font-size: 12px;'>
                    Simple Note App - Universitas Al Azhar Indonesia
                </div>
            </div>";
            
            $this->email->setMessage($message);
            
            return $this->email->send();
        } catch (\Exception $e) {
            log_message('error', 'Email OTP Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Reset session OTP (untuk timeout atau reset)
     */
    private function resetOTPSession()
    {
        $this->session->remove(['temp_user_id', 'otp_attempts', 'otp_stage']);
    }
}