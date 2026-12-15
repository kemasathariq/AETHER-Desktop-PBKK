<?php

/**
 * Vercel entry point. Vercel's file system is read only except /tmp, so Laravel's
 * storage and cache files are redirected there (see vercel.json for the matching env vars).
 */
foreach (['app', 'framework/cache', 'framework/sessions', 'framework/views', 'logs'] as $dir) {
    $path = '/tmp/storage/'.$dir;
    if (! is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

require __DIR__.'/../public/index.php';
