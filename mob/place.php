<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
$placeName = trimCityName(getPlaceName($_REQUEST["ID"]));
//setPageTitle($placeName);
$APPLICATION->SetPageProperty("nav_title", $placeName);
$APPLICATION->SetPageProperty("data_page", "place");
$APPLICATION->SetPageProperty("show_basket", true);
$APPLICATION->SetPageProperty("address_entering", true);


$res = CIBlockElement::GetList(Array(), Array('IBLOCK_ID'=> 5, 'CODE' => $_REQUEST["placeCode"]), false, false, Array("ID", "NAME", "PROPERTY_PLACE_ZONES_JSON", "PROPERTY_PLACE_ON_MAP", "PROPERTY_PLACE_MAP_MARKER"));
if($ob = $res->GetNextElement()) {
	$placeInfo = $ob->GetFields();
	$zonesJsonLink = CFile::GetPath($placeInfo["PROPERTY_PLACE_ZONES_JSON_VALUE"]);
	$placeCoordinates = $placeInfo["PROPERTY_PLACE_ON_MAP_VALUE"];//explode(",", $placeInfo["PROPERTY_PLACE_ON_MAP_VALUE"]);
	$markersMap = allSvgMarkers();
	$markerPath = $markersMap[$placeInfo["PROPERTY_PLACE_MAP_MARKER_VALUE"]];
}

$curCity = cityNameMob($GLOBALS["CURRENT_CITY"]);

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_after.php");?>

