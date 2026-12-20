<?php

/**
 * Fallback front controller for shared hosting where the domain document root
 * points to the Laravel project root instead of the public/ directory.
 *
 * This forwards execution to public/index.php without changing the URL, so
 * Laravel still receives the original request URI and base path.
 */

require __DIR__.'/public/index.php';
