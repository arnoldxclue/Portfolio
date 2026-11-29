<?php
/**
 * Admin Authentication Guard (auth.php)
 * Enforces session authentication across all admin panel pages.
 * Unauthorized visitors are immediately redirected to login.php.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
