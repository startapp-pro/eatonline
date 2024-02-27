<?php

use Bitrix\Main\ArgumentException;

/**
 * Провайдер сообщений
 * Class CCommunicator
 */
class CCommunicator extends CApi
{
    const FIREBASE_TOKEN = 'AAAATWuiK-M:APA91bGIcns7FxaeJPJTI7qC4A7TvWaN-_mKXGj-cdWrKtcAVDvt7alnEwcq5RyWx9RjDiet78SWEB7TbMmdzXoI8iFWD7rNXjsC0z-B65PlFpxKeSHLi19p3AGROdhqsymyrpIluSH7';
    const FIREBASE_API_KEY = 'AlzaSyCsEmlCrD9Gpv-RJUao5DJTplo7jSEMfXY';

    private static function delay($repeats)
    {
        if ($repeats < 4) {
            $delay = 30;
        } elseif ($repeats == 4) {
            $delay = 300;
        } else {
            $delay = 86400;
        }
        return $delay;
    }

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

    public static function checkCode()
    {
        return false;
    }

    /**
     * Отправялет заказ на whatsApp
     * @todo проверить
     * @param $orderID
     * @throws ArgumentException
     */
    public static function sendToWhatsApp($orderID)
    {
        $arOrderType = [
            0 => 'Доставка',
            1 => 'На вынос',
            2 => 'Бронирование',
        ];
        $arOrder = CSaleOrder::GetByID($orderID);
        $orderNumber = $arOrder['ACCOUNT_NUMBER'];
        $clientInfo = explode('|', $arOrder['ADDITIONAL_INFO']);
        $clientName = $clientInfo[0];
        $clientPhone = $clientInfo[1];
        $clientAddress = !empty($clientInfo[2]) ? $clientInfo[2] : 'На вынос';
        $clientDay = !empty($clientInfo[3]) ? $clientInfo[3] : 'сегодня';
        $clientTime = !empty($clientInfo[4]) ? $clientInfo[4] : 'как можно быстрее';
        $paySystem = CSalePaySystem::GetByID($arOrder['PAY_SYSTEM_ID'])['NAME'];
        $delivery = $arOrderType[CSaleOrderPropsValue::GetList([], ['ORDER_ID' => $orderID, 'ORDER_PROPS_ID' => 11])->Fetch()['VALUE']];
        $comment = !empty($arOrder['USER_DESCRIPTION']) ? $arOrder['USER_DESCRIPTION'] : 'Нет';
        /* получаем заказ и данные клиента */

        /* получаем корзину заказа и считаем итоговую сумму */
        $productionId = 0;
        $price = 0;
        $dishes = '';

        $arBasket = CSaleBasket::GetList([], ['ORDER_ID' => $orderID], false, false, []);
        while ($arRes = $arBasket->Fetch()) {
            $productionId = $arRes['PRODUCT_ID'];
            $dishes .= $arRes['NAME'] . ' x' . intval($arRes['QUANTITY']) . ', ';
            $price += intval($arRes['PRICE']) * intval($arRes['QUANTITY']);
        }

        $dishes = substr($dishes, 0, -1);
        /* получаем корзину заказа и считаем итоговую сумму */

        /* получаем данные по заведению */
        $res = CIBlockElement::GetList([], ['IBLOCK_ID' => 4, 'ID' => $productionId], false, false, ['ID', 'PROPERTY_DISH_PLACE']);
        if ($arRes = $res->Fetch()) {
            $placeId = $arRes['PROPERTY_DISH_PLACE_VALUE'];

            $res = CIBlockElement::GetList([], ['IBLOCK_ID' => 5, 'ID' => $placeId], false, false, ['ID', 'NAME', 'PROPERTY_PLACE_ADMIN_WHATSAPP']);
            if ($arRes = $res->Fetch()) {
                if (!empty($arRes['PROPERTY_PLACE_ADMIN_WHATSAPP_VALUE'])) {
                    $phone = preg_replace("/[^0-9]/", '', $arRes['PROPERTY_PLACE_ADMIN_WHATSAPP_VALUE']);
                    $url = 'https://api.1msg.io/LOK493479430/sendTemplate';
                    $token = '6d3TZkhO1oRi43ptBnpzX4t8tW1JPiWI';
                    $params = [
                        [
                            'type' => 'body',
                            'parameters' => [
                                [
                                    'type' => 'text',
                                    'text' => $orderNumber
                                ],
                                [
                                    'type' => 'text',
                                    'text' => $delivery
                                ],
                                [
                                    'type' => 'text',
                                    'text' =>  $clientTime . ', ' . $clientDay. ', в ресторан ' . $arRes['NAME']
                                ],
                                [
                                    'type' => 'text',
                                    'text' => $dishes
                                ],
                                [
                                    'type' => 'text',
                                    'text' => strval($price)
                                ],

                                [
                                    'type' => 'text',
                                    'text' => $paySystem
                                ],
                                [
                                    'type' => 'text',
                                    'text' => $clientName . ' ' . $clientPhone
                                ],
                                [
                                    'type' => 'text',
                                    'text' => $clientAddress
                                ],
                                [
                                    'type' => 'text',
                                    'text' => $comment
                                ]
                            ]
                        ]
                    ];

                    $data = \Bitrix\Main\Web\Json::encode([
                        'token' => $token,
                        'template' => 'new_order_notif',
                        'language' => [
                            'policy' => 'deterministic',
                            'code' => 'ru'
                        ],
                        'namespace' => 'fd4cfbb8_371e_4a46_85c2_44e37d49aa1c',
                        'params' => $params,
                        'phone' => $phone
                    ]);

                    $retryCount = 0;

                    retry:
                    $retryCount++;

                    $curl = curl_init($url);
                    curl_setopt($curl, CURLOPT_URL, $url);
                    curl_setopt($curl, CURLOPT_POST, 1);
                    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
                    $response = curl_exec($curl);
                    curl_close($curl);

                    $jsonResponse = json_decode($response, true);
                    $text = $orderNumber . ': ' . ($jsonResponse['sent'] ? $jsonResponse['description'] : $jsonResponse['error']['message']) . PHP_EOL;

                    file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/whatsappApiLog.txt', $text, FILE_APPEND);

                    if ($jsonResponse['sent'] == false && $retryCount < 5) {
                        goto retry;
                    }
                }
            }
        }
    }

