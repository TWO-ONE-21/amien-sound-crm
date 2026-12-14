<?php

namespace App\Controllers;

use App\Libraries\ActivityLogger;
use App\Libraries\AkunService;
use App\Models\UserModel;

class Auth extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(staff_home_url((string) session()->get('role')));
        }

        return view('auth/login', [
            'title' => 'Login Staff - ' . (toko_profil()['nama_toko'] ?? 'Toko Pancing Amien Sound'),
        ]);
    }

    public function prosesLogin()
    {
        if (! $this->validate([
            'username' => [
                'rules'  => 'required',
                'errors' => ['required' => 'Username atau email wajib diisi.'],
            ],
            'password' => [
                'rules'  => 'required',
                'errors' => ['required' => 'Password wajib diisi.'],
            ],
        ])) {
            return redirect()->back()->withInput()->with('gagal', $this->validator->getErrors());
        }

        $identity = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        $user     = $this->userModel->findByLogin($identity);

        if (! $user) {
            ActivityLogger::record('login_failed', 'auth', 'Percobaan login staff gagal untuk: ' . $identity, ['actor_type' => 'guest', 'actor_name' => $identity, 'actor_role' => 'guest']);
            return redirect()->back()->withInput()->with('gagal', ['Username tidak ditemukan.']);
        }
        if (! password_verify($password, (string) $user['password'])) {
            ActivityLogger::record('login_failed', 'auth', 'Password salah saat login staff @' . $user['username'], ['actor_type' => 'staff', 'actor_id' => (int) $user['id'], 'actor_name' => (string) $user['nama'], 'actor_role' => (string) $user['role']]);
            return redirect()->back()->withInput()->with('gagal', ['Password tidak sesuai.']);
        }
        if (($user['aktif'] ?? 'N') !== 'Y') {
            ActivityLogger::record('login_blocked', 'auth', 'Login ditolak karena akun staff nonaktif: @' . $user['username'], ['actor_type' => 'staff', 'actor_id' => (int) $user['id'], 'actor_name' => (string) $user['nama'], 'actor_role' => (string) $user['role']]);
            return redirect()->back()->withInput()->with('gagal', ['Akun Anda sedang nonaktif.']);
        }

        $role = strtolower((string) ($user['role'] ?? 'admin'));
        if (! in_array($role, ['owner', 'admin', 'cs'], true)) {
            $role = 'admin';
        }
        $this->userModel->update((int) $user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        session()->regenerate(true);
        session()->set([
            'id'         => (int) $user['id'],
            'username'   => $user['username'],
            'nama'       => $user['nama'],
            'role'       => $role,
            'aktif'      => $user['aktif'],
            'isLoggedIn' => true,
        ]);

        ActivityLogger::record(
            'login',
            'auth',
            'Login staff berhasil sebagai ' . role_label($role) . ' (@' . $user['username'] . ')',
            ['actor_type' => 'staff', 'actor_id' => (int) $user['id'], 'actor_name' => (string) $user['nama'], 'actor_role' => $role],
            ['subject_type' => 'user', 'subject_id' => (int) $user['id']]
        );

        return redirect()->to(staff_home_url($role))
            ->with('pesan', 'Login berhasil, selamat datang ' . $user['nama'] . '!');
    }

    public function akun()
    {
        $user = $this->userModel->find((int) session('id'));
        if (! $user) {
            return redirect()->to(site_url('logout'));
        }

        return view('auth/account', [
            'title'     => 'Pengaturan Akun Login',
            'pageTitle' => 'Pengaturan Akun Login',
            'user'      => $user,
        ]);
    }

    public function simpanAkun()
    {
        $res = (new AkunService())->simpanStaff($this->request, (int) session('id'));
        if (! $res['ok']) {
            return redirect()->to(site_url('akun'))->withInput()->with('error', implode(' ', $res['errors']));
        }

        return redirect()->to(site_url('akun'))->with('pesan', 'Pengaturan akun login berhasil diperbarui.');
    }

    public function logout()
    {
        if (session()->get('isLoggedIn')) {
            ActivityLogger::record('logout', 'auth', 'Logout staff @' . (string) session('username'));
        }
        session()->remove(['id', 'username', 'nama', 'role', 'aktif', 'isLoggedIn']);
        session()->regenerate(true);

        return redirect()->to(site_url('login'))->with('pesan', 'Anda berhasil logout.');
    }
}
