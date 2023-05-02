<?php

/**
 * Провайдер данных
 * Class CCommunicator
 */
abstract class CCommunicator
{
    /**
     * Геттер куки
     * @param string $key
     *
     * @return string
     */
    public static function getCookie($key)
    {
        return $_COOKIE[$key];
    }

    /**
     * Сеттер куки
     * @param string $key
     * @param string $value
     */
    public static function setCookie($key, $value)
    {
        $_COOKIE[$key] = $value;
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
     * Обрабатывает параметр: убирает пробелы, html, проверяет подозрительные символы
     *
     * @param string $parameter
     *
     * @return bool|string
     */
    private static function checkParameter($parameter) {

        $trimmedParam = trim($parameter);
        $unShieldedParam = stripslashes($trimmedParam);
        $htmlCarvedParam = htmlspecialchars($unShieldedParam);

        // Если мы обнаружили подозрительные символы, прекращаем работу
        if (preg_match('/^(\*\<\>)/', $htmlCarvedParam)) return false;

        return $htmlCarvedParam;
    }


    /**
     * Перебирает массив параметров любой вложенности
     *
     * @param array $parameters
     *
     * @return array
     */
    private static function bypassingParameters($parameters) {
        $verifiedParameters = [];
        foreach ($parameters as $parameterName => $parameter) {
            if(is_array($parameter)) {
                $verifiedParameters[$parameterName] = self::bypassingParameters($parameter);
            } else {
                $verifiedParameters[$parameterName] = self::checkParameter($parameter);
            }
        }
        return $verifiedParameters;
    }

    /**
     * Отправляет SMS на номер $phone с текстом $message
     * @todo Заглушка
     * @param $phone
     * @param $message
     * @return array|bool
     */
    public static function sendSMS($phone, $message)
    {
        return false;
    }

    /**
     * Отправляет email на адрес $mail с заголовком $title и тектом $message
     * @param $mail
     * @param $title
     * @param $message
     */
    public static function sendEmail($mail, $title, $message)
    {
        mail(
            $mail,
            $title,
            $message,
            'From: admin@eatonline.ru'
        );
    }
}