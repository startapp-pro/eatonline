<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$CPlaceBalance = new CPlaceBalance(CEnvironment::getParam('balanceHLBlockID'));
$placeBalance =  $CPlaceBalance->getPlaceBalance($_REQUEST['placeID']);

if ($_REQUEST['cratePayment'] && $_REQUEST['placeID']) {

    $data = array(
        "OrderId" => $_REQUEST['placeID'],
        "Amount" => -$placeBalance // При пополнении баланса изначально сумма отрицательная
    );

    $payment = new CPayment($data);

    $ch = curl_init('https://securepay.tinkoff.ru/v2/Init');
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HEADER, false);
    $response = curl_exec($ch);
    curl_close($ch);

    echo $response;
} elseif ($_REQUEST['REQUEST']) {

    $CPlaceBalance->updatePlaceBalance();
}
