<?php
/*
 * Full Name: Nurnisrin Sofiyya binti Hasan
 * Student Reg. Number: 18DIT25F1021
 * Class: DIT4B
 * Track & Group: SW4_G1
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

$timeoutDuration = 600;

if (isset($_SESSION['last_activity']) &&
    (time() - $_SESSION['last_activity']) > $timeoutDuration) {

    $_SESSION = [];
    session_destroy();

    header('Location: login.php?status=timeout');
    exit;
}

$_SESSION['last_activity'] = time();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
