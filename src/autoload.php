<?php

// Simple PSR-4 Autoloader
spl_autoload_register(function ($className) {
    $prefix = 'App\\';
    $baseDir = __DIR__;

    $len = strlen($prefix);
    if (strncmp($prefix, $className, $len) !== 0) {
        return;
    }

    $relativeClass = substr($className, $len);
    $file = $baseDir . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

?>
