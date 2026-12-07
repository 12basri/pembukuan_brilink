<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        $session  = session();
        $model    = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $model->where('username', $username)->where('status_aktif', 1)->first();

        if ($user && password_verify($password, $user['password'])) {
            $session->set([
                'id_user'      => $user['id_user'],
                'nama_lengkap' => $user['nama_lengkap'],
                'role'         => $user['role'],
                'logged_in'    => true
            ]);
            return $this->response->setJSON(['status' => 'success', 'message' => 'Login berhasil']);
        }

        return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Username atau password salah']);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
