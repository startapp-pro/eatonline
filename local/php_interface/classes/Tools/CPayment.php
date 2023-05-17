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
     * CPayment constructor.
     * @param $data
     */
    public function __construct($data)
    {
         $this->setPaymentData($data);
    }

    /**
     * Создает ссылку для оплаты
     * @param false $JSONDecoded
     * @return bool|mixed|string
     */
    public function createPaymentLink($JSONDecoded = false)
    {
        $ch = curl_init(self::$TinkoffPaymentLink);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($this->paymentData, JSON_UNESCAPED_UNICODE));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HEADER, false);
        $response = curl_exec($ch);
        curl_close($ch);
        return ($JSONDecoded) ? json_decode($response, true) : $response;
    }

    /**
     * Формирует массив с данными для оплаты
     * @param $data
     */
    private function setPaymentData($data)
    {
        // Если переданная сумма является задолженностью, то ее нужно преобразовать в положительное значение,
        // Так же сумма дол
        $amount = $this->convertAmount($data['amount']);
        $this->paymentData = [
            "TerminalKey" => self::$TinkoffTerminal,
            "Amount" => $amount,
            "OrderId" => $data['orderID'],
            "SuccessURL" => CEnvironment::getParam('siteLink') . 'ajax/balanceReplenishment.php',
            "PayType" => empty($data['payType']) ? 0 : $data['payType']
        ];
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
