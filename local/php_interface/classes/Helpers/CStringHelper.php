<?php


abstract class CStringHelper
{
    /**
     * Конвертирует строку из UTF-8 в WIN-1251
     * @param $string
     * @return false|string
     */
    public static function toWin($string)
    {
        $stringEncoding = mb_detect_encoding($string);
        if ($stringEncoding == 'UTF-8') $string = iconv('UTF-8', 'WINDOWS-1251', $string);
        return $string;
    }
    /**
     * Конвертирует строку из WIN-1251 в UTF-8
     * @param $string
     * @return false|string
     */
    public static function toUTF($string)
    {
        $stringEncoding = mb_detect_encoding($string);
        if ($stringEncoding == 'WINDOWS-1251') $string = iconv('WINDOWS-1251', 'UTF-8', $string);
        if ($stringEncoding == 'ASCII') $string = iconv('ASCII', 'UTF-8', $string);
        return $string;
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

    /**
     * Режет лишние символы из номара телефона
     * @param $phone
     * @return string|string[]
     */
    public static function trimTelephone($phone)
    {
        return preg_replace('![^0-9]+!', '', $phone);
    }

    /**
     * Обрезает строку до определенного символа
     * @param $string
     * @param $endSymbol
     * @return string
     */
    public static function getTrimmedString($string, $endSymbol = 128)
    {
        return sprintf('%s...', mb_substr($string, 0, strpos($string, ' ', $endSymbol)));
    }
}