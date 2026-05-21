<?php
// ============================================================================
//  RewardsManager 3000(tm) -- Authentication Helpers
// ============================================================================

function rm3k_session_start(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_name('RM3K_SID');
        session_start();
    }
}

function rm3k_is_logged_in(): bool
{
    rm3k_session_start();
    return !empty($_SESSION['rm3k_user']);
}

function rm3k_require_login(): void
{
    if (!rm3k_is_logged_in()) {
        // Bust out of frameset using JS, just like in 1998.
        $login = 'login.php';
        echo "<html><head><title>Please Log In</title>"
           . "<script language=\"JavaScript\">"
           . "if (top != self) { top.location.href = '$login'; }"
           . "else { window.location.href = '$login'; }"
           . "</script></head><body></body></html>";
        exit;
    }
}

function rm3k_attempt_login(string $user, string $pass): bool
{
    $cfg = require __DIR__ . '/../config.php';
    if ($user === $cfg['admin_user'] && $pass === $cfg['admin_pass']) {
        rm3k_session_start();
        $_SESSION['rm3k_user']     = $user;
        $_SESSION['rm3k_login_at'] = date('Y-m-d H:i:s');
        return true;
    }
    return false;
}

function rm3k_logout(): void
{
    rm3k_session_start();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function rm3k_current_user(): string
{
    rm3k_session_start();
    return $_SESSION['rm3k_user'] ?? '';
}
