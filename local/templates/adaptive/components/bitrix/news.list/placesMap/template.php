<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
/**
 * @var $APPLICATION
 * @global $arResult
 */
$map = [];
$markersMap = allSvgMarkers();

foreach($arResult['ITEMS'] as $key => $arItem) {
    $map[$key]["ID"] = $arItem["ID"];
    $map[$key]["NAME"] = trimCityName($arItem["NAME"]);
    $map[$key]["MARKER"] = $markersMap[$arItem["PROPERTIES"]["PLACE_MAP_MARKER"]["VALUE"]];
    $map[$key]["PLACE_TYPE"] = $arItem["PROPERTIES"]["PLACE_TYPE"]["VALUE"][0];
    $map[$key]["PLACE_ADRESS"] = $arItem["PROPERTIES"]["PLACE_ADRESS"]["VALUE"];
    $map[$key]["PLACE_ON_MAP"] = $arItem["PROPERTIES"]["PLACE_ON_MAP"]["VALUE"][0];
    $map[$key]["DETAIL_PAGE_URL"] = $arItem["DETAIL_PAGE_URL"];
    $map[$key]["LOGO_SRC"] = cropImage($arItem["PROPERTIES"]["PLACE_LOGO"]["VALUE"], 298, 264);
}

// @todo Сделать нормально
$citiesInfo = CPlace::getInstance()->getPlacesCoordinates();
$cityInfo = $citiesInfo[CCity::getInstance()->getCurrentCityID()];
echo \Bitrix\Main\Web\Json::encode(['mapData' => $map, 'mapCenter' => $cityInfo]);
