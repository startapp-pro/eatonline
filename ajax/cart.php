<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

CModule::IncludeModule("sale");
CModule::IncludeModule("catalog");

$itemIndex = ($_REQUEST['itemIndex'] || $_REQUEST['itemIndex'] == 0) ? $_REQUEST['itemIndex'] : NULL;
$action = $_REQUEST['action'] ? $_REQUEST['action'] : NULL;
$itemID = $_REQUEST['itemID'] ? $_REQUEST['itemID'] : NULL;
$quantity = $_REQUEST['quantity'] ? (int)$_REQUEST['quantity'] : NULL;

$response = [];

$CART = CCart::getInstance();

// Добавление нового товара в корзину
if ($itemID && $action == 'addNewItem') {

    $additionQuantity = $quantity ? $quantity : 1;

    $CART->addItems($itemID, $additionQuantity);
    $item = $CART->getCart()->getExistsItem('catalog', $itemID);

    $response = [
        'itemID' => $itemID,
        'itemIndex' => $item->getInternalIndex(),
        'quantity' => $item->getQuantity(),
        'total' => $CART->getCart()->getPrice()
    ];
}

// Добавление существующего в корзине товара
if (!is_null($itemIndex) && $action == 'addItem') {

    $item = $CART->getCart()->getItemByIndex($itemIndex);
    $item->setField('QUANTITY', $item->getQuantity() + 1);
    $CART->getCart()->save();

    $response = [
        'itemIndex' => $itemIndex,
        'quantity' => $item->getQuantity(),
        'positionTotal' => $item->getPrice() * $item->getQuantity(),
        'total' => $CART->getCart()->getPrice()
    ];
}

// Уменьшение количества товара, если остался 1 - то удаление из корзины
if (!is_null($itemIndex) && $action == 'deleteItem') {

    $CART->deleteItem($itemIndex);
    $positionTotal = 0;

    if ($item = $CART->getCart()->getItemByIndex($_REQUEST['itemIndex'])) {
        $itemQuantity = $item->getQuantity();
        $positionTotal = $item->getPrice() * $item->getQuantity();
    } else {
        $itemQuantity = 0;
    }

    $response = [
        'itemIndex' => $itemIndex,
        'quantity' => $itemQuantity,
        'positionTotal' => $positionTotal,
        'total' => $CART->getCart()->getPrice()
    ];
}

if ($action == 'clearCart') {
    $CART->clearCart();
}

if ($_REQUEST['getView']) {
    $CART->getView('small');
} else {
    echo json_encode($response);
}