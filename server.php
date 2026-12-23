<?php

/*
 * Dipakai oleh "php artisan serve". Server bawaan PHP tidak memberi tahu browser untuk menyimpan berkas,
 * sehingga gambar, font, dan CSS diunduh ulang di setiap halaman. Aturannya sama dengan public/.htaccess.
 */

$types = ['css' => 'text/css; charset=utf-8', 'js' => 'text/javascript; charset=utf-8', 'woff2' => 'font/woff2', 'webp' => 'image/webp', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif', 'svg' => 'image/svg+xml', 'ico' => 'image/x-icon'];
$path = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');
$type = $types[strtolower(pathinfo($path, PATHINFO_EXTENSION))] ?? null;
$root = realpath(getcwd()).DIRECTORY_SEPARATOR;

if ($type && in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true) && ($file = realpath(getcwd().$path)) && str_starts_with($file, $root) && is_file($file)) {
    clearstatcache(true, $file);
    $tag = '"'.dechex(filemtime($file)).'-'.dechex(filesize($file)).'"';
    header('ETag: '.$tag);
    header('Cache-Control: '.match (true) {
        isset($_GET['v']) => 'public, max-age=31536000, immutable',
        str_starts_with($path, '/assets/') => 'public, max-age=604800',
        default => 'public, max-age=3600, stale-while-revalidate=604800',
    });
    header_remove('X-Powered-By');
    if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $tag) {
        http_response_code(304);
    } else {
        header('Content-Type: '.$type);
        header('Content-Length: '.filesize($file));
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            readfile($file);
        }
    }

    return true;
}

return require __DIR__.'/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php';
