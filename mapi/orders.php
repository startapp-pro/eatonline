<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
include ("functions/global.php");
include ("functions/for_orders.php");
CModule::IncludeModule("iblock");

switch ($_REQUEST["req"]){
	
case "check_phone":
	$smstext = "Ваш проверочный код: ".$_REQUEST['code'];
		echo "{\"result\": \"";
	if (send_sms($_REQUEST['phone'], $smstext))
		echo "sented";
	else 
		echo "failed";
		echo "\" }";
	break;		
	
case "check":
	$strSql = "SELECT STATUS_ID FROM b_sale_order WHERE ACCOUNT_NUMBER = ".htmlspecialcharsbx($_REQUEST['order']);
	$res = $DB->Query($strSql);
	$arElement = $res->GetNext();
	
	if ($arElement["STATUS_ID"] == "F") {
		$arElement["STATUS_ID"] = "P";	
	}
	
	echo "{\"status\": \"";
  	echo $arElement["STATUS_ID"];
  	echo "\" }";	
	break;	
	
case "create":

	//?req=create&place=352&type=0&device=ios&name=Тест&address=ул.Сусанина&phone=89186651009&time=1448955780&comments=комменты&count=3&t1=product&id1=2931&c1=1&t2=product&id2=2938&c2=2&t3=product&id3=2953&c3=2
	

	$orderInfo = array(
		'place_id'      => $_REQUEST['place'], 			//  ID заведения
		'type'          => $_REQUEST['type'],     			//  Тип заказа (0 - доставка, 1 - на вынос, 2 - бронирование)
		'name'     	    => toWIN($_REQUEST['name']),    	//  Имя клиента
		'address'       => toWIN($_REQUEST['address']),   	//  Адрес
		'phone'         => $_REQUEST['phone'],   			//  Телефон
		'count_clients' => $_REQUEST['count_clients'],  	//  Число человек
		'time'          => $_REQUEST['time'],       		//  Время, на которое заказано
		'comments'      => toWIN($_REQUEST['comments'])     //  Комментарии к заказу.
	);
	
	if 	   ($_REQUEST['device'] == "ios") 		$deviceUser = 35;
	elseif ($_REQUEST['device'] == "android")   $deviceUser = 34;
	else 										$deviceUser = 260;
	
	$USER->Authorize($deviceUser);
	$orderPrice = 0;
	CSaleBasket::DeleteAll(CSaleBasket::GetBasketUserID(), False);
	
	for ($i = 1; $i<=$_REQUEST['count']; $i++) {
		if ($_REQUEST["t$i"] == "product") {
			$orderPrice += addDishToOrder($_REQUEST["id$i"], $_REQUEST["c$i"]);
		} else {
			$orderPrice += addTableToOrder($_REQUEST["id$i"]);
		}
	} 
	
	$orderInfo = $_REQUEST["name"]."|".$_REQUEST["phone"]."|".$_REQUEST["address"]."|".$_REQUEST["time"];
	
	$additionalInfo = "";
	if ($orderInfo["time"] > (time()+600)) {
		$additionalInfo = toWIN("к").date("H:i" , $orderInfo["time"])." ";
	}
	$additionalInfo .= $orderInfo["name"]." ".$orderInfo["phone"]." ".$orderInfo["address"];
	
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
		"AFFILIATE_ID" => $orderInfo['type'],
		"USER_DESCRIPTION" => $orderInfo['comments'],
		"ADDITIONAL_INFO" => toWIN($orderInfo)
	);
	
	$ORDER_ID = CSaleOrder::Add($orderFields);
	
	setClientNameToOrder($ORDER_ID, $orderInfo["name"]);
	setTelephoneToOrder($ORDER_ID, $orderInfo["phone"]);
	setAddressToOrder($ORDER_ID, $orderInfo["address"]);
	setPlaceToOrder($ORDER_ID, placeNameByID($orderInfo["place_id"]));
	//setPeopleCountOrder($ORDER_ID, $orderInfo["count_clients"]);
	setOrderType($ORDER_ID, $orderInfo["type"]);
	setOrderTime($ORDER_ID, date("H:i" , $orderInfo["time"])); 
	
	CSaleBasket::OrderBasket($ORDER_ID, false, "s1");
	$USER->Logout();
	
	$db_order = CSaleOrder::GetList(
			array("DATE_UPDATE" => "DESC"),
			array("ID" => $ORDER_ID)
		);
	if ($arOrder = $db_order->Fetch()) {
		echo "{\"number\": \"";
		echo $arOrder["ACCOUNT_NUMBER"];
		echo "\" }";
	}	

	break;	
}	
?>