<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
include ("functions/global.php");
include ("functions/for_orders.php");
CModule::IncludeModule("iblock");

switch ($_REQUEST["req"]){

case "sent_code":

	$sessionKey = (string)$_REQUEST['phone']."_CODE";

	if (!$_SESSION[$sessionKey]) {
		$sessionArr["CODE"] = rand(1000, 9999);
		$sessionArr["LAST_SEND_TIME"] = time();
		$sessionArr["REPEATS"] = 1;
		$_SESSION[$sessionKey] = $sessionArr;

		if ($_REQUEST['debug'] == "true") {
			writeToLog("sent_code for:".$_REQUEST['phone'], $sessionArr["CODE"]);
		} else {
			$smstext = "Ваш проверочный код: ".$sessionArr["CODE"];
			send_sms($_REQUEST['phone'], $smstext);
		}

		$resendTime = delayForRepeats($sessionArr["REPEATS"]);
	} else {
		$resendTime = $_SESSION[$sessionKey]["LAST_SEND_TIME"] - time() + delayForRepeats($_SESSION[$sessionKey]["REPEATS"]);
		if ($resendTime < 1) {
			$sessionArr["LAST_SEND_TIME"] = time();
			$sessionArr["REPEATS"] = $_SESSION[$sessionKey]["REPEATS"] + 1;

			if (!$_SESSION[$sessionKey]["CODE"]) {
				$sessionArr["CODE"] = rand(1000, 9999);
			} else {
				$sessionArr["CODE"] = $_SESSION[$sessionKey]["CODE"];
			}

			$_SESSION[$sessionKey] = $sessionArr;

			if ($_REQUEST['debug'] == "true") {
				writeToLog("sent_code for:".$_REQUEST['phone'], $sessionArr["CODE"]);
			} else {
				$smstext = "Ваш проверочный код: ".$sessionArr["CODE"];
				send_sms($_REQUEST['phone'], $smstext);
			}

			$resendTime = delayForRepeats($sessionArr["REPEATS"]);
		}
	}
	echo "{\"resend_delay\": \"".delayForRepeats($_SESSION[$sessionKey]["REPEATS"])."\", \"resend_current\": \"".(delayForRepeats($_SESSION[$sessionKey]["REPEATS"]) - $resendTime)."\"}";
	break;

case "check_code":
	$sessionKey = (string)$_REQUEST['phone']."_CODE";
	$code = $_SESSION[$sessionKey]["CODE"];

	echo "{\"result\": \"";
	if ($_REQUEST['code'] == $code) {
		$_SESSION[$sessionKey] = false;
		$_SESSION["TOKEN"] = generateToken();
		echo $_SESSION["TOKEN"];
	} else {
		echo "wrong";
	}
	echo "\"}";

	break;		
	
case "check_status":
	$strSql = "SELECT STATUS_ID FROM b_sale_order WHERE ACCOUNT_NUMBER = ".htmlspecialcharsbx($_REQUEST['order']);
	$res = $DB->Query($strSql);
	$arElement = $res->GetNext();
	
	if ($arElement["STATUS_ID"] == "F") {
		$arElement["STATUS_ID"] = "P";	
	}
	
	echo "{\"status\": \"";
  	echo $arElement["STATUS_ID"];
  	echo "\"}";	
	break;	
	
case "create":
	echo "{\"result\": \"";
	if ($_REQUEST['token'] == $_SESSION["TOKEN"]) {
		
		// sample
		//?req=create&token=r5EBe7QNK23Hdr7D&device=ios&type=0&comments=12345&place=348&name=Миша&phone=79186651009&address=ул.Ленина,1&persons=1&time=1499183242&dishes=599|2328&counts=1|2
		
		$login = trimTelephone($_REQUEST["phone"]);
		$userCreateResult = createUser($login, toWIN($_REQUEST["name"]));
		$rsUser = CUser::GetByLogin($login);
		if($arUser = $rsUser->Fetch()) {
			$userID = $arUser["ID"];
		}

		$deviceUser;
		switch ($_REQUEST['device']) {
			case 'ios':
				$deviceUser = 35;
				break;
			case 'android':
				$deviceUser = 34;
				break;
		}

		$USER->Authorize($userID);
		CSaleBasket::DeleteAll(CSaleBasket::GetBasketUserID(), False);

		// add dishes to basket
		$dishIDs = explode("|", $_REQUEST["dishes"]);
		$dishCounts = explode("|", $_REQUEST["counts"]);
		$orderPrice = 0;

		for ($i = 0; $i < count($dishIDs); $i++) {
			$orderPrice += addDishToOrder($dishIDs[$i], $dishCounts[$i]);
		} 

		if ($_REQUEST["table"]) {
			$orderPrice += addTableToOrder($_REQUEST["table"]);
		}

		$orderInfo = $_REQUEST["name"]."|".$_REQUEST["phone"]."|".$_REQUEST["address"]."|".$_REQUEST["time"]."|".$_REQUEST["payment"];
		
		/*$additionalInfo = "";
		if ($_REQUEST["time"] > (time()+600)) {
			$additionalInfo = "к".date("H:i" , $_REQUEST["time"])." ";
		}
		$additionalInfo .= $_REQUEST["name"]." ".$_REQUEST["phone"]." ".$_REQUEST["address"];*/

		$comments = $_REQUEST['comments'];
		if ($_REQUEST['change']) {
			$comments = "сдача с ".$_REQUEST['change'].", ".$comments;
		}

		$orderFields = array(
			"LID" => "s1",
			"PERSON_TYPE_ID" => 1,
			"PAYED" => "N",
			"CANCELED" => "N",
			"STATUS_ID" => "N",
			"PRICE" => $orderPrice,
			"CURRENCY" => "RUB",
			"USER_ID" => $userID,
			"PAY_SYSTEM_ID" => 1,
			"PRICE_DELIVERY" => 0.00,
			"DISCOUNT_VALUE" => 0.00,
			"TAX_VALUE" => 0.00,
			"AFFILIATE_ID" => $_REQUEST['type'],
			"USER_DESCRIPTION" => toWIN($comments),
			"ADDITIONAL_INFO" => toWIN($orderInfo),
			"COMMENTS" => $_REQUEST['deviceToken'],
		);

		$ORDER_ID = CSaleOrder::Add($orderFields);

        $arProps = [
            'CLIENT' => iconvStr($_REQUEST['name']),
            'PHONE' => $_REQUEST["phone"],
            'ADDRESS' => iconvStr($_REQUEST['address']),
            'PLACE' => getPlace($_REQUEST['place']),
            'PEOPLE_NUM' => $_REQUEST['persons'],
            'ORDER_TYPE' => $_REQUEST['type'],
            'FOR_TIME' => $_REQUEST['time'],
            'DEVICE' => $_REQUEST['device'],
        ];

        setProps($ORDER_ID, $arProps);

		CSaleBasket::OrderBasket($ORDER_ID, false, SITE_ID);
		$USER->Logout();
		
		$db_order = CSaleOrder::GetList(
			array("DATE_UPDATE" => "DESC"),
			array("ID" => $ORDER_ID)
		);
		if ($arOrder = $db_order->Fetch()) {
            require_once('send_to_whatsapp.php');
            sendToWhatsApp($ORDER_ID);

			echo $arOrder["ACCOUNT_NUMBER"];
		} else {
			echo "fail";
		}
	} else {
		echo "fail";
	}
	echo "\" }";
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
    return iconv('UTF-8', 'WINDOWS-1251', $string);
}