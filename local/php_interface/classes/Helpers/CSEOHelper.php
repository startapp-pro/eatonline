<?php

/**
 * Класс для формирования SEO информации страниц
 * Class CSEOHelper
 */
class CSEOHelper
{
    private static $pageData = NULL;

    /**
     * Получает SEO данные страницы из файла. Если найти не удалось - возвращает false и запоминает
     * @return array|false
     */
    private static function getPageSEOData()
    {
        $fileName = sprintf('%s/%s', $_SERVER['DOCUMENT_ROOT'], '/local/php_interface/include/seoinfo.csv');
        $url = self::getCurrentURL();

        if ($handle = fopen($fileName, 'r')) {
            while ($data = fgetcsv($handle, 1000, ';')) {
                if ($data[0] == $url) {
                    return self::$pageData = [
                        'link' => $data[0],
                        'title' => $data[1],
                        'description' => $data[2],
                        'keywords' => $data[3]
                    ];
                }
            }
            fclose($handle);
        }
        self::$pageData = []; // пишем пустой массив, чтобы повторно не читать файл
        return self::$pageData;
    }

    public static function getCurrentURL()
    {
        $protocol = (!empty($_SERVER['HTTPS']) && 'off' !== strtolower($_SERVER['HTTPS']) ? "https://" : "http://");
        return sprintf('%s%s%s', $protocol, $_SERVER['HTTP_HOST'], $_SERVER['REQUEST_URI']);
    }

    /**
     * Возвращает meta-заголовок текущей страницы
     * @return mixed
     */
    public static function getPageTitle()
    {
        if (is_null(self::$pageData)) self::$pageData = self::getPageSEOData();
        return self::$pageData['title'] ? self::$pageData['title'] : false;
    }

    /**
     * Возвращает meta-описание текущей страницы
     * @return mixed
     */
    public static function getPageDescription()
    {
        if (is_null(self::$pageData)) self::$pageData = self::getPageSEOData();
        return self::$pageData['description'] ? self::$pageData['description'] : false;
    }

    /**
     * Возвращает ключевые слова текущей страницы
     * @return mixed
     */
    public static function getPageKeyWords()
    {
        if (is_null(self::$pageData)) self::$pageData = self::getPageSEOData();
        return self::$pageData['description'] ? self::$pageData['description'] : false;
    }
}