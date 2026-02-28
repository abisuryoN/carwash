<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Login page
     */
    public function index()
    {
        if (session()->get('logged_in')) {
            return $this->redirectByRole();
        }
        return view('auth/login', ['title' => 'Login - SpeedWash']);
    }

    /**
     * Process login
     */
    public function login()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = $this->userModel->findByEmail($this->request->getPost('email'));

        if (!$user || !password_verify($this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        if (!$user['is_active']) {
            return redirect()->back()->with('error', 'Akun Anda tidak aktif.');
        }

        // Set session
        session()->set([
            'user_id'   => $user['id'],
            'user_name' => $user['name'],
            'email'     => $user['email'],
            'role'      => $user['role'],
            'logged_in' => true,
        ]);

        // Update last login
        $this->userModel->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);

        return $this->redirectByRole();
    }

    /**
     * Register page
     */
    public function register()
    {
        if (session()->get('logged_in')) {
            return $this->redirectByRole();
        }
        return view('auth/register', ['title' => 'Register - SpeedWash']);
    }

    /**
     * Process registration
     */
    public function registerStore()
    {
        $rules = [
            'name'     => 'required|min_length[3]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'phone'    => 'required|min_length[10]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'phone'    => $this->request->getPost('phone'),
            'password' => $this->request->getPost('password'),
            'role'     => 'customer',
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    /**
     * Logout
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }

    /**
     * Redirect based on role
     */
    private function redirectByRole()
    {
        $role = session()->get('role');
        switch ($role) {
            case 'admin':
            case 'kasir':
                return redirect()->to('/admin/dashboard');
            case 'customer':
                return redirect()->to('/customer/dashboard');
            default:
                return redirect()->to('/');
        }
    }
}
