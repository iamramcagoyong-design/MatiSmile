<?php
class Auth {
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function login(array $u): void {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int)$u['id'], 'name' => $u['name'], 'role' => $u['role']];
    }
    public static function logout(): void { $_SESSION = []; session_destroy(); }
}
