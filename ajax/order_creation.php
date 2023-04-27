<?
if (!CModule::IncludeModule("iblock")) return;
if (!CModule::IncludeModule("sale")) return;

function toWIN ($string){
	$string = iconv('UTF-8', 'WINDOWS-1251', $string);
	return $string;
}

function setClientNameToOrder ($ORDER_ID, $name) {
	$arFields = array(
		"ORDER_ID" => $ORDER_ID,
		"ORDER_PROPS_ID" =>1,
		"NAME" => toWIN("Ваше имя"),
		"CODE" => "CLIENT",
		"VALUE" => toWIN($name)
	);
	CSaleOrderPropsValue::Add($arFields);
}

function setTelephoneToOrder ($ORDER_ID, $phone) {
	$arFields = array(
		"ORDER_ID" => $ORDER_ID,
		"ORDER_PROPS_ID" =>3,
		"NAME" => toWIN("Телефон"),
		"CODE" => "PHONE",
		"VALUE" => $phone
	);
	CSaleOrderPropsValue::Add($arFields);
}

function setAddressToOrder ($ORDER_ID, $addres) {
	$arFields = array(
		"ORDER_ID" => $ORDER_ID,
		"ORDER_PROPS_ID" =>7,
		"NAME" => toWIN("Адрес доставки"),
		"CODE" => "ADDRESS",
		"VALUE" => toWIN($addres)
	);
	CSaleOrderPropsValue::Add($arFields);
}

function setPlaceToOrder ($ORDER_ID, $place) {
	$arFields = array(
		"ORDER_ID" => $ORDER_ID,
		"ORDER_PROPS_ID" =>9,
		"NAME" => toWIN("Заведение"),
		"CODE" => toWIN("PLACE"),
		"VALUE" => $place
	);
	CSaleOrderPropsValue::Add($arFields);
}

function setPeopleCountOrder ($ORDER_ID, $count) {
	$arFields = array(
		"ORDER_ID" => $ORDER_ID,
		"ORDER_PROPS_ID" =>10,
		"NAME" => toWIN("Количество человек"),
		"CODE" => "PEOPLE_NUM",
		"VALUE" => $count
	);
	CSaleOrderPropsValue::Add($arFields);
}

function setOrderType ($ORDER_ID, $type) {
	$arFields = array(
		"ORDER_ID" => $ORDER_ID,
		"ORDER_PROPS_ID" =>11,
		"NAME" => toWIN("Тип заказа"),
		"CODE" => toWIN("ORDER_TYPE"),
		"VALUE" => $type
	);
	CSaleOrderPropsValue::Add($arFields);
}

function setOrderTime ($ORDER_ID, $time) {
	$arFields = array(
		"ORDER_ID" => $ORDER_ID,
		"ORDER_PROPS_ID" =>12,
		"NAME" => toWIN("Доставить к"),
		"CODE" => toWIN("FOR_TIME"),
		"VALUE" => $time
	);
	CSaleOrderPropsValue::Add($arFields);
}

function setDevice ($ORDER_ID, $device) {
	$arFields = array(
		"ORDER_ID" => $ORDER_ID,
		"ORDER_PROPS_ID" =>13,
		"NAME" => toWIN("Устройство"),
		"CODE" => "DEVICE",
		"VALUE" => $device
	);
	CSaleOrderPropsValue::Add($arFields);
}

function setSource ($ORDER_ID, $sourceId) {
	$value = "Поиск";
	
	if ($sourceId == "dp") {
		$value = "Директ, заведения";
	} elseif ($sourceId == "dd") {
		$value = "Директ, блюда";
	} elseif ($sourceId == "ap") {
		$value = "AddWords, заведения";
	} elseif ($sourceId == "ad") {
		$value = "AddWords, блюда";
	}
	
	
	$arFields = array(
		"ORDER_ID" => $ORDER_ID,
		"ORDER_PROPS_ID" =>14,
		"NAME" => toWIN("Источник перехода"),
		"CODE" => "SOURCE",
		"VALUE" => toWIN($value)
	);
	CSaleOrderPropsValue::Add($arFields);
}
?>