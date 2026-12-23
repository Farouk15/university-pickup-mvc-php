<?php
class AuthController extends BaseController {
    public function login() { $this->view('auth/login', ['title' => 'Login']); }
    public function signup() { $this->view('auth/signup', ['title' => 'Sign Up']); }
    public function loginPost() {
        $email = trim($_POST['email'] ?? '');
        $_SESSION['user'] = [
            'name' => $email === 'admin@university.edu' ? 'Admin Manager' : 'Campus Student',
            'email' => $email,
            'role' => $email === 'admin@university.edu' ? 'admin' : 'student'
        ];
        $this->redirect($email === 'admin@university.edu' ? 'admin' : 'home');
    }
    public function signupPost() {
        $_SESSION['user'] = ['name' => trim($_POST['name'] ?? 'New Student'), 'email' => trim($_POST['email'] ?? ''), 'role' => 'student'];
        $this->redirect('home');
    }
    public function logout() { session_destroy(); $this->redirect('home'); }
}
