<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$CPlaceBalance = new CPlaceBalance(CEnvironment::getParam('balanceHLBlockID'));
$placeBalance =  $CPlaceBalance->getPlaceBalance($_REQUEST['placeID']);

$session = \Bitrix\Main\Application::getInstance()->getSession();

if ($_REQUEST['cratePayment'] && $_REQUEST['placeID']) {

    // Если в запросе пришла сумма
    if (!empty($_REQUEST['amount'] && $_REQUEST['amount'] > 0)) {

        $placeBalance = $_REQUEST['amount'];

        $data = array(
            "placeID" => $_REQUEST['placeID'],
            "amount" => $placeBalance
        );

        $payment = new CPayment($data);

        $session->set('orderID', $payment->getCurrentPaymentID());

        $response = [
            'paymentStatus' => true,
            'paymentURL' => $payment->getPaymentLink()
        ];

    } else {
        $response = [
            'paymentStatus' => false,
            'wrongAmount' => true
        ];
    }

    echo json_encode($response, JSON_UNESCAPED_SLASHES);

} elseif ($_REQUEST['success']) {

    if ($session->has('orderID'))
    {
        $payment = CPayment::getPayment($session['orderID']);

        if (!$payment['UF_PAID']) {
            $CPlaceBalance->updatePlaceBalance($payment['UF_PLACE_ID'], $payment['UF_DEPOSIT_AMOUNT']);
            CPayment::setPaid($session['orderID']);
            $session->remove('orderID');
        }
        $session->set('successPayment', true);
        header('Location: ' . CEnvironment::getParam('siteLink'));
    }

} elseif ($_REQUEST['failed']) {
    $session->set('successPayment', false);
    header('Location: ' . CEnvironment::getParam('siteLink'));
}
