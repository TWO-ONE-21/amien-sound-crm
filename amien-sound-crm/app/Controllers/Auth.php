<?php

namespace App\Controllers;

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
            return redirect()->back()->withInput()->with('gagal', ['Username tidak ditemukan.']);
        }
        if (! password_verify($password, (string) $user['password'])) {
            return redirect()->back()->withInput()->with('gagal', ['Password tidak sesuai.']);
        }
        if (($user['aktif'] ?? 'N') !== 'Y') {
            return redirect()->back()->withInput()->with('gagal', ['Akun Anda sedang nonaktif.']);
        }

        $role = ($user['role'] ?? 'admin') === 'owner' ? 'owner' : 'admin';

        session()->regenerate(true);
        session()->set([
            'id'         => (int) $user['id'],
            'username'   => $user['username'],
            'nama'       => $user['nama'],
            'role'       => $role,
            'aktif'      => $user['aktif'],
            'isLoggedIn' => true,
        ]);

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
        session()->remove(['id', 'username', 'nama', 'role', 'aktif', 'isLoggedIn']);
        session()->regenerate(true);

        return redirect()->to(site_url('login'))->with('pesan', 'Anda berhasil logout.');
    }
}
