<? require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');
/**
 * @var $APPLICATION
 * @var $USER
 */

define("NO_KEEP_STATISTIC", "Y");
define("NO_AGENT_STATISTIC","Y");
define("NOT_CHECK_PERMISSIONS", true);

use Bitrix\Main\Application;
use Bitrix\Sale\Order;

$request = Application::getInstance()->getContext()->getRequest();

$action = $request->get('action') ? $request->get('action') : NULL;
$phone  = $request->get('phone')  ? $request->get('phone')  : NULL;
$code   = $request->get('code')   ? $request->get('code')   : NULL;

$response = [];
$result = [];

// Запрос SMS кода
if ($action == 'getSMSCode' && $phone) {

    if (preg_match("/^((8|\+7)[\- ]?)?(\(?\d{3}\)?[\- ]?)?[\d\- ]{7,10}$/", $phone)) {

        $needToCheckSMS = $USER->IsAdmin();

        $result = sentCheckingCode($phone, $needToCheckSMS);
        $response['status'] = 'success';
        $response['phone'] = $phone;
    } else {
        $response['error'] = 'phone number was entered incorrectly';
    }
    echo json_encode($response);
}

if ($action == 'checkCode' && $code) {

    // @todo возможно, алгоритм стоит пересмотреть
    $result = checkCode($phone, $code);

    if ($result['result']) {
        $response['status'] = 'success';
        unset($_SESSION['CODE']);
    } else {
        $response['status'] = 'error';
        $response['error'] = false;
    }
    echo json_encode($response);
}

if ($action == 'getUserOrders') {

    $APPLICATION->IncludeComponent(
        'eatonline:orders.list',
        'mobile',
        [
            'IBLOCK_TYPE' => 'news',
            'CACHE_TYPE' => 'A',
            'CACHE_TIME' => '36000000',
            'CACHE_FILTER' => 'N',
            'CACHE_GROUPS' => 'Y',
            'FIELD_CODE' => [
                0 => 'CODE',
                1 => 'NAME',
                2 => 'PREVIEW_PICTURE',
                3 => 'DETAIL_PICTURE',
            ],
            'PROPERTY_CODE' => [
                'PLACE_TYPE',
                'PLACE_KITCHENS',
                'PLACE_ADRESS',
                'PLACE_FREE_DELIVERY_FROM',
                'PLACE_DELIVERY_PRICE',
                'PLACE_WORK_TIME_TEXT',
                'PLACE_INTERRIORS_WSIGN',
                'PLACE_ZONES_INFO',
                'PLACE_DELIVERY',
                'PLACE_TAKEAWAY',
                'PLACE_SCHEME',
                'PLACE_MFIRST_PAGE',
                'PLACE_COURIER_CARD'
            ],
        ]
    );
}

if ($action == 'getUserOrder' && $orderNumber = $request->get('orderNumber')) {

    $APPLICATION->IncludeComponent(
        'eatonline:order',
        'mobile',
        [
            'ORDER_NUMBER' => $orderNumber,
            'CACHE_TYPE' => 'A',
            'CACHE_TIME' => '36000000',
            'CACHE_FILTER' => 'N',
            'CACHE_GROUPS' => 'Y',
            'FIELD_CODE' => [
                0 => 'CODE',
                1 => 'NAME',
                2 => 'PREVIEW_PICTURE',
                3 => 'DETAIL_PICTURE',
            ],
            'PROPERTY_CODE' => [
                'PLACE_TYPE',
                'PLACE_KITCHENS',
                'PLACE_ADRESS',
                'PLACE_FREE_DELIVERY_FROM',
                'PLACE_DELIVERY_PRICE',
                'PLACE_WORK_TIME_TEXT',
                'PLACE_INTERRIORS_WSIGN',
                'PLACE_ZONES_INFO',
                'PLACE_DELIVERY',
                'PLACE_TAKEAWAY',
                'PLACE_SCHEME',
                'PLACE_MFIRST_PAGE',
                'PLACE_COURIER_CARD'
            ],
        ]
    );
}

