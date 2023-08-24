<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var CBitrixComponent $this
 * @var array $arParams
 * @var array $arResult
 * @var string $componentPath
 * @var string $componentName
 * @var string $componentTemplate
 * @global CDatabase $DB
 * @global CUser $USER
 * @global CMain $APPLICATION
 */

if(!CModule::IncludeModule("iblock")) {
    $this->abortResultCache();
    return;
}

$arResult['USER'] = CUserHelper::getInstance()->getUserData();
$arResult['PLACE_USERS'] = CUserHelper::getInstance()->getPlaceUsers($arResult['USER']['UF_PLACE']);

$this->IncludeComponentTemplate();