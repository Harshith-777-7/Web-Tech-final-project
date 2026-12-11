<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('user');

        if (! is_array($user)) {
            return redirect()->to('/login')->with('error', 'Please log in to continue.');
        }

        $allowedRoles = is_array($arguments) ? $arguments : [];
        $userRole     = (string) ($user['role'] ?? '');

        if ($allowedRoles !== [] && ! in_array($userRole, $allowedRoles, true)) {
            return service('response')
                ->setStatusCode(403)
                ->setBody(view('errors/custom_403', [
                    'title'   => '403 Forbidden',
                    'message' => 'Your role (' . $userRole . ') does not have permission to access this page.',
                ]));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
