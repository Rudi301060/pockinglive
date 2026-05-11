<?php

namespace App\Core;

use Throwable;

class ErrorHandler
{
    public static function register()
    {
        set_exception_handler([self::class, 'handle']);
    }

    public static function handle(Throwable $e)
    {
        error_log($e);

        http_response_code(500);

        echo '<h1>Interner Fehler</h1>';
    }
}
