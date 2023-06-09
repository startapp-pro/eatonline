<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

CModule::IncludeModule("sale");
CModule::IncludeModule("catalog");

if ($itemID = $_REQUEST['itemID']) {

    $quantity = (int)isset($_REQUEST['quantity']) ? $_REQUEST['quantity'] : 1;

    $CART = CCart::getInstance();
    $CART->addItems($itemID, $quantity);

    CEnvironment::dump($CART->getCart());
} else {
    print_r('ERROR');
}
