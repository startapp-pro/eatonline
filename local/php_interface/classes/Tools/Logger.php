<?php


class Logger
{
    /**
     * Записывает текст в файл
     * @param $text
     * @param string $fileName
     * @param bool $append
     */
    public static function log($text, $fileName = '/log.txt', $append = false)
    {
        file_put_contents($_SERVER['DOCUMENT_ROOT'] . $fileName, $text, $append ? FILE_APPEND : false);
    }

    /**
     * Выводит данные
     * @param $var
     * @param bool $exit
     */
    public static function dump($var, $exit = true)
    {
        print_r('<pre>');
        var_dump($var);
        print_r('</pre>');
        if ($exit) die();
    }
}