<?php
/**
 * Root Dashboard Entrypoint - Bridges Assignment 1 URLs with Modular Architecture
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (!is_logged_in()) {
    header('Location: ' . base_url('auth/login.php'));
    exit;
}

if (is_admin()) {
    header('Location: ' . base_url('admin/dashboard.php'));
} else {
    header('Location: ' . base_url('member/dashboard.php'));
}
exit;
