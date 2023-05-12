<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
//$GLOBALS["CURRENT_CITY"] = currentCity();

$title = "Заказ и бесплатная доставка еды ".cityName($GLOBALS["CURRENT_CITY"])."&#127829;";
setPageTitle($title);
$mobile = isMobileDevice();
if ($mobile) {
	$APPLICATION->SetPageProperty("nav_title", "EATonline");
	$APPLICATION->SetPageProperty("content_class", "places");
	$APPLICATION->SetPageProperty("show_tabs", true);
	$APPLICATION->SetPageProperty("current_tab", "places");
	$APPLICATION->SetPageProperty("show_basket", true);
	$APPLICATION->SetPageProperty("main_page", true);
	$APPLICATION->SetPageProperty("data_page", "home");
}
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_after.php");

$APPLICATION->IncludeComponent(
    "bitrix:catalog.section.list",
    "dtypes_on_main",
    array(
        "IBLOCK_TYPE" => "catalog",
        "IBLOCK_ID" => "4",
        "SECTION_ID" => "",
        "SECTION_CODE" => "",
        "COUNT_ELEMENTS" => "N",
        "TOP_DEPTH" => "1",
        "SECTION_FIELDS" => array(
            0 => "",
            1 => "",
        ),
        "SECTION_USER_FIELDS" => array(
            0 => "UF_DTYPE_COL_ICON",
            1 => "UF_DTYPE_CATEGORY",
            2 => "",
        ),
        "VIEW_MODE" => "TILE",
        "SHOW_PARENT_NAME" => "N",
        "SECTION_URL" => "",
        "CACHE_TYPE" => "Y",
        "CACHE_TIME" => "36000000",
        "CACHE_GROUPS" => "Y",
        "ADD_SECTIONS_CHAIN" => "N",
        "HIDE_SECTION_NAME" => "N",
        "COMPONENT_TEMPLATE" => "dtypes_on_main"
    ),
    false
);?>

