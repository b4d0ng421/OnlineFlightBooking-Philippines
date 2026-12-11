<?php
/** Small security helpers shared by Earlines forms and POST handlers. */
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}
function earlines_csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function earlines_csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(earlines_csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}
function earlines_csrf_valid(): bool {
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && is_string($_POST['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}
function earlines_require_csrf(string $redirect): void {
    if (!earlines_csrf_valid()) {
        header('Location: ' . $redirect . '?error=sessionexpired');
        exit;
    }
}
