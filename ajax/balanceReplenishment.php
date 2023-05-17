<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$CPlaceBalance = new CPlaceBalance(CEnvironment::getParam('balanceHLBlockID'));
$placeBalance =  $CPlaceBalance->getPlaceBalance($_REQUEST['placeID']);

if ($_REQUEST['cratePayment'] && $_REQUEST['placeID']) {

    // Если в запросе пришла сумма
    if (!empty($_REQUEST['amount'] && $_REQUEST['amount'] > 0)) {
        $placeBalance = intval($_REQUEST['amount']);
    } else {
        $response = [
            'paymentStatus' => false,
            'wrongAmount' => true
        ];
        echo json_encode($response, true);
        exit;
    }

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

} elseif ($_REQUEST['backURL'] && $_REQUEST['placeID'] && $_REQUEST['amount']) {

    $CPlaceBalance->updatePlaceBalance($_REQUEST['placeID'], $_REQUEST['amount']);
}
