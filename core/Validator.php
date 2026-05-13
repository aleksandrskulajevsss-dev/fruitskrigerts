<?php

class Validator
{
    public static function string($value, $min = 2, $max = 40)
    {
        $length = strlen(trim($value));

        return $length >= $min && $length <= $max;
    }

    public static function number($value)
    {
        return is_numeric($value);
    }
}