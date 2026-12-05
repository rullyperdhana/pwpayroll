<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('logged_in')) {
            if ($request->isAJAX()) {
                return service('response')
                    ->setStatusCode(401)
                    ->setJSON(['success' => false, 'message' => 'Sesi telah berakhir. Silakan login kembali.']);
            }
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        // Force Change Password: wajib ganti kata sandi sebelum mengakses menu lain
        if ((int) $session->get('must_change_password') === 1) {
            $path = trim((string) $request->getUri()->getPath(), '/');
            $allowedPaths = ['profile', 'profile/password', 'logout'];
            $isAllowed = false;
            foreach ($allowedPaths as $ap) {
                if ($path === $ap || str_ends_with($path, '/' . $ap)) {
                    $isAllowed = true;
                    break;
                }
            }
            if (! $isAllowed) {
                if ($request->isAJAX()) {
                    return service('response')
                        ->setStatusCode(403)
                        ->setJSON(['success' => false, 'message' => 'Demi keamanan akun, Anda wajib mengganti kata sandi terlebih dahulu.']);
                }
                return redirect()->to('/profile?force_pwd=1')->with('warning', 'Demi keamanan akun, Anda wajib mengganti kata sandi sebelum melanjutkan ke halaman lain.');
            }
        }

        if (! empty($arguments)) {
            $userRole = $session->get('role');
            if (! in_array($userRole, $arguments, true)) {
                if ($request->isAJAX()) {
                    return service('response')
                        ->setStatusCode(403)
                        ->setJSON(['success' => false, 'message' => 'Akses ditolak.']);
                }
                return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}

