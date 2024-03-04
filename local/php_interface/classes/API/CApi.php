<?php


class CApi
{
    protected $headers = [];

    /**
     * CApi constructor
     */
    public function __construct()
    {
    }

    public static function postQuery($params)
    {
        return self::sendRequest($params, 'POST');
    }

    public static function getQuery($params)
    {
        return self::sendRequest($params, 'GET');
    }

    public static function sendRequest($params, $method)
    {
        $curl = curl_init();

        foreach ($params as $param => $value) {
            curl_setopt($curl, $param, $value);
        }

        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, $method);

        $response = curl_exec($curl);
        curl_close($curl);
        if ($response === false) {
            die('Curl failed: ' . curl_error($curl));
        }
        return json_decode($response, true);
    }
}