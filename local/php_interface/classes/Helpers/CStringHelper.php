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
}