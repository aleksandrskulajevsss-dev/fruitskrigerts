<?php

class Validator
{
    public static function string($value, $min = 2, $max = 40)
    {
        $value = trim($value);

        return strlen($value) >= $min &&
               strlen($value) <= $max;
    }

    public static function number($value)
    {
        return is_numeric($value);
    }
}