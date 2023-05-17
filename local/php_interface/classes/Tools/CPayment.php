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
     * @var array
     */
    protected $paymentData = [];

    /**
     * @var array|mixed
     */
    protected $response = [];

    /**
     * Создает платеж в Tinkoff эквайринг
     * CPayment constructor.
     * @param $data
     */
    public function __construct($data)
    {
        $this->setPaymentData($data);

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

    /**
     * Формирует массив с данными для оплаты
     * @param $data
     */
    private function setPaymentData($data)
    {
        $amount = $this->convertAmount($data['amount']);
        $this->paymentData = [
            "TerminalKey" => self::$TinkoffTerminal,
            "Amount" => $amount,
            "OrderId" => $data['orderID'],
            "SuccessURL" => $this->_formatBackURL(),
            "PayType" => empty($data['payType']) ? 0 : $data['payType']
        ];
    }

    /**
     * Формирует URL для возврата с платежного сервиса
     * @return string
     */
    private function _formatBackURL()
    {
        return sprintf('%s%s%s%s%s%s&backURL=true',
            CEnvironment::getParam('siteLink'),
            'ajax/balanceReplenishment.php',
            '?placeID=',
            $this->paymentData['OrderId'],
            '&amount=',
            $this->paymentData['Amount']
        );
    }

    /**
     * Конвертирует сумму оплаты:
     * Если переданная сумма является задолженностью, то значение все равно должно быть положительным
     * Возвращает сумму в копейках
     * @param $amount
     * @return float|int
     */
    private function convertAmount($amount)
    {
        if ($amount < 0) {
            $amount *= -1;
        }
        return $amount * 100;
    }
}
