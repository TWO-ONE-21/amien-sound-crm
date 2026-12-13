<?php

namespace App\Controllers;

use App\Models\NotifikasiModel;

class NotifikasiController extends BaseController
{
    /**
     * Tentukan penerima aktif berdasarkan parameter scope ('staff' / 'member')
     * agar sesi Admin/Owner dan Member tidak bertabrakan bila dibuka di browser yang sama.
     *
     * @return array{role: ?string, id: ?int}
     */
    private function resolveTarget(): array
    {
        $scope = strtolower(trim((string) ($this->request->getGet('scope') ?? $this->request->getPost('scope') ?? '')));

        if ($scope === 'member') {
            if (session('member_id')) {
                return ['role' => 'member', 'id' => (int) session('member_id')];
            }
            return ['role' => null, 'id' => null];
        }

        if ($scope === 'staff') {
            if (session('isLoggedIn')) {
                return ['role' => (string) session('role'), 'id' => (int) session('id')];
            }
            return ['role' => null, 'id' => null];
        }

        if (session('isLoggedIn')) {
            return ['role' => (string) session('role'), 'id' => (int) session('id')];
        }
        if (session('member_id')) {
            return ['role' => 'member', 'id' => (int) session('member_id')];
        }

        return ['role' => null, 'id' => null];
    }

    public function poll()
    {
        $target = $this->resolveTarget();
        if (! $target['role']) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false, 'message' => 'Belum login.']);
        }

        $model = new NotifikasiModel();
        $rows  = $model->getUntukPenerima($target['role'], $target['id'], 15);
        foreach ($rows as &$r) {
            $r['id']       = (int) $r['id'];
            $r['is_read']  = (int) $r['is_read'];
            $r['full_url'] = ($r['link_url'] ?? '') !== '' ? site_url($r['link_url']) : '';
            $r['waktu']    = ! empty($r['created_at']) ? indo_date($r['created_at'], true) : '';
        }
        unset($r);

        return $this->response->setJSON([
            'ok'           => true,
            'role'         => $target['role'],
            'unread_count' => $model->countBelumDibaca($target['role'], $target['id']),
            'items'        => $rows,
            'csrf_hash'    => csrf_hash(),
        ]);
    }

    public function baca(int $id)
    {
        $target = $this->resolveTarget();
        if (! $target['role']) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false]);
        }

        $model = new NotifikasiModel();
        $model->tandaiDibaca($id, $target['role'], $target['id']);

        return $this->response->setJSON([
            'ok'           => true,
            'unread_count' => $model->countBelumDibaca($target['role'], $target['id']),
            'csrf_hash'    => csrf_hash(),
        ]);
    }

    public function bacaSemua()
    {
        $target = $this->resolveTarget();
        if (! $target['role']) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false]);
        }

        (new NotifikasiModel())->tandaiSemuaDibaca($target['role'], $target['id']);

        return $this->response->setJSON([
            'ok'           => true,
            'unread_count' => 0,
            'csrf_hash'    => csrf_hash(),
        ]);
    }
}
