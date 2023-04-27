<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
if (htmlspecialchars($_REQUEST['REQUEST']) == 'sent_phone') {
	$phone = htmlspecialchars($_REQUEST['PHONE']);
	$phone = trimTelephone($phone);
	
	$code = rand(1000, 9999);

	session_start(); 
	$_SESSION[$phone.'_code']=$code; 
	
	$smstext = "Ваш проверочный код: ".$code;
	$smstext = iconv('WINDOWS-1251', 'UTF-8', $smstext);
	if (send_sms($phone, $smstext)) echo "sented";
}

if (htmlspecialchars($_POST['REQUEST']) == 'check_code') {
	
	$phone = htmlspecialchars($_POST['PHONE']);
	$phone = trimTelephone($phone);
	
	$enteredCode = htmlspecialchars( $_POST['CODE'] );
	$trueCode = $_SESSION[$phone.'_code'];
	
	if ($enteredCode == $trueCode) echo "right"; 
	else echo "wrong";
}

if (htmlspecialchars($_POST['REQUEST']) == 'check_code_mob') {
	
	$phone = htmlspecialchars($_POST['PHONE']);
	$phone = trimTelephone($phone);
	
	$enteredCode = htmlspecialchars( $_POST['CODE'] );
	$trueCode = $_SESSION[$phone.'_code'];
	
	if ($enteredCode == $trueCode) {
		
		include ("order_creation.php");
		$orderProperties = currentBasketProperties();

		$orderInfo = $_POST['NAME']."|".$_POST['PHONE']."|".$_POST['ADDRESS']."|".$_POST['TIME'];
		
		$additionalInfo = "";
		$additionalInfo = $_POST['NAME']." ".$_POST['PHONE']." ".$_POST['ADDRESS'];
		if ($_POST['TIME']) $additionalInfo .= " k".$_POST['TIME'];
		
		$orderFields = array(
			"LID" => "s1",
			"PERSON_TYPE_ID" => 1,
			"PAYED" => "N",
			"CANCELED" => "N",
			"STATUS_ID" => "N",
			"PRICE" => $orderProperties["total_price"],
			"CURRENCY" => "RUB",
			"USER_ID" => 390,
			"PAY_SYSTEM_ID" => 1,
			"PRICE_DELIVERY" => 0.00,
			"DISCOUNT_VALUE" => 0.00,
			"TAX_VALUE" => 0.00,
			"AFFILIATE_ID" => $_POST['TYPE'],
			"USER_DESCRIPTION" => toWIN($_POST['COMMENTS']),
			"ADDITIONAL_INFO" => toWIN($orderInfo)
		);
		
		$ORDER_ID = CSaleOrder::Add($orderFields);
		setClientNameToOrder($ORDER_ID, $_POST['NAME']);
		setTelephoneToOrder($ORDER_ID, $_POST['PHONE']);
		setAddressToOrder($ORDER_ID, $_POST['ADDRESS']);
		setPlaceToOrder($ORDER_ID, getPlaceName($orderProperties["place"]));
		setOrderType($ORDER_ID, $_POST['TYPE']);
		setOrderTime($ORDER_ID, $_POST['TIME']); 
		
		CSaleBasket::OrderBasket($ORDER_ID, false, "s1");
			$db_order = CSaleOrder::GetList(
			array("DATE_UPDATE" => "DESC"),
			array("ID" => $ORDER_ID)
		);
		if ($arOrder = $db_order->Fetch()) echo $arOrder["ACCOUNT_NUMBER"];
	} else 
		echo "wrong";
}




?>