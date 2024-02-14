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

$dbResOrders = Order::getList([
    'order' => ['ID' => 'DESC'],
    'filter' => [
        'USER_ID' => $USER->GetID(),
    ],
    'limit' => 10
]);

/**
 * Крайне странная реализация. Точно нельзя в Битрикс как-то более красиво сделать?
 */
while ($order = $dbResOrders->fetch()) {

    $order['PRICE'] = number_format($order['PRICE'], 2);
    $arResult[$order['ID']] = $order;

    $dbResItems = Basket::getList([
        'select' => [
            'PRODUCT_ID',
            'QUANTITY',
            'PRICE',
            'PROPERTY*',
        ],
        'filter' => [
            '=ORDER_ID' => $order['ID'],
        ],
    ]);

    $dishesIDs = [];
    while ($item = $dbResItems->fetch()) {

        $dishes = [];

        $arDish = ElementTable::getList([
            'select' => [
                'ID',
                'NAME',
                'DETAIL_PICTURE',
            ],
            'filter' => [
                'ID' => $item['PRODUCT_ID'],
            ],
        ])->fetch();

        $dishes[$item['PRODUCT_ID']] = [
            'PRODUCT_ID' => $item['PRODUCT_ID'],
            'NAME' => $arDish['NAME'],
            'QUANTITY' => floor($item['QUANTITY']),
            'PRICE' => number_format($item['PRICE'], 2),
            'DETAIL_PICTURE' => cropImage($arDish['DETAIL_PICTURE'], 45,45)
        ];
    }

    $dbRes = PropertyValueCollection::getList([
        'select' => ['*'],
        'filter' => [
            '=ORDER_ID' => $order['ID'],
            '=CODE' => 'PLACE',
        ]
    ]);
    if ($item = $dbRes->fetch()) {
        $arResult[$order['ID']]['PLACE_NAME'] = $item['VALUE'];
    }
    $arResult[$order['ID']]['DISHES'] = $dishes;
    $arResult[$order['ID']]['DISHES_COUNT'] = count($dishes);
}
$this->IncludeComponentTemplate();