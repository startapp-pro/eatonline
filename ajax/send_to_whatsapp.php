<?
function sendToWhatsApp($orderId)
{
    $arOrderType = [
        0 => 'Доставка',
        1 => 'На вынос',
        2 => 'Бронирование',
    ];
    $arOrder = CSaleOrder::GetByID($orderId);
    $orderNumber = $arOrder['ACCOUNT_NUMBER'];
    $clientInfo = explode('|', $arOrder['ADDITIONAL_INFO']);
    $clientName = $clientInfo[0];
    $clientPhone = $clientInfo[1];
    $clientAddress = !empty($clientInfo[2]) ? $clientInfo[2] : 'На вынос';
    $clientDay = !empty($clientInfo[3]) ? $clientInfo[3] : 'сегодня';
    $clientTime = !empty($clientInfo[4]) ? $clientInfo[4] : 'как можно быстрее';
    $paySystem = CSalePaySystem::GetByID($arOrder['PAY_SYSTEM_ID'])['NAME'];
    $delivery = $arOrderType[CSaleOrderPropsValue::GetList([], ['ORDER_ID' => $orderId, 'ORDER_PROPS_ID' => 11])->Fetch()['VALUE']];
    $comment = !empty($arOrder['USER_DESCRIPTION']) ? $arOrder['USER_DESCRIPTION'] : 'Нет';
    /* получаем заказ и данные клиента */

    /* получаем корзину заказа и считаем итоговую сумму */
    $productionId = 0;
    $price = 0;
    $dishes = '';

    $arBasket = CSaleBasket::GetList([], ['ORDER_ID' => $orderId], false, false, []);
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
    /* получаем данные по заведению */
}