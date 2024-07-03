<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
/**
 * @var $APPLICATION
 */


$action = $_REQUEST['action'] ? $_REQUEST['action'] : NULL;
$cityCode = $_REQUEST['cityCode'] ? $_REQUEST['cityCode'] : NULL;

$response = [];

// Изменение города
if ($cityCode && $action == 'changeCity') {

    // При изменении города чистим корзину!
    CCart::getInstance()->clearCart();

    $response = [
        'successfully' => CCity::getInstance()->setCurrentCity($cityCode)
    ];

    echo json_encode($response);
}

if ($action == 'getCityList') {
    $APPLICATION->IncludeComponent(
        "bitrix:catalog.section.list",
        CEnvironment::isDesktop() ? 'citySelect' : 'citySelectMobile',
        array(
            "ADD_SECTIONS_CHAIN" => "N",
            "CACHE_GROUPS" => "N",
            "CACHE_TIME" => "36000000",
            "CACHE_TYPE" => "N",
            "COUNT_ELEMENTS" => "N",
            "CUSTOM_SECTION_SORT" => ["NAME" => "ASC"],
            "FILTER_NAME" => "arFilterTags",
            "IBLOCK_ID" => "5",
            "IBLOCK_TYPE" => "catalog",
            "SECTION_CODE" => "",
            "SECTION_FIELDS" => [
                0 => "",
                1 => "",
            ],
            "SECTION_ID" => "",
            "SECTION_URL" => "",
            "SECTION_USER_FIELDS" => [
                0 => "",
                1 => "",
            ],
            "SHOW_PARENT_NAME" => "Y",
            "TOP_DEPTH" => "2",
            "VIEW_MODE" => "LINE"
        ),
        false
    );
}