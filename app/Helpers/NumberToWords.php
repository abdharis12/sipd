<?php
namespace App\Helpers;

class NumberToWords
{
    public static function convert($number)
    {
        $words = [
            0 => '(Nol)',
            1 => '(Satu)',
            2 => '(Dua)',
            3 => '(Tiga)',
            4 => '(Empat)',
            5 => '(Lima)',
            6 => '(Enam)',
            7 => '(Tujuh)',
            8 => '(Delapan)',
            9 => '(Sembilan)',
            10 => '(Sepuluh)',
        ];

        return isset($words[$number]) ? $words[$number] : $number;
    }
}
