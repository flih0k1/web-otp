<?php

namespace App\Controllers;

use App\Models\NoteModel;
use App\Models\LoginHistoryModel;
use CodeIgniter\Controller;

class Dashboard extends Controller
{
    protected $noteModel;
    protected $loginHistoryModel;
    protected $session;

    public function __construct()
    {
        $this->noteModel = new NoteModel();
        $this->loginHistoryModel = new LoginHistoryModel();
        $this->session = \Config\Services::session();
    }

    /**
     * Halaman Dashboard Utama
     */
    public function index()
    {
        $userId = $this->session->get('user_id');
        
        // Get catatan user
        $notes = $this->noteModel->getUserNotes($userId);
        
        $data = [
            'title' => 'Dashboard - Simple Note App',
            'notes' => $notes,
            'user' => [
                'id' => $userId,
                'username' => $this->session->get('username'),
                'full_name' => $this->session->get('full_name')
            ]
        ];

        return view('dashboard/index', $data);
    }

    /**
     * Halaman Tambah Catatan
     */
    public function addNote()
    {
        $data = [
            'title' => 'Tambah Catatan - Simple Note App'
        ];

        return view('dashboard/add_note', $data);
    }

    /**
     * Proses Simpan Catatan Baru
     */
    public function saveNote()
    {
        $title = $this->request->getPost('title');
        $content = $this->request->getPost('content');
        $userId = $this->session->get('user_id');

        // Validasi input
        if (empty($title)) {
            return redirect()->back()->with('error', 'Judul catatan harus diisi!');
        }

        // Simpan catatan
        if ($this->noteModel->addNote($userId, $title, $content)) {
            return redirect()->to('/dashboard')->with('success', 'Catatan berhasil ditambahkan!');
        } else {
            return redirect()->back()->with('error', 'Gagal menyimpan catatan!');
        }
    }

    /**
     * Halaman Edit Catatan
     */
    public function editNote($noteId)
    {
        $userId = $this->session->get('user_id');
        $note = $this->noteModel->getUserNote($noteId, $userId);

        if (!$note) {
            return redirect()->to('/dashboard')->with('error', 'Catatan tidak ditemukan!');
        }

        $data = [
            'title' => 'Edit Catatan - Simple Note App',
            'note' => $note
        ];

        return view('dashboard/edit_note', $data);
    }

    /**
     * Proses Update Catatan
     */
    public function updateNote($noteId)
    {
        $title = $this->request->getPost('title');
        $content = $this->request->getPost('content');
        $userId = $this->session->get('user_id');

        // Validasi input
        if (empty($title)) {
            return redirect()->back()->with('error', 'Judul catatan harus diisi!');
        }

        // Update catatan
        if ($this->noteModel->updateUserNote($noteId, $userId, $title, $content)) {
            return redirect()->to('/dashboard')->with('success', 'Catatan berhasil diperbarui!');
        } else {
            return redirect()->back()->with('error', 'Gagal memperbarui catatan!');
        }
    }

    /**
     * Hapus Catatan
     */
    public function deleteNote($noteId)
    {
        $userId = $this->session->get('user_id');

        if ($this->noteModel->deleteUserNote($noteId, $userId)) {
            return redirect()->to('/dashboard')->with('success', 'Catatan berhasil dihapus!');
        } else {
            return redirect()->to('/dashboard')->with('error', 'Gagal menghapus catatan!');
        }
    }

    /**
     * Halaman Riwayat Login
     */
    public function loginHistory()
    {
        $userId = $this->session->get('user_id');
        $history = $this->loginHistoryModel->getUserHistory($userId, 20);

        $data = [
            'title' => 'Riwayat Login - Simple Note App',
            'history' => $history
        ];

        return view('dashboard/login_history', $data);
    }
}