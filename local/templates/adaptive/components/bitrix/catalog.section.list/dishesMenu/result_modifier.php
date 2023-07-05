<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/**
 * @var $arResult
 */

// Если категорий блюд больше 8, то на десктопе остальные убираются в dropdown
if (!CEnvironment::isMobile()) {
    if ($arResult['SECTIONS_COUNT'] > 8) {
        $countSections = count($arResult['SECTIONS_COUNT']);
        $arResult['SECTIONS'] = array_slice($arResult['SECTIONS'], 0, 8);
        $arResult['HIDDEN_SECTIONS'] = array_slice($arResult['SECTIONS'], 8, $countSections - 8);
    }
}
