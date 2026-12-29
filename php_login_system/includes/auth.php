<?php

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_only_cookies','1');
    ini_set('session.use_strict_mode','1');

    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'of',
        'samesite' => 'Lax',
        'path' => '/'
    ]);

    session_start();
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function redirectIfLoggedIn(): void
{
    if (isLoggedIn()){
        header('location: dashboard.php');
        exit;
    }
}

function e(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function csrfToken(): string
{
    if(empty($_SESSION['csrf_token'])){
        $_SESSION['csrf_token'] = bin2hex(
            random_bytes(32)
        );
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(): void
{
    $token = $_POST['csrf_token'] ?? '';

    if(
        !is_string($token) ||
        !hash_equals(csrfToken(),$token)
    ){
        http_response_code(403);
        exit('Invalid request');
    }
}