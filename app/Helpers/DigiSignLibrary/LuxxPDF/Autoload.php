<?php

spl_autoload_register(static function ($class) {
    static $path = null;

    if (strpos($class, 'LuxxPDF_') === 0) {
        if ($path === null) {
            $path = realpath(__DIR__ . DIRECTORY_SEPARATOR . '..');
        }

        $filename = str_replace('_', DIRECTORY_SEPARATOR, $class) . '.php';
        $fullpath = $path . DIRECTORY_SEPARATOR . $filename;

        if (file_exists($fullpath)) {
            /** @noinspection PhpIncludeInspection */
            require_once $fullpath;
        }
    }
});