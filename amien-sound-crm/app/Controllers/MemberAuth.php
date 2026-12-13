<?php

namespace App\Controllers;

use App\Libraries\AkunService;
use App\Libraries\Keranjang;
use App\Models\KeranjangAktifModel;
use App\Models\MemberModel;

class MemberAuth extends BaseController
{
    protected $helpers = ['form'];

    public function login()
    {
        if (session('member_id')) {
            return redirect()->to(site_url('/'));
        }

        return view('publik/login', [
            'title'    => 'Login Member',
            'namaToko' => toko_profil()['nama_toko'] ?? 'Toko Pancing Amien Sound',
        ]);
    }

    public function prosesLogin()
    {
        if (! service('throttler')->check('login_member_' . md5($this->request->getIPAddress()), 10, MINUTE)) {
            return redirect()->back()->withInput()->with('error', 'Terlalu banyak percobaan login. Coba lagi sebentar.');
        }

        $identity = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        if ($identity === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Email/username dan password wajib diisi.');
        }

        $member = (new MemberModel())->findByLogin($identity);
        if (! $member || ! password_verify($password, (string) $member['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email/username atau password salah.');
        }

        $sessCart = session('keranjang') ?? [];
        $tujuan   = session('tujuan') ?? '/';
        session()->remove('tujuan');

        session()->regenerate(true);
        session()->set([
            'member_id'       => (int) $member['id'],
            'member_nama'     => $member['nama'],
            'member_username' => $member['username'] ?? '',
            'member_email'    => $member['email'],
        ]);

        // Sinkronisasi atau pemulihan keranjang persisten lintas login
        $cartModel = new KeranjangAktifModel();
        if (! empty($sessCart)) {
            session()->set('keranjang', $sessCart);
            $cartModel->sinkronMember((int) $member['id'], (new Keranjang())->items());
        } else {
            $restored = $cartModel->ambilSessionMap((int) $member['id']);
            if (! empty($restored)) {
                session()->set('keranjang', $restored);
            }
        }

        return redirect()->to(site_url(ltrim((string) $tujuan, '/')))
            ->with('success', 'Selamat datang kembali, ' . $member['nama'] . '!');
    }

    public function daftar()
    {
        if (session('member_id')) {
            return redirect()->to(site_url('/'));
        }

        return view('publik/daftar', [
            'title'    => 'Daftar Member',
            'namaToko' => toko_profil()['nama_toko'] ?? 'Toko Pancing Amien Sound',
        ]);
    }

    public function prosesDaftar()
    {
        $res = (new AkunService())->simpanMember($this->request, null, true, true);
        if (! $res['ok']) {
            return redirect()->back()->withInput()->with('errors', $res['errors']);
        }

        return redirect()->to(site_url('member/login'))
            ->with('success', 'Pendaftaran member berhasil! Silakan login untuk mulai berbelanja.');
    }

    public function logout()
    {
        session()->remove(['member_id', 'member_nama', 'member_username', 'member_email', 'keranjang', 'kupon', 'tujuan']);
        session()->regenerate(true);

        return redirect()->to(site_url('/'))->with('success', 'Anda telah keluar dari akun member.');
    }
}
