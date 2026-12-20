<?php
// Sign out (a POST from the menu, so other sites can't sign people out).
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    dev_sign_out();
    dev_flash('You’re signed out.');
    header('Location: login.php');
    exit;
}
header('Location: ./');
