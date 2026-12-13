<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class MemberAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('member_id')) {
            if ($request->isAJAX() || str_contains((string) $request->getHeaderLine('Accept'), 'application/json')) {
                return service('response')->setStatusCode(401)->setJSON(['ok' => false, 'message' => 'Silakan login member terlebih dahulu.']);
            }
            $uri = trim((string) uri_string(), '/');
            if ($uri !== '') {
                session()->set('tujuan', $uri);
            }
            return redirect()->to(site_url('member/login'))->with('error', 'Silakan login atau daftar member terlebih dahulu.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
