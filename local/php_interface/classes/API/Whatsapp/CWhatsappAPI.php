<?php


use Bitrix\Main\ArgumentException;
use Bitrix\Main\Web\Json;
use Bitrix\Sale\Order;

class CWhatsappAPI
{
    private const TOKEN = '6d3TZkhO1oRi43ptBnpzX4t8tW1JPiWI';
    private const API_URL = 'https://api.1msg.io/LOK493479430/sendTemplate';
    private const TRIES_COUNT = 5;
    private const ORDER_TYPES = [
            0 => 'Доставка',
            1 => 'На вынос',
            2 => 'Бронирование',
        ];

    /**
     * Отправялет сообщение о новом заказе
     * @param Order $order
     * @param $fields
     * @return bool
     */
    public static function sendOrderMessage(Order $order, $fields)
    {
        $orderNumber = $order->getField('ACCOUNT_NUMBER');

        // $processlink = COrder::getInstance()->formatLinkForChangeOrder($order->getId(), 'process');
        // $cancelLink = COrder::getInstance()->formatLinkForChangeOrder($order->getId(), 'cancel');

        $params = [
            [
                'type' => 'body',
                'parameters' => [
                    [
                        'type' => 'text',
                        'text' => strval($orderNumber)
                    ],
                    [
                        'type' => 'text',
                        'text' => self::ORDER_TYPES[$fields['ORDER_TYPE']]
                    ],
                    [
                        'type' => 'text',
                        'text' =>  $fields['CLIENT_TIME'] . ', ' . $fields['CLIENT_DAY']. ', в ресторан ' . $fields['PLACE_NAME']
                    ],
                    [
                        'type' => 'text',
                        'text' => $fields['DISHES']
                    ],
                    [
                        'type' => 'text',
                        'text' => strval($fields['PRICE'])
                    ],
                    [
                        'type' => 'text',
                        'text' => $fields['PAY_SYSTEM']
                    ],
                    [
                        'type' => 'text',
                        'text' => $fields['CLIENT_NAME'] . ' ' . $fields['CLIENT_PHONE']
                    ],
                    [
                        'type' => 'text',
                        'text' => $fields['CLIENT_ADDRESS'] ? $fields['CLIENT_ADDRESS'] : 'На вынос'
                    ],
                    [
                        'type' => 'text',
                        'text' => $fields['COMMENT'] ? $fields['COMMENT'] : 'Нет'
                    ],
                    /*
                    [
                        'type' => 'link',
                        'text' => $processlink
                    ],
                    [
                        'type' => 'link',
                        'text' => $cancelLink
                    ]
                    */
                ]
            ]
        ];

        return self::tryToSend($fields['PLACE_WHATSAPP'], $params, 'new_order_notif');
    }

    /**
     * Отправялет уведомление об измененном комментарии заказа
     * @param $phone
     * @param $fields
     * @return bool
     */
    public static function sendCommentChange($phone, $fields)
    {
        $orderNumber = $fields['ORDER_NUMBER'];
        $params = [
            [
                'type' => 'body',
                'parameters' => [
                    [
                        'type' => 'text',
                        'text' => strval($orderNumber)
                    ],
                    [
                        'type' => 'text',
                        'text' => strval($fields['NEW_COMMENT'])
                    ]
                ]
            ]
        ];

        return self::tryToSend($phone, $params, 'comment_change');
    }

    /**
     * Пробует отправить сообщение с количеством попыток TRIES_COUNT
     * @param $phone
     * @param $params
     * @param $template
     * @return bool
     */
    public static function tryToSend($phone, $params, $template)
    {
        try {
            $data = Json::encode([
                'token' => self::TOKEN,
                'template' => $template,
                'language' => [
                    'policy' => 'deterministic',
                    'code' => 'ru'
                ],
                'namespace' => 'fd4cfbb8_371e_4a46_85c2_44e37d49aa1c',
                'params' => $params,
                'phone' => $phone
            ]);

            for ($retryCount = 0; $retryCount < self::TRIES_COUNT; $retryCount++) {

                $response = self::requestToWhatsApp($data);

                $text = $phone . ': ' . ($response['sent'] ? $response['description'] : $response['error']['message']) . PHP_EOL;
                file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/whatsappApiLog.txt', $text, FILE_APPEND);

                if ($response['sent']) {
                    return true;
                }
            }

        } catch (ArgumentException $e) {
            file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/whatsappApiLog.txt', $e->getMessage(), FILE_APPEND);
        }
        return false;
    }

    /**
     * Отправялет запрос
     * @param $data
     * @return mixed
     */
    public static function requestToWhatsApp($data)
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, self::API_URL);
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        $response = curl_exec($curl);
        curl_close($curl);

        return json_decode($response, true);
    }
}