<? require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

/**
 * @var $APPLICATION
 */
use Bitrix\Main\Application;

CModule::IncludeModule("sale");
CModule::IncludeModule("catalog");

$request = Application::getInstance()->getContext()->getRequest();

$itemIndex = ($request->get('itemIndex') || $request->get('itemIndex') == 0) ? $request->get('itemIndex') : NULL;
$action = $request->get('action') ? $request->get('action') : NULL;
$itemID = $request->get('itemID') ? $request->get('itemID') : NULL;
$quantity = $request->get('quantity') ? (int)$request->get('quantity') : NULL;

$response = [];

$CART = CCart::getInstance();

// Добавление нового товара в корзину
if ($itemID && $action == 'addNewItem') {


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

// @todo организовать целевой шлюз и перенести туда
if ($action == 'refreshComponent') {

    $APPLICATION->IncludeComponent(
        'bitrix:sale.basket.basket.small',
        $request->get('componentName')
    );
    exit;
}

if ($_REQUEST['getView']) {
    if (CEnvironment::isMobile()) {
        $APPLICATION->IncludeComponent(
            'eatonline:basket',
            'mobile'
        );
    } else {
        $APPLICATION->IncludeComponent(
            'eatonline:basket',
            'small'
        );
    }
} else {
    echo json_encode($response);
}