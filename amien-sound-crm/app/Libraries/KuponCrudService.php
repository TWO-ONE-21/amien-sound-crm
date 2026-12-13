<?php

namespace App\Libraries;

use App\Models\KuponModel;
use CodeIgniter\HTTP\IncomingRequest;

class KuponCrudService
{
    /**
     * @return array{ok: bool, message: string}
     */
    public function simpan(IncomingRequest $request, ?int $id = null): array
    {
        $model = new KuponModel();
        if ($id !== null && ! $model->find($id)) {
            return ['ok' => false, 'message' => 'Voucher tidak ditemukan.'];
        }

        $kode       = strtoupper(preg_replace('/\s+/', '', (string) $request->getPost('kode')));
        $judul      = trim((string) $request->getPost('judul'));
        $deskripsi  = trim((string) $request->getPost('deskripsi'));
        $jenis      = ((string) $request->getPost('jenis') === 'persen') ? 'persen' : 'nominal';
        $nilai      = max(1, (int) $request->getPost('nilai'));
        $maksDiskon = max(0, (int) $request->getPost('maks_diskon'));
        $minBelanja = max(0, (int) $request->getPost('min_belanja'));
        $kuota      = max(0, (int) $request->getPost('kuota'));
        $segmen     = (string) ($request->getPost('target_segment') ?: 'all');
        $mulai      = trim((string) $request->getPost('mulai_tanggal'));
        $sampai     = trim((string) $request->getPost('sampai_tanggal'));
        $aktif      = ((string) $request->getPost('aktif') === 'N') ? 'N' : 'Y';

        if ($kode === '' || mb_strlen($kode) < 3) {
            return ['ok' => false, 'message' => 'Kode voucher minimal 3 karakter tanpa spasi.'];
        }
        if ($jenis === 'persen' && $nilai > 90) {
            return ['ok' => false, 'message' => 'Diskon persentase maksimal 90%.'];
        }
        if (! array_key_exists($segmen, KuponModel::SEGMENT_LABELS)) {
            $segmen = 'all';
        }

        $dup = $model->where('kode', $kode);
        if ($id !== null) {
            $dup->where('id !=', $id);
        }
        if ($dup->first() !== null) {
            return ['ok' => false, 'message' => 'Kode voucher ' . $kode . ' sudah digunakan.'];
        }

        $payload = [
            'kode'           => mb_substr($kode, 0, 30),
            'judul'          => $judul !== '' ? mb_substr($judul, 0, 120) : 'Promo ' . $kode,
            'deskripsi'      => $deskripsi !== '' ? mb_substr($deskripsi, 0, 255) : null,
            'jenis'          => $jenis,
            'nilai'          => $nilai,
            'maks_diskon'    => $jenis === 'persen' ? $maksDiskon : $nilai,
            'min_belanja'    => $minBelanja,
            'kuota'          => $kuota,
            'target_segment' => $segmen,
            'mulai_tanggal'  => $mulai !== '' ? $mulai : null,
            'sampai_tanggal' => $sampai !== '' ? $sampai : null,
            'aktif'          => $aktif,
        ];

        if ($id === null) {
            $model->insert($payload);
            return ['ok' => true, 'message' => 'Voucher ' . $kode . ' berhasil ditambahkan.'];
        }

        $model->update($id, $payload);
        return ['ok' => true, 'message' => 'Voucher ' . $kode . ' berhasil diperbarui.'];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function toggle(int $id): array
    {
        $model = new KuponModel();
        $row   = $model->find($id);
        if (! $row) {
            return ['ok' => false, 'message' => 'Voucher tidak ditemukan.'];
        }
        $next = ($row['aktif'] === 'Y') ? 'N' : 'Y';
        $model->update($id, ['aktif' => $next]);

        return ['ok' => true, 'message' => 'Voucher ' . $row['kode'] . ' sekarang ' . ($next === 'Y' ? 'Aktif' : 'Nonaktif') . '.'];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function hapus(int $id): array
    {
        $model = new KuponModel();
        $row   = $model->find($id);
        if (! $row) {
            return ['ok' => false, 'message' => 'Voucher tidak ditemukan.'];
        }
        $model->delete($id);
        return ['ok' => true, 'message' => 'Voucher ' . $row['kode'] . ' berhasil dihapus.'];
    }
}
