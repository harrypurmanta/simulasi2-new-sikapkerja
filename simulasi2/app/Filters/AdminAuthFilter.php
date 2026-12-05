<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminAuthFilter implements FilterInterface
{
    /**
     * Ensure only authenticated owner/admin users can access Admin routes.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = \Config\Services::session();
        $userNm = $session->get('user_nm');
        $userGroup = $session->get('user_group');

        if (empty($userNm) || $userGroup !== 'owner') {
            if ($request->isAJAX()) {
                return \Config\Services::response()
                    ->setStatusCode(403)
                    ->setJSON(['error' => 'Unauthorized']);
            }
            return redirect()->to(!empty($userNm) && $userGroup === 'siswa' ? '/home' : '/');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No post-processing needed.
    }
}
