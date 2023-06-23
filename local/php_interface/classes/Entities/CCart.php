<?php

use Bitrix\Main\Application;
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
    protected $place;
    protected $cartItems;
    protected $basketProperties;
    protected $currentPlace;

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

    /**
     * ¬озвращает ID текущего заведени€, сохран€ет в сессию
     * @return mixed
     */
    public function getCurrentPlaceID()
    {
        $session = Application::getInstance()->getSession();
        if (!$session->has('currentPlaceID'))
        {
            $res = CIBlockElement::GetProperty(
                CEnvironment::getParam('dishesIBlockID'),
                $this->getCartItems()[0]['ID'],
                false,
                false,
                ['CODE' => 'DISH_PLACE']
            );
            if ($placeProperty = $res->GetNext()) {
                $session->set('currentPlaceID', $placeProperty['VALUE']);
            }
        }
        return $session->get('currentPlaceID');
    }

    public function getCurrentPlaceFields()
    {
        return CPlaceHelper::getPlaceByID($this->getCurrentPlaceID());
    }

    public static function unsetCurrentPlace()
    {
        $session = Application::getInstance()->getSession();
        if ($session->has('currentPlaceID'))
        {
            $session->remove('currentPlaceID');
        }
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
            ѕри необходимости добавить товар с произвольной ценой:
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

    public function deleteItem($itemIndex, $quantity = 1)
    {
        if ($item = $this->cart->getItemByIndex($itemIndex)) {
            if ($item->getQuantity() > $quantity) {
                $item->setField('QUANTITY', $item->getQuantity() - $quantity);
            } else {
                $item->delete();
            }
        }
        $this->cart->save();
    }

    public function clearCart()
    {
        CSaleBasket::DeleteAll(CSaleBasket::GetBasketUserID());
    }

    public function getView($basketTemplate)
    {
        global $APPLICATION;
        $APPLICATION->IncludeComponent(
            'eatonline:basket',
            $basketTemplate,
            [
                'PATH_TO_ORDER' => '/personal/order.php',
            ]
        );
    }
}