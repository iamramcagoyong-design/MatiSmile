<?php
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url(string $route = '', array $q = []): string {
    return 'index.php' . ($route !== '' ? '?r=' . $route : '') . ($q ? ($route !== '' ? '&' : '?') . http_build_query($q) : '');
}
function asset(string $p): string { return 'public/' . $p; }
function peso($n): string { return '&#8369;' . number_format((float)$n, 2); }
function fdate($d): string { return date('M j, Y', strtotime($d)); }
function ftime($t): string { return date('g:i A', strtotime($t)); }
function badge($s): string {
    $ok = in_array($s, ['paid', 'confirmed', 'completed'], true);
    return '<span class="badge' . ($ok ? ' ok' : '') . '">' . e(ucfirst($s)) . '</span>';
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_ok(): bool { return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']); }
