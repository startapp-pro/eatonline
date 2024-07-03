<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/**
 * @var $arParams
 * @var $USER
 */

use Bitrix\Sale\Basket;
use Bitrix\Sale\Order;
use Bitrix\Iblock\ElementTable;
use Bitrix\Sale\PropertyValueCollection;

CModule::IncludeModule('sale');

$arResult = [];

$order = COrder::getInstance()->getUserOrderByNumber($arParams['ORDER_NUMBER']);

if (!$order) {
    print_r('Заказ с номером ' . $arParams['ORDER_NUMBER'] . ' не найден!');
    die();
}

// Защита от просмотра чужих заказов
if ($order->getUserId() !== $USER->getId() && !$USER->isAdmin()) {
    print_r('Доступ запрещен!');
    die();
}

$currentOrderStatus = $order->getField('STATUS_ID');
$orderStatusCode = COrder::$orderStatuses[$currentOrderStatus];
$orderStatusName = COrder::$statusNames[$orderStatusCode];

// Получение блюд
$basket = $order->getBasket();
foreach ($basket as $basketItem) {
    $productsIDs[] = $basketItem->getField('PRODUCT_ID');
}

// Если в заказ каким-то образом не записались блюда
if (!$productsIDs) {
    print_r('С Вашим заказом произошла ошибка, блюда не были добавлены. Пожалуйста, свяжитесь с техподдержкой!');
    die();
}

$dishes = CDishes::getInstance()->getDishesByIDs($productsIDs);

$collection = $order->getPropertyCollection();

$propPlace = $collection->getItemByOrderPropertyCode('PLACE');
$placeName = $propPlace->getValue();

$arResult = $order->getFieldValues();
$arResult['PLACE'] = CPlaceHelper::getPlaceByName($placeName);

$propAddress = $collection->getItemByOrderPropertyCode('ADDRESS');
$arResult['ADDRESS'] = $propAddress->getValue();

$arResult['ACCOUNT_NUMBER'] = $order->getField('ACCOUNT_NUMBER');
$arResult['DATE'] = $order->getField('DATE_INSERT')->toString();
$arResult['STATUS'] = COrder::getStatusName($order->getField('STATUS_ID'));
$arResult['DISHES'] = $dishes;
$arResult['DISHES_COUNT'] = count($dishes);
$arResult['DATE_FORMATTED'] = CStringHelper::formatOrderDate($arResult['DATE_INSERT']);

$this->IncludeComponentTemplate();