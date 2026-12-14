<?php

namespace App\Libraries;

use App\Models\MemberModel;
use App\Models\NotifikasiModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\IncomingRequest;

class AkunService
{
    /**
     * Simpan atau perbarui akun Member (untuk daftar mandiri, edit profil member, dan admin kelola member).
     *
     * @return array{ok: bool, errors: array<string, string>|list<string>, member?: array<string, mixed>}
     */
    public function simpanMember(
        IncomingRequest $request,
        ?int $memberId = null,
        bool $wajibPasswordBaru = false,
        bool $kirimNotifDaftar = false,
        string $passwordDefault = 'member123'
    ): array {
        $nama     = trim((string) $request->getPost('nama'));
        $username = trim((string) $request->getPost('username'));
        $email    = trim((string) $request->getPost('email'));
        $noHp     = trim((string) $request->getPost('no_hp'));
        $alamat   = trim((string) $request->getPost('alamat'));
        $tglLahir = trim((string) $request->getPost('tanggal_lahir'));
        $password = (string) $request->getPost('password');

        if ($username === '' && $email !== '') {
            $base     = preg_replace('/[^a-z0-9_]/', '', strtolower(strstr($email, '@', true) ?: 'member'));
            $username = ($base !== '' ? $base : 'member') . random_int(10, 99);
        }

        $data = [
            'nama'             => $nama,
            'username'         => $username,
            'email'            => $email,
            'no_hp'            => $noHp,
            'alamat'           => $alamat,
            'password'         => $password,
            'password_confirm' => (string) $request->getPost('password_confirm'),
        ];

        $uniqEmail = $memberId ? "is_unique[members.email,id,{$memberId}]" : 'is_unique[members.email]';
        $uniqUser  = $memberId ? "is_unique[members.username,id,{$memberId}]" : 'is_unique[members.username]';

        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'username' => "required|min_length[3]|max_length[60]|alpha_numeric_punct|{$uniqUser}",
            'email'    => "required|valid_email|max_length[150]|{$uniqEmail}",
            'no_hp'    => 'required|min_length[9]|max_length[20]',
            'alamat'   => 'permit_empty|max_length[500]',
        ];

        if ($memberId === null && $wajibPasswordBaru) {
            $rules['password']         = 'required|min_length[6]|max_length[72]';
            $rules['password_confirm'] = 'required|matches[password]';
        } elseif ($password !== '') {
            $rules['password'] = 'min_length[6]|max_length[72]';
        }

        $validation = service('validation');
        $validation->reset();
        $validation->setRules($rules);

        if (! $validation->run($data)) {
            return ['ok' => false, 'errors' => $validation->getErrors()];
        }

        $model = new MemberModel();
        if ($memberId !== null && ! $model->find($memberId)) {
            return ['ok' => false, 'errors' => ['Data member tidak ditemukan.']];
        }

        $payload = [
            'nama'     => $nama,
            'username' => $username,
            'email'    => $email,
            'no_hp'    => $noHp,
            'alamat'   => $alamat,
        ];
        if ($tglLahir !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglLahir)) {
            $payload['tanggal_lahir'] = $tglLahir;
        }

        if ($memberId === null) {
            $rawPwd                        = $wajibPasswordBaru ? $password : ($password !== '' ? $password : $passwordDefault);
            $payload['password']           = password_hash($rawPwd, PASSWORD_DEFAULT);
            $payload['poin']               = 0;
            $payload['kategori_pelanggan'] = 'Baru';
            $payload['pipeline_stage']     = 'prospek';
            $newId                         = (int) $model->insert($payload, true);
            $payload['id']                 = $newId;

            if ($kirimNotifDaftar) {
                $notif = new NotifikasiModel();
                $pesan = $nama . ' (@' . $username . ') baru saja mendaftar sebagai member.';
                $notif->pushUntukStaff($pesan === '' ? 'Member Baru' : 'Member Baru Mendaftar', $pesan, 'admin/pelanggan/' . $newId, 'owner/pelanggan/' . $newId, 'success', 'cs/pelanggan/' . $newId);
            }

            ActivityLogger::record(
                'register_member',
                'pelanggan',
                'Registrasi member: ' . $nama . ' (@' . $username . ')',
                $kirimNotifDaftar ? ['actor_type' => 'member', 'actor_id' => $newId, 'actor_name' => $nama, 'actor_role' => 'member'] : null,
                ['subject_type' => 'member', 'subject_id' => $newId]
            );

            return ['ok' => true, 'errors' => [], 'member' => $payload];
        }

        if ($password !== '') {
            $payload['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $model->update($memberId, $payload);

        if ((int) session('member_id') === $memberId) {
            session()->set([
                'member_nama'     => $payload['nama'],
                'member_username' => $payload['username'],
                'member_email'    => $payload['email'],
            ]);
        }

        return ['ok' => true, 'errors' => [], 'member' => $payload];
    }

    /**
     * Perbarui akun login Staff (Owner / Admin) dari menu /akun.
     *
     * @return array{ok: bool, errors: array<string, string>|list<string>}
     */
    public function simpanStaff(IncomingRequest $request, int $userId): array
    {
        $data = [
            'nama'     => trim((string) $request->getPost('nama')),
            'username' => trim((string) $request->getPost('username')),
            'email'    => trim((string) $request->getPost('email')),
            'no_hp'    => trim((string) $request->getPost('no_hp')),
            'password' => (string) $request->getPost('password'),
        ];

        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'username' => "required|min_length[3]|max_length[60]|alpha_numeric_punct|is_unique[users.username,id,{$userId}]",
            'email'    => 'permit_empty|valid_email|max_length[150]',
            'no_hp'    => 'permit_empty|max_length[25]',
        ];
        if ($data['password'] !== '') {
            $rules['password'] = 'min_length[6]|max_length[72]';
        }

        $validation = service('validation');
        $validation->reset();
        $validation->setRules($rules);

        if (! $validation->run($data)) {
            return ['ok' => false, 'errors' => $validation->getErrors()];
        }

        $model = new UserModel();
        if (! $model->find($userId)) {
            return ['ok' => false, 'errors' => ['Akun staff tidak ditemukan.']];
        }

        $payload = [
            'nama'     => $data['nama'],
            'username' => $data['username'],
            'email'    => $data['email'] !== '' ? $data['email'] : null,
            'no_hp'    => $data['no_hp'] !== '' ? $data['no_hp'] : null,
        ];
        if ($data['password'] !== '') {
            $payload['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $model->update($userId, $payload);

        session()->set([
            'nama'     => $payload['nama'],
            'username' => $payload['username'],
        ]);

        return ['ok' => true, 'errors' => []];
    }
}
