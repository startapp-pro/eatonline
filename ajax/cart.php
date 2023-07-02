<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

CModule::IncludeModule("sale");
CModule::IncludeModule("catalog");

$itemIndex = ($_REQUEST['itemIndex'] || $_REQUEST['itemIndex'] == 0) ? $_REQUEST['itemIndex'] : NULL;
$action = $_REQUEST['action'] ? $_REQUEST['action'] : NULL;
$itemID = $_REQUEST['itemID'] ? $_REQUEST['itemID'] : NULL;
$quantity = $_REQUEST['quantity'] ? (int)$_REQUEST['quantity'] : NULL;
$newPlace = $_REQUEST['newPlace'] ? (int)$_REQUEST['newPlace'] : NULL;

$response = [];

$CART = CCart::getInstance();

// Добавление нового товара в корзину
if ($itemID && $action == 'addNewItem') {

    if ($newPlace) {
        $CART->clearCart();
    }



    $additionQuantity = $quantity ? $quantity : 1;

    $CART->addItems($itemID, $additionQuantity);
    $item = $CART->findItemByID($itemID);

    $response = [
        'itemID' => $itemID,
        'quantity' => $item->getQuantity(),
        'total' => $CART->getCart()->getPrice()
    ];
}

// Добавление существующего в корзине товара
if ($itemID && $action == 'addItem') {

    $CART->addItems($itemID, 1);
    $CART->getCart()->save();

    $item = $CART->findItemByID($itemID);

    $response = [
        'itemID' => $itemID,
        'placeID' => $CART->getCurrentPlaceID(),
        'quantity' => $item->getQuantity(),
        'positionTotal' => $item->getPrice() * $item->getQuantity(),
        'total' => $CART->getCart()->getPrice()
    ];
}

// Уменьшение количества товара, если остался 1 - то удаление из корзины
if ($itemID && $action == 'deleteItem') {

    $CART->deleteItem($itemID);
    $positionTotal = 0;

    if ($item = $CART->findItemByID($itemID)) {
        $itemQuantity = $item->getQuantity();
        $positionTotal = $item->getPrice() * $item->getQuantity();
    } else {
        $itemQuantity = 0;
    }

    $response = [
        'itemID' => $itemID,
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