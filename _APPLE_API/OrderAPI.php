<?php

// подключение ядра битрикса 
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
CModule::IncludeModule("iblock");
CModule::IncludeModule('sale');
CModule::IncludeModule("catalog");
include ("orders_creation.php");

//=================================================


//Отправка СМС с проверочным кодом
if ($_GET['MobileRequest'] == 'sendSMS'){
	$smstext = "Ваш проверочный код: ".$_GET['code'];
	$smstext = iconv('WINDOWS-1251', 'UTF-8', $smstext);
	send_sms($_GET['phone'], $smstext);
	echo "sended";
}

//================================================= 
 
 
//Запрос на оформление заказа
if ($_GET['MobileRequest'] == 'ToOrder'){
	
	$orderInfo = array(
		'place_id'      => $_REQUEST['place_id'], //  ID заведения
		'type'          => $_REQUEST['type'],      //  Тип заказа (0 - доставка, 1 - на вынос, 2 - бронирование)
		'name'     	    => $_REQUEST['name'],    //  Имя клиента
		'address'       => $_REQUEST['adress'], //  Адрес
		'phone'         => $_REQUEST['phone'],   //  Телефон
		'count_clients' => $_REQUEST['count_clients'],  //  Число человек
		'time'          =>$_REQUEST['time'],       //  Время, на которое заказано...
		'comments'      => $_REQUEST['comments'],  //  Комментарии к заказу.
		'token'      	=> $_REQUEST['token']  //  Токен устройства
	);
	
	$orderInfo['name'] = iconv ( 'utf8', 'WINDOWS-1251',  $orderInfo['name']);
	$orderInfo['address'] = iconv ( 'utf8', 'WINDOWS-1251',  $orderInfo['address']);
	$orderInfo['comments'] = iconv ( 'utf8', 'WINDOWS-1251',  $orderInfo['comments']);
	
	//if ($_REQUEST['type'] == 1) $orderInfo['type'] = 2;
	//if ($_REQUEST['type'] == 2) $orderInfo['type'] = 1;
	
	$USER->Authorize(35);
	$orderPrice = 0;
	CSaleBasket::DeleteAll(CSaleBasket::GetBasketUserID(), False);

	for ($i = 1; $i<=$_REQUEST['count']; $i++) {
		
		if ($_REQUEST["t$i"] == "product") {
			$orderPrice += addDishToOrder($_REQUEST["id$i"], $_REQUEST["c$i"]);
		} else {
			$orderPrice += addTableToOrder($_REQUEST["id$i"]);
		}

	} 
	
	$additionalInfo = "";
	if ($orderInfo["time"] > (time()+600)) $additionalInfo = "к".date("H:i" , $orderInfo["time"])." ";

	$additionalInfo .= $orderInfo["name"]."+".$orderInfo["phone"]." ".$orderInfo["address"];
	
	
	$orderFields = array(
		"LID" => "s1",
		"PERSON_TYPE_ID" => 1,
		"PAYED" => "N",
		"CANCELED" => "N",
		"STATUS_ID" => "N",
		"PRICE" => $orderPrice,
		"CURRENCY" => "RUB",
		"USER_ID" => IntVal($USER->GetID()),
		"PAY_SYSTEM_ID" => 1,
		"PRICE_DELIVERY" => 0.00,
		"DISCOUNT_VALUE" => 0.00,
		"TAX_VALUE" => 0.00,
		"USER_DESCRIPTION" => $orderInfo['comments'],
		"ADDITIONAL_INFO" => $additionalInfo,
		"COMMENTS" => $orderInfo["token"],
	);
	
	$ORDER_ID = CSaleOrder::Add($orderFields);
	$phone = "+".$orderInfo["phone"];
	
	setClientNameToOrder($ORDER_ID, $orderInfo["name"]);
	setTelephoneToOrder($ORDER_ID, $phone);
	setAddressToOrder($ORDER_ID, $orderInfo["address"]);
	setPlaceToOrder($ORDER_ID, placeNameByID($orderInfo["place_id"])); 
	setPeopleCountOrder($ORDER_ID, $orderInfo["count_clients"]);
	setOrderType($ORDER_ID, $orderInfo["type"]);
	setOrderTime($ORDER_ID, date("H:i" , $orderInfo["time"]));  

	//CSaleBasket::OrderBasket($ORDER_ID, CUser::GetByID($USER->GetID()), "s1");
	CSaleBasket::OrderBasket($ORDER_ID, false, "s1");
	
	$USER->Logout();
	

	$db_order = CSaleOrder::GetList(
			array("DATE_UPDATE" => "DESC"),
			array("ID" => $ORDER_ID)
		);
	if ($arOrder = $db_order->Fetch()) {
		$orderNum = $arOrder["ACCOUNT_NUMBER"];
	}	
	echo $orderNum;
}
 



?>