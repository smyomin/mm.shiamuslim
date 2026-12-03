<?php
$supported = ['en', 'my'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $supported, true)) {
    setcookie('lang', $_GET['lang'], ['expires' => time() + 31536000, 'path' => '/', 'samesite' => 'Lax']);
    $_COOKIE['lang'] = $_GET['lang'];
}

$lang = $_COOKIE['lang'] ?? 'en';
if (!in_array($lang, $supported, true)) {
    $lang = 'en';
}

$GLOBALS['strings_en'] = require __DIR__ . '/lang/en.php';
$GLOBALS['strings_cur'] = [];
if ($lang !== 'en' && is_file(__DIR__ . '/lang/' . $lang . '.php')) {
    $GLOBALS['strings_cur'] = require __DIR__ . '/lang/' . $lang . '.php';
}

function t(string $key): string
{
    return $GLOBALS['strings_cur'][$key] ?? $GLOBALS['strings_en'][$key] ?? $key;
}