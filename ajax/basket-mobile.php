<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 

CModule::IncludeModule("sale");
CModule::IncludeModule("catalog");

if($_POST["ajaxaddid"] && $_POST["ajaxaction"] == 'add'){
	
	//$res = CIBlockElement::GetProperty(4, $_POST["ajaxaddid"], "sort", "asc", array("CODE" => "DISH_PLACE"));
	//if ($ob = $res->GetNext()) {  $dishPlace = $ob["VALUE"]; }
	$currentBasket = currentBasket();
	if (count($currentBasket) > 0) {
		
		$iblockID = getElementIblock($_POST["ajaxaddid"]);
		if ($iblockID == 4) $sectionCode = "DISH_PLACE"; else $sectionCode = "TABLE_PLACE";
		$res = CIBlockElement::GetProperty($iblockID, $_POST["ajaxaddid"], "sort", "asc", array("CODE" => $sectionCode));
		if ($ob = $res->GetNext()) {  $currentItemPlace = $ob["VALUE"]; }
		
		$iblockID = getElementIblock(key($currentBasket));
		if ($iblockID == 4) $sectionCode = "DISH_PLACE"; else $sectionCode = "TABLE_PLACE";
		$res = CIBlockElement::GetProperty($iblockID, key($currentBasket), "sort", "asc", array("CODE" => $sectionCode));
		if ($ob = $res->GetNext()) {  $addedItemPlace = $ob["VALUE"]; }
		
		if ($currentItemPlace != $addedItemPlace) die($currentItemPlace); 
		else Add2BasketByProductID($_POST["ajaxaddid"], 1, array());
	} else {
		Add2BasketByProductID($_POST["ajaxaddid"], 1, array());
	}
	if (getElementIblock($_POST["ajaxaddid"]) == 10) {
		$arFields = array("QUANTITY" => 1);
		CSaleBasket::Update($_POST["ajaxaddid"], $arFields);
	}
}


if($_POST["ajaxdeleteid"] && $_POST["ajaxaction"] == 'delete'){
    CSaleBasket::Delete($_POST["ajaxdeleteid"]);
}

if($_POST["ajaxbasketcountid"] && $_POST["ajaxbasketcount"] && $_POST["ajaxaction"] == "update") {
	$arFields = array(
       "QUANTITY" => $_POST["ajaxbasketcount"]
    );
	CSaleBasket::Update($_POST["ajaxbasketcountid"], $arFields);
}
if($_POST["ajaxaction"] == 'delete_all') {
	CSaleBasket::DeleteAll(CSaleBasket::GetBasketUserID());
}

?>

<?$APPLICATION->IncludeComponent(
    "bitrix:sale.basket.basket.small",
    "mob_basket",
    Array(
        "PATH_TO_BASKET" => "/personal/cart/",
        "PATH_TO_ORDER" => "/personal/order/"
    )
);?>
