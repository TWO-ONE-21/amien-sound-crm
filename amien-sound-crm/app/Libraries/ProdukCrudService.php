<?php

namespace App\Libraries;

use App\Models\NotifikasiModel;
use App\Models\ProdukModel;
use CodeIgniter\HTTP\IncomingRequest;

class ProdukCrudService
{
    /**
     * @return array{ok: bool, message: string, id?: int}
     */
    public function simpan(IncomingRequest $request, ?int $id = null): array
    {
        $model   = new ProdukModel();
        $saatIni = $id ? $model->find($id) : null;
        if ($id !== null && ! $saatIni) {
            return ['ok' => false, 'message' => 'Data produk tidak ditemukan.'];
        }

        $kdproduk = strtoupper(trim((string) $request->getPost('kdproduk')));
        if ($kdproduk === '') {
            $nextNum  = (int) $model->countAllResults() + 1;
            $kdproduk = 'TP-' . sprintf('%03d', $nextNum);
            while ($model->where('kdproduk', $kdproduk)->first() !== null) {
                $nextNum++;
                $kdproduk = 'TP-' . sprintf('%03d', $nextNum);
            }
        }

        $nmproduk    = trim((string) $request->getPost('nmproduk'));
        $kategori    = trim((string) $request->getPost('kategori'));
        $spesifikasi = trim((string) $request->getPost('spesifikasi'));
        $rekomendasi = trim((string) $request->getPost('rekomendasi_label'));
        $harga       = (int) $request->getPost('harga');
        $stok        = max(0, (int) $request->getPost('stok'));
        $minStok     = max(1, (int) ($request->getPost('min_stok') ?: 5));
        $deskripsi   = trim((string) $request->getPost('deskripsi'));
        $aktif       = ((string) $request->getPost('aktif') === 'N') ? 'N' : 'Y';

        if ($nmproduk === '' || mb_strlen($nmproduk) < 2) {
            return ['ok' => false, 'message' => 'Nama produk wajib diisi minimal 2 karakter.'];
        }
        if ($harga < 500) {
            return ['ok' => false, 'message' => 'Harga produk minimal Rp 500.'];
        }

        $gambarNama = $saatIni['gambar'] ?? 'noimage.jpg';
        $file       = $request->getFile('gambar');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (! $file->isValid() || $file->hasMoved()) {
                return ['ok' => false, 'message' => 'File gambar produk gagal diunggah.'];
            }
            $ext = strtolower($file->getExtension() ?: $file->getClientExtension());
            if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'svg'], true)) {
                return ['ok' => false, 'message' => 'Format gambar harus JPG, PNG, WEBP, atau SVG.'];
            }
            $dir = FCPATH . 'uploads/produk';
            if (! is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            $namaBaru = $file->getRandomName();
            $file->move($dir, $namaBaru);
            $gambarNama = $namaBaru;
        }

        $payload = [
            'kdproduk'          => mb_substr($kdproduk, 0, 20),
            'nmproduk'          => mb_substr($nmproduk, 0, 100),
            'kategori'          => $kategori !== '' ? $kategori : 'Aksesoris',
            'spesifikasi'       => $spesifikasi !== '' ? mb_substr($spesifikasi, 0, 150) : null,
            'rekomendasi_label' => $rekomendasi !== '' ? $rekomendasi : 'Harian',
            'ukuran'            => $spesifikasi !== '' ? mb_substr($spesifikasi, 0, 40) : '-',
            'warna'             => $rekomendasi !== '' ? mb_substr($rekomendasi, 0, 40) : '-',
            'harga'             => $harga,
            'stok'              => $stok,
            'min_stok'          => $minStok,
            'deskripsi'         => $deskripsi,
            'gambar'            => $gambarNama,
            'aktif'             => $aktif,
        ];

        if ($id === null) {
            $newId = (int) $model->insert($payload, true);
            $saved = $model->find($newId);
            if ($saved && $stok <= $minStok) {
                (new NotifikasiModel())->pushStokMenipis($saved);
            }
            return ['ok' => true, 'message' => 'Produk "' . $nmproduk . '" berhasil ditambahkan.', 'id' => $newId];
        }

        $model->update($id, $payload);
        $saved = $model->find($id);
        if ($saved && $stok <= $minStok) {
            (new NotifikasiModel())->pushStokMenipis($saved);
        }

        return ['ok' => true, 'message' => 'Produk "' . $nmproduk . '" berhasil diperbarui.', 'id' => $id];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function hapus(int $id): array
    {
        $model = new ProdukModel();
        $row   = $model->find($id);
        if (! $row) {
            return ['ok' => false, 'message' => 'Produk tidak ditemukan.'];
        }

        $dipakai = db_connect()->table('pesanan_item')->where('produk_id', $id)->countAllResults();
        if ($dipakai > 0) {
            $model->update($id, ['aktif' => 'N']);
            return ['ok' => true, 'message' => 'Produk "' . $row['nmproduk'] . '" dinonaktifkan karena sudah memiliki riwayat transaksi.'];
        }

        $model->delete($id);
        return ['ok' => true, 'message' => 'Produk "' . $row['nmproduk'] . '" berhasil dihapus.'];
    }
}
