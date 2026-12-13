<?php

namespace App\Controllers;

use App\Libraries\AkunService;
use App\Models\KuponModel;
use App\Models\MemberModel;
use App\Models\PesananModel;
use App\Models\ProdukModel;
use App\Models\RfmAnalyticsModel;
use App\Models\UlasanPesananModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Beranda extends BaseController
{
    public function index(): string
    {
        $kategori    = (string) ($this->request->getGet('kategori') ?? 'all');
        $rekomendasi = (string) ($this->request->getGet('rekomendasi') ?? 'all');
        $keyword     = trim((string) ($this->request->getGet('q') ?? ''));

        $profil      = toko_profil();
        $produkModel = new ProdukModel();
        $ulasanModel = new UlasanPesananModel();

        $memberId = session('member_id') ? (int) session('member_id') : null;
        $rfm      = $memberId ? (new RfmAnalyticsModel())->getRfmUntukMember($memberId) : null;
        $segKey   = $rfm['segment_key'] ?? 'all';
        $isBaru   = ! $memberId || ((int) ($rfm['frequency'] ?? 0) === 0);

        return view('publik/home', [
            'title'          => 'Beranda',
            'namaToko'       => $profil['nama_toko'],
            'profil'         => $profil,
            'produk'         => $produkModel->getKatalog($kategori, $rekomendasi, $keyword, true),
            'kategoriList'   => kategori_pancing_list(),
            'rekomendasiList'=> label_rekomendasi_list(),
            'kategoriAktif'  => $kategori,
            'rekomAktif'     => $rekomendasi,
            'keyword'        => $keyword,
            'ratingToko'     => $ulasanModel->getRingkasanToko(),
            'ratingProduk'   => $ulasanModel->getRatingPerProduk(),
            'promoHighlight' => array_slice((new KuponModel())->getEligibleUntukSegmen($segKey, $isBaru), 0, 3),
            'rfm'            => $rfm,
        ]);
    }

    public function detail(int $id): string
    {
        $produkModel = new ProdukModel();
        $produk      = $produkModel->find($id);
        if (! $produk || ($produk['aktif'] ?? 'Y') !== 'Y') {
            throw PageNotFoundException::forPageNotFound();
        }

        $profil      = toko_profil();
        $ulasanModel = new UlasanPesananModel();
        $ratingMap   = $ulasanModel->getRatingPerProduk();
        $terkait     = $produkModel->where('aktif', 'Y')
            ->where('kategori', $produk['kategori'])
            ->where('id !=', $id)
            ->orderBy('id', 'DESC')
            ->findAll(4);

        return view('publik/detail', [
            'title'        => $produk['nmproduk'],
            'namaToko'     => $profil['nama_toko'],
            'profil'       => $profil,
            'produk'       => $produk,
            'ratingStat'   => $ratingMap[$id] ?? null,
            'ulasanList'   => $ulasanModel->getUlasanUntukProduk($id, 10),
            'terkait'      => $terkait,
            'ratingProduk' => $ratingMap,
        ]);
    }

    public function dokumentasi(): string
    {
        $profil = toko_profil();
        return view('publik/dokumentasi', [
            'title'    => 'Dokumentasi UMKM',
            'namaToko' => $profil['nama_toko'],
            'profil'   => $profil,
            'produk'   => (new ProdukModel())->where('aktif', 'Y')->orderBy('id', 'DESC')->findAll(8),
        ]);
    }

    public function promo(): string
    {
        $profil     = toko_profil();
        $kuponModel = new KuponModel();
        $memberId   = session('member_id') ? (int) session('member_id') : null;
        $rfm        = $memberId ? (new RfmAnalyticsModel())->getRfmUntukMember($memberId) : null;
        $segKey     = $rfm['segment_key'] ?? 'non_member';
        $isBaru     = ! $memberId || ((int) ($rfm['frequency'] ?? 0) === 0);

        return view('publik/promo', [
            'title'         => 'Voucher & Promo',
            'namaToko'      => $profil['nama_toko'],
            'profil'        => $profil,
            'rfm'           => $rfm,
            'eligiblePromo' => $kuponModel->getEligibleUntukSegmen($segKey, $isBaru, null, $memberId),
            'semuaPromo'    => $kuponModel->getAktif(),
            'segmentLabels' => KuponModel::SEGMENT_LABELS,
        ]);
    }

    public function ulasan(): string
    {
        $profil      = toko_profil();
        $bintangRaw  = $this->request->getGet('bintang');
        $bintang     = ($bintangRaw !== null && $bintangRaw !== '') ? (int) $bintangRaw : null;
        $ulasanModel = new UlasanPesananModel();

        return view('publik/ulasan', [
            'title'       => 'Ulasan Pelanggan',
            'namaToko'    => $profil['nama_toko'],
            'profil'      => $profil,
            'bintang'     => $bintang,
            'ratingToko'  => $ulasanModel->getRingkasanToko(),
            'ulasanList'  => $ulasanModel->getDaftarUlasan($bintang, false, 60),
        ]);
    }

    public function profil(): string
    {
        $memberId = (int) session('member_id');
        $profil   = toko_profil();
        $member   = (new MemberModel())->find($memberId);
        $rfm      = (new RfmAnalyticsModel())->getRfmUntukMember($memberId);

        $pesananModel = new PesananModel();
        $riwayat      = $pesananModel->where('member_id', $memberId)
            ->orderBy('id', 'DESC')
            ->findAll(10);

        return view('publik/profil', [
            'title'    => 'Profil & Loyalitas Member',
            'namaToko' => $profil['nama_toko'],
            'profil'   => $profil,
            'member'   => $member,
            'rfm'      => $rfm,
            'riwayat'  => $riwayat,
        ]);
    }

    public function simpanProfil()
    {
        $memberId = (int) session('member_id');
        $res      = (new AkunService())->simpanMember($this->request, $memberId, false, false);
        if (! $res['ok']) {
            return redirect()->to(site_url('member/profil'))
                ->withInput()
                ->with('error', implode(' ', $res['errors']));
        }

        return redirect()->to(site_url('member/profil'))
            ->with('success', 'Profil dan data login member berhasil diperbarui.');
    }

    public function qrisSvg()
    {
        $profil  = toko_profil();
        $xmlEsc  = static fn (string $v): string => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $toko    = $xmlEsc((string) ($profil['nama_toko'] ?? 'Toko Pancing Amien Sound'));
        $pemilik = trim((string) ($profil['nama_pemilik'] ?? 'xyz')) ?: 'xyz';
        $nmid    = trim((string) ($profil['nmid'] ?? 'xyz')) ?: 'xyz';
        $subLine = $xmlEsc('NMID: ' . $nmid . ' · Pemilik: ' . $pemilik);

        $svgPath = FCPATH . 'uploads/toko/qris.svg';
        $svg     = is_file($svgPath) ? (string) file_get_contents($svgPath) : '';
        if ($svg === '') {
            return $this->response->setStatusCode(404);
        }

        $svg = preg_replace_callback(
            '/<text x="181" y="106"[^>]*>.*?<\/text>/s',
            static fn (): string => '<text x="181" y="103" text-anchor="middle" font-family="sans-serif" font-size="15" font-weight="700" fill="#2a1f2d">' . $toko . '</text>',
            $svg
        );
        $svg = preg_replace_callback(
            '/<text x="181" y="124"[^>]*>.*?<\/text>/s',
            static fn (): string => '<text x="181" y="120" text-anchor="middle" font-family="sans-serif" font-size="10.5" fill="#6a5170">' . $subLine . '</text>',
            $svg
        );

        return $this->response
            ->setHeader('Content-Type', 'image/svg+xml; charset=utf-8')
            ->setHeader('Cache-Control', 'public, max-age=300')
            ->setBody((string) $svg);
    }
}
