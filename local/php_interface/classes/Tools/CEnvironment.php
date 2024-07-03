<?php

use \Bitrix\Conversion\Internals\MobileDetect;

/**
 * Класс конфигурации и работы с окружением
 *
 * Class CEnvironment
 */
class CEnvironment
{
    /**
     * key-value хранилище различных конфигурационных констант
     *
     * @var array
     */
    private static $config = array();

    private static $mobileDetect;

    /**
     * Возвращает имя файла с инициализатором конфигурации для конкретного сайта
     *
     * @param $siteId
     * @return mixed
     */
    public static function getConfigInitializerFileNameForSite($siteId)
    {
        $dictionary = array(
            's1' => 'eatonline.php',
        );

        return isset($dictionary[$siteId]) ? $dictionary[$siteId] : $dictionary['s1'];
    }

    /**
     * Устанавливает список конфигурационных параметров
     *
     * @param array $config
     */
    public static function setConfiguration(array $config)
    {
        self::$config = $config;
    }

    /**
     * Возвращает параметр конфигурации
     *
     * @param string $key
     * @return mixed
     */
    public static function getParam(string $key)
    {
        return @self::$config[$key];
    }

    /**
     * Устанавливает параметр конфигурации
     *
     * @param string $key
     * @param $value
     */
    public static function setParam(string $key, $value)
    {
        self::$config[$key] = $value;
    }

    /**
     * Проверяет, пришел ли запрос с мобильной платформы
     *
     * @return bool
     */
    public static function isMobile()
    {
        if (!self::$mobileDetect) {
            self::$mobileDetect = new MobileDetect;
        }
        return self::$mobileDetect->isMobile();
    }

    /**
     * Запрос с устройства IOS?
     */
    public static function isIOS()
    {
        return preg_match('/iPhone|iPad|iPod/i', $_SERVER ['HTTP_USER_AGENT']);
    }

    /**
     * Проверяет, пришел ли запрос с ПК
     * @return bool
     */
    public static function isDesktop()
    {
        return !self::isMobile();
    }

    /**
     * Проверяет является ли текущий запрос AJAX-запросом
     *
     * @return bool
     */
    public static function isXmlHttpRequest()
    {
        return @$_SERVER['HTTP_X_REQUESTED_WITH'] && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    }

    /**
     * Обрабатывает параметр: убирает пробелы, html, проверяет подозрительные символы
     *
     * @param string $parameter
     *
     * @return bool|string
     */
    private static function checkParameter(string $parameter)
    {

        $trimmedParam = trim($parameter);
        $unShieldedParam = stripslashes($trimmedParam);
        $htmlCarvedParam = htmlspecialchars($unShieldedParam);

        // Если мы обнаружили подозрительные символы, прекращаем работу
        if (preg_match('/^(\*\<\>)/', $htmlCarvedParam)) return false;

        return $htmlCarvedParam;
    }


    /**
     * Перебирает массив параметров любой вложенности
     * @param $parameters
     * @return array
     */
    private static function bypassingParameters($parameters)
    {
        $verifiedParameters = [];
        foreach ($parameters as $parameterName => $parameter) {
            if (is_array($parameter)) {
                $verifiedParameters[$parameterName] = self::bypassingParameters($parameter);
            } else {
                $verifiedParameters[$parameterName] = self::checkParameter($parameter);
            }
        }
        return $verifiedParameters;
    }

    /**
     * Обрабатывает $_REQUEST
     *
     * @return array
     */
    public static function getRequest()
    {
        $data = [];
        $outputArray = [];

        empty($_REQUEST) ?: $data = $_REQUEST;

        if (is_array($data) && !empty($data)) {
            $outputArray = self::bypassingParameters($data);
        }

        if (!empty($_FILES)) {
            foreach ($_FILES as $fileName => $file) {
                $outputArray[$fileName] = $file;
            }
        }
        return $outputArray;
    }

    /**
     * @param $CODE
     * @param $XML_ID
     * @return false|mixed|void
     * @deprecated
     * @todo из-за запросов метод сильно негативно сказывается на скорости работы, оптимизировать либо убрать.
     */
    public static function idProperty($CODE, $XML_ID)
    {

        if (!CModule::IncludeModule('iblock')) {
            return;
        }
        $UserField = CIBlockPropertyEnum::GetList(array(), array("CODE" => $CODE, "XML_ID" => $XML_ID));
        if ($UserFieldAr = $UserField->GetNext()) {
            return $UserFieldAr["ID"];
        } else {
            return false;
        }
    }

    /**
     * Геттер куки
     * @param string $key
     *
     * @return string
     */
    public static function getCookie(string $key)
    {
        return $_COOKIE[$key];
    }

    /**
     * Сеттер куки
     * @param string $key
     * @param string $value
     */
    public static function setCookie(string $key, string $value)
    {
        $_COOKIE[$key] = $value;
    }

    public static function redirect301($link = null)
    {
        $link = $link ? $link : self::getParam('fullSiteLink');
        header('HTTP/1.1 301 Moved Permanently');
        header('Location: ' . $link);
        exit();
    }

    public static function adminDump($var, $exit = true)
    {
        global $USER;
        if (!$USER->isAdmin()) {
            return;
        }
        self::dump($var, $exit);
    }

    /**
     * Делает лог в файл
     * @param $tag
     * @param $string
     * @param $filename
     */
    public static function log($tag, $string, $filename = '/CEnvironmentLog.txt')
    {
        define("LOG_FILENAME", $_SERVER["DOCUMENT_ROOT"] . $filename);
        AddMessage2Log($string, $tag);
    }

    /**
     * Кеширует данные метода, возвращает результат
     * @param $cacheId
     * @param $object
     * @param $method
     * @param array $arParams
     * @param int $timeSeconds
     * @return array|mixed
     */
    public static function getResultCache($cacheId, $object, $method, $arParams = [], $timeSeconds = 86400)
    {
        $result = [];
        $obCache = new CPHPCache();
        $cachePath = '/' . SITE_ID . '/' . $cacheId;
        if (self::isF5Refresh()) $obCache->CleanDir($cachePath); // При ctrl + F5 кеш очищается!
        if ($obCache->InitCache($timeSeconds, $cacheId, $cachePath)) {
            $vars = $obCache->GetVars();
            $result = $vars['data'];
            $result['cached'] = true;
        } elseif ($obCache->StartDataCache()) {
            $result = $object->$method($arParams);
            $result['cached'] = false;
            $obCache->EndDataCache(['data' => $result]);
        }
        return $result;
    }

    /**
     * Редирект после автризации пользователя в lk
     * @param $arUser
     */
    public static function OnAfterUserAuthorizeHandler($arUser)
    {
        //if (!defined('ADMIN_SECTION')) LocalRedirect('/lk/');
    }
}
