<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");?>
<?$title = GetMessage("MAIN_TITLE")." ".cityName(currentCity());
setPageTitle($title);?>
<?$APPLICATION->IncludeComponent(
	"bitrix:news.list", 
	"places_on_main", 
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
		"DISPLAY_PREVIEW_TEXT" => "N",
		"DISPLAY_TOP_PAGER" => "N",
		"FIELD_CODE" => array(
			0 => "CODE",
			1 => "NAME",
			2 => "",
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
		"PARENT_SECTION" => currentCity(),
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
			14 => "",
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
<?$APPLICATION->IncludeComponent(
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
<div class="col-lg-12 main-about">
    <?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/about_main.php"), false);?>
    <div class="main-about-image">
	    <?drawSVG("scooter.svg")?>
	</div>
</div>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>