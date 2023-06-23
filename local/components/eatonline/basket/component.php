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
$arBasketItems = [];

$CART = CCart::getInstance();

if ($CART->getCart()->getPrice() > 0) {

    $fuserId = (int)CSaleBasket::GetBasketUserID(true);
    if ($fuserId > 0)
    {
        $arBasketItems = $CART->getCartItems();

        foreach($arBasketItems as $itemID => &$arBasketItem)
        {
            if (CSaleBasketHelper::isSetItem($arBasketItem))
                $arSetParentWeight[$arBasketItem["SET_PARENT_ID"]] += $arBasketItem["WEIGHT"] * $arBasketItem['QUANTITY'];

            $arBasketItem['QUANTITY'] = $CART->getItemQuantity($itemID);
            $arBasketItem['INDEX'] = $itemID;

            if (CSaleBasketHelper::isSetParent($arBasketItem))
                $arItem["WEIGHT"] = $arSetParentWeight[$arBasketItem["ID"]] / $arBasketItem["QUANTITY"];
        }
    }

    $arResult = array(
        'ORDER_PRICE' => $CART->getCart()->getPrice(),
        'PLACE' => $CART->getCurrentPlaceFields(),
        'ITEMS' => $arBasketItems
    );
}

$this->IncludeComponentTemplate();