<?php
// The folder the site runs in, worked out by itself:
// '/togdheerLab' in XAMPP, '' at the top of a domain.
if (!defined('BASE')) {
    $siteRoot = str_replace('\\', '/', (string)realpath(dirname(__DIR__)));
    $script = str_replace('\\', '/', (string)realpath($_SERVER['SCRIPT_FILENAME'] ?? ''));
    $url = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $inside = strlen($script) - strlen($siteRoot); // length of e.g. "/physics/index.php"
    define('BASE', stripos($script, $siteRoot . '/') === 0 && PHP_SAPI !== 'cli' ? rtrim(substr($url, 0, max(0, strlen($url) - $inside)), '/') : '');
    unset($siteRoot, $script, $url, $inside);
}

// Links saved in the database start with /togdheerLab/. Point them at the real folder.
function site_url($link) {
    return preg_replace('#^/togdheerLab/#i', BASE . '/', (string)$link);
}
