<?php

namespace App\Models;

use CodeIgniter\Model;

class OtpModel extends Model
{
    protected $table = 'otp_logs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'otp_code', 'expires_at', 'is_used'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';

    /**
     * Generate dan simpan OTP baru untuk user
     * OTP berlaku selama 5 menit
     */
    public function generateOTP($userId)
    {
        // Hapus OTP lama yang belum digunakan
        $this->where('user_id', $userId)
             ->where('is_used', 0)
             ->delete();

        // Generate OTP 6 digit
        $otpCode = sprintf('%06d', mt_rand(100000, 999999));
        
        // Set expired time (5 menit dari sekarang)
        $expiresAt = date('Y-m-d H:i:s', strtotime('+5 minutes'));

        $data = [
            'user_id' => $userId,
            'otp_code' => $otpCode,
            'expires_at' => $expiresAt,
            'is_used' => 0
        ];

        $this->insert($data);

        return $data;
    }

    /**
     * Validasi OTP yang diinput user
     * Return: true jika valid, false jika tidak valid/expired
     */
    public function validateOTP($userId, $otpCode)
    {
        $otp = $this->where('user_id', $userId)
                    ->where('otp_code', $otpCode)
                    ->where('is_used', 0)
                    ->where('expires_at >', date('Y-m-d H:i:s'))
                    ->first();

        if ($otp) {
            // Mark OTP sebagai sudah digunakan
            $this->update($otp['id'], ['is_used' => 1]);
            return true;
        }

        return false;
    }

    /**
     * Cek apakah masih ada OTP aktif untuk user
     */
    public function hasActiveOTP($userId)
    {
        $otp = $this->where('user_id', $userId)
                    ->where('is_used', 0)
                    ->where('expires_at >', date('Y-m-d H:i:s'))
                    ->first();

        return $otp ? true : false;
    }

    /**
     * Hapus semua OTP aktif user (untuk reset session)
     */
    public function clearUserOTP($userId)
    {
        return $this->where('user_id', $userId)
                    ->where('is_used', 0)
                    ->delete();
    }
    public function getActiveOTP($userId)
    {
        $otp = $this->where('user_id', $userId)
                    ->where('is_used', 0)
                    ->where('expires_at >', date('Y-m-d H:i:s'))
                    ->first();

        return $otp;
    }

    
}