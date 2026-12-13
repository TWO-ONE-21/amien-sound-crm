<?php

namespace App\Controllers;

use App\Libraries\Keranjang as Cart;
use App\Models\KuponModel;
use App\Models\MemberModel;
use App\Models\ProdukModel;
use App\Models\RfmAnalyticsModel;

class Keranjang extends BaseController
{
    protected $helpers = ['form'];

    public function checkout(): string
    {
        $cart     = new Cart();
        $items    = $cart->items();
        $subtotal = Cart::subtotal($items);
        $memberId = session('member_id') ? (int) session('member_id') : null;
        $profil   = toko_profil();

        [$diskon, $errorKupon, $kuponAktif] = $cart->cekKupon(session('kupon'), $subtotal, $memberId);

        $rfm       = $memberId ? (new RfmAnalyticsModel())->getRfmUntukMember($memberId) : null;
        $segKey    = $rfm['segment_key'] ?? 'non_member';
        $isBaru    = ! $memberId || ((int) ($rfm['frequency'] ?? 0) === 0);
        $eligible  = (new KuponModel())->getEligibleUntukSegmen($segKey, $isBaru, null, $memberId);

        return view('publik/checkout', [
            'title'         => 'Keranjang & Checkout',
            'namaToko'      => $profil['nama_toko'],
            'profil'        => $profil,
            'items'         => $items,
            'subtotal'      => $subtotal,
            'diskon'        => $diskon,
            'kuponAktif'    => $kuponAktif,
            'errorKupon'    => $errorKupon,
            'eligiblePromo' => $eligible,
            'member'        => $memberId ? (new MemberModel())->find($memberId) : null,
            'rfm'           => $rfm,
            'bankOptions'   => bank_toko_list(),
            'kurirOptions'  => kurir_lokal_list(),
        ]);
    }

    public function tambah(int $id)
    {
        $produk = (new ProdukModel())->find($id);
        if (! $produk || ($produk['aktif'] ?? 'Y') !== 'Y' || (int) $produk['stok'] < 1) {
            return $this->respondMutasi(false, 'Produk tidak tersedia atau stok habis.', 404);
        }

        $cart    = new Cart();
        $qty     = max(1, (int) ($this->request->getPost('qty') ?? 1));
        $baruQty = $cart->qty($id) + $qty;
        if ($baruQty > (int) $produk['stok']) {
            return $this->respondMutasi(false, 'Stok ' . $produk['nmproduk'] . ' tersisa ' . (int) $produk['stok'] . ' pcs.', 422);
        }

        $cart->atur($id, $baruQty);

        return $this->respondMutasi(true, $produk['nmproduk'] . ' ditambahkan ke keranjang.', 200, 'checkout');
    }

    public function ubah(int $id)
    {
        $produk = (new ProdukModel())->find($id);
        $cart   = new Cart();
        $qty    = (int) $this->request->getPost('qty');

        if ($qty <= 0) {
            $cart->atur($id, 0);
            return $this->respondMutasi(true, 'Produk dihapus dari keranjang.', 200, 'checkout');
        }

        if (! $produk || $qty > (int) $produk['stok']) {
            return $this->respondMutasi(false, 'Jumlah melebihi stok tersedia (' . (int) ($produk['stok'] ?? 0) . ').', 422, 'checkout');
        }

        $cart->atur($id, $qty);
        return $this->respondMutasi(true, 'Jumlah keranjang diperbarui.', 200, 'checkout');
    }

    public function hapus(int $id)
    {
        (new Cart())->atur($id, 0);
        return $this->respondMutasi(true, 'Produk dihapus dari keranjang.', 200, 'checkout');
    }

    public function kosongkan()
    {
        (new Cart())->kosongkan();
        return $this->respondMutasi(true, 'Keranjang berhasil dikosongkan.', 200, '/');
    }

    public function kupon()
    {
        $kode     = strtoupper(trim((string) ($this->request->getPost('kupon') ?? $this->request->getPost('promo_code'))));
        $cart     = new Cart();
        $subtotal = Cart::subtotal($cart->items());
        $memberId = session('member_id') ? (int) session('member_id') : null;

        if ($kode === '') {
            session()->remove('kupon');
            if ($this->wantsJson()) {
                return $this->response->setJSON(['valid' => false, 'diskon' => 0, 'kode' => '', 'message' => 'Voucher dilepas.', 'csrf_hash' => csrf_hash()]);
            }
            return redirect()->to(site_url('checkout'))->with('success', 'Voucher dilepas.');
        }

        [$diskon, $error, $kupon] = $cart->cekKupon($kode, $subtotal, $memberId);
        if ($error !== null) {
            session()->remove('kupon');
            if ($this->wantsJson()) {
                return $this->response->setJSON(['valid' => false, 'diskon' => 0, 'kode' => '', 'message' => $error, 'csrf_hash' => csrf_hash()]);
            }
            return redirect()->to(site_url('checkout'))->with('error', $error);
        }

        session()->set('kupon', $kupon['kode']);
        $msg = 'Voucher ' . $kupon['kode'] . ' berhasil diterapkan (hemat ' . rupiah($diskon) . ').';
        if ($this->wantsJson()) {
            return $this->response->setJSON([
                'valid'     => true,
                'diskon'    => $diskon,
                'kode'      => $kupon['kode'],
                'judul'     => $kupon['judul'] ?: $kupon['kode'],
                'message'   => $msg,
                'csrf_hash' => csrf_hash(),
            ]);
        }

        return redirect()->to(site_url('checkout'))->with('success', $msg);
    }

    private function wantsJson(): bool
    {
        return $this->request->isAJAX()
            || str_contains((string) $this->request->getHeaderLine('Accept'), 'application/json');
    }

    private function respondMutasi(bool $ok, string $message, int $status = 200, string $redirectPath = 'checkout')
    {
        if ($this->wantsJson()) {
            $ringkas = (new Cart())->ringkasan();
            return $this->response->setStatusCode($status)->setJSON([
                'ok'        => $ok,
                'message'   => $message,
                'count'     => $ringkas['count'],
                'subtotal'  => $ringkas['subtotal'],
                'items'     => array_map(static fn ($i) => [
                    'id'       => (int) $i['id'],
                    'nmproduk' => $i['nmproduk'],
                    'qty'      => (int) $i['qty'],
                    'harga'    => (int) $i['harga'],
                    'jumlah'   => (int) $i['jumlah'],
                ], $ringkas['items']),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        return redirect()->to(site_url($redirectPath))->with($ok ? 'success' : 'error', $message);
    }
}
