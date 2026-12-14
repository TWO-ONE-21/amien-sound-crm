<?php

namespace App\Filters;

use App\Libraries\ActivityLogger;
use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthMiddleware implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            if ($request->isAJAX() || str_contains((string) $request->getHeaderLine('Accept'), 'application/json')) {
                return service('response')->setStatusCode(401)->setJSON(['ok' => false, 'message' => 'Sesi login berakhir.']);
            }
            return redirect()->to(site_url('login'))->with('error', 'Anda harus login terlebih dahulu.');
        }

        // Validasi real-time status aktif staff (jika Owner menonaktifkan akun, langsung keluar)
        $staffId = (int) $session->get('id');
        $user    = $staffId > 0 ? (new UserModel())->find($staffId) : null;

        if (! $user || ($user['aktif'] ?? 'N') !== 'Y') {
            $username = (string) ($session->get('username') ?? '');
            $role     = (string) ($session->get('role') ?? '');
            ActivityLogger::record(
                'force_logout',
                'auth',
                'Sesi dihentikan otomatis karena akun staff dinonaktifkan: @' . $username,
                ['actor_type' => 'staff', 'actor_id' => $staffId, 'actor_name' => (string) $session->get('nama'), 'actor_role' => $role],
                ['subject_type' => 'user', 'subject_id' => $staffId]
            );

            $session->remove(['id', 'username', 'nama', 'role', 'aktif', 'isLoggedIn']);
            $session->regenerate(true);

            if ($request->isAJAX() || str_contains((string) $request->getHeaderLine('Accept'), 'application/json')) {
                return service('response')->setStatusCode(401)->setJSON(['ok' => false, 'message' => 'Akses Anda telah dinonaktifkan oleh Owner.']);
            }
            return redirect()->to(site_url('login'))->with('error', 'Akses Anda telah dinonaktifkan oleh Owner. Hubungi pengelola toko.');
        }

        $dbRole = strtolower((string) ($user['role'] ?? 'admin'));
        if ($dbRole !== strtolower((string) $session->get('role'))) {
            $session->set('role', $dbRole);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
