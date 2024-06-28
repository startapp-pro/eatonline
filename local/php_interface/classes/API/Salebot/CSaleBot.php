<?php


class CSaleBot extends CApi
{
    /**
     * @var self
     */
    protected static $instance = null;

    private const API_KEY = 'f2909770008500cc19026d1eb4efb8d9';
    private const API_URL = 'https://chatter.salebot.pro/api/';

    /**
     * @return self
     */
    public static function getInstance()
    {
        if (is_null(self::$instance)) {

            self::$instance = new self();
        }

        return self::$instance;
    }

    private function send(array $params)
    {
        $url = sprintf('%s%s/message', self::API_URL, self::API_KEY);
//        CFG::dump($params);
        return self::sendRequest([
            CURLOPT_URL => $url,
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_POSTFIELDS => json_encode($params),
        ],'POST');
    }

    public function sendMessage($chatID, $text)
    {
        return $this->send([
            'client_id' => $chatID,
            'message' => $text
        ]);
    }
}