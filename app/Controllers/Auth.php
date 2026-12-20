<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function login()
    {
        $rules = [
            'username' => ['label' => 'Username', 'rules' => 'required'],
            'password' => ['label' => 'Kata sandi', 'rules' => 'required'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Username dan kata sandi wajib diisi.');
        }

        $user = (new UserModel())->where('username', $this->request->getPost('username'))->first();
        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau kata sandi salah.');
        }

        session()->regenerate();
        session()->set([
            'isLoggedIn' => true,
            'id_user'    => $user['id_user'],
            'nama'       => $user['nama'],
            'username'   => $user['username'],
            'role'       => $user['role'] ?? 'admin',
        ]);

        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda berhasil logout.');
    }
}
