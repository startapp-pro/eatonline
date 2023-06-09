<?php


class CCart
{
    /**
     * @var self
     */
    protected static $instance = null;

    protected $cart;
    protected $D7cart;

    /**
     * @return self
     * @return COrder
     */
    public static function getInstance()
    {
        if (is_null(self::$instance)) {

            self::$instance = new self();
        }

        return self::$instance;
    }

    public function __construct()
    {
        $resBasket = CSaleBasket::GetList(
            [],
            [
                'FUSER_ID' => CSaleBasket::GetBasketUserID(),
                'LID' => SITE_ID,
                'ORDER_ID' => 'NULL'
            ]
        );
        $currentBasket = [];

        while ($arBasketProd = $resBasket->GetNext()) {
            $currentBasket[$arBasketProd['PRODUCT_ID']] = intval($arBasketProd['QUANTITY']);
        }

        $this->cart = $currentBasket;
        $this->D7cart = Bitrix\Sale\Basket::loadItemsForFUser(Bitrix\Sale\Fuser::getId(), Bitrix\Main\Context::getCurrent()->getSite());;
    }

    public function getCart()
    {
        return $this->cart;
    }

    public function getD7Cart()
    {
        return $this->D7cart;
    }

    public function addItems($itemID, $quantity = 1)
    {
        if ($item = $this->D7cart->getExistsItem('catalog', $itemID)) {
            $item->setField('QUANTITY', $item->getQuantity() + $quantity);
        }
        else {
            $item = $this->D7cart->createItem('catalog', $itemID);
            $item->setFields(array(
                'QUANTITY' => $quantity,
                'CURRENCY' => Bitrix\Currency\CurrencyManager::getBaseCurrency(),
                'LID' => Bitrix\Main\Context::getCurrent()->getSite(),
                'PRODUCT_PROVIDER_CLASS' => 'CCatalogProductProvider',
            ));
            /*
            При необходимости добавить товар с произвольной ценой:
            $item->setFields(array(
                'QUANTITY' => $quantity,
                'CURRENCY' => Bitrix\Currency\CurrencyManager::getBaseCurrency(),
                'LID' => Bitrix\Main\Context::getCurrent()->getSite(),
                'PRICE' => $customPrice,
                'CUSTOM_PRICE' => 'Y',
           ));
           */
        }
        $this->D7cart->save();
        // Bitrix\Catalog\Product\Basket::addProduct($itemID);
    }

    public function clearCart($cartID)
    {
        CSaleBasket::delete($cartID);
    }

    public function refreshView()
    {
        global $APPLICATION;
        $APPLICATION->IncludeComponent(
            "bitrix:sale.basket.basket.small",
            "checkoutBasket",
            [
                "PATH_TO_BASKET" => "/personal/cart/",
                "PATH_TO_ORDER" => "/personal/order/"
            ]
        );
    }
}