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

    protected function postQuery($params)
    {
        return self::_sendRequest($params, 'POST');
    }

    protected function getQuery($params)
    {
        return self::_sendRequest($params, 'GET');
    }

    private function _sendRequest($params, $method)
    {
        $curl = curl_init();

        foreach ($params as $param => $value) {
            curl_setopt($curl, $param, $value);
        }

        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);

        $response = curl_exec($curl);
        curl_close($curl);
        return json_decode($response, true);
    }
}