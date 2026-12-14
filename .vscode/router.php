<?php

if (empty($_SERVER['REQUEST_SCHEME'])) {
    $_SERVER['REQUEST_SCHEME'] = 'http';
}

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$public = dirname(__DIR__);
$file = $public . $uri;

if ($uri !== '/' && is_file($file)) {
    return false;
}

require_once $public . '/index.php';
