<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$sum = 0;
$quantity = 0;
if ($quantity == 0) { setcookie('current_order_type', '', time()-300); $GLOBALS["basket_is_clear"] = true;}

foreach ($arResult["ITEMS"] as $itemres){
    $sum +=  $itemres["QUANTITY"] *  $itemres["PRICE"];
    $quantity = $quantity + 1;
}

if ($sum > 0) {
    $summary = number_format($sum, 0, '', ' ');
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

?>

<a href="/checkout/" class="header-cart <?= empty($quantity) ? '' : 'header-cart--not-empty'?>" title="Перейти в корзину">
    <span class="icon icon--lg">
        <svg>
            <use xlink:href="#icon-cart"></use>
        </svg>
    </span>
    <? if (!empty($summary)) : ?>
    <span class="header-cart__content"><?= $summary?> руб.</span>
    <? endif; ?>
</a>
