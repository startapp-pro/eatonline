<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
CModule::IncludeModule("iblock");

function delayForRepeats($repeats)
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


switch ($_REQUEST["req"]) {

    case "sent_code":
        $result = sentCheckingCode($_REQUEST["phone"]);
        echo "sented";

        break;
    case "check_code":
        global $USER;
        $arGroups = $USER->GetUserGroupArray();
        $isAdmin = in_array(1, $arGroups);
        $isOperator = in_array(6, $arGroups);
        $isClient = in_array(5, $arGroups);

        if (!$isAdmin && !$isOperator && !$isClient) {
            $result = checkCode($_REQUEST['phone'], $_REQUEST['code']);
        }

        if ($result["result"] || $isAdmin || $isOperator || $isClient) {
            $orderProperties = currentBasketProperties();

            $phone = $_REQUEST["phone"];
            if (strpos($phone, '+') === false) {
                $phone = "+" . $phone;
            }

            $orderInfo = $_REQUEST["name"] . "|" . $phone . "|" . $_REQUEST["address"] . "|" . $_REQUEST["time"] . "|" . $_REQUEST["payment"];

            if ($USER->IsAuthorized()) {
                $userID = $USER->GetID();
            } else {
                $login = trimTelephone($_REQUEST["phone"]);
                $userCreateResult = createUser($login, iconvStr($_REQUEST["name"]));
                $rsUser = CUser::GetByLogin($login);
                if ($arUser = $rsUser->Fetch()) {
                    $userID = $arUser["ID"];
                    $USER->Authorize($userID, true);
                }
            }

            $hash = $USER->GetSessionHash();
            $login = $USER->GetLogin();

            $platform = "desktop";
            if ($_REQUEST["platform"] == "mobile") {
                $platform = $_REQUEST["platform"];
            }

            $comments = $_REQUEST['comments'];
            if ($_REQUEST['change']) {
                $comments = "сдача " . $_REQUEST['change'] . ", " . $comments;
            }

            $orderFields = array(
                "LID" => SITE_ID,
                "PERSON_TYPE_ID" => 1,
                "PAYED" => "N",
                "CANCELED" => "N",
                "STATUS_ID" => "N",
                "PRICE" => $orderProperties["total_price"],
                "CURRENCY" => "RUB",
                "USER_ID" => $userID,
                "PAY_SYSTEM_ID" => 1,
                "PRICE_DELIVERY" => 0.00,
                "DISCOUNT_VALUE" => 0.00,
                "TAX_VALUE" => 0.00,
                "AFFILIATE_ID" => $_REQUEST['type'],
                "USER_DESCRIPTION" => iconvStr($comments),
                "ADDITIONAL_INFO" => iconvStr($orderInfo)
            );

            global $APPLICATION;
            $COOKIE_SOURCE = $APPLICATION->get_cookie("SOURCE");

            if ($_SESSION["SOURCE"]) {
                $source = $_SESSION["SOURCE"];
            } elseif ($COOKIE_SOURCE) {
                $source = $COOKIE_SOURCE;
                $APPLICATION->set_cookie("SOURCE", false, time() + 60 * 60 * 24 * 30 * 12 * 2, "", $_SERVER['HTTP_HOST']);
            }

            $ORDER_ID = CSaleOrder::Add($orderFields);

            $arProps = [
                'CLIENT' => iconvStr($_REQUEST['name']),
                'PHONE' => $phone,
                'ADDRESS' =>iconvStr($_REQUEST['address']),
                'PLACE' => getPlace($orderProperties["place"]),
                'PEOPLE_NUM' => $_REQUEST['persons'],
                'ORDER_TYPE' => $_REQUEST['type'],
                'FOR_TIME' => $_REQUEST['time'],
                'DEVICE' => $platform,
                'SOURCE' => $source
            ];

            setProps($ORDER_ID, $arProps);

            CSaleBasket::OrderBasket($ORDER_ID, false, SITE_ID);
            $db_order = CSaleOrder::GetList(
                array("DATE_UPDATE" => "DESC"),
                array("ID" => $ORDER_ID)
            );

            if ($isOperator) {
                writeToOperatorLog("CREATE ORDER", $ORDER_ID);
            }

            if ($arOrder = $db_order->Fetch()) {
                require_once('send_to_whatsapp.php');
                sendToWhatsApp($ORDER_ID);

                echo json_encode(array("order" => $arOrder["ACCOUNT_NUMBER"], "hash" => $hash, "login" => $login));
            } else {
                echo "error";
            }
        } else {
            echo "wrong";
        }
        break;
}

function setProps($orderId, $arProps)
{
    $order = \Bitrix\Sale\Order::load($orderId);

    $propertyCollection = $order->getPropertyCollection();
    foreach ($propertyCollection as $propertyObj) {
        foreach ($arProps as $code => $value) {
            if ($propertyObj->getField('CODE') == $code) {
                $propertyObj->setValue($value);
            }
        }
    }

    $order->save();
}

function getPlace($orderId)
{
    $res = CIBlockElement::GetByID($orderId);
    if ($arRes = $res->GetNext())
        return $arRes['NAME'];
}

function iconvStr($string)
{
    $result = iconv('UTF-8', 'WINDOWS-1251', $string);
    return $result;
}