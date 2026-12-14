<?php
declare(strict_types=1);

/*
 * Local development: edit these values for your MySQL server.
 * Hosting: create a MySQL database/user in your hosting control panel,
 * then enter the credentials below. Never upload real credentials to GitHub.
 */
const DB_HOST = 'localhost';
const DB_NAME = 'micro_break_timer';
const DB_USER = 'root';
const DB_PASS = '';
const APP_NAME = 'MicroBreak';
const SESSION_NAME = 'microbreak_session';

date_default_timezone_set('Asia/Kolkata');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
