<?php

namespace App\Core;

class Autoloader
{
    public static function register()
    {
        spl_autoload_register(function ($class) {

            $prefix = 'App\\';

            if (strpos($class, $prefix) !== 0) {
                return;
            }

            $relative = substr($class, strlen($prefix));

            $file = BASE_PATH . '/app/' .
                str_replace('\\', '/', $relative) .
                '.php';

            if (file_exists($file)) {
                require $file;
            }
        });
    }
}

Autoloader::register();
