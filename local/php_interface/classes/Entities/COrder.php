<?php

use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\NotImplementedException;

/**
 * Êëàññ äëÿ ğàáîòû ñ çàêàçàìè
 *
 * Class CCity
 */
class COrder
{
    /**
     * @var self
     */
    protected static $instance = null;

    protected $order;

    private $orderStatuses = [
        'N' => 'îôîğìëåí, îæèäàåò îáğàáîòêè',
        'P' => 'ïğèíÿò',
        'F' => 'âûïîëíÿåòñÿ',
        'C' => 'îòìåíåí'
    ];

    public function __construct()
    {

    }

    /**
     * @return self
     * @return COrder
     */
    public static function getInstance()
    {
        if (is_null(self::$instance)) {

            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * @param $number
     * @return mixed|null
     * @throws ArgumentException
     * @throws ArgumentNullException
     * @throws NotImplementedException
     */
    public function getUserOrderByNumber($number)
    {
        if (!$this->order) {
            $this->order = Bitrix\Sale\Order::loadByAccountNumber($number);
        }
        return $this->order;
    }

    public function getOrderStatus($number)
    {
        $order = $this->getUserOrderByNumber($number);
        return $this->orderStatuses[$order->getField('STATUS_ID')];
    }

    public function setOrderProps($orderID, $arProps)
    {
        $order = \Bitrix\Sale\Order::load($orderID);

        $propertyCollection = $order->getPropertyCollection();
        foreach ($propertyCollection as $propertyObj) {
            foreach ($arProps as $code => $value) {
                if ($propertyObj->getField('CODE') == $code) {
                    $propertyObj->setValue($value);
                }
            }
        }
        
        $order->save();
    }
}