<?if (elementActive($placeInfo["ID"])) {?>
	
<div id="tab-menu" class="tab active" data-zones_link="<?=$zonesJsonLink?>" data-place_coords="<?=$placeCoordinates?>" data-marker="<?=$markerPath?>" data-name="<?=$placeName?>" data-city="<?=$curCity["parent"]?>">	

<?$APPLICATION->IncludeComponent(
	"bitrix:news.detail",
	"place_details",
	Array(
		"IBLOCK_TYPE" => "catalog",
		"IBLOCK_ID" => "5",
		"ELEMENT_ID" => $placeInfo["ID"],
		"ELEMENT_CODE" => "",
		"CHECK_DATES" => "N",
		"FIELD_CODE" => array("ID","CODE",""),
		"PROPERTY_CODE" => array("PLACE_TYPE","PLACE_ADRESS","PLACE_MIN_ORDER","PLACE_DELIVERY_PRICE","PLACE_WORK_TIME_TEXT","PLACE_ZONES_SID","PLACE_DELIVERY_INFO","PLACE_DELIVERY","PLACE_TAKEAWAY","PLACE_LOGO","PLACE_KITCHENS","PLACE_MOBILE_BACK","PLACE_FOOTNOTE", "PLACE_COURIER_CARD", "PLACE_SBER_ONLINE", "PLACE_SCHEME", "PLACE_OUTPUTS", "PLACE_COMINGSOON", "PLACE_DELIVERY_TIME"),
		"IBLOCK_URL" => "#CODE#",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"AJAX_OPTION_HISTORY" => "N",
		"CACHE_TYPE" => "N",
		"CACHE_TIME" => "36000000",
		"CACHE_GROUPS" => "N",
		"SET_TITLE" => "N",
		"SET_BROWSER_TITLE" => "N",
		"BROWSER_TITLE" => "-",
		"SET_META_KEYWORDS" => "Y",
		"META_KEYWORDS" => "-",
		"SET_META_DESCRIPTION" => "Y",
		"META_DESCRIPTION" => "-",
		"SET_STATUS_404" => "N",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "Y",
		"ADD_SECTIONS_CHAIN" => "Y",
		"ADD_ELEMENT_CHAIN" => "N",
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"USE_PERMISSIONS" => "N",
		"DISPLAY_DATE" => "Y",
		"DISPLAY_NAME" => "Y",
		"DISPLAY_PICTURE" => "Y",
		"DISPLAY_PREVIEW_TEXT" => "Y",
		"USE_SHARE" => "N",
		"PAGER_TEMPLATE" => ".default",
		"DISPLAY_TOP_PAGER" => "N",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"PAGER_TITLE" => "Страница",
		"PAGER_SHOW_ALL" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"COMPONENT_TEMPLATE" => "place_details",
		"DETAIL_URL" => "",
		"SET_CANONICAL_URL" => "N",
		"SET_LAST_MODIFIED" => "N",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"SHOW_404" => "N",
		"MESSAGE_404" => ""
	)
);?>

<?$placeFilter = array('=PROPERTY_61' => array($_REQUEST["ID"]));?>
<?$APPLICATION->IncludeComponent(
	"bitrix:catalog.section",
	"place_menu",
	Array(
		"ACTION_VARIABLE" => "action",
		"ADD_PICT_PROP" => "-",
		"ADD_PROPERTIES_TO_BASKET" => "N",
		"ADD_SECTIONS_CHAIN" => "N",
		"ADD_TO_BASKET_ACTION" => "ADD",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"BACKGROUND_IMAGE" => "-",
		"BASKET_URL" => "/personal/basket.php",
		"BROWSER_TITLE" => "-",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "N",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"COMPONENT_TEMPLATE" => "place_menu_fast",
		"CONVERT_CURRENCY" => "N",
		"DETAIL_URL" => "",
		"DISPLAY_BOTTOM_PAGER" => "N",
		"DISPLAY_TOP_PAGER" => "N",
		"ELEMENT_SORT_FIELD" => "sort",
		"ELEMENT_SORT_FIELD2" => "catalog_PRICE_1",
		"ELEMENT_SORT_ORDER" => "asc",
		"ELEMENT_SORT_ORDER2" => "asc",
		"FILTER_NAME" => "placeFilter",
		"HIDE_NOT_AVAILABLE" => "N",
		"IBLOCK_ID" => "4",
		"IBLOCK_TYPE" => "catalog",
		"INCLUDE_SUBSECTIONS" => "Y",
		"LABEL_PROP" => "-",
		"LINE_ELEMENT_COUNT" => "3",
		"MESSAGE_404" => "",
		"MESS_BTN_ADD_TO_BASKET" => "В корзину",
		"MESS_BTN_BUY" => "Купить",
		"MESS_BTN_DETAIL" => "Подробнее",
		"MESS_BTN_SUBSCRIBE" => "Подписаться",
		"MESS_NOT_AVAILABLE" => "Нет в наличии",
		"META_DESCRIPTION" => "-",
		"META_KEYWORDS" => "-",
		"OFFERS_LIMIT" => "5",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => ".default",
		"PAGER_TITLE" => "Товары",
		"PAGE_ELEMENT_COUNT" => "1000",
		"PARTIAL_PRODUCT_PROPERTIES" => "N",
		"PRICE_CODE" => array("BASE"),
		"PRICE_VAT_INCLUDE" => "N",
		"PRODUCT_ID_VARIABLE" => "id",
		"PRODUCT_PROPERTIES" => array(""),
		"PRODUCT_PROPS_VARIABLE" => "prop",
		"PRODUCT_QUANTITY_VARIABLE" => "",
		"PRODUCT_SUBSCRIPTION" => "N",
		"PROPERTY_CODE" => array("DISH_BY_UNITS","DISH_PLACE","DISH_KITCHEN","DISH_BY_WEIGHT","DISH_DET_WEIGHT",""),
		"SECTION_CODE" => "",
		"SECTION_ID" => "",
		"SECTION_ID_VARIABLE" => "SECTION_ID",
		"SECTION_URL" => "",
		"SECTION_USER_FIELDS" => array("",""),
		"SEF_MODE" => "N",
		"SET_BROWSER_TITLE" => "N",
		"SET_LAST_MODIFIED" => "N",
		"SET_META_DESCRIPTION" => "N",
		"SET_META_KEYWORDS" => "N",
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "N",
		"SHOW_404" => "N",
		"SHOW_ALL_WO_SECTION" => "Y",
		"SHOW_CLOSE_POPUP" => "N",
		"SHOW_DISCOUNT_PERCENT" => "N",
		"SHOW_OLD_PRICE" => "N",
		"SHOW_PRICE_COUNT" => "1",
		"TEMPLATE_THEME" => "blue",
		"USE_MAIN_ELEMENT_SECTION" => "N",
		"USE_PRICE_COUNT" => "N",
		"USE_PRODUCT_QUANTITY" => "Y"
	)
);?>

</div>
<?if ($GLOBALS["placeClosedAlert"]) {?>
	<div style="display: none" id="placeClosedAlert"><?=$GLOBALS["placeClosedAlert"]?></div>
	<?}?>
<?}?>
<?if ($GLOBALS["footNote"] != "") {?>
<div class="content-block footnote">
	<div class="alert alert-reminder">
		<div class="alert-media">
			<i class="fa fa-fw fa-lg fa-info"></i>
		</div>
		<div class="alert-text"><?=$GLOBALS["footNote"]?></div>
	</div>
</div>

<?}?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>