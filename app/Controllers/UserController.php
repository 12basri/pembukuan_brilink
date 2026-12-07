<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        // Sembunyikan kolom password saat menampilkan daftar user
        $users = $this->userModel->select('id_user, nama_lengkap, username, role, status_aktif, created_at')->findAll();
        return $this->response->setJSON($users);
    }

    public function store()
    {
        $passwordPlain = $this->request->getPost('password');

        $this->userModel->insert([
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'password'     => password_hash($passwordPlain, PASSWORD_BCRYPT),
            'role'         => $this->request->getPost('role') ?? 'kasir',
            'status_aktif' => 1
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'User berhasil dibuat']);
    }

    public function toggleStatus($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'User tidak ditemukan']);
        }

        $statusBaru = $user['status_aktif'] ? 0 : 1;
        $this->userModel->update($id, ['status_aktif' => $statusBaru]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Status user diperbarui']);
    }
}
