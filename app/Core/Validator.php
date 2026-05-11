<?php

namespace App\Core;

class Validator
{
    public static function required($value): bool
    {
        return trim($value) !== '';
    }

    public static function email($value): bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL);
    }

    public static function minLength($value, int $length): bool
    {
        return mb_strlen(trim($value)) >= $length;
    }
}
