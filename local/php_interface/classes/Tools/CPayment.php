<?php

/**
 * Класс для работы с оплатой
 *
 * Class CPaymentProvider
 */
class CPayment
{
    /**
     * @var int
     */
    public static $paymentSystem = null;

    /**
     * @var self
     */
    protected static $instance = null;

    /**
     * @var
     */
    protected static $TinkoffPaymentLink = 'https://securepay.tinkoff.ru/v2/Init';

    /**
     * @var
     */
    protected static $TinkoffTerminal = '1680158171009DEMO';

    /**
     * @var
     */
    protected static $TinkoffTerminalKey = '8xapswsfwkr6uthno';

    /**
     * @var array
     */
    protected $paymentData = [];

    /**
     * @var array|mixed
     */
    protected $response = [];

    /**
     * @var null
     */
    protected $paymentID = null;

    /**
     * Создает платеж в Tinkoff эквайринг
     * CPayment constructor.
     * @param $data
     * @throws \Bitrix\Main\SystemException
     */
    public function __construct($data)
    {
        $payment = $this->_addPayment($data['placeID'], $data['amount']);
        $this->paymentID = $payment->getId();
        $this->_setPaymentData($data);
    }

    public function init()
    {
        $this->_sendRequest();
    }

    public function initWithAPI()
    {
        $tinkoffMerchantAPI = new TinkoffMerchantAPI(
            self::$TinkoffTerminal,
            self::$TinkoffTerminalKey
        );
        $this->response = $tinkoffMerchantAPI->init($this->paymentData);
    }

    public function getCurrentPaymentID()
    {
        return $this->paymentID;
    }

    /**
     * Возвращает массив данных созданного заказа
     * @return array|mixed
     */
    public function getPaymentData()
    {
        return $this->response;
    }

    /**
     * Возвращает ссылку для оплаты
     * @return string
     */
    public function getPaymentLink()
    {
        return $this->response['PaymentURL'];
    }

    /**
     * Возвращает статус оплаты
     * @return bool|mixed|string
     */
    public function getPaymentStatus()
    {
        return $this->response['Success'];
    }

    public static function getPayment($paymentID)
    {
        $deposit = new CPlaceBalance(CEnvironment::getParam('depositsHLBlockID'));
        return $deposit->getElementByID($paymentID);
    }

    public static function setPaid($paymentID)
    {
        $deposit = new CPlaceBalance(CEnvironment::getParam('depositsHLBlockID'));
        $deposit->updateElement($paymentID, [
            'UF_PAID' => true
        ]);
    }

    /**
     * Формирует массив с данными для оплаты
     * @param $data
     */
    private function _setPaymentData($data)
    {
        global $USER;
        $amount = $this->_convertAmount($data['amount']);
        $this->paymentData = [
            'TerminalKey' => self::$TinkoffTerminal,
            'Amount' => $amount,
            'OrderId' => $this->paymentID,
            'SuccessURL' => $this->_formatBackURL(),
            'PayType' => empty($data['payType']) ? 0 : $data['payType'],
            'DATA' => [
                'Email' => $USER->GetEmail(),
                'Phone' => $USER->GetByID($USER->GetID())->Fetch()['PERSONAL_PHONE'],
            ],
            'Receipt' => [
                'Email' => $USER->GetEmail(),
                'Phone' => $USER->GetByID($USER->GetID())->Fetch()['PERSONAL_PHONE'],
                'EmailCompany' => $USER->GetEmail(),
                'Taxation' => 'osn',
                'Items' => [[
                    'name' => 'Пополнение баланса',
                    'Price' => $amount,
                    'Quantity' => 1.00,
                    'Amount' => $amount,
                    'PaymentMethod' => 'full_prepayment',
                    'PaymentObject' => 'service',
                    'Tax' => 'none',
                    //'Ean13' => '0123456789'
                ]]
            ]
        ];
    }

    /**
     * Формирует URL для возврата с платежного сервиса
     * @return string
     */
    private function _formatBackURL()
    {
        return sprintf('%s%s%s%s&backURL=true',
            CEnvironment::getParam('siteLink'),
            'ajax/balanceReplenishment.php',
            '?paymentID=',
            $this->paymentID
        );
    }

    /**
     * Конвертирует сумму оплаты:
     * Если переданная сумма является задолженностью, то значение все равно должно быть положительным
     * Возвращает сумму в копейках
     * @param $amount
     * @return float|int
     */
    private function _convertAmount($amount)
    {
        if ($amount < 0) {
            $amount *= -1;
        }
        return $amount * 100;
    }

    /**
     * @param $placeID
     * @param $amount
     * @return \Bitrix\Main\ORM\Data\AddResult|mixed
     * @throws \Bitrix\Main\SystemException
     */
    private function _addPayment($placeID, $amount)
    {
        $deposit = new CPlaceBalance(CEnvironment::getParam('depositsHLBlockID'));
        global $USER;
        $arFields = [
            'UF_PLACE_ID' => $placeID,
            'UF_DEPOSIT_DATE' => date('d.m.Y H:i:s'),
            'UF_USER_ID' => $USER->getID(),
            'UF_DEPOSIT_AMOUNT' => $amount
        ];
        return $deposit->addElement($arFields);
    }

    private function _sendRequest()
    {
        $ch = curl_init(self::$TinkoffPaymentLink);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($this->paymentData, JSON_UNESCAPED_UNICODE));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HEADER, false);

        $response = curl_exec($ch);
        $this->response = json_decode($response, true);
        curl_close($ch);
    }
}