// Повторить заказ
if ($action == 'repeatOrder') {
    if ($USER->isAuthorized()) {
        if ($orderNumber = $request->get('orderNumber')) {
            if ($response = COrder::getInstance()->repeatOrder($orderNumber)) {
                if (empty($response['error'])) {
                    $response['success'] = 'Y';
                }
            } else {
                $response['error'] = 'Error of repeating order';
            }
        } else {
            $response['error'] = 'Order number does not exist';
        }
    } else {
        $response['error'] = 'User is not authorized';
    }
    echo json_encode($response);
}

// Офромление заказа
if ($action == 'placeAnOrder') {

    $isAdmin = CUserHelper::getInstance()->isUserAdmin();
    $isOperator = CUserHelper::getInstance()->isUserOperator();
    $isClient = CUserHelper::getInstance()->isUserClient();

    if (!$isAdmin && !$isOperator && !$isClient) {
        $result = checkCode($phone, $code);
    }

    if ($result['result'] || $isAdmin || $isOperator || $isClient) {

        $name = CStringHelper::toWin($request->get('name'));
        $address = CStringHelper::toWin($request->get('address'));
        $deliveryDay = $request->get('deliveryDay') == 'today' ? 'сегодня' : 'завтра';
        $deliveryTime = $request->get('deliveryTime') ? $request->get('deliveryTime') : 'Как можно быстрее';
        $paySystemID = intval($request->get('paymentType'));
        $comments = strval($request->get('comment'));
        $platform = CEnvironment::isMobile() ? 'mobile' : 'desktop';
        $orderType = $request->get('orderType') == 'delivery' ? 0 : 1;
        $persons = $request->get('persons');
        $orderPrice = CCart::getInstance()->getCart()->getPrice();
        
        if (empty($paySystemID) || IS_NULL($paySystemID)) $paySystemID = 1;

        if ($USER->IsAuthorized()) {
            $userID = $USER->GetID();
            $login = $USER->GetLogin();
        } else {
            $login = trimTelephone($phone);
            $userCreateResult = createUser($login, $name);
            $rsUser = CUser::GetByLogin($login);
            if ($arUser = $rsUser->Fetch()) {
                $userID = $arUser['ID'];
                $USER->Authorize($userID, true);
            }
        }

        if (strpos($phone, '+') === false) {
            $phone = '+' . $phone;
        }

        $orderInfo = sprintf('%s|%s|%s|%s|%s|%s',
            $name,
            $phone,
            $address,
            $deliveryDay,
            $deliveryTime,
            $paySystemID
        );

        $orderFields = array(
            'LID' => SITE_ID,
            'PERSON_TYPE_ID' => 1,
            'PAYED' => 'N',
            'CANCELED' => 'N',
            'STATUS_ID' => 'N',
            'PRICE' => $orderPrice,
            'CURRENCY' => 'RUB',
            'USER_ID' => $userID,
            'PAY_SYSTEM_ID' => $paySystemID,
            'PRICE_DELIVERY' => 0.00,
            'DISCOUNT_VALUE' => 0.00,
            'TAX_VALUE' => 0.00,
            'AFFILIATE_ID' => $orderType,
            'USER_DESCRIPTION' => CStringHelper::toWin($comments),
            'ADDITIONAL_INFO' => $orderInfo
        );

        $COOKIE_SOURCE = $APPLICATION->get_cookie('SOURCE');

        $source = false;
        if ($_SESSION['SOURCE']) {
            $source = $_SESSION['SOURCE'];
        } elseif ($COOKIE_SOURCE) {
            $source = $COOKIE_SOURCE;
            $APPLICATION->set_cookie('SOURCE', false, time() + 60 * 60 * 24 * 30 * 12 * 2, '', $_SERVER['HTTP_HOST']);
        }

        $place = CPlace::getInstance()->getPlaceByID(CCart::getInstance()->getCurrentPlaceID());

        $isPlaceOpen = CPlaceHelper::isPlaceOpen($place['PROPERTIES']['PLACE_OPEN_HOUR']['VALUE'], $place['PROPERTIES']['PLACE_CLOSE_HOUR']['VALUE'], $place['PROPERTIES']['PLACE_WORK_TIME']['VALUE']);
        $placeWithoutOnlineOrders = $place['PROPERTIES']['PLACE_WITHOUT_ONLINE']['VALUE'];

        if ($isPlaceOpen && !$placeWithoutOnlineOrders) {

            $basket = CCart::getInstance()->getCart();

            $dishesIDs = [];
            $dishesString = '';

            $orderID = CSaleOrder::Add($orderFields);

            if ($order = Order::load($orderID)) {

                $arProps = [
                    'CLIENT' => $name,
                    'PHONE' => $phone,
                    'ADDRESS' => $address,
                    'PLACE' => $place['NAME'],
                    'PLACE_ID' => $place['ID'],
                    'PEOPLE_NUM' => $persons,
                    'ORDER_TYPE' => $orderType,
                    'FOR_TIME' => $deliveryTime,
                    'DEVICE' => $platform,
                    'SOURCE' => $source
                ];

                COrder::getInstance()->setOrderProps($order, $arProps);
                CSaleBasket::OrderBasket($orderID, false, SITE_ID);

                if ($isOperator) {
                    writeToOperatorLog('CREATE ORDER', $orderID);
                }

                $session = Application::getInstance()->getSession();
                $session->set('orderNumber', $order->getField('ACCOUNT_NUMBER'));

                $i = 0;
                foreach ($basket as $basketItem) {
                    $dishesIDs[] = $basketItem->getField('PRODUCT_ID');
                    // Формирование строки с названиями для сообщения в whatsapp:
                    $isLastDish = count($basket) == $i + 1; // Если блюдо последнее - ставим точку, иначе запятую
                    $dishesString .= sprintf('%s x%s%s', $basketItem->getField('NAME'), intval($basketItem->getQuantity()), $isLastDish ? '.' : ', ');
                    $i++;
                }

                $messageFields = [
                    'PLACE_NAME'        => $place['NAME'],
                    'PLACE_WHATSAPP'    => preg_replace("/[^0-9]/", '', $place['PROPERTIES']['PLACE_ADMIN_WHATSAPP']['VALUE']),
                    'ORDER_TYPE'        => $orderType,
                    'CLIENT_TIME'       => $deliveryTime,
                    'CLIENT_DAY'        => $deliveryDay,
                    'DISHES'            => $dishesString,
                    'PRICE'             => $orderPrice,
                    'PAY_SYSTEM'        => CSalePaySystem::GetByID($paySystemID)['NAME'], // @todo разобраться с системами оплаты
                    'CLIENT_NAME'       => $name,
                    'CLIENT_PHONE'      => $phone,
                    'CLIENT_ADDRESS'    => $address,
                    'COMMENT'           => $orderFields['USER_DESCRIPTION'],
                ];

                // Если у заведения зарегистрирован ID чата телеграмм - отправляем уведомление о новом заказе
                if ($place['PROPERTIES']['PLACE_TELEGRAM']['VALUE']) {
                    // Пробуем отправить сообщение в telegram
                    $telegramResponse = CTelegramAPI::getInstance()->askAboutNewOrder($place['PROPERTIES']['PLACE_TELEGRAM']['VALUE'], $order, $messageFields);
                }

                if (!$telegramResponse['ok']) {
                    // Если в telegram не улетело - пишем в whatsapp
                    CWhatsappAPI::sendOrderMessage($order, $messageFields);
                }

                // Увеличение рейтинга заказанных товаров
                $dishes = CDishes::getInstance()->getDishes(['ID' => $dishesIDs]);
                CDishes::getInstance()->increaseDishesRating($dishes);

                $response = ['order' => $order->getField('ACCOUNT_NUMBER'), 'login' => $login];
            } else {
                $response['ERROR'] = '001'; // Ошибка оформления
            }
        } else {
            $response['ERROR'] = '002'; // Заведение закрыто
        }
    } else {
        $response['ERROR'] = '003'; // Неправильно введен SMS код
    }
    echo json_encode($response);
}