    /**
     * Отправяет пуш черезе сервис FireBase
     * @param string $deviceToken
     * @param string $title
     * @param string $message
     * @return mixed
     */
    public static function sendFirebasePush(string $deviceToken, string $title, string $message = '')
    {
        $headers = [
            sprintf('Authorization: Bearer %s', self::FIREBASE_TOKEN),
            'Content-Type:application/json',
        ];

        $post = [
            'notification' => [
                'title' => iconv('WINDOWS-1251', 'UTF-8', $title),
                'body' => iconv('WINDOWS-1251', 'UTF-8', $message)
            ],
            'to' => $deviceToken
        ];

        return self::postQuery([
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_URL => 'https://fcm.googleapis.com/fcm/send',
            CURLOPT_POSTFIELDS => json_encode($post)
        ]);
    }

    /**
     * Отправяет пуш черезе сервис FireBase на новый API
     * @param string $deviceToken
     * @param string $title
     * @param string $message
     * @return mixed
     */
    public function sendFirebasePushNew(string $deviceToken, string $title, string $message)
    {
        $headers = [
            sprintf('Authorization: Bearer %s', self::FIREBASE_TOKEN),
            'Content-Type:application/json',
        ];

        return self::postQuery([
            CURLOPT_URL => 'https://fcm.googleapis.com/v1/projects/eatonline-1077/messages:send',
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_POSTFIELDS => json_encode([
                'message' => [
                    'token' => $deviceToken,
                    'notification' =>[
                        'title' => $title,
                        'body' => $message
                    ]
                ],
            ])
        ]);
    }

    /**
     * Отправляет email на адрес $mail с заголовком $title и тектом $message
     * @param $to
     * @param $title
     * @param $message
     * @return bool
     */
    public static function sendEmail($to, $title, $message)
    {
        $from = "admin@eatonline.ru";

        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=WIN1251\r\n";
        $headers .= "From: $from \r\n";

        return mail(
            $to,
            $title,
            $message,
            $headers
        );
    }
}