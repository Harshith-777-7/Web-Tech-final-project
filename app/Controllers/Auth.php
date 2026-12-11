<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->has('user')) {
            return $this->redirectAfterLogin(session()->get('user'));
        }

        helper('form');

        return view('auth/login', ['title' => 'Login']);
    }

    public function attemptLogin()
    {
        helper('form');

        $credentials = $this->request->getPost(['email', 'password']);

        if (! $this->validateData($credentials, [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ])) {
            return view('auth/login', ['title' => 'Login']);
        }

        $userModel = model(UserModel::class);
        $user      = $userModel->findByEmail((string) $credentials['email']);

        if ($user === null || ! password_verify((string) $credentials['password'], $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
        }

        session()->regenerate(true);

        $sessionUser = [
            'id'    => (int) $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];
        session()->set('user', $sessionUser);

        return $this->redirectAfterLogin($sessionUser)->with('success', 'Logged in as ' . $user['name'] . ' (' . $user['role'] . ').');
    }

    public function logout()
    {
        session()->remove('user');
        session()->destroy();

        return redirect()->to('/login')->with('success', 'You have been logged out.');
    }

    private function redirectAfterLogin(array $user)
    {
        if (in_array($user['role'] ?? '', [UserModel::ROLE_ADMIN, UserModel::ROLE_EDITOR, UserModel::ROLE_AUTHOR], true)) {
            return redirect()->to('/admin/news');
        }

        return redirect()->to('/news');
    }
}
