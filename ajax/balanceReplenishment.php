<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$CPlaceBalance = new CPlaceBalance(CEnvironment::getParam('balanceHLBlockID'));
$placeBalance =  $CPlaceBalance->getPlaceBalance($_REQUEST['placeID']);

if ($_REQUEST['cratePayment'] && $_REQUEST['placeID']) {

    $data = array(
        "orderID" => $_REQUEST['placeID'],
        "amount" => $placeBalance
    );

    $payment = new CPayment($data);

    $response = [
        'paymentStatus' => $payment->getPaymentStatus(),
        'paymentURL' => $payment->getPaymentLink()
    ];

    echo json_encode($response, true);

} elseif ($_REQUEST['SUCCESS']) {


    $CPlaceBalance->updatePlaceBalance($_REQUEST['placeID'], $_REQUEST['amount']);
}
