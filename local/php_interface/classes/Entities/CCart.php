<?php

use Bitrix\Main\Application;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentTypeException;
use Bitrix\Main\Loader;
use Bitrix\Main\LoaderException;
use Bitrix\Main\NotImplementedException;
use Bitrix\Main\Diag\Debug;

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
        try {
            Loader::includeModule('sale');
        } catch (LoaderException $e) {
            CEnvironment::dump($e->getMessage());
        }

        $this->_initCart();
    }

    private function _initCart()
    {
        try {
            $this->cart = Bitrix\Sale\Basket::loadItemsForFUser(Bitrix\Sale\Fuser::getId(), Bitrix\Main\Context::getCurrent()->getSite());
        } catch (ArgumentTypeException $e) {
            Debug::dumpToFile($e->getMessage());
        } catch (ArgumentException $e) {
            Debug::dumpToFile($e->getMessage());
        } catch (NotImplementedException $e) {
            Debug::dumpToFile($e->getMessage());
        }
    }

    /**
     * Получает блюда из инфоблока
     * @return array
     */
    public function buildDishesMapping()
    {
        $itemsIDs = [];
        $basketItems = $this->cart->getBasketItems();

        foreach ($basketItems as $basketItem) {
            $itemsIDs[] = (int)$basketItem->getField('PRODUCT_ID');
        }

        return $itemsIDs ? CDishes::getInstance()->getDishesByIDs($itemsIDs) : $itemsIDs;
    }

    /**
     * Корзина пуста?
     * @return bool
     */
    public function isCartEmpty()
    {
        return $this->cart[0] ? false : true;
    }

    /**
     * Возвращает ID текущего заведения, сохраняет в сессию
     * @return mixed
     */
    public function getCurrentPlace()
    {
        $session = Application::getInstance()->getSession();
        // Если корзина пустая, проверяем/убираем заведение и отдаем false
        if (empty($this->cart->getBasketItems())) {
            self::unsetCurrentPlace();
            return false;
        } else {
            // если заведение есть в сессии - возвращаем его
            if ($session->has('currentPlace') && $session->get('currentPlace') !== NULL) {
                return $session->get('currentPlace');
            } else {
                // если корзина не пустая - берем заведение первого товара
                $res = CIBlockElement::GetProperty(
                    CEnvironment::getParam('dishesIBlockID'),
                    $this->cart->getItemByIndex(0)->getField('PRODUCT_ID'),
                    false,
                    false,
                    ['CODE' => 'DISH_PLACE']
                );
                if ($placeProperty = $res->GetNext()) {
                    // Получаем поля заведения и сохраняем в сессию
                    $currentPlace = CPlace::getInstance()->getPlaceByID((int)$placeProperty['VALUE']);
                    $this->_savePlaceToSession($currentPlace['ID'], $currentPlace['CODE'], $currentPlace['NAME'], $currentPlace['PROPERTIES']['PLACE_MIN_ORDER']['VALUE']);
                }
            }
        }
        return $session->get('currentPlace');
    }

    private function _savePlaceToSession($placeID, $placeCode, $placeName, $placeMinOrder)
    {
        $session = Application::getInstance()->getSession();
        $session->set('currentPlace', ['ID' => $placeID, 'CODE' => $placeCode, 'NAME' => $placeName, 'MIN_ORDER' => $placeMinOrder]);
    }

    public function getCurrentPlaceID()
    {
        return $this->getCurrentPlace()['ID'];
    }

    public function getCurrentPlaceCode()
    {
        return $this->getCurrentPlace()['CODE'];
    }

    public function getCurrentPlaceName()
    {
        return $this->getCurrentPlace()['NAME'];
    }

    public function getCurrentPlaceMinOrder()
    {
        return $this->getCurrentPlace()['MIN_ORDER'];
    }

    public function getCurrentPlaceFields()
    {
        return CPlaceHelper::getPlaceByID($this->getCurrentPlaceID());
    }

    public static function unsetCurrentPlace()
    {
        $session = Application::getInstance()->getSession();
        if ($session->has('currentPlace'))
        {
            $session->remove('currentPlace');
        }
    }

    public function getItemQuantity($itemID)
    {
        return $this->cart->getItemById($itemID)->getQuantity();
    }

    public function getCart()
    {
        return $this->cart;
    }

    public function findItemByID($itemID)
    {
        foreach ($this->cart as $item) {
            if ($item->getProductId() == $itemID) {
                return $item;
            }
        }
        return false;
    }

    public function addItems($itemID, $quantity = 1)
    {
        $item = $this->findItemByID($itemID);
        if ($item) {
            $item->setField('QUANTITY', $item->getQuantity() + $quantity);
        } else {
            $item = $this->cart->createItem('catalog', $itemID);
            $item->setFields(array(
                'QUANTITY' => $quantity,
                'CURRENCY' => Bitrix\Currency\CurrencyManager::getBaseCurrency(),
                'LID' => Bitrix\Main\Context::getCurrent()->getSite(),
                'PRODUCT_PROVIDER_CLASS' => 'CCatalogProductProvider',
                // При необходимости добавить товар с произвольной ценой:
                // 'PRICE' => $customPrice,
                // 'CUSTOM_PRICE' => 'Y',
            ));
        }
        $this->cart->save();
    }

    public function deleteItem($itemID, $quantity = 1)
    {
        $item = $this->findItemByID($itemID);

        if ($item) {
            if ($item->getQuantity() > $quantity) {
                $item->setField('QUANTITY', $item->getQuantity() - $quantity);
            } else {
                $item->delete();
            }
        }
        // Если товаров больше нет - удаляем текущее заведение
        if (empty($this->cart->getBasketItems())) {
            self::unsetCurrentPlace();
        }
        $this->cart->save();
    }

    public function clearCart()
    {
        self::unsetCurrentPlace();
        CSaleBasket::DeleteAll(CSaleBasket::GetBasketUserID());
        $this->_initCart();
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