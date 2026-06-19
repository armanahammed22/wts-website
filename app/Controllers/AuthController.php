<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Helpers\Helper;

class AuthController extends Controller
{
    public function loginForm(): void
    {
        $this->view('auth/login', ['title' => 'Login']);
    }

    public function login(): void
    {
        $this->requireCsrf();
        $email = $this->input('email');
        $password = $this->input('password');

        $user = Auth::attempt($email, $password);
        if ($user) {
            Auth::login($user);
            $this->db->update('users', ['last_login' => date('Y-m-d H:i:s')], 'id = ?', [$user['id']]);
            $redirect = in_array($user['role'], ['admin', 'super_admin', 'manager']) ? '/admin' : '/account/dashboard';
            $this->redirect($redirect);
        }

        $this->flash('error', 'Invalid email or password.');
        $this->redirect('/login');
    }

    public function registerForm(): void
    {
        $this->view('auth/register', ['title' => 'Register']);
    }

    public function register(): void
    {
        $this->requireCsrf();
        $name = Helper::sanitize($this->input('name'));
        $email = $this->input('email');
        $phone = $this->input('phone');
        $password = $this->input('password');

        if (strlen($password) < 8) {
            $this->flash('error', 'Password must be at least 8 characters.');
            $this->redirect('/register');
            return;
        }

        $exists = $this->db->fetch('SELECT id FROM users WHERE email = ?', [$email]);
        if ($exists) {
            $this->flash('error', 'Email already registered.');
            $this->redirect('/register');
            return;
        }

        $token = bin2hex(random_bytes(32));
        $userId = $this->db->insert('users', [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'password' => Auth::hashPassword($password),
            'verification_token' => $token,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $verifyUrl = $this->app->config('app.url') . "/verify-email/{$token}";
        \App\Helpers\Mailer::send($email, 'Verify Your Email', "<p>Click <a href='{$verifyUrl}'>here</a> to verify your email.</p>");

        $this->flash('success', 'Registration successful! Please check your email to verify.');
        $this->redirect('/login');
    }

    public function verifyEmail(string $token): void
    {
        $user = $this->db->fetch('SELECT id FROM users WHERE verification_token = ?', [$token]);
        if ($user) {
            $this->db->update('users', [
                'email_verified_at' => date('Y-m-d H:i:s'),
                'verification_token' => null,
            ], 'id = ?', [$user['id']]);
            $this->flash('success', 'Email verified successfully!');
        }
        $this->redirect('/login');
    }

    public function forgotForm(): void
    {
        $this->view('auth/forgot', ['title' => 'Forgot Password']);
    }

    public function forgot(): void
    {
        $this->requireCsrf();
        $email = $this->input('email');
        $user = $this->db->fetch('SELECT id FROM users WHERE email = ?', [$email]);

        if ($user) {
            $token = bin2hex(random_bytes(32));
            $this->db->update('users', [
                'reset_token' => $token,
                'reset_expires' => date('Y-m-d H:i:s', strtotime('+1 hour')),
            ], 'id = ?', [$user['id']]);

            $resetUrl = $this->app->config('app.url') . "/reset-password/{$token}";
            \App\Helpers\Mailer::send($email, 'Reset Password', "<p>Click <a href='{$resetUrl}'>here</a> to reset your password.</p>");
        }

        $this->flash('success', 'If the email exists, a reset link has been sent.');
        $this->redirect('/login');
    }

    public function resetForm(string $token): void
    {
        $user = $this->db->fetch(
            'SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW()',
            [$token]
        );
        if (!$user) {
            $this->flash('error', 'Invalid or expired reset link.');
            $this->redirect('/login');
            return;
        }
        $this->view('auth/reset', ['title' => 'Reset Password', 'token' => $token]);
    }

    public function reset(): void
    {
        $this->requireCsrf();
        $token = $this->input('token');
        $password = $this->input('password');

        $user = $this->db->fetch(
            'SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW()',
            [$token]
        );
        if (!$user) {
            $this->flash('error', 'Invalid or expired reset link.');
            $this->redirect('/login');
            return;
        }

        $this->db->update('users', [
            'password' => Auth::hashPassword($password),
            'reset_token' => null,
            'reset_expires' => null,
        ], 'id = ?', [$user['id']]);

        $this->flash('success', 'Password reset successfully.');
        $this->redirect('/login');
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/');
    }
}
