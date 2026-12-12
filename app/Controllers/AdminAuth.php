<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Handles administrator authentication.
 */
class AdminAuth extends BaseController
{
    public function login()
    {
        if (session()->has('admin_name')) {
            return redirect()->to('/admin');
        }

        return view('admin/login', [
            'title' => 'BriefLine - Admin Login',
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
                ->with('error', 'Please enter a valid admin email and password.');
        }

        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->findByEmail($email);

        if (! $user) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Admin account not found.');
        }

        if (! password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Incorrect password.');
        }

        if (($user['role'] ?? 'user') !== 'admin') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'You are not an admin.');
        }

        session()->regenerate();
        session()->set([
            'admin_id'   => $user['id'],
            'admin_name' => $user['name'],
        ]);

        return redirect()->to('/admin');
    }
}
