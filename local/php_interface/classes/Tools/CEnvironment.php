<?php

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
	public static function getParam($key)
	{
		return @self::$config[$key];
	}

	/**
	 * Устанавливает параметр конфигурации
	 *
	 * @param string $key
	 * @param $value
	 */
	public static function setParam($key, $value)
	{
		self::$config[$key] = $value;
	}

	/**
	 * Проверяет, пришел ли запрос с мобильной платформы
	 *
	 * @return bool
	 */
	public static function isMobilePlatformDetected()
	{
		$mobilePlatforms = array('iphone', 'android', 'blackberry');

		foreach ($mobilePlatforms as $platform) {
			if (stristr($_SERVER['HTTP_USER_AGENT'], $platform)) {
				return true;
			}
		}

		return false;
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
     * @todo из-за запросов метод сильно негативно сказывается на скорости работы, оптимизировать либо убрать.
     * @deprecated
     * @param $CODE
     * @param $XML_ID
     * @return false|mixed|void
     */
	public static function idProperty($CODE, $XML_ID) {

        if(!CModule::IncludeModule('iblock')) {
            return;
        }
        $UserField = CIBlockPropertyEnum::GetList(array(), array("CODE"=>$CODE, "XML_ID" => $XML_ID));
        if($UserFieldAr = $UserField->GetNext()){
            return $UserFieldAr["ID"];
        } else {
            return false;
        }
    }

    /**
     * Служебный метод для отладки
     * @param $var
     * @param bool $exit
     * @return false
     */
	public static function dump($var, $exit = true) {
	    print_r('<pre>');
            var_dump($var);
        print_r('</pre>');
	    if (!$exit) die();
	    return false;
    }
}
