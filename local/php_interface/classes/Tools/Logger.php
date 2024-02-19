<?php


class Logger
{
    /**
     * Записывает текст в файл
     * @param $text
     * @param string $fileName
     * @param bool $append
     */
    public static function log($text, $fileName = '/log.txt', $append = true)
    {
        file_put_contents($_SERVER['DOCUMENT_ROOT'] . $fileName,  sprintf('%s %s %s', date('m/d/Y h:i:s', time()), $text, PHP_EOL), $append ? FILE_APPEND : false);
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

    /**
     * Выводит текст на страницу в блок <p>. Если установлен флаг ошибки - выводит красным
     * @param $text
     * @param string $color
     */
    public static function print($text, $color = '')
    {
        $textColor = $color ? sprintf(' style="color: %s;"', $color) : '';
        echo sprintf('<p%s>%s %s</p>', $textColor, date('d/m/Y H:i:s', time()), $text);
    }

    public static function consoleLog($text)
    {
        echo sprintf('%s %s%s', date('d/m/Y H:i:s', time()), $text, PHP_EOL);
    }
}