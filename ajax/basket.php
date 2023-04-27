<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 

/*

Добавление блюда
basket.php?action=add&addId=19587
addId - ID блюда
возвращает id записи в корзине

Изменение количества
basket.php?action=update&recId=2698095

Удаление блюда
basket.php?action=delete&recId=2698095 
recId - id записи в корзине

Очистка корзины
basket.php?action=clear

Обновление html корзины сверху
basket.php?action=refresh

*/

CModule::IncludeModule("sale");
CModule::IncludeModule("catalog");

switch ($_REQUEST["action"]){
case "add":

	$position;
	$currentBasket = currentBasket();

	if (count($currentBasket) > 0) {
		
		$iblockID = getElementIblock($_REQUEST["addId"]);
		if ($iblockID == 4) {
			$sectionCode = "DISH_PLACE";
		} else {
			$sectionCode = "TABLE_PLACE";
			currentBasketClearTables();	
		}
			
		$res = CIBlockElement::GetProperty($iblockID, $_REQUEST["addId"], "sort", "asc", array("CODE" => $sectionCode));
		if ($ob = $res->GetNext()) {  
			$newItemPlace = $ob["VALUE"]; 
		}

		$iblockID = getElementIblock(key($currentBasket));
		if ($iblockID == 4) $sectionCode = "DISH_PLACE"; else $sectionCode = "TABLE_PLACE";
		$res = CIBlockElement::GetProperty($iblockID, key($currentBasket), "sort", "asc", array("CODE" => $sectionCode));
		if ($ob = $res->GetNext()) {  
			$currentItemPlace = $ob["VALUE"]; 
		}
		
		if ($newItemPlace != $currentItemPlace) {
			$result = "other-".$currentItemPlace;
		} else {
			$result = Add2BasketByProductID($_REQUEST["addId"], 1, array());
		}
	} else {
		$result = Add2BasketByProductID($_REQUEST["addId"], 1, array());
	}
	if ($result) 
		echo $result;
	else 
		echo "fail";

	break;
case "delete":
	if (CSaleBasket::Delete($_REQUEST["recId"]))
    	echo "success";
	break;	
	
case "update":
	if (CSaleBasket::Update($_REQUEST["recId"], array("QUANTITY" => $_REQUEST["count"])))
		echo "success";
	break;	
	
case "clear":
	if (CSaleBasket::DeleteAll(CSaleBasket::GetBasketUserID()))
		echo "success";
	else 
		echo "fail";
	break;		
case "refresh":
	$APPLICATION->IncludeComponent(
		"bitrix:sale.basket.basket.small",
		"top_basket",
		Array(
			"PATH_TO_BASKET" => "/personal/cart/",
			"PATH_TO_ORDER" => "/personal/order/"
		)
	);
	break;	
case "checkout_refresh":
	$APPLICATION->IncludeComponent(
		"bitrix:sale.basket.basket.small",
		"checkout_basket",
		Array(
			"PATH_TO_BASKET" => "/personal/cart/",
			"PATH_TO_ORDER" => "/personal/order/"
		)
	);
	break;
case "status":
	if ($_REQUEST['number']) {
		$strSql = "SELECT STATUS_ID FROM b_sale_order WHERE ACCOUNT_NUMBER = ".htmlspecialcharsbx($_REQUEST['number']);
		$res = $DB->Query($strSql);
		$arElement = $res->GetNext();
		echo $arElement["STATUS_ID"];
	}
	break;
case "count":
	echo currentBasketCount();
	break;
case "summary":
	$properties = currentBasketProperties();
	echo $properties["total_price"];
	break;
}
?>
