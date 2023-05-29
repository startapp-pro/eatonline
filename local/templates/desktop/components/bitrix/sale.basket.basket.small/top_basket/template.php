<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$sum = 0;
$quantity = 0;
if ($quantity == 0) { setcookie('current_order_type', '', time()-300); $GLOBALS["basket_is_clear"] = true;}

$orderType = "type0";
$tableIsHere = false;
foreach ($arResult["ITEMS"] as $itemres){
	$sum +=  $itemres["QUANTITY"] *  $itemres["PRICE"];
	$quantity = $quantity + 1;
}

if ($sum > 0) {
	$summary = number_format($sum, 0, '', ' ')." р.";
} else {
	$summary = "";
}

$servivesCount = 0;

if ($arResult["ITEMS"][0]) {
	
	if (getElementIblock($arResult["ITEMS"][0]["PRODUCT_ID"]) == 4) {
		
		$res = CIBlockElement::GetProperty(4, $arResult["ITEMS"][0]["PRODUCT_ID"], "sort", "asc", array("CODE" => "DISH_PLACE"));
		if ($ob = $res->GetNext()) {  $dishPlace = $ob["VALUE"]; }

		$res = CIBlockElement::GetProperty(5, $dishPlace, "sort", "asc", array("CODE" => "PLACE_MIN_ORDER"));
		if ($ob = $res->GetNext()) {  $minOrder = round($ob["VALUE"]); }
		
		$res = CIBlockElement::GetProperty(5, $dishPlace, "sort", "asc", array("CODE" => "PLACE_DELIVERY"));
		if ($ob = $res->GetNext()) {  $placeDelivery = $ob["VALUE"]; if($ob["VALUE"]) $servivesCount++; else $orderType = "type1";}
		
		$res = CIBlockElement::GetProperty(5, $dishPlace, "sort", "asc", array("CODE" => "PLACE_TAKEAWAY"));
		if ($ob = $res->GetNext()) {  $placeTakeaway = $ob["VALUE"]; if($ob["VALUE"]) $servivesCount++; else $orderType = "type0";}
		
	} else {
		$res = CIBlockElement::GetProperty(10, $arResult["ITEMS"][0]["PRODUCT_ID"], "sort", "asc", array("CODE" => "TABLE_PLACE"));
		if ($ob = $res->GetNext()) {  $dishPlace = $ob["VALUE"]; }
		$minOrder = 0;
	}	

	$placeRes = CIBlockElement::GetList(Array(), 
								   Array("IBLOCK_ID" => 5, "ID" => $dishPlace),
								   false,
								   false,
								   Array("NAME", 
								   	"DETAIL_PAGE_URL",
								   	"PROPERTY_PLACE_TYPE"));
	$placeInfo = $placeRes->GetNext();
	$placeType = $placeInfo["PROPERTY_PLACE_TYPE_VALUE"];
	while ($placeInfoElse = $placeRes->GetNext()) {
		$placeType .= "-".$placeInfoElse["PROPERTY_PLACE_TYPE_VALUE"];
	}
}

$orderType = "type0";

	
if (isset($_COOKIE["current_order_type"])) $orderType = $_COOKIE["current_order_type"];
$GLOBALS["ordType"] = $orderType;

$_SESSION["order_type"] = $orderType;

switch ($orderType) {
	case "type0":
	break;
		$serviceIconClass = "delivery";
	case "type1":
		$serviceIconClass = "takeaway";
	break;
	break;
}
global $APPLICATION;
?>
<li class="main-nav-cart <?echo ($quantity > 0) ? "full" : "empty";?>" <?if ($APPLICATION->GetCurPage(false) == "/checkout/") echo " style=\"display: none\"";?>>
	<a class="main-nav__button">
		<div class="main-nav-cart__summary"><?=$summary?></div>
		<?drawSVG("menu_cart.svg")?>
		<?drawSVG("menu_expand_arrow.svg")?>
	</a>
	<div class="main-nav-cart__quantity"><?=$quantity?></div>
	<div class="main-nav-submenu">
	  <a class="main-nav-basket-place" href="<?=$placeInfo["DETAIL_PAGE_URL"]?>">
        <span class="main-nav-basket-place__title"><?=$placeInfo["NAME"]?></span>
        <span class="main-nav-basket-place__type"><?=$placeType?></span>
      </a>
	  <ul class="main-nav-cart-order">
		<?foreach ($arResult["ITEMS"] as $item){?>
		<li data-record="<?=$item["ID"]?>">
		  <button class="main-nav-cart-order__cancel"></button>
		  <a><?=$item["NAME"]?></a>
		  <?if ($item["CATALOG_XML_ID"] == 4) {?>
		  <button class="main-nav-cart-order__less"></button>
		  <span class="main-nav-cart-order__amount"><?="x ".floor($item['QUANTITY'])?></span>
		  <button class="main-nav-cart-order__more"></button>
		  <?}?>
		  <span class="main-nav-cart-order__price"><?=number_format($item["PRICE"] * floor($item['QUANTITY']), 0, '', ' ')." р."?></span>
		</li>
		<?}?>
		<li class="main-nav-cart-order__total">
		  <button class="main-nav-cart-order__cancel"></button><span class="main-nav-cart-order__price"><?="Итого: ".$summary?></span>
		</li>
	  </ul>
	  <?if ($sum < $minOrder) {?>
	  <span class="main-nav-cart-order__minimal">Мин. заказ <?=$minOrder?> р.</span>
	  <?} else {?>
	  <a class="main-nav-cart-order__checkout" href="/checkout/">Оформить заказ</a>
	  <?}?>
	</div>
</li>