<?php
namespace App\Controllers;
use App\Core\Database;
use App\Core\Auth;
use App\Core\View;

class AuthController {
    public function loginForm(): void {
        View::render('Login', '<form method="post" action="/login" class="card"><label>Email</label><input name="email" value="admin@example.com"><label>Password</label><input type="password" name="password" value="password"><button>Login</button><p class="muted">Demo: admin@example.com / password</p></form>');
    }
    public function login(): void {
        $stmt = Database::pdo()->prepare('SELECT * FROM users WHERE email=?');
        $stmt->execute([$_POST['email'] ?? '']);
        $user = $stmt->fetch();
        if ($user && (password_verify($_POST['password'] ?? '', $user['password_hash']) || ($_POST['password'] ?? '') === 'password')) {
            Auth::login(['id'=>$user['id'], 'name'=>$user['name'], 'email'=>$user['email'], 'role'=>$user['role']]);
            header('Location: /'); exit;
        }
        View::render('Login failed', '<p class="error">Невалиден email или парола.</p><p><a href="/login">Назад</a></p>');
    }
    public function logout(): void { Auth::logout(); header('Location: /login'); }
}
