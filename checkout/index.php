<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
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

<main class="main">
    <div class="main-content">
        <div class="container">
            <div class="main-content-wrapper flex js-cart-view">
                <? CCart::getInstance()->getView('checkout'); ?>
            </div>
        </div>
    </div>
</main>

<div style="display: none;">
    <div id="other-place-popup" class="sms-popup js-sms-popup">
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