<?if ($mobile) {?>
	<?$APPLICATION->IncludeComponent(
		"bitrix:news.list", 
		"places_on_main",
		array(
			"IBLOCK_TYPE" => "catalog",
			"IBLOCK_ID" => "5",
			"NEWS_COUNT" => "100",
			"SORT_BY1" => "RAND",
			"SORT_ORDER1" => "DESC",
			"SORT_BY2" => "SORT",
			"SORT_ORDER2" => "ASC",
			"FILTER_NAME" => "",
			"FIELD_CODE" => array(
				0 => "CODE",
				1 => "NAME",
				2 => "PREVIEW_PICTURE",
				3 => "DETAIL_PICTURE",
				4 => "",
			),
			"PROPERTY_CODE" => array(
				0 => "PLACE_TYPE",
				1 => "PLACE_ADRESS",
				2 => "PLACE_DELIVERY_PRICE",
				3 => "PLACE_WORK_TIME_TEXT",
				4 => "PLACE_COMINGSOON",
				5 => "PLACE_RESERVATION",
				6 => "PLACE_DELIVERY",
				7 => "PLACE_TAKEAWAY",
				8 => "PLACE_KITCHENS",
				9 => "PLACE_FREE_DELIVERY_FROM",
				10 => "PLACE_COURIER_CARD",
				11 => "PLACE_SBER_ONLINE",
				12 => "PLACE_DELIVERY_TIME",
				13 => "PLACE_MIN_ORDER",
				14 => "PREMIUM_FROM",
				15 => "PREMIUM_FOR",
			),
			"CHECK_DATES" => "Y",
			"DETAIL_URL" => "",
			"AJAX_MODE" => "N",
			"AJAX_OPTION_JUMP" => "N",
			"AJAX_OPTION_STYLE" => "Y",
			"AJAX_OPTION_HISTORY" => "N",
			"CACHE_TYPE" => "N",
			"CACHE_TIME" => "1800",
			"CACHE_FILTER" => "N",
			"CACHE_GROUPS" => "Y",
			"PREVIEW_TRUNCATE_LEN" => "",
			"ACTIVE_DATE_FORMAT" => "d.m.Y",
			"SET_TITLE" => "N",
			"SET_BROWSER_TITLE" => "N",
			"SET_META_KEYWORDS" => "N",
			"SET_META_DESCRIPTION" => "N",
			"SET_STATUS_404" => "N",
			"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
			"ADD_SECTIONS_CHAIN" => "N",
			"HIDE_LINK_WHEN_NO_DETAIL" => "N",
			"PARENT_SECTION" => $GLOBALS["CURRENT_CITY"],
			"PARENT_SECTION_CODE" => "",
			"INCLUDE_SUBSECTIONS" => "N",
			"DISPLAY_DATE" => "N",
			"DISPLAY_NAME" => "Y",
			"DISPLAY_PICTURE" => "Y",
			"DISPLAY_PREVIEW_TEXT" => "N",
			"PAGER_TEMPLATE" => ".default",
			"DISPLAY_TOP_PAGER" => "N",
			"DISPLAY_BOTTOM_PAGER" => "N",
			"PAGER_TITLE" => "",
			"PAGER_SHOW_ALWAYS" => "N",
			"PAGER_DESC_NUMBERING" => "N",
			"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
			"PAGER_SHOW_ALL" => "N",
			"AJAX_OPTION_ADDITIONAL" => "",
			"COMPONENT_TEMPLATE" => "places_on_main",
			"SET_LAST_MODIFIED" => "N",
			"PAGER_BASE_LINK_ENABLE" => "N",
			"SHOW_404" => "N",
			"MESSAGE_404" => ""
		),
		false
	);?>
<?} else {?>
	<?$APPLICATION->IncludeComponent(
		"bitrix:news.list", 
		"placesMain",
		array(
			"ACTIVE_DATE_FORMAT" => "",
			"ADD_SECTIONS_CHAIN" => "N",
			"AJAX_MODE" => "N",
			"AJAX_OPTION_ADDITIONAL" => "",
			"AJAX_OPTION_HISTORY" => "N",
			"AJAX_OPTION_JUMP" => "N",
			"AJAX_OPTION_STYLE" => "N",
			"CACHE_FILTER" => "N",
			"CACHE_GROUPS" => "N",
			"CACHE_TIME" => "43200",
			"CACHE_TYPE" => "N",
			"CHECK_DATES" => "Y",
			"DETAIL_URL" => "",
			"DISPLAY_BOTTOM_PAGER" => "N",
			"DISPLAY_DATE" => "N",
			"DISPLAY_NAME" => "N",
			"DISPLAY_PICTURE" => "N",
			"DISPLAY_PREVIEW_TEXT" => "Y",
			"DISPLAY_TOP_PAGER" => "N",
			"FIELD_CODE" => array(
				0 => "CODE",
				1 => "NAME",
                2 => "PREVIEW_PICTURE",
                3 => "DETAIL_PICTURE",
				4 => "",
			),
			"FILTER_NAME" => "",
			"HIDE_LINK_WHEN_NO_DETAIL" => "N",
			"IBLOCK_ID" => "5",
			"IBLOCK_TYPE" => "catalog",
			"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
			"INCLUDE_SUBSECTIONS" => "N",
			"MESSAGE_404" => "",
			"NEWS_COUNT" => "200",
			"PAGER_BASE_LINK_ENABLE" => "N",
			"PAGER_DESC_NUMBERING" => "N",
			"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
			"PAGER_SHOW_ALL" => "N",
			"PAGER_SHOW_ALWAYS" => "N",
			"PAGER_TEMPLATE" => "",
			"PAGER_TITLE" => "Заведения",
			"PARENT_SECTION" => $GLOBALS["CURRENT_CITY"],
			"PARENT_SECTION_CODE" => "",
			"PREVIEW_TRUNCATE_LEN" => "",
			"PROPERTY_CODE" => array(
				0 => "PLACE_TYPE",
				1 => "PLACE_ADRESS",
				2 => "PLACE_FREE_DELIVERY_FROM",
				3 => "PLACE_DELIVERY_PRICE",
				4 => "PLACE_WORK_TIME_TEXT",
				5 => "PLACE_CLOSE_HOUR",
				6 => "PLACE_OPEN_HOUR",
				7 => "PLACE_OUTPUTS",
				8 => "PLACE_ACQUIRING",
				9 => "PLACE_COMINGSOON",
				10 => "PLACE_RESERVATION",
				11 => "PLACE_DELIVERY",
				12 => "PLACE_TAKEAWAY",
				13 => "PLACE_MAP_MARKER",
				14 => "PLACE_COURIER_CARD",
				15 => "PLACE_SBER_ONLINE",
				16 => "PLACE_DELIVERY_TIME",
			),
			"SET_BROWSER_TITLE" => "N",
			"SET_LAST_MODIFIED" => "N",
			"SET_META_DESCRIPTION" => "N",
			"SET_META_KEYWORDS" => "N",
			"SET_STATUS_404" => "N",
			"SET_TITLE" => "N",
			"SHOW_404" => "N",
			"SORT_BY1" => "RAND",
			"SORT_BY2" => "",
			"SORT_ORDER1" => "",
			"SORT_ORDER2" => "",
			"COMPONENT_TEMPLATE" => "places_on_main",
			"STRICT_SECTION_CHECK" => "N"
		),
		false
	);?>
	<div class="col-lg-12 main-about">
		<?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/about_main.php"), false);?>
	</div>
<?}?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>