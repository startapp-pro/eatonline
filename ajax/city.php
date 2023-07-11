<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$action = $_REQUEST['action'] ? $_REQUEST['action'] : NULL;
$cityCode = $_REQUEST['cityCode'] ? $_REQUEST['cityCode'] : NULL;

$response = [];

// Изменение города
if ($cityCode && $action == 'changeCity') {

    // При изменении города чистим корзину!
    CCart::getInstance()->clearCart();

    $response = [
        'successfully' => CCity::getInstance()->setCurrentCity($cityCode)
    ];
}

echo json_encode($response);