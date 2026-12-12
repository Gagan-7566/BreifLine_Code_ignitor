<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Handles reader authentication (login, signup, and logout).
 */
class Auth extends BaseController
{
    public function login()
    {
        if (session()->has('user_name')) {
            return redirect()->to('/');
        }

        return view('auth/login', [
            'title' => 'BriefLine - Login',
        ]);
    }

    public function attemptLogin(): RedirectResponse
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please enter a valid email and password.');
        }

        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->findByEmail($email);

        if (! $user) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'User not found.');
        }

        if (! password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Incorrect password.');
        }

        session()->regenerate();
        session()->set([
            'user_id'   => $user['id'],
            'user_name' => $user['name'],
        ]);

        return redirect()->to('/');
    }

    public function signup()
    {
        if (session()->has('user_name')) {
            return redirect()->to('/');
        }

        return view('auth/signup', [
            'title' => 'BriefLine - Sign Up',
        ]);
    }

    public function attemptSignup(): RedirectResponse
    {
        $rules = [
            'name'             => 'required|min_length[2]|max_length[100]',
            'email'            => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'password'         => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
        ];

        $messages = [
            'email' => [
                'is_unique' => 'An account with that email already exists.',
            ],
            'confirm_password' => [
                'matches' => 'Passwords do not match.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userModel->insert([
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'user',
        ]);

        return redirect()->to('/login')
            ->with('success', 'Account created successfully! Please login.');
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
