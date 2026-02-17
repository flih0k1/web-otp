<?php

namespace App\Models;

use CodeIgniter\Model;

class NoteModel extends Model
{
    protected $table = 'notes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'title', 'content'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Get semua catatan milik user tertentu
     */
    public function getUserNotes($userId)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('updated_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get catatan berdasarkan ID dan user_id (untuk keamanan)
     */
    public function getUserNote($noteId, $userId)
    {
        return $this->where('id', $noteId)
                    ->where('user_id', $userId)
                    ->first();
    }

    /**
     * Tambah catatan baru
     */
    public function addNote($userId, $title, $content)
    {
        $data = [
            'user_id' => $userId,
            'title' => $title,
            'content' => $content
        ];

        return $this->insert($data);
    }

    /**
     * Update catatan (hanya milik user yang login)
     */
    public function updateUserNote($noteId, $userId, $title, $content)
    {
        return $this->where('id', $noteId)
                    ->where('user_id', $userId)
                    ->set([
                        'title' => $title,
                        'content' => $content
                    ])
                    ->update();
    }

    /**
     * Hapus catatan (hanya milik user yang login)
     */
    public function deleteUserNote($noteId, $userId)
    {
        return $this->where('id', $noteId)
                    ->where('user_id', $userId)
                    ->delete();
    }
}