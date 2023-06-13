<?php

use Bitrix\Main\Loader;

Loader::includeModule('sale');
/**
 * Class CCart
 */
class CCart
{
    /**
     * @var self
     */
    protected static $instance = null;

    protected $cart;
    protected $cartItems;
    protected $cartStorage;

    /**
     * @return self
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
        $this->cart = Bitrix\Sale\Basket::loadItemsForFUser(Bitrix\Sale\Fuser::getId(), Bitrix\Main\Context::getCurrent()->getSite());
    }

    /**
     * @return array
     */
    public function getCartItems()
    {
        $itemsIDs = [];
        $basketItems = $this->cart->getBasketItems();

        foreach ($basketItems as $basketItem) {
            $itemsIDs[] = (int)$basketItem->getField('PRODUCT_ID');
        }
        return CDishes::getInstance()->getDishesByIDs($itemsIDs);
    }

    public function getItemQuantity($itemID)
    {
        return $this->cart[$itemID]->getQuantity();
    }

    public function getCart()
    {
        return $this->cart;
    }

    public function addItems($itemID, $quantity = 1)
    {
        if ($item = $this->cart->getExistsItem('catalog', $itemID)) {
            $item->setField('QUANTITY', $item->getQuantity() + $quantity);
        }
        else {
            $item = $this->cart->createItem('catalog', $itemID);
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
        $this->cart->save();
        // Bitrix\Catalog\Product\Basket::addProduct($itemID);
    }

    public function clearCart()
    {
        CSaleBasket::DeleteAll(CSaleBasket::GetBasketUserID());
    }

    public function getView()
    {
        global $APPLICATION;
        $APPLICATION->IncludeComponent(
            'eatonline:basket',
            'checkoutBasket',
            [
                'PATH_TO_ORDER' => '/personal/order.php',
            ]
        );
    }
}