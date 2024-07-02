<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
global $APPLICATION;

$title = sprintf('Заказ и бесплатная доставка еды в городе %s &#127829', CCity::getInstance()->getCurrentCityName());
$cityName = CCity::getInstance()->getCurrentCityName();

$APPLICATION->SetTitle($title);
$APPLICATION->SetPageProperty('title', sprintf('Доставка еды в городе %s от 30 минут - пицца, суши, бургеры. ', $cityName));
$APPLICATION->SetPageProperty('keywords', sprintf('Быстрая доставка еды в городе %s, Бесплатная доставка еды в городе %s, Круглосуточная доставка еды в городе %s', $cityName, $cityName, $cityName));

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
?>
<div class="container">
    <?
    $APPLICATION->IncludeComponent(
        "bitrix:catalog.section.list",
        "dishesMenu",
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
                2 => "UF_NAME_CHEGO",
                3 => "",
            ),
            "VIEW_MODE" => "TILE",
            "SHOW_PARENT_NAME" => "N",
            "SECTION_URL" => "",
            "CACHE_TYPE" => "N",
            "CACHE_TIME" => "1800",
            "CACHE_GROUPS" => "Y",
            "ADD_SECTIONS_CHAIN" => "N",
            "HIDE_SECTION_NAME" => "N"
        ),
        false
    );

    if ($_REQUEST['placeType']) {
        $placeTypeID = CEnvironment::getParam('placeTypes')[$_REQUEST['placeType']];
        $arrFilter = ['PROPERTY_PLACE_TYPE' => $placeTypeID ? $placeTypeID : 0];
    }

    $APPLICATION->IncludeComponent(
        "bitrix:news.list",
        "placesMain",
        array(
            "IBLOCK_TYPE" => "catalog",
            "IBLOCK_ID" => "5",
            "ACTIVE" => "Y",
            "NEWS_COUNT" => "100",
            "SORT_BY1" => "RAND",
            "SORT_ORDER1" => "DESC",
            "SORT_BY2" => "SORT",
            "SORT_ORDER2" => "ASC",
            "USE_FILTER" => "Y",
            "FILTER_NAME" => "arrFilter",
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
                16 => 'PLACE_WITHOUT_ONLINE',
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
            "SET_TITLE" => "Y",
            "SET_BROWSER_TITLE" => "Y",
            "SET_META_KEYWORDS" => "Y",
            "SET_META_DESCRIPTION" => "Y",
            "SET_STATUS_404" => "N",
            "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
            "ADD_SECTIONS_CHAIN" => "N",
            "HIDE_LINK_WHEN_NO_DETAIL" => "N",
            "PARENT_SECTION" => CCity::getInstance()->getCurrentCityID(),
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
    <div class="col-lg-12 main-about">
        <?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/about_main.php"), false);?>
    </div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>