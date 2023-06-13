<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

CModule::IncludeModule("sale");
CModule::IncludeModule("catalog");

$action = $_REQUEST['action'];

$CART = CCart::getInstance();

if ($_REQUEST['itemID'] && $action == 'addItem') {

    $itemID = $_REQUEST['itemID'];
    $quantity = (int)isset($_REQUEST['quantity']) ? $_REQUEST['quantity'] : 1;

    $CART->addItems($itemID, $quantity);
    $CART->getView();

} elseif ($action == 'clearCart') {
    $CART->clearCart();
    $CART->getView();
} else {
    print_r('ERROR');
}
