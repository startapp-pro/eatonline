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

        $payment = new CPayment();
        $payment->init($data);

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
        global $USER;
        // @todo наверное стоит убрать в конструктор
        $paymentFields = CPayment::getPayment($session['orderID']);

        if (!$paymentFields['UF_PAID']) {
            $payment = new CPayment();
            $CPlaceBalance->updatePlaceBalance($paymentFields['UF_PLACE_ID'], $paymentFields['UF_DEPOSIT_AMOUNT']);
            CPayment::setPaid($session['orderID']);
            $data = [
                'invoiceID' => $paymentFields['UF_INVOICE_ID'],
                'phone' => $USER->GetByID($USER->GetID())->Fetch()['PERSONAL_PHONE'],
                'amount' => $paymentFields['amount'],
            ];
            $payment->generateReceipt($data);
            $session->remove('orderID');
        }
        $session->set('successPayment', true);
        header(sprintf('Location: %s/crm/', CEnvironment::getParam('fullSiteLink')));
    }

} elseif ($_REQUEST['failed']) {
    $session->set('successPayment', false);
    header(sprintf('Location: %s/crm/', CEnvironment::getParam('fullSiteLink')));
}
