<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$sum = 0;
$quantity = 0;

$orderType = "type0";
$tableIsHere = false;
foreach ($arResult["ITEMS"] as $itemres){
	if ($itemres["CATALOG_XML_ID"] != 4) $tableIsHere = true;
	$sum +=  $itemres["QUANTITY"] *  $itemres["PRICE"];
	$quantity = $quantity + 1;
}

if ($sum > 0) {
	$summary = $sum." р.";
} else {
	$summary = "";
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
$tables = Array();
?>

<div class="order-items">
    <ul class="main-nav-cart-order">
    	<?foreach ($arResult["ITEMS"] as $item) {
    		if (getElementIblock($item["PRODUCT_ID"]) == 4) {
	    		$dishRes = CIBlockElement::GetList(Array(), 
		                                    	   Array('IBLOCK_ID' => 4, 'ID' => $item["PRODUCT_ID"]), 
		                                     	   false, 
		                                   		   false, 
		                                     	   Array("DETAIL_PICTURE"));
	    		if($dish = $dishRes->GetNext()) {
	    			$image = cropImage($dish["DETAIL_PICTURE"], 100, 100);
	    		}?>
	    		<li data-record="<?=$item["ID"]?>" class="delivery takeaway reservation">
		            <img src="<?=$image?>" alt="<?=$item["NAME"]?>">
		            <button class="main-nav-cart-order__cancel"></button>
		            <a><?=$item["NAME"]?></a>
		            <?if ($item["CATALOG_XML_ID"] == 4) {?>
		            	<button class="main-nav-cart-order__less"></button>
		            	<span class="main-nav-cart-order__amount"><?="x ".floor($item['QUANTITY'])?></span>
		            	<button class="main-nav-cart-order__more"></button>
		            <?}?>
		            <span class="main-nav-cart-order__price"><?=$item["PRICE"] * floor($item['QUANTITY'])." р."?></span>
		        </li>
	    	<?} else {
	    		$tables[] = $item;
	    		$GLOBALS["ORDER_HAS_TABLE"] = true;
	    	}?>
		<?}?>
    </ul>
    <?if (count($tables) > 0) {?>
    <ul class="main-nav-cart-order table">
    	<?foreach ($tables as $item) {
    		$res = CIBlockElement::GetByID($item["PRODUCT_ID"]);
			if ($ar_res = $res->GetNext()) {
				$image = cropImage($ar_res["DETAIL_PICTURE"], 100, 100);
			}?>
	        <li data-record="<?=$item["ID"]?>" class="reservation">
	            <img src="<?=$image?>" alt="<?=$item["NAME"]?>">
	            <button class="main-nav-cart-order__cancel"></button>
	            <a><?=$item["NAME"]?></a>
	            <span class="main-nav-cart-order__price"><?=$item["PRICE"] * floor($item['QUANTITY'])." р."?></span>
	        </li>
        <?}?>
    </ul>
    <?}?>
    <div class="order-total">
        <div>
            <span>Итого:</span>
            <span><?=$summary?></span>
            <button class="main-nav-cart-order__cancel"></button>
        </div>
    </div>

    <?if ($placeFields["PROPERTY_PLACE_DELIVERY_VALUE"]) {
    	$delivery = "бесплатно";
    	if ($placeFields["PROPERTY_PLACE_DELIVERY_PRICE_VALUE"] > 0) {
            $delivery = "от ".round($placeFields["PROPERTY_PLACE_DELIVERY_PRICE_VALUE"])."р.";
        } else {
            if ($placeFields["PROPERTY_FREE_DELIVERY_FROM_VALUE"] > 0) {
                $delivery .= " от ".round($placeFields["PROPERTY_FREE_DELIVERY_FROM_VALUE"])."р.";
            }
        }?>
	    <div class="order-zone">
	        <div>
	        	<span class="icon"></span>
	            <a href="/ajax/zones.php?place=<?=$placeFields["ID"]?>" class="order-place__zones" data-sid="<?=$placeFields["PROPERTY_PLACE_ZONES_SID_VALUE"]?>"><b>Зоны доставки</b></a>
	            <span class="price">Стоимость доставки: <?=$delivery?></span>
	        </div>
	    </div>
    <?}?>
</div>