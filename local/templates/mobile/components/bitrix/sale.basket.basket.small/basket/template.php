<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$summary = 0;
$quantity = 0;

$orderType = "type0";
$tableIsHere = false;
foreach ($arResult["ITEMS"] as $itemres){
	if ($itemres["CATALOG_XML_ID"] != 4) $tableIsHere = true;
	$summary +=  $itemres["QUANTITY"] *  $itemres["PRICE"];
	$quantity = $quantity + 1;
}


$iblockID = getElementIblock($arResult["ITEMS"][0]["PRODUCT_ID"]);
if ($iblockID == 4) 
	$sectionCode = "DISH_PLACE"; 
else 
	$sectionCode = "TABLE_PLACE";

$res = CIBlockElement::GetProperty($iblockID, $arResult["ITEMS"][0]["PRODUCT_ID"], "sort", "asc", array("CODE" => $sectionCode));
if ($ob = $res->GetNext()) {  
    $placeRes = CIBlockElement::GetList(Array(), 
    								    Array('IBLOCK_ID' => 5, 'ID' => $ob["VALUE"]), 
		                                false, 
		                                false, 
		                                Array("ID", "PROPERTY_PLACE_DELIVERY", "PROPERTY_PLACE_MIN_ORDER", "PROPERTY_PLACE_ZONES_SID", "PROPERTY_PLACE_DELIVERY_PRICE", "PROPERTY_PLACE_FREE_DELIVERY_FROM"));
    $placeFields = $placeRes->GetNext();
}

$currentService = $_COOKIE["place".$placeFields["ID"]."_service"];
if (!$currentService) {
	$currentService = "delivery";
}

if ($currentService == "delivery") {
	$minOrder = round($placeFields["PROPERTY_PLACE_MIN_ORDER_VALUE"]);
} else {
	$minOrder = 0;
}
?>

<div class="list-block basket-list <?=$currentService?>">
	<ul>
		<?foreach ($arResult["ITEMS"] as $item) {
    		if (getElementIblock($item["PRODUCT_ID"]) == 4) {
	    		$dishRes = CIBlockElement::GetList(Array(), 
		                                    	   Array('IBLOCK_ID' => 4, 'ID' => $item["PRODUCT_ID"]), 
		                                     	   false, 
		                                   		   false, 
		                                     	   Array("DETAIL_PICTURE"));
	    		$dish = $dishRes->GetNext();
				?>
			<li class="dish-block item-content">
				<div class="dish-info item-inner" data-price="<?=(int)$item["PRICE"]?>" data-weight="<?=(int)$item["WEIGHT"]?>" data-record="<?=$item["ID"]?>">
					<div class="title"><?=$item["NAME"]?></div>			
					<div class="weight"><span class="weight-val"><?=($item["WEIGHT"] * floor($item['QUANTITY']))?></span> <?=dishWeightUnits($item["PRODUCT_ID"]);?></div>
					<div class="delete-button"></div>
					<div class="price"><span class="price-val"><?=($item["PRICE"] * floor($item['QUANTITY']))?></span> р.</div>	
					<a href="#" class="button at-basket enabled button-fill button-raised">
						<span class="minus<?if (floor($item['QUANTITY']) == 1) echo " disabled"?>">-</span>
						<span class="quantity"><span class="quantity-val"><?=floor($item['QUANTITY'])?></span> шт.</span>
						<span class="plus">+</span>
					</a>
				</div>	
			</li>
			<?} else {?>
			<li class="dish-block item-content table">
				<div class="dish-info item-inner" data-record="<?=$item["ID"]?>">
					<div class="title"><?=$item["NAME"]?></div>			
					<div class="delete-button"></div>
					<div class="price"><span class="price-val"><?=($item["PRICE"])?></span> р.</div>	
					
					<?if ($currentService != "reservation") {?>
						<button type="button" class="button table button-fill button-raised color-gray">Не доступен</button>
					<?}?>
					
				</div>	
			</li>
			<?}?>
		<?}?>
	</ul>
</div>

<div class="toolbar toolbar-bottom checkout">
	<div class="toolbar-inner">
		<div class="grand-total">
			<div class="order-price"><?=$summary?> р.</div>
			<div class="min-price">мин. заказ: <span class="min-price-val"><?=$minOrder?></span> р.</div>
		</div>
		<a href="/mob/checkout.php" class="button button-fill button-raised"<?if ($summary < $minOrder) echo " disabled"?>>Оформить заказ</a>
	</div>
</div>