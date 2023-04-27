<?
function getUserOrdersCount($userId = false) {
	if ($userId === false) {
		global $USER;
		$userId = $USER->GetID();
	}
	$arFilter["USER_ID"] = $userId;
	$arFilter["@STATUS_ID"] = array("P", "F");
	$db_sales = CSaleOrder::GetList(Array(), $arFilter, false, array(), array());
	return count($db_sales->arResult);
}

function getOrderStatus($order) {
	global $DB;
	$strSql = "SELECT STATUS_ID FROM b_sale_order WHERE ACCOUNT_NUMBER = ".htmlspecialcharsbx($order);
    $res = $DB->Query($strSql);
    $arElement = $res->GetNext();
    $status = $arElement["STATUS_ID"];
    if (!$status)
        $status = "S";
	return $status;
}

function getUserOrdersForBonusCount($userId = false) {
	$ordersCount = getUserOrdersCount($userId);
	if ($ordersCount > 0) {
		$forBonus = 5 - ($ordersCount % 5);
		if ($forBonus == 5) {
			$forBonus = 0;
		}
		return $forBonus;
	} else {
		return 5;
	}
}

function getOrderIdByNumber ($number) {
	global $DB;
	$strSql = "SELECT ID FROM b_sale_order WHERE ACCOUNT_NUMBER = ".htmlspecialcharsbx($number);
	$res = $DB->Query($strSql);
	$arElement = $res->GetNext();
	return $arElement["ID"];
}

function getOrderItems($order_id){
	CModule::IncludeModule('sale');
	$dbBasketItems = CSaleBasket::GetList(
		array(
				"NAME" => "ASC",
				"ID" => "ASC"
			),
		array(
				"LID" => SITE_ID,
				"ORDER_ID" => "$order_id",
				"CAN_BUY" => "Y"
			),
		false,
		false,
		array("ID", "NAME", "PRODUCT_ID", "QUANTITY", "PRICE", "WEIGHT")
	);
	while ($arItems = $dbBasketItems->Fetch()) {
		if (strlen($arItems["CALLBACK_FUNC"]) > 0) {
		   CSaleBasket::UpdatePrice($arItems["ID"], 
									$arItems["CALLBACK_FUNC"], 
									$arItems["MODULE"], 
									$arItems["PRODUCT_ID"], 
									$arItems["QUANTITY"]);
		   $arItems = CSaleBasket::GetByID($arItems["ID"]);
		}
		$arBasketItems[] = $arItems;
	}
	return $arBasketItems;
}

function getOrderItemsText($order_id){
	$items = getOrderItems($order_id);
	$itemsText = "";
	foreach($items as $item) {
		$itemsText .= $item["NAME"].", ";
	}
	$itemsText = trim($itemsText, ", ");
	return $itemsText;
}

function getOrderPropValue($ORDER_ID, $PROPS_ID){

	CModule::IncludeModule('sale');
	$db_order = CSaleOrder::GetList(
		array(),
		array("ID" => $ORDER_ID)
		);
		
	while ($arOrder = $db_order->Fetch()){
		$db_props = CSaleOrderProps::GetList(
			array("SORT" => "ASC"),
			array(
			"PERSON_TYPE_ID" => $arOrder["PERSON_TYPE_ID"],
		)
		);
		while ($arProps = $db_props->Fetch()){
			$db_vals = CSaleOrderPropsValue::GetList(
				array(),
				array(
					"ORDER_ID" => $ORDER_ID,
					"ORDER_PROPS_ID" => $PROPS_ID
				)
			);
		if ($arVals = $db_vals->Fetch())
			return $arVals["VALUE"];
		}
	}
}

function getCashbackValue($ORDER_ID) {
	$db_order = CSaleOrder::GetList(array("DATE_UPDATE" => "DESC"), array("ID" => $ORDER_ID));
	if ($arOrder = $db_order->Fetch()) {
		return round((float)$arOrder["PRICE"] * 0.1);
	} else {
		return 0;
	}
}

