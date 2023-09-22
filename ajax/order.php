<? require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');
/**
 * @var $APPLICATION
 * @var $USER
 */

use Bitrix\Main\Application;

$action = $_REQUEST['action'] ? $_REQUEST['action'] : NULL;
$phone = $_REQUEST['phone'] ? $_REQUEST['phone'] : NULL;
$code = $_REQUEST['code'] ? $_REQUEST['code'] : NULL;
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
}

// Офромление заказа
if ($action == 'placeAnOrder') {

    $code = $_REQUEST['code'];

    $arGroups = $USER->GetUserGroupArray();
    $isAdmin = in_array(1, $arGroups);
    $isOperator = in_array(6, $arGroups);
    $isClient = in_array(5, $arGroups);

    if (!$isAdmin && !$isOperator && !$isClient) {
        $result = checkCode($phone, $code);
    }

    if ($result['result'] || $isAdmin || $isOperator || $isClient) {

        $phone = $_REQUEST['phone'];
        if (strpos($phone, '+') === false) {
            $phone = '+' . $phone;
        }

        $deliveryDay = $_REQUEST['deliveryDay'] == 'today' ? 'сегодня' : 'завтра';
        $deliveryTime = $_REQUEST['deliveryTime'] ? $_REQUEST['deliveryTime'] : 'Как можно быстрее';
        $name = CStringHelper::toWin($_REQUEST['name']);
        $address = CStringHelper::toWin($_REQUEST['address']);

        $orderInfo = sprintf('%s|%s|%s|%s|%s|%s',
            $name,
            $phone,
            $address,
            $deliveryDay,
            $deliveryTime,
            $_REQUEST['paymentType']
        );

        if ($USER->IsAuthorized()) {
            $userID = $USER->GetID();
        } else {
            $login = trimTelephone($_REQUEST['phone']);
            $userCreateResult = createUser($login, $name);
            $rsUser = CUser::GetByLogin($login);
            if ($arUser = $rsUser->Fetch()) {
                $userID = $arUser['ID'];
                $USER->Authorize($userID, true);
            }
        }

        $hash = $USER->GetSessionHash();
        $login = $USER->GetLogin();

        $platform = $_REQUEST['platform'] == 'mobile' ? 'mobile' : 'desktop';

        $comments = $_REQUEST['comment'];
        if ($_REQUEST['change']) {
            $comments = 'сдача ' . $_REQUEST['change'] . ', ' . $comments;
        }

        $orderType = ($_REQUEST['orderType'] == 'delivery') ? 0 : 1;

        $orderFields = array(
            'LID' => SITE_ID,
            'PERSON_TYPE_ID' => 1,
            'PAYED' => 'N',
            'CANCELED' => 'N',
            'STATUS_ID' => 'N',
            'PRICE' => CCart::getInstance()->getCart()->getPrice(),
            'CURRENCY' => 'RUB',
            'USER_ID' => $userID,
            'PAY_SYSTEM_ID' => 1,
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

        if ($isPlaceOpen) {

            $orderID = CSaleOrder::Add($orderFields);

            $arProps = [
                'CLIENT' => $name,
                'PHONE' => $phone,
                'ADDRESS' => $address,
                'PLACE' => $place['NAME'],
                'PEOPLE_NUM' => $_REQUEST['persons'],
                'ORDER_TYPE' => $orderType,
                'FOR_TIME' => $deliveryTime,
                'DEVICE' => $platform,
                'SOURCE' => $source
            ];

            COrder::getInstance()->setOrderProps($orderID, $arProps);

            CSaleBasket::OrderBasket($orderID, false, SITE_ID);
            $db_order = CSaleOrder::GetList(
                array('DATE_UPDATE' => 'DESC'),
                array('ID' => $orderID)
            );

            if ($isOperator) {
                writeToOperatorLog('CREATE ORDER', $orderID);
            }

            if ($arOrder = $db_order->Fetch()) {

                $session = Application::getInstance()->getSession();
                $session->set('orderNumber', $arOrder['ACCOUNT_NUMBER']);

                CCommunicator::sendToWhatsApp($orderID);
                // COrder::getInstance()->acceptState($orderID);

                $response = ['order' => $arOrder['ACCOUNT_NUMBER'], 'hash' => $hash, 'login' => $login];
            } else {
                $response['ERROR'] = '001';
            }
        } else {
            $response['ERROR'] = '002';
        }
    } else {
        $response['ERROR'] = '003';
    }
}

echo json_encode($response);
