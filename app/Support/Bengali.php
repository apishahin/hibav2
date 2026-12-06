<?php

namespace App\Support;

/** Bangla numerals, so a count printed on a Bangla screen is not half English. */
class Bengali
{
    private const DIGITS = ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯'];

    public static function digits(int|string|null $value): string
    {
        return strtr((string) $value, self::DIGITS);
    }
}
