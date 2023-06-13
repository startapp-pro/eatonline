<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
include_once("templates/mobile_orders_client.php");
include_once("templates/mobile_orders_operator.php");
include_once("templates/mobile_orders_place.php");
include_once("templates/mobile_balance_alert.php");

CModule::IncludeModule('sale');
$arFilter = Array();
$template = "";
$page = 1;

if ($_REQUEST["page"]) {
	$page = $_REQUEST["page"];
}

global $USER;
$isAdmin = in_array(1, $USER->GetUserGroupArray());
$isOperator = in_array(6, $USER->GetUserGroupArray());
$isClient = in_array(5, $USER->GetUserGroupArray());
$isPlace = in_array(8, $USER->GetUserGroupArray());

if ($isAdmin || $isOperator) {
	$template = "operator";
} elseif ($isClient) {
	$arFilter["USER_ID"] = $USER->GetID();
	$template = "client";
} elseif ($isPlace) {
	$userInfo = getUserInfo();
	$arFilter["PROPERTY_VAL_BY_CODE_PLACE"] = $userInfo["WORK_COMPANY"];
	$template = "place";
}

$db_sales = CSaleOrder::GetList(Array("ID"=>"DESC"), $arFilter, false, Array('iNumPage' => $page, 'nPageSize' => 20), array());
$lastPage = $db_sales->NavPageNomer >= (int)$db_sales->NavPageCount;
$orders = Array();
while ($ar_sales = $db_sales->Fetch()) {
	
	$order["ID"] = $ar_sales["ID"];
	$order["NUMBER"] = $ar_sales["ACCOUNT_NUMBER"];
	$order["DATE"] = $ar_sales["DATE_INSERT"];
	$order["USER_ID"] = $ar_sales["USER_ID"];

	switch ($ar_sales["STATUS_ID"]) {
		case "N":
			$order["STATUS"] = "processed";
			$order["STATUS_TEXT"] = "Обрабатывается";
			break;
		case "P":
			$order["STATUS"] = "accepted";
			$order["STATUS_TEXT"] = "Принят";
			break;
		case "F":
			$order["STATUS"] = "performed";
			$order["STATUS_TEXT"] = "Выполняется";
			break;
		case "C":
			$order["STATUS"] = "canceled";
			$order["STATUS_TEXT"] = "Отменен";
			break;
		default: 
			$order["STATUS"] = "processed";
			$order["STATUS_TEXT"] = "Не известен";
			break;
	}
	$order["PRICE"] = $ar_sales["PRICE"];
	
	$db_vals = CSaleOrderPropsValue::GetList(
		array(),
		array(
			"ORDER_ID" => $order["ID"],
			//"ORDER_PROPS_ID" => $PROPS_ID
		)
	);
	
	while ($arVals = $db_vals->Fetch()) {
		switch ($arVals["CODE"]) {
			case "CLIENT":
				$order["NAME"] = $arVals["VALUE"];
				break;
			case "PHONE":
				$order["PHONE"] = $arVals["VALUE"];
				break;
			case "ADDRESS":
				$order["ADDRESS"] = $arVals["VALUE"];
				break;
			case "PLACE":
				$order["PLACE"] = $arVals["VALUE"];
				break;
			case "PEOPLE_NUM":
				$order["PERSONS"] = $arVals["VALUE"];
				break;
			case "ORDER_TYPE":
				$order["TYPE"] = $arVals["VALUE"];
				break;
			case "FOR_TIME":
				$order["FOR_TIME"] = $arVals["VALUE"];
			case "DEVICE":
				$order["DEVICE"] = $arVals["VALUE"];
				break;
		}
		
		if ($order["TYPE"] == 0) {
			$order["TYPE"] = "доставка";
		} elseif ($order["TYPE"] == 1) {
			$order["TYPE"] = "на вынос";
		} else {
			$order["TYPE"] = "бронирование";
		}
		
		//dump($arVals);
	}
	$order["DISHES"] = Array();
	$dbBasketItems = CSaleBasket::GetList(array(), array("ORDER_ID" => $order["ID"]), false, false, array());
	while ($arItem = $dbBasketItems->Fetch()) {
		$dish = Array();
		$dish["NAME"] = $arItem["NAME"];
		$dish["PRICE"] = (int)substr($arItem["PRICE"], 0, -5);
		$dish["QUANTITY"] = (int)substr($arItem["QUANTITY"], 0, -3);
		$order["DISHES"][] = $dish;
	}
	
	$placeRes = CIBlockElement::GetList(Array(), Array('IBLOCK_ID' => 5, 'NAME' => $order["PLACE"]), false, false, Array("ID", "PROPERTY_PLACE_ADMIN_PHONES", "PROPERTY_PLACE_ADMIN_WHATSAPP", "PROPERTY_PLACE_ZONES_SID", "PROPERTY_PLACE_DOP_PHONES", "PROPERTY_PLACE_ADMIN_EMAIL", "PROPERTY_PLACE_WHOSE_DELIVERY"));
	while ($ar = $placeRes->GetNext()) {

	    // нужно для выборки баланса и формирования ссылки в эквайринг
        $order["PLACE_ID"] = (int)$ar["ID"];

		if ($ar["PROPERTY_PLACE_ADMIN_PHONES_VALUE"]) {
			$placePhone = "+".$ar["PROPERTY_PLACE_ADMIN_PHONES_VALUE"];
			$placePhone = substr_replace($placePhone, " (", 2, 0);
			$placePhone = substr_replace($placePhone, ") ", 7, 0);
			$placePhone = substr_replace($placePhone, "-", 12, 0);
			$placePhone = substr_replace($placePhone, "-", 15, 0);
		} else {
			$placePhone = "не указан";
		}
		if ($ar["PROPERTY_PLACE_ADMIN_WHATSAPP_VALUE"]) {
			$whatsapp = $ar["PROPERTY_PLACE_ADMIN_WHATSAPP_VALUE"];
		} else {
			$whatsapp = false;
		}
		
		//dump($ar, false, true);
		$order["PLACE_DOP_PHONES"] = $ar["PROPERTY_PLACE_DOP_PHONES_VALUE"];
		$order["PLACE_ZONES"] = $ar["PROPERTY_PLACE_ZONES_SID_VALUE"];
		$order["PLACE_EMAIL"] = $ar["PROPERTY_PLACE_ADMIN_EMAIL_VALUE"];
		$order["PLACE_DELIVERY"] = $ar["PROPERTY_PLACE_WHOSE_DELIVERY_VALUE"];
	}
	$order["PLACE_PHONE"] = $placePhone;
	$order["PLACE_WHATSAPP"] = $whatsapp;
	$orders[] = $order;	
}

$CPlaceBalance = new CPlaceBalance(CEnvironment::getParam('balanceHLBlockID'));
$placeBalance =  $CPlaceBalance->getPlaceBalance($order["PLACE_ID"]);

$placeID = $isAdmin ? CEnvironment::getParam('testPlace') : $order["PLACE_ID"];

if ($placeBalance < 0 && $isAdmin) { // @todo убрать $isAdmin после успешной интеграции
    echo printMobilePlaceBalanceAlert($placeID, -$placeBalance);
}

switch ($template){
case "operator":
	echo printMobileOperatorOrders($orders);
	echo  $lastPage ? "<li class='the-end'></li>" : "";
	break;
case "client":
	echo printMobileClientOrders($orders);
	echo  $lastPage ? "<li class='the-end'></li>" : "";
	break;
case "place":
	echo printMobilePlaceOrders($orders);
	echo  $lastPage ? "<li class='the-end'></li>" : "";
	break;
default:
	echo json_encode(Array("error" => "no template"));
	break;
}

?>