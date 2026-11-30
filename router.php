<?php
/**
 * Router for PHP's built-in server during local development.
 *
 * Apache and Nginx use .htaccess (or server config) to hide dotfiles and
 * internal folders. The built-in server ignores those files, so run it as:
 *
 *     php -S localhost:8000 router.php
 *
 * Requests for .env, .git, includes/, database/, and vendor/ return 404.
 */

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

$isDotfile = preg_match('#(^|/)\.[^/]#', $path) === 1;
$isInternal = preg_match('#^/(includes|database|vendor)(/|$)#', $path) === 1;

if ($isDotfile || $isInternal) {
    http_response_code(404);
    echo 'Not found';
    return true;
}

return false;
