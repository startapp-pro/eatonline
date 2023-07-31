<?php


abstract class CStringHelper
{
    /**
     * Конвертирует строку из UTF-8 в WIN-1251
     * @param $string
     * @return false|string
     */
    public static function convertToWin($string)
    {
        return iconv('UTF-8', 'WINDOWS-1251', $string);
    }

    /**
     * Получает окончание в зависимости от количества заведений
     * @param $number
     * @return string
     */
    public static function getPlaceTermination($number)
    {
        $lastSymbol = $number % 10;
        if ($lastSymbol == 0) $term = "й";
        if ($lastSymbol == 1) $term = "е";
        if ($lastSymbol > 1)  $term = "я";
        if ($lastSymbol > 4)  $term = "й";
        if ($number == 11 || $number == 12 || $number == 13 || $number == 14) $term = "й";

        return $number . ' заведени' . $term;
    }
}