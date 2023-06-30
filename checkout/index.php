<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . '/js/checkout.js');
setPageTitle(GetMessage("CHECKOUT_TITLE"));?>
<?
$currentBasket = currentBasket();
$iblockID = getElementIblock(key($currentBasket));
if ($iblockID == 4) $sectionCode = "DISH_PLACE"; else $sectionCode = "TABLE_PLACE";
$res = CIBlockElement::GetProperty($iblockID, key($currentBasket), "sort", "asc", array("CODE" => $sectionCode));
if ($ob = $res->GetNext()) {  
    $currentItemPlace = $ob["VALUE"]; 
}

if (!$currentItemPlace) {
    header("Location: http://".SITE_SERVER_NAME);
}

$arSelect = Array("NAME", "DETAIL_PAGE_URL", "PROPERTY_PLACE_TYPE", "PROPERTY_PLACE_DELIVERY", "PROPERTY_PLACE_TAKEAWAY", "PROPERTY_PLACE_ACQUIRING", "PROPERTY_PLACE_COURIER_CARD", "PROPERTY_PLACE_SBER_ONLINE");
$arFilter = Array("ID" => $currentItemPlace);
$res = CIBlockElement::GetList(Array(), $arFilter, false, false, $arSelect);
if ($placeInfo = $res->GetNext()) {
    $placeType = $placeInfo["PROPERTY_PLACE_TYPE_VALUE"];
    while ($placeInfoElse = $res->GetNext()) {
        $placeType .= "-".$placeInfoElse["PROPERTY_PLACE_TYPE_VALUE"];
    }
}

global $USER;
$arGroups = $USER->GetUserGroupArray();
$isAdmin = in_array(1, $arGroups);
$isOperator = in_array(6, $arGroups);
?>

<div class="row">
    <div class="col-lg-7">
        <div class="order">
            <div class="place-slider-item-top">
                <a href="<?=$placeInfo["DETAIL_PAGE_URL"]?>">
                <span class="place-slider-item-top__title"><?=trimCityName($placeInfo["NAME"])?></span>
                <span class="place-slider-item-top__type"><?=$placeType?></span>
                </a>
            </div>
            <?$APPLICATION->IncludeComponent(
				"bitrix:sale.basket.basket.small",
				"checkout_basket",
				Array(
					"PATH_TO_BASKET" => "/personal/cart/",
					"PATH_TO_ORDER" => "/personal/order/"
				)
			);?>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="order-credential">
            <form action="">
                <div class="order-credential__name">
                    <input name="name" type="text" placeholder="<?=GetMessage("INPUT_NAME")?>">
                </div>
                <div class="order-credential__phone">
                    <input name="phone" type="text" placeholder="<?=GetMessage("INPUT_PHONE")?>">
                </div>
                <div class="order-credential__type">
                    <input id="delivery" type="radio" name="type" value="0"<?if (!$placeInfo["PROPERTY_PLACE_DELIVERY_VALUE"]) echo " disabled"; if ($placeInfo["PROPERTY_PLACE_DELIVERY_VALUE"] && !$GLOBALS["ORDER_HAS_TABLE"]) echo " checked";?>>
                    <label for="delivery"<?if (!$placeInfo["PROPERTY_PLACE_DELIVERY_VALUE"]) echo " class=\"disabled\""?>><?=GetMessage("INPUT_DELIVERY")?></label>
                    <input id="out" type="radio" name="type" value="1"<?if (!$placeInfo["PROPERTY_PLACE_TAKEAWAY_VALUE"]) echo " disabled"?>>
                    <label for="out"<?if (!$placeInfo["PROPERTY_PLACE_TAKEAWAY_VALUE"]) echo " class=\"disabled\""?>><?=GetMessage("INPUT_TAKEAWAY")?></label>
                </div>
                <div class="order-credential__address">
                    <input name="address" type="text" placeholder="<?=GetMessage("INPUT_ADDRESS")?>">
                </div>
                <div class="order-credential__time">
                    <input name="time" type="text" placeholder="<?=GetMessage("INPUT_TIME")?>">
                </div>
                <div class="order-credential__payment">
                    <?if ($placeInfo["PROPERTY_PLACE_CASH_VALUE"]) {?>
                        <input id="cash" type="radio" name="payment" value="0" checked>
                        <label for="cash"><?=GetMessage("INPUT_CASH")?></label>
                    <?}?>
					<?if ($placeInfo["PROPERTY_PLACE_COURIER_CARD_VALUE"]) {?>
						<input id="courier" type="radio" name="payment" value="1">
						<label for="courier"><?=ucfirst(GetMessage("PAYMENT_COURIER"))?></label>
					<?}?>
					<?if ($placeInfo["PROPERTY_PLACE_SBER_ONLINE_VALUE"]) {?>
						<input id="sber" type="radio" name="payment" value="2">
						<label for="sber"><?=ucfirst(GetMessage("PAYMENT_SBER"))?></label>
					<?}?>
					<?if ($placeInfo["PROPERTY_PLACE_ACQUIRING_VALUE"]) {?>
						<input id="card" type="radio" name="payment" value="3">
						<label for="card"><?=ucfirst(GetMessage("PAYMENT_ONLINE"))?></label>
					<?}?>	
                </div>
                <div class="order-credential__persons">
                    <input name="persons" type="number" min="1" max="20" placeholder="<?=GetMessage("INPUT_PERSONS")?>">
                </div>
                <div class="order-credential__text">
                    <textarea name="comments" placeholder="<?=GetMessage("INPUT_COMMENTS")?>"></textarea>
                </div>
				<div class="order-credential__agree">
                    <input type="checkbox" name="agree" value="agree"><span><?=GetMessage("INPUT_AGREEMENT_AGREE")?></span></br>
                </div>
				<?if ($isAdmin || $isOperator) {?>
					<button onClick="ga( 'send', 'event', 'knopka_zakaza', 'oplata' );" class="order-button no-check"><?=GetMessage("ORDER")?></button>
				<?} else {?>
					<button onClick="ga( 'send', 'event', 'knopka_zakaza', 'oplata' );" class="order-button disabled" disabled><?=GetMessage("ORDER")?></button>
				<?}?>
                
            </form>
        </div>
    </div>
</div>

<div style="display: none;">
    <div id="other-place-popup" class="sms-popup">
        <p><?=GetMessage("CHECKOUT_WAIT_CODE")?></p>
        <p><?=GetMessage("WRONG_CODE")?></p>
        <input type="text" placeholder="<?=GetMessage("CHECKOUT_CODE")?>">
        <button class="popup-yes" onclick="yaCounter31773131.reachGoal('Zakaz'); return true;">
            <span><?=GetMessage("STATUS_CHECK")?></span>
            <img src="/include/img/indicator.gif">
        </button>
    </div>
</div>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>