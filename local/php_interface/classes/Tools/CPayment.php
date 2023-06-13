<?php

use Bitrix\Main\ORM\Data\AddResult;
use Bitrix\Main\SystemException;

/**
 * Класс для работы с оплатой
 *
 * Class CPaymentProvider
 */
class CPayment
{
    public $payKeeperServer = 'https://eatonline.server.paykeeper.ru';

    public $tokenURL = '/info/settings/token/';
    public $payURL = '/change/invoice/preview/';
    public $invoiceURL = '/info/invoice/byid/?id=';
    public $receiptURL = '/change/receipt/print/';

    private $login = 'admin';
    private $password = 'V7w7w1Mr1UGwW75K';

    protected $headers = [];
    protected $response = [];
    protected $token = null;
    protected $paymentID = null;

    protected $paymentData = [];
    protected $paymentLink;
    protected $invoiceID;
    protected $error = null;

    /**
     * CPayment constructor.
     */
    public function __construct()
    {
        $base64 = base64_encode("$this->login:$this->password");
        array_push($this->headers, 'Content-Type: application/x-www-form-urlencoded');
        array_push($this->headers, 'Authorization: Basic ' . $base64);
    }

    public function init($data)
    {
        $payment = $this->_addPayment($data['placeID'], $data['amount']);
        $this->paymentID = $payment->getId();
        $this->_setPaymentData($data);
        $this->token = $this->_getToken();

        if ($this->token) {
            $this->paymentLink = $this->_generatePaymentLink();
        } else {
            self::_deletePayment($this->paymentID);
        }
    }

    public function getError()
    {
        return $this->error;
    }

    public static function getPayment($paymentID)
    {
        $deposit = new CPlaceBalance(CEnvironment::getParam('depositsHLBlockID'));
        return $deposit->getElementByID($paymentID);
    }

    /**
     * Ставит отметку "оплачен"
     * @param $paymentID
     * @throws SystemException
     */
    public static function setPaid($paymentID)
    {
        $deposit = new CPlaceBalance(CEnvironment::getParam('depositsHLBlockID'));
        $deposit->updateElement($paymentID, [
            'UF_PAID' => true
        ]);
    }

    public function generateReceipt($data)
    {
        return $this->_sendRequest(
            $this->receiptURL,
            'POST',
            [
                'payment_id' => $data['invoiceID'],
                'contact' => $data['phone'],
                'sum_cashless' => $data['amount'],
            ]
        );
    }

    public function getCurrentPaymentID()
    {
        return $this->paymentID;
    }

    /**
     * @return string
     */
    public function getPaymentLink()
    {
        if (!$this->paymentLink) {
            $this->paymentLink = $this->_generatePaymentLink();
        }
        return $this->paymentLink;
    }

    /**
     * Возвращает статус оплаты
     * @param $invoice_id
     * @return mixed
     */
    public function getPaymentStatus($invoice_id)
    {
        $response = $this->_sendRequest($this->invoiceURL . $invoice_id);
        if (isset($response['status'])) {
            return $response['status'];
        } else {
            return 'ERROR: status missed';
        }
    }

    private static function _deletePayment($paymentID)
    {
        $deposit = new CPlaceBalance(CEnvironment::getParam('depositsHLBlockID'));
        $deposit->deleteElement($paymentID);
    }

    /**
     * Сохраняет invoice_id для payKeeper в текущую оплату
     * @throws SystemException
     */
    private function _saveInvoiceID()
    {
        $deposit = new CPlaceBalance(CEnvironment::getParam('depositsHLBlockID'));
        $deposit->updateElement($this->paymentID, [
            'UF_INVOICE_ID' => $this->invoiceID
        ]);
    }

    private function _generatePaymentLink()
    {
        $request = http_build_query(array_merge($this->paymentData, ['token'=>$this->token]));
        $response = $this->_sendRequest($this->payURL, 'POST', $request);

        if ($this->invoiceID = $response['invoice_id']) {
            $this->_saveInvoiceID();
            return "$this->payKeeperServer/bill/$this->invoiceID/";
        } else {
            CEnvironment::dump($response);
            return false;
        }
    }

    /**
     * Формирует массив данных платежа для payKeeper
     * @param $data
     */
    private function _setPaymentData($data)
    {
        global $USER;
        $amount = $this->_convertAmount($data['amount']);
        $this->paymentData = [
            'pay_amount' => $amount,
            'clientid' => $USER->GetFullName(),
            'orderid' => $this->paymentID,
            'client_email' => $USER->GetEmail(),
            'service_name' => 'Услуга',
            'client_phone' => $USER->GetByID($USER->GetID())->Fetch()['PERSONAL_PHONE']
        ];
    }

    /**
     * Если переданная сумма является задолженностью, то значение все равно должно быть положительным
     * @param $amount
     * @return float|int
     */
    private function _convertAmount($amount)
    {
        if ($amount < 0) {
            $amount *= -1;
        }
        return $amount;
    }

    /**
     * @param $placeID
     * @param $amount
     * @return AddResult|mixed
     * @throws SystemException
     */
    private function _addPayment($placeID, $amount)
    {
        $deposit = new CPlaceBalance(CEnvironment::getParam('depositsHLBlockID'));
        global $USER;
        $arFields = [
            'UF_PLACE_ID' => $placeID,
            'UF_DEPOSIT_DATE' => date('d.m.Y H:i:s'),
            'UF_USER_ID' => $USER->getID(),
            'UF_DEPOSIT_AMOUNT' => $amount,
            'UF_INVOICE_ID' => $this->invoiceID
        ];
        return $deposit->addElement($arFields);
    }

    private function _getToken()
    {
        $response = $this->_sendRequest($this->tokenURL, 'GET');
        if (isset($response['token'])) {
            return $response['token'];
        }
        return false;
    }

    private function _sendRequest($url, $method = 'POST', $request = [])
    {
        $curl = curl_init();

        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl,CURLOPT_URL,$this->payKeeperServer . $url);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $this->headers);
        curl_setopt($curl, CURLOPT_HEADER, false);
        curl_setopt($curl,CURLOPT_POSTFIELDS, $request);

        $response = curl_exec($curl);
        curl_close($curl);
        return json_decode($response, true);
    }
}
