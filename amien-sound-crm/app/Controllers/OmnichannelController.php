<?php

namespace App\Controllers;

use App\Libraries\OmnichannelService;
use App\Models\OmnichannelMessageModel;

class OmnichannelController extends BaseController
{
    private function resolveChatSessionKey(): string
    {
        $key = (string) session('live_chat_key');
        if ($key === '') {
            $key = bin2hex(random_bytes(12));
            session()->set('live_chat_key', $key);
        }
        return $key;
    }

    /**
     * Resolve active logged-in member ID consistently even for pre-existing sessions.
     */
    private function resolveMemberId(): ?int
    {
        $memberId = (int) (session()->get('member_id') ?? 0);

        return $memberId > 0 ? $memberId : null;
    }

    public function kontak(): string
    {
        $memberId = $this->resolveMemberId();
        $member = $memberId ? (new \App\Models\MemberModel())->find($memberId) : null;

        $key = $this->resolveChatSessionKey();
        $recentLiveChats = (new OmnichannelMessageModel())->getLiveChatThread(
            $member ? (int) $member['id'] : null,
            $key,
            15
        );

        return view('publik/kontak', [
            'title'           => 'Hubungi Kami & Live Chat — ' . (toko_profil()['nama_toko'] ?? 'Amien Sound'),
            'profil'          => toko_profil(),
            'member'          => $member,
            'recentLiveChats' => $recentLiveChats,
            'activeNav'       => 'kontak',
        ]);
    }

    public function kirimKontak()
    {
        $memberId = $this->resolveMemberId();

        $res = (new OmnichannelService())->captureIncoming([
            'member_id'     => $memberId,
            'channel'       => 'contact_form',
            'sender_name'   => (string) $this->request->getPost('nama'),
            'sender_email'  => (string) $this->request->getPost('email'),
            'sender_phone'  => (string) $this->request->getPost('no_hp'),
            'sender_handle' => (string) $this->request->getPost('sosmed'),
            'subject'       => (string) $this->request->getPost('subjek'),
            'message'       => (string) $this->request->getPost('pesan'),
        ]);

        return redirect()->to(site_url('kontak'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function pollLiveChat()
    {
        $memberId = $this->resolveMemberId();
        $key      = $this->resolveChatSessionKey();
        $rows     = (new OmnichannelMessageModel())->getLiveChatThread($memberId, $key, 30);

        $items = array_map(static fn (array $r): array => [
            'id'         => (int) $r['id'],
            'sender'     => $r['sender_name'],
            'message'    => $r['message'],
            'reply_text' => $r['reply_text'],
            'status'     => $r['status'],
            'created_at' => $r['created_at'],
            'replied_at' => $r['replied_at'],
        ], $rows);

        return $this->response->setJSON(['ok' => true, 'messages' => $items]);
    }

    public function kirimLiveChat()
    {
        $memberId = $this->resolveMemberId();
        $key      = $this->resolveChatSessionKey();

        $nama  = trim((string) $this->request->getPost('nama'));
        $email = trim((string) $this->request->getPost('email'));
        $hp    = trim((string) $this->request->getPost('no_hp'));
        if ($memberId) {
            $m = (new \App\Models\MemberModel())->find($memberId);
            if ($m) {
                $nama  = $nama !== '' ? $nama : (string) $m['nama'];
                $email = $email !== '' ? $email : (string) ($m['email'] ?? '');
                $hp    = $hp !== '' ? $hp : (string) ($m['no_hp'] ?? '');
            }
        }

        $res = (new OmnichannelService())->captureIncoming([
            'member_id'    => $memberId,
            'session_key'  => $key,
            'channel'      => 'live_chat',
            'sender_name'  => $nama !== '' ? $nama : 'Pengunjung Web',
            'sender_email' => $email,
            'sender_phone' => $hp,
            'subject'      => 'Live Chat Website',
            'message'      => (string) $this->request->getPost('pesan'),
        ]);

        $res['csrf_hash'] = csrf_hash();

        return $this->response
            ->setStatusCode($res['ok'] ? 200 : 422)
            ->setJSON($res);
    }
}
