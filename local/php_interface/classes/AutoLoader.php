<?php

namespace Eatonline;

/**
 * Автозагрузчик для пространства Eatonline
 *
 * Class AutoLoader
 *
 * @package Eatonline
 */
class AutoLoader
{
    const DEBUG_MODE = false;

    static public $flag = false;

    /**
     * @return string
     */
    protected static function getBasePath()
    {
        $path = '/local/php_interface/classes';

        if (isset($_SERVER['DOCUMENT_ROOT']) && !empty($_SERVER['DOCUMENT_ROOT'])) {
            return $_SERVER['DOCUMENT_ROOT'] . $path;
        }

        return self::getDefaultDocumentRoot() . $path;
    }

    /**
     * @return string
     */
    protected static function getDefaultDocumentRoot()
    {
        return realpath(__DIR__ . '/../../../');
    }

    /**
     * @param string $path
     * @param string $file
     *
     * @return string
     */
    protected static function generateFilePath($path, $file)
    {
        return str_replace('/Eatonline/', '/', sprintf('%s/%s.php', $path, str_replace('\\', '/', $file)));
    }

    /**
     * @param string $file
     */
    public static function autoLoad($file)
    {
        $path = self::getBasePath();
        $filePath = self::generateFilePath($path, $file);

        if (file_exists($filePath)) {
            if (self::DEBUG_MODE) {
                self::logToFile('Load ' . $filePath);
            }

            require_once($filePath);

        } else {
            self::$flag = true;

            if (self::DEBUG_MODE) {
                self::logToFile(('начинаем рекурсивный поиск'));
            }

            self::recursiveLoad($file, $path);
        }
    }

    /**
     * @param string $file
     * @param string $path
     */
    public static function recursiveLoad($file, $path)
    {
        if (false !== ($handle = opendir($path)) && self::$flag) {
            while (false !== ($dir = readdir($handle)) && self::$flag) {
                if (strpos($dir, '.') === false) {
                    $path2 = $path . '/' . $dir;
                    $filePath = $path2 . '/' . $file . '.php';

                    if (self::DEBUG_MODE) {
                        self::logToFile('Search ' . $file . ' in ' . $filePath);
                    }

                    if (file_exists($filePath)) {
                        if (self::DEBUG_MODE) {
                            self::logToFile('Load ' . $filePath);
                        }

                        self::$flag = false;

                        require_once($filePath);

                        break;
                    }

                    self::recursiveLoad($file, $path2, self::$flag);
                }
            }

            closedir($handle);
        }
    }

    /**
     * @param string $data
     */
    private static function logToFile($data)
    {
        $file = fopen(self::getBasePath() . '/EatonlineAutoLoad.log', 'a');

        flock($file, LOCK_EX);
        fwrite($file, date('d.m.Y H:i:s') . ': ' . $data . PHP_EOL);
        flock($file, LOCK_UN);
        fclose($file);
    }
}
