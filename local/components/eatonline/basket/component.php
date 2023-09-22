<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/**
 * @var $arParams
 * @var $USER
 */
if (!CModule::IncludeModule("sale"))
{
	ShowError(GetMessage("SALE_MODULE_NOT_INSTALL"));
	return;
}

$arSetParentWeight = [];
$dishesMapping = [];
$arBasketItems = [];
$i = 0;

$CART = CCart::getInstance();

if ($CART->getCart()->getPrice() > 0) {

    $fuserId = (int)CSaleBasket::GetBasketUserID(true);
    if ($fuserId > 0)
    {
        $dishesMapping = $CART->buildDishesMapping();

        foreach($CART->getCart() as $item)
        {
            $itemID = $item->getField('PRODUCT_ID');
            $arBasketItems[$itemID] = $dishesMapping[$itemID];
            $arBasketItems[$itemID]['QUANTITY'] = $item->getQuantity();
        }
    }

    $arResult = array(
        'ORDER_PRICE' => $CART->getCart()->getPrice(),
        'PLACE' => CPlace::getInstance()->getPlaceByID($CART->getCurrentPlaceID()),
        'ITEMS' => $arBasketItems
    );
    if ($arResult['ORDER_PRICE'] < $arResult['PLACE']['PROPERTIES']['PLACE_MIN_ORDER']['VALUE']) $arResult['NEED_TO_COMPLETE'] = (double)$arResult['PLACE']['PROPERTIES']['PLACE_MIN_ORDER']['VALUE'] - (double)$arResult['ORDER_PRICE'];
}

$this->IncludeComponentTemplate();