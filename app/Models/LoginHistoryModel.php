<?php

namespace App\Models;

use CodeIgniter\Model;

class LoginHistoryModel extends Model
{
    protected $table = 'login_history';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'waktu_login', 'ip_address', 'status_login', 'user_agent'];
    protected $useTimestamps = false;

    /**
     * Catat aktivitas login ke database
     * Status: Sukses, Gagal Password, Gagal OTP, Timeout, Rate Limited
     */
    public function logActivity($userId, $status, $ipAddress = null, $userAgent = null)
    {
        $data = [
            'user_id' => $userId,
            'waktu_login' => date('Y-m-d H:i:s'),
            'ip_address' => $ipAddress ?: $this->getClientIP(),
            'status_login' => $status,
            'user_agent' => $userAgent ?: $this->getUserAgent()
        ];

        return $this->insert($data);
    }

    /**
     * Get client IP address
     */
    private function getClientIP()
    {
        $request = \Config\Services::request();
        return $request->getIPAddress();
    }

    /**
     * Get user agent
     */
    private function getUserAgent()
    {
        $request = \Config\Services::request();
        return $request->getUserAgent()->getAgentString();
    }

    /**
     * Hitung jumlah percobaan login gagal dalam periode tertentu
     * Untuk implementasi rate limiting
     */
    public function getFailedAttempts($userId, $minutes = 15)
    {
        $timeLimit = date('Y-m-d H:i:s', strtotime("-{$minutes} minutes"));
        
        return $this->where('user_id', $userId)
                    ->where('waktu_login >=', $timeLimit)
                    ->whereIn('status_login', ['Gagal Password', 'Gagal OTP'])
                    ->countAllResults();
    }

    /**
     * Get login history untuk user tertentu
     */
    public function getUserHistory($userId, $limit = 10)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('waktu_login', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}