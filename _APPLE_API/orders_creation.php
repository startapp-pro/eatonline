<?

function placeNameByID($ID) {
	$obElement = CIBlockElement::GetByID($ID);
	if($arEl = $obElement->GetNext()) 
		return $arEl["NAME"];
}   


function addDishToOrder ($dishID, $quantity) {
	$arFilter = Array("IBLOCK_ID"=>4, "ID"=>$dishID);
	$res = CIBlockElement::GetList(Array(), $arFilter);
	
	if ($ob = $res->GetNextElement()){; 
		$dishFields = $ob->GetFields();
	}	
	
	$weight = CCatalogProduct::GetByID($dishID);
	$price =  CPrice::GetBasePrice($dishID);
	
	$dName = str_replace("&quot;", "\"", $dishFields["NAME"]);
	
	$arFields = array(
		"PRODUCT_ID" => $dishID,
		"PRICE" => $price["PRICE"],
		"CURRENCY" => "RUB",
		"WEIGHT" => $weight["WEIGHT"],
		"QUANTITY" => $quantity,
		"LID" => "s1",
		"NAME" => $dName,
		"DETAIL_PAGE_URL"=>$dishFields["DETAIL_PAGE_URL"],
		"MODULE" => "catalog"
	);
	
	//dump($arFields);
	CSaleBasket::Add($arFields);
	
	return intval($price["PRICE"])*$quantity;
}

function addTableToOrder ($tableID, $quantity) {
	$arFilter = Array("IBLOCK_ID"=>10, "ID"=>$tableID);
	$res = CIBlockElement::GetList(Array(), $arFilter);
	
	if ($ob = $res->GetNextElement()){; 
		$tableFields = $ob->GetFields();
	}

	$price =  CPrice::GetBasePrice($tableID);
	
	$arFields = array(
		"PRODUCT_ID" => $tableID,
		"PRICE" => $price["PRICE"],
		"CURRENCY" => "RUB",
		"WEIGHT" => 0.00,
		"QUANTITY" => 1,
		"LID" => "s1",
		"NAME" => $tableFields["NAME"],
		"DETAIL_PAGE_URL"=>$tableFields["DETAIL_PAGE_URL"],
		"MODULE" => "catalog"
	);
	
	//dump($arFields);
	CSaleBasket::Add($arFields);
	
	return intval($price["PRICE"]);
}



function setClientNameToOrder ($ORDER_ID, $name) {
	$arFields = array(
		"ORDER_ID" => $ORDER_ID,
		"ORDER_PROPS_ID" =>1,
		"NAME" => "Ваше имя",
		"CODE" => "CLIENT",
		"VALUE" => $name
	);
	CSaleOrderPropsValue::Add($arFields);
}

function setTelephoneToOrder ($ORDER_ID, $phone) {
	$arFields = array(
		"ORDER_ID" => $ORDER_ID,
		"ORDER_PROPS_ID" =>3,
		"NAME" => "Телефон",
		"CODE" => "PHONE",
		"VALUE" => $phone
	);
	CSaleOrderPropsValue::Add($arFields);
}

function setAddressToOrder ($ORDER_ID, $addres) {
	$arFields = array(
		"ORDER_ID" => $ORDER_ID,
		"ORDER_PROPS_ID" =>7,
		"NAME" => "Адрес доставки",
		"CODE" => "ADDRESS",
		"VALUE" => $addres
	);
	CSaleOrderPropsValue::Add($arFields);
}

function setPlaceToOrder ($ORDER_ID, $place) {
	$arFields = array(
		"ORDER_ID" => $ORDER_ID,
		"ORDER_PROPS_ID" =>9,
		"NAME" => "Заведение",
		"CODE" => "PLACE",
		"VALUE" => $place
	);
	CSaleOrderPropsValue::Add($arFields);
}

function setPeopleCountOrder ($ORDER_ID, $count) {
	$arFields = array(
		"ORDER_ID" => $ORDER_ID,
		"ORDER_PROPS_ID" =>10,
		"NAME" => "Количество человек",
		"CODE" => "PEOPLE_NUM",
		"VALUE" => $count
	);
	CSaleOrderPropsValue::Add($arFields);
}

function setOrderType ($ORDER_ID, $type) {
	$arFields = array(
		"ORDER_ID" => $ORDER_ID,
		"ORDER_PROPS_ID" =>11,
		"NAME" => "Тип заказа",
		"CODE" => "ORDER_TYPE",
		"VALUE" => $type
	);
	CSaleOrderPropsValue::Add($arFields);
}

function setOrderTime ($ORDER_ID, $time) {
	$arFields = array(
		"ORDER_ID" => $ORDER_ID,
		"ORDER_PROPS_ID" =>12,
		"NAME" => "Доставить к",
		"CODE" => "FOR_TIME",
		"VALUE" => $time
	);
	CSaleOrderPropsValue::Add($arFields);
}


?>