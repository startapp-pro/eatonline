<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/**
 * @var $arParams
 * @var $USER
 */

$arResult = COrder::getInstance()->getUserOrderByNumber($_REQUEST['orderNumber']);

$this->IncludeComponentTemplate();