<?php
/**
 * Local development only (Laravel Herd / Valet).
 * Herd ignores .htaccess, so this maps clean URLs like /contact to contact.php.
 * On the live Apache server this file does nothing.
 */

if (! class_exists('Valet\Drivers\BasicValetDriver')) {
    return;
}

class LocalValetDriver extends \Valet\Drivers\BasicValetDriver
{
    public function serves(string $sitePath, string $siteName, string $uri): bool
    {
        return true;
    }

    public function frontControllerPath(string $sitePath, string $siteName, string $uri): ?string
    {
        $path = rtrim($uri, '/');
        $file = $sitePath.$path.'.php';

        if ($path !== '' && strpos($path, '..') === false && is_file($file)) {
            $_SERVER['SCRIPT_FILENAME'] = $file;
            $_SERVER['SCRIPT_NAME'] = $path.'.php';
            $_SERVER['PHP_SELF'] = $path.'.php';
            $_SERVER['DOCUMENT_ROOT'] = $sitePath;

            return $file;
        }

        return parent::frontControllerPath($sitePath, $siteName, $uri);
    }
}
