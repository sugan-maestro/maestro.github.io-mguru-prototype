<?php
// Shared by every page.
define('SITE', dirname(__DIR__));
ini_set('display_errors', '0'); // problems go to the server log, never onto the page
define('NONCE', bin2hex(random_bytes(16)));

function setting($key)
{
    static $s;
    if ($s === null) $s = require __DIR__ . '/settings.php';
    return $s[$key];
}

function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// A fact from facts.php. The phone number, and the day and month, stay on one line.
function fact($key)
{
    static $f;
    if ($f === null) $f = require __DIR__ . '/facts.php';
    $v = $f[$key];
    if ($key === 'PHONE') $v = str_replace(' ', "\u{00A0}", $v);
    if ($key === 'BATCH' || $key === 'BATCH_DAY') $v = preg_replace('/(\d+) /', "$1\u{00A0}", $v, 1);
    return e($v);
}

// Fills facts into a page title or description.
function facts_in($text)
{
    return preg_replace_callback('/\{\{(\w+)\}\}/', function ($m) { return fact($m[1]); }, e($text));
}

// A link inside this website. Works at the top of a domain and in a test folder.
function url($path = '')
{
    return e(rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/' . $path);
}

function is_live()
{
    $host = isset($_SERVER['HTTP_HOST']) ? strtolower($_SERVER['HTTP_HOST']) : '';
    return $host === setting('live_host');
}

function current_page($name)
{
    return $GLOBALS['page']['name'] === $name ? ' aria-current="page"' : '';
}

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
// Only our own files, Google Analytics and Cloudflare's visit counter can run on a page.
// To add another outside service, add its address here.
header("Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'; object-src 'none'; "
    . "script-src 'self' 'nonce-" . NONCE . "' https://*.googletagmanager.com https://static.cloudflareinsights.com; "
    . "style-src 'self' 'unsafe-inline'; font-src 'self'; media-src 'self'; "
    . "img-src 'self' data: https://*.google-analytics.com https://*.googletagmanager.com; "
    . "connect-src 'self' https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com https://cloudflareinsights.com");
