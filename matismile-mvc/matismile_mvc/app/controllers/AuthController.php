<?php
class AuthController extends Controller {
    public function login(): void {
        if (Auth::user()) $this->redirect('dashboard/index');
        $error = ''; $email = '';
        if ($this->isPost()) {
            $email = trim($_POST['email'] ?? '');
            if (!csrf_ok()) {
                $error = 'Your session expired. Please try again.';
            } else {
                $u = User::findByEmail($email);
                if ($u && $u['is_active'] && password_verify($_POST['password'] ?? '', $u['password'])) {
                    Auth::login($u);
                    $this->redirect('dashboard/index');
                }
                $error = 'Email or password is incorrect.';
            }
        }
        $this->view('auth/login', compact('error', 'email'));
    }

    public function register(): void {
        if (Auth::user()) $this->redirect('dashboard/index');
        $errors = []; $v = ['name' => '', 'email' => '', 'phone' => ''];
        if ($this->isPost()) {
            foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');
            $pass = $_POST['password'] ?? '';
            if (!csrf_ok()) $errors[] = 'Your session expired. Please try again.';
            if (mb_strlen($v['name']) < 2) $errors[] = 'Enter your full name.';
            if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
            if ($v['phone'] !== '' && !preg_match('/^[0-9+\-\s]{7,20}$/', $v['phone'])) $errors[] = 'Enter a valid phone number, or leave it blank.';
            if (strlen($pass) < 8) $errors[] = 'Use a password with at least 8 characters.';
            if ($pass !== ($_POST['confirm'] ?? '')) $errors[] = 'The passwords do not match.';
            if (!$errors && User::findByEmail($v['email'])) $errors[] = 'That email is already registered. Try logging in.';
            if (!$errors) {
                $id = User::create($v['name'], $v['email'], $v['phone'], $pass);
                Auth::login(['id' => $id, 'name' => $v['name'], 'role' => 'user']);
                $this->redirect('dashboard/index');
            }
        }
        $this->view('auth/register', compact('errors', 'v'));
    }

    public function logout(): void { Auth::logout(); $this->redirect('home/index'); }

    // One-time setup: creates the first admin, then locks itself.
    public function setup(): void {
        $exists = User::adminExists(); $msg = '';
        if (!$exists && $this->isPost() && csrf_ok()) {
            $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? ''); $pass = $_POST['password'] ?? '';
            if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($pass) >= 8 && !User::findByEmail($email)) {
                User::create($name, $email, '', $pass, 'admin');
                $exists = true; $msg = 'Admin created. You can now log in.';
            } else {
                $msg = 'Enter a name, an unused email, and a password of at least 8 characters.';
            }
        }
        $this->view('auth/setup', compact('exists', 'msg'));
    }
}
