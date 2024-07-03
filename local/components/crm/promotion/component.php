<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var CBitrixComponent $this
 * @var array $arParams
 * @var array $arResult
 * @var string $componentPath
 * @var string $componentName
 * @var string $componentTemplate
 * @global CUser $USER
 * @global CMain $APPLICATION
 */

if(!CModule::IncludeModule("iblock")) {
    $this->abortResultCache();
    return;
}

$placeID = $arParams['PLACE'];

$arResult['PROMOS'] = CPromo::getInstance()->getPromoForPlace($placeID);
$arResult['PLACE'] = CPlace::getInstance()->getPlaceByID($placeID);

//Выборка всех типов акций
$types = [];
$properties = CIBlockPropertyEnum::GetList(Array("id"=>"asc"), Array("ACTIVE"=>"Y", CPromo::$iBlockId, "CODE" => "BANNER_TYPE"));

while ($prop_fields = $properties->GetNext())
{
    $arResult['PROMO_TYPES'][] = array('id' => $prop_fields["ID"], 'xml_id' => $prop_fields["XML_ID"], 'name' => $prop_fields["VALUE"]);
}

$this->IncludeComponentTemplate();