<?php

use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\NotImplementedException;
use Bitrix\Sale\Order;

abstract class CSaleOrderRepository
{
    /**
     * @param $orderID
     * @return Order|null
     * @throws ArgumentNullException
     */
    public static function loadOrderByID($orderID)
    {
        return Order::load($orderID);
    }

    /**
     * @param $orderNumber
     * @return mixed|null
     * @throws ArgumentException
     * @throws ArgumentNullException
     * @throws NotImplementedException
     */
    public static function loadOrderByNumber($orderNumber)
    {
        return Order::loadByAccountNumber($orderNumber);
    }

    public static function setOrderPayed()
    {

    }
}