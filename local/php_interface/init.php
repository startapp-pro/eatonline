<?

use Bitrix\Main;

ini_set('session.cookie_domain', '.eatonline.ru' );
$path = $_SERVER['DOCUMENT_ROOT'];
// Bootstrap
require_once __DIR__ . '/bootstrap.php';

include_once($path."/func/system.php");
include_once($path."/func/notifications.php");
include_once($path."/func/city_functions.php");
include_once($path."/func/mobility.php");
include_once($path."/func/orders.php");
include_once($path."/func/places.php");
include_once($path."/func/dishes.php");
include_once($path."/func/adverts.php");
include_once($path."/func/auth.php");
include_once($path."/func/order_email.php");
include_once($path."/func/reviews.php");


if (isset ($_GET['type'])){
    switch ($_GET['type']) {
        case 'pda':
            setcookie('siteType', 'pda', time()+3600*24*30,'/');
            define('siteType','pda');
            break;
        case 'special':
            setcookie('siteType', 'special', time()+3600*24*30,'/');
            define('siteType','special');
            break;
        default:
            setcookie('siteType', 'original', time()+3600*24*30,'/');
            define('siteType','original');
    }
} else {
    $checkType='';
    if (isset($_COOKIE['siteType'])) $checkType=$_COOKIE['siteType'];
    switch ($checkType) {
        case 'pda':
            define('siteType','pda');
            break;
        case 'special':
            define('siteType','special');
            break;
        default:
            define('siteType','');
    }
}

AddEventHandler("sale", "OnSalePayOrder", ['COrder', 'orderPayed']);
/*
Main\EventManager::getInstance()->addEventHandler(
    'sale',
    'OnSaleStatusOrderChange',
    ['COrder', 'changeTime']
);
*/
AddEventHandler("sale", "OnSaleStatusOrderChange", "orderStatusChangeNotify");
function orderStatusChangeNotify($order, $val, $oldVal) {

    $ID = $order->getId();
    $db_order = CSaleOrder::GetList(
        array("DATE_UPDATE" => "DESC"),
        array("ID" => $ID)
    );

    if ($arOrder = $db_order->Fetch()) {
        $orderNum = $arOrder["ACCOUNT_NUMBER"];
        $deviceToken = $arOrder["COMMENTS"];
        if ($arOrder["USER_ID"] == "35") {
            $deviceType = "ios";
        } elseif ($arOrder["USER_ID"] == "34") {
            $deviceType = "android";
        }

        if ($val == "F") {
            $ordersForBonusCount = getUserOrdersForBonusCount($arOrder["USER_ID"]);
            $rsUser = CUser::GetByID($arOrder["USER_ID"]);
            $arUser = $rsUser->Fetch();
            if (in_array(5, CUser::GetUserGroup($arOrder["USER_ID"]))) {
                if ($ordersForBonusCount == 1) {
                    send_sms($arUser["LOGIN"], utf("Кэшбэк 10% при следующем заказе. Подробности на EATonline.ru/cashback"));
                } elseif ($ordersForBonusCount == 0) {
                    $cashbackValue = getCashbackValue($ID);
                    $cashbackText = "Ваш КЭШБЭК за пятый заказ составляет ".$cashbackValue." руб. EATonline.ru/cashback";
                    send_sms($arUser["LOGIN"], utf($cashbackText));
                    writeToLog("SEND CASHBACK SMS", "userPhone: ".$arUser["LOGIN"].", cashbackValue: ".$cashbackValue);
                }
            }

        }
    }

    if (CUserHelper::getInstance()->isUserAdmin()) {
        return;
    }

    $phone = trimTelephone(getOrderPropValue($ID, 3));

    $operatorPhone = "+".getOperatorPhone();
    $placeName = getOrderPropValue($ID, 9);

    if ($val == "P" && $oldVal == "N") {
        $notifyText = "Ваш заказ №".$orderNum." принят. Горячая линия ".$operatorPhone." (WhatsApp)";
        $placeId = getElementIDbyName($placeName);
        if ($placeId) {
            $placeMidnightPhone = placeMidnightPhone($placeId);
            $currentHour = (int)date("G");
            if ($placeMidnightPhone && $currentHour < 10) {
                $notifyText = "Ваш заказ №".$orderNum." принят. Телефон для справок: ".$placeMidnightPhone;
            }
        }

        $notifyText = utf($notifyText);

        if (strlen($deviceToken) > 160) {
            $arrNotification= array();
            $arrNotification["body"] = $notifyText;
            $arrNotification["type"] = "order_processed";
            $arrNotification["orderId"] = $orderNum;
            sendFirebasePush($deviceToken, $arrNotification);
        } elseif (strlen($deviceToken) > 0 && $deviceType == "ios") {
            sendPush($deviceType, "", $notifyText, $deviceToken);
        } else {
            send_sms($phone, $notifyText);
        }
    }

    if ($val == "C" && $oldVal != "C") {
        $notifyText = "Заказ №".$orderNum." отменен. Горячая линия ".$operatorPhone." (WhatsApp)";
        $notifyText = utf($notifyText);

        if (strlen($deviceToken) > 160) {
            $arrNotification= array();
            $arrNotification["body"] = $notifyText;
            $arrNotification["type"] = "order_canceled";
            $arrNotification["orderId"] = $orderNum;
            sendFirebasePush($deviceToken, $arrNotification);
        } elseif (strlen($deviceToken) > 0) {
            sendPush($deviceType, "", $notifyText, $deviceToken);
        } else {
            send_sms($phone, $notifyText);
        }
    }
}


AddEventHandler("sale", "OnOrderAdd", Array("mail_new", "OnOrderAdd_mail"));
class mail_new {
    function OnOrderAdd_mail($ID, $val)	{


        CModule::IncludeModule("sale");
        $db_props = CSaleOrderPropsValue::GetList(array("ORDER_ID" => desc), array("ORDER_ID" => $ID));

        while ($arProps = $db_props->Fetch()) {
            if($arProps["ORDER_PROPS_ID"]==25):
                $arVal = CSaleOrderPropsVariant::GetByValue(25, $arProps["VALUE"]);
                $arProps["VALUE"] = $arVal["NAME"];
            endif;
            $savoi.=$arProps["NAME"].":".$arProps["VALUE"]."<br />";
            if(($arProps["ORDER_PROPS_ID"]==5)||($arProps["ORDER_PROPS_ID"]==6)):
                $arUser_name = $arProps["VALUE"];
            endif;
        }

        $db_order = CSaleOrder::GetList(
            array("DATE_UPDATE" => "DESC"),
            array("ID" => $ID)
        );

        $arOrder = CSaleOrder::GetByID($ID);
        if (is_array($arOrder))	{
            $comments = " ".$arOrder['USER_DESCRIPTION'];
            $mobType = $arOrder['AFFILIATE_ID'];
            $additionalInfo = $arOrder['ADDITIONAL_INFO'];
        }

        $cashback = false;
        if ($arOrder = $db_order->Fetch()) {
            $orderNum = $arOrder["ACCOUNT_NUMBER"];

            $ordersCount = getUserOrdersCount($arOrder["USER_ID"]);
            $ordersForBonusCount = getUserOrdersForBonusCount($arOrder["USER_ID"]);
            if ($ordersForBonusCount == 1) {
                $cashback = true;
                //writeToLog ("CASHBACK", "userId: ".$arOrder["USER_ID"].", ordersCount: ".$ordersCount.", ordersForBonusCount: ".$ordersForBonusCount);
            }
        }

        $dbBasketItems = CSaleBasket::GetList(
            array("NAME" => "ASC", "ID" => "ASC"),
            array(
                "FUSER_ID" => CSaleBasket::GetBasketUserID(),
                "LID" => SITE_ID,
                "DELAY" => "N",
                "CAN_BUY" => "Y",
                "ORDER_ID" => "NULL"
            ),
            false,
            false,
            array()
        );

        $itemsList = "";
        $emailItemsList = "";
        $summaryPrice = 0;

        $fDish = "";
        while ($arItem = $dbBasketItems->Fetch()) {

            $dishName = str_replace ("&quot;", "\"", $arItem["NAME"]);
            $itemsList .= $dishName." x".floor($arItem["QUANTITY"]).", ";
            $emailItemsList .= $dishName." x".floor($arItem["QUANTITY"])."\n";
            $summaryPrice += (int)$arItem["QUANTITY"]*$arItem["PRICE"];

            $fDish = $arItem["PRODUCT_ID"];
        }
        $place = getPlaceByDishID($fDish);
        if (!$place["NAME"]) $place = getPlaceByTableID($fDish);

        $name   = $_POST['ORDER_PROP_1'];
        $phone  = $_POST['ORDER_PROP_3'];
        $adress = $_POST['ORDER_PROP_7'];

        //$phone = trimTelephone($phone);

        if ($_POST['ORDER_PROP_12']) {
            $time = " к".$_POST['ORDER_PROP_12']." ";
        }

        if ($_POST['ORDER_PROP_11'] == 0 || $mobType == 0) {
            $orType = "дост.";
        }

        if ($_POST['ORDER_PROP_11'] == 1 || $mobType == 1) {
            $orType = "на вынос";
            $adress = "";
        }

        if ($_POST['ORDER_PROP_11'] == 2 || $mobType == 2) {
            $orType = "столик";
            $adress = "";
        }

        $_POST['ORDER_PROP_9'] = $place["NAME"];

        $payment = "";

        if (strlen($additionalInfo) > 0) {
            $tempArr = explode("|", $additionalInfo);
            $name = $tempArr[0];
            $phone = $tempArr[1];
            $adress = $tempArr[2];
            $day = $tempArr[3];

            if (strpos($tempArr[4], ":") !== false) {
                $time = $tempArr[4];
            } elseif ($tempArr[4] > (time()+600)) {
                $time = date("H:i" , $tempArr[4]);
            }

            if ($tempArr[5] == "1") {
                $payment = "оплата картой курьеру";
            }
            if ($tempArr[5] == "2") {
                $payment = "оплата сбербанк онлайн";
            }
        }
        //writeToLog ("payment ".iconv('WINDOWS-1251', 'UTF-8', $payment));

        $phone = str_replace("+ 7", "+7", $phone);
        $phone = str_replace("( ", "(", $phone);
        $phone = str_replace(" )", ")", $phone);

        $orderText = $place["NAME"]." №".$orderNum."(".$orType.") на ". $day .": к ".$time.$itemsList."итого".$summaryPrice."р. ".$name." ".$phone." ".$adress.$comments;
        if ($cashback) {
            $orderText = "КЭШБЭК ".$orderText;
        }
        if ($place["WHATSAPP"]) {
            $orderText = "WHATSAPP ".$orderText;
        }

        $placeOrderText = "№".$orderNum."(".$orType."): ".$time.$itemsList."итого".$summaryPrice."р. ".$name." ".$phone." ".$adress.$comments;

        $orderMailText = "Заказ №".$orderNum."(".$orType." на " . $day . "):".PHP_EOL;
        $orderMailText.= $emailItemsList. PHP_EOL;
        $orderMailText.= "Общая сумма: ".$summaryPrice."р.".PHP_EOL;
        $orderMailText.= "К этому времени: ".$time.PHP_EOL;
        $orderMailText.= "Имя клиента: ".$name.PHP_EOL;
        $orderMailText.= "Телефон: ".$phone.PHP_EOL;
        $orderMailText.= "Адрес: ".$adress.PHP_EOL;
        $orderMailText.= "Комментарии:".$comments.PHP_EOL;

        if (strlen($payment) > 0) {
            $orderMailText.= "\nОплата: ".$payment;
            $orderText .= ", ".$payment;
            $placeOrderText .= ", ".$payment;
        }

        $placeOrderText = str_replace ("спайси", "спаиси", $placeOrderText);
        $orderText = utf($orderText);
        $placeOrderText = utf($placeOrderText);
        $orderMailText = utf($orderMailText);

        $notifyText = "Заказ (".$orType.") в ".$place["NAME"]." №".$orderNum.$time;
        $notifyText = utf($notifyText);

        $deliveryText = "Заказ (".$orType.") в ".$place["NAME"]." №".$orderNum." за".$summaryPrice."р.".$time.$name." ".$phone." ".$adress;
        if (!$phone) $deliveryText = "Заказ (".$orType.") в ".$place["NAME"]." №".$orderNum." за".$summaryPrice."р. ".$additionalInfo.$comments;
        $deliveryText = utf($deliveryText);

        if ($place["ID"] != 348) {
            if ($place["PHONE"]) {
                send_sms($place["PHONE"], $placeOrderText); // оповещение заведения
            }
        }

        // @todo во избежание дублирования кода обновление баланса пока помещено сюда
        $placeBalance = new CPlaceBalance(CEnvironment::getParam('balanceHLBlockID'));

        $placeBalance->updatePlaceBalance($place['ID'], -$summaryPrice * 0.1);

        CCommunicator::sendEmail('operator@eatonline.ru','EATonline', CStringHelper::toWin($orderText));
        CCommunicator::sendEmail('eatonline.anapa@yandex.ru','EATonline', CStringHelper::toWin($orderText));

        if ($place["EMAIL"]) {
            CCommunicator::sendEmail($place["EMAIL"],'Заказ с EatOnline.ru', CStringHelper::toWin($orderMailText));
            if ($place["ID"] == 69399) { // Пример отправки на дополнительный email заведения
                CCommunicator::sendEmail("corsica24rabo@mail.ru",'Заказ с EatOnline.ru', CStringHelper::toWin($orderMailText));
            }
        }

        if ($_POST['ORDER_PROP_11'] == 0 && $place["DEL_PHONE"]) {  // оповещение доставщика, можно тоже прописать
            send_sms($place["DEL_PHONE"], $deliveryText);
        }

        acceptOrderWithNumber($orderNum);
    }
}

$GLOBALS["CURRENT_CITY"] = currentCity();