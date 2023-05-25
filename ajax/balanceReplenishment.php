<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$CPlaceBalance = new CPlaceBalance(CEnvironment::getParam('balanceHLBlockID'));
$placeBalance =  $CPlaceBalance->getPlaceBalance($_REQUEST['placeID']);

if ($_REQUEST['cratePayment'] && $_REQUEST['placeID']) {

    // Если в запросе пришла сумма
    if (!empty($_REQUEST['amount'] && $_REQUEST['amount'] > 0)) {

        $placeBalance = intval($_REQUEST['amount']);

        $data = array(
            "placeID" => $_REQUEST['placeID'],
            "amount" => $placeBalance
        );

        $payment = new CPayment($data);
        $payment->init();

        $response = [
            'paymentStatus' => $payment->getPaymentStatus(),
            'paymentURL' => $payment->getPaymentLink()
        ];
    } else {
        $response = [
            'paymentStatus' => false,
            'wrongAmount' => true
        ];
    }

    echo json_encode($response, true);

} elseif ($_REQUEST['backURL'] && $_REQUEST['paymentID']) {

    $payment = CPayment::getPayment($_REQUEST['paymentID']);

    if (!$payment['UF_PAID']) {
        $CPlaceBalance->updatePlaceBalance($payment['UF_PLACE_ID'], $payment['UF_DEPOSIT_AMOUNT']);
        CPayment::setPaid($_REQUEST['paymentID']);
    }

    header('Location: ' . CEnvironment::getParam('siteLink'));
}