function acceptOrderWithNumber($orderNum){
	//$ID = getOrderIdByNumber($orderNum);
	//$orderHtml = utf(getOrderEmailHtml($ID));
	//sendHtmlEmail('solyanic@rambler.ru', 'EATonline - новый заказ', $orderHtml);
	
	//writeToLog ("StatusOrder update", "acceptOrderWithNumber ".$orderNum);
	//$command = 'wget -qO- http://eatonline.ru/ajax/accept_order.php?number='.$orderNum;
	//exec('nohup ' . $command . ' >> /dev/null 2>&1 & echo $!');
	
	$orderID = getOrderIdByNumber($orderNum);
	
	CModule::IncludeModule("sale");	
	if (!CSaleOrder::StatusOrder((int)$orderID, "P")) {
		//writeToLog ("StatusOrder update", "order ".$orderID." update failed");
	} else {
		//writeToLog ("StatusOrder update", "order ".$orderID." accepted");
	}
}


function currentBasketCount () {
	CModule::IncludeModule("sale");
	$resBasket = CSaleBasket::GetList( array(), array(
		"FUSER_ID" => CSaleBasket::GetBasketUserID(),
		"LID" => SITE_ID,
		"ORDER_ID" => "NULL" ));
	$count = 0;
	while ($arBasketProd = $resBasket->GetNext()) {
		$count++;
	}
	return $count;
}


function currentBasket () {
	$resBasket = CSaleBasket::GetList( array(), array(
		"FUSER_ID" => CSaleBasket::GetBasketUserID(),
		"LID" => SITE_ID,
		"ORDER_ID" => "NULL" ));
	$currentBasket = array();
	while ($arBasketProd = $resBasket->GetNext()) {
		$currentBasket[$arBasketProd["PRODUCT_ID"]] = intval($arBasketProd["QUANTITY"]);
	}
	return $currentBasket;
}


function currentBasketWithRecords () {
	$resBasket = CSaleBasket::GetList( array(), array(
		"FUSER_ID" => CSaleBasket::GetBasketUserID(),
		"LID" => SITE_ID,
		"ORDER_ID" => "NULL" ));
	$currentBasket = array();
	while ($arBasketProd = $resBasket->GetNext()) {
		$currentBasket[$arBasketProd["PRODUCT_ID"]]["QUANTITY"] = intval($arBasketProd["QUANTITY"]);
		$currentBasket[$arBasketProd["PRODUCT_ID"]]["RECORD_ID"] = $arBasketProd["ID"];
	}
	return $currentBasket;
}


function currentBasketProperties() {
	if (!CModule::IncludeModule("sale")) return;
	$resBasket = CSaleBasket::GetList( array(), array(
		"FUSER_ID" => CSaleBasket::GetBasketUserID(),
		"LID" => SITE_ID,
		"ORDER_ID" => "NULL" ));
	$properties = array();
	$properties["total_price"] = 0;
	while ($arBasketProd = $resBasket->GetNext()) {
		if (!$properties["place"]) {
			$iblockID = getElementIblock($arBasketProd["PRODUCT_ID"]);
			if ($iblockID == 4) $sectionCode = "DISH_PLACE"; else $sectionCode = "TABLE_PLACE";
			$res = CIBlockElement::GetProperty($iblockID, $arBasketProd["PRODUCT_ID"], "sort", "asc", array("CODE" => $sectionCode));
			if ($ob = $res->GetNext()) {  $properties["place"] = $ob["VALUE"]; }
		}
		$properties["total_price"] += floor($arBasketProd["PRICE"] * floor($arBasketProd["QUANTITY"]));
	}
	return $properties;
}


function currentBasketClearTables() {
	CModule::IncludeModule("sale");
	$resBasket = CSaleBasket::GetList( array(), array(
		"FUSER_ID" => CSaleBasket::GetBasketUserID(),
		"LID" => SITE_ID,
		"ORDER_ID" => "NULL" ));

	while ($arBasketProd = $resBasket->GetNext()) {
		
		$iblockID = getElementIblock($arBasketProd["PRODUCT_ID"]);
		if ($iblockID == 10) {
			CSaleBasket::Delete($arBasketProd["ID"]);
		}
		
	}
}

?>