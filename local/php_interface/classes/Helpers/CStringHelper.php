<?php


class CStringHelper
{
    public static $monthsRus = [
        'Января',
        'Февраля',
        'Марта',
        'Апреля',
        'Мая',
        'Июня',
        'Июля',
        'Августа',
        'Сентября',
        'Октября',
        'Ноября',
        'Декабря'
    ];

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

    public static function translit($string)
    {
        $converter = array(
            'а' => 'a',    'б' => 'b',    'в' => 'v',    'г' => 'g',    'д' => 'd',
            'е' => 'e',    'ё' => 'e',    'ж' => 'zh',   'з' => 'z',    'и' => 'i',
            'й' => 'y',    'к' => 'k',    'л' => 'l',    'м' => 'm',    'н' => 'n',
            'о' => 'o',    'п' => 'p',    'р' => 'r',    'с' => 's',    'т' => 't',
            'у' => 'u',    'ф' => 'f',    'х' => 'h',    'ц' => 'c',    'ч' => 'ch',
            'ш' => 'sh',   'щ' => 'sch',  'ь' => '',     'ы' => 'y',    'ъ' => '',
            'э' => 'e',    'ю' => 'yu',   'я' => 'ya',

            'А' => 'A',    'Б' => 'B',    'В' => 'V',    'Г' => 'G',    'Д' => 'D',
            'Е' => 'E',    'Ё' => 'E',    'Ж' => 'Zh',   'З' => 'Z',    'И' => 'I',
            'Й' => 'Y',    'К' => 'K',    'Л' => 'L',    'М' => 'M',    'Н' => 'N',
            'О' => 'O',    'П' => 'P',    'Р' => 'R',    'С' => 'S',    'Т' => 'T',
            'У' => 'U',    'Ф' => 'F',    'Х' => 'H',    'Ц' => 'C',    'Ч' => 'Ch',
            'Ш' => 'Sh',   'Щ' => 'Sch',  'Ь' => '',     'Ы' => 'Y',    'Ъ' => '',
            'Э' => 'E',    'Ю' => 'Yu',   'Я' => 'Ya',   ' ' => '_',    ',' => '',
            '.' => '_',    '&' => 'i',    '/' => '_'
        );

        $value = strtr($string, $converter);
        return $value;
    }

    public static function isPhoneValid($phone)
    {
        $phone = preg_replace("/[^0-9]/", '', $phone);
        return strlen($phone) == 11;
    }

    public static function isEmailValid($email)
    {
        return preg_match("/^([a-z0-9_-]+\.)*[a-z0-9_-]+@[a-z0-9_-]+(\.[a-z0-9_-]+)*\.[a-z]{2,6}$/i", $email) ? true : false;
    }

    public static function formatDateToDayMonth($date)
    {
        $day =  date('j', strtotime($date));
        $month = date('n', strtotime($date));
        return sprintf('%s %s', $day, self::$monthsRus[$month - 1]); // В массиве индексация с 0
    }

    public static function formatOrderDate($date)
    {
        $day =  date('j', strtotime($date));
        $month = date('n', strtotime($date));
        $time = date('H:i', strtotime($date));
        return sprintf('%s %s в %s', $day, self::$monthsRus[$month - 1], $time);
    }
}