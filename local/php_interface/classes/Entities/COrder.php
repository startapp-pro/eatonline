<?php
use Bitrix\Main;
use Bitrix\Sale\Order;

/**
 * Класс для работы с заказами
 *
 * Class CCity
 */
class COrder
{
    protected static $instance = null;
    protected $order;

    /**
     * Доступные действия с заказом
     * @var array
     */
    public static $availableActions = array(
        'acceptState',
        'waitingState',
        'processState',
        'cancelState',
        'readyState',
        'deliveryState',
        'finishState'
    );

    public static $statusNames = [
        'accepted'     => 'Оформлен',
        'canceled'     => 'Отменен',
        'waiting'      => 'Ожидает',
        'processing'   => 'Выполняется',
        'ready'        => 'Готов',
        'delivered'    => 'Доставляется',
        'finished'     => 'Завершен'
    ];

    /**
     * Массив полей, в которые записывается время, прошедшее с момента предыдущего изменения
     * @var string[]
     */
    public static $fixTimeStatusesFields = [
        'N' => 'DOWNTIME_N',
        'P' => 'PROCESSING_TIME',
        'R' => 'DOWNTIME_R',
        'D' => 'DELIVERY_TIME'
    ];

    public static $desktopTabs = [
        0 => ['accepted'],
        1 => ['processing', 'waiting'],
        2 => ['ready'],
        3 => ['delivered']
    ];

    public static $desktopTabsNames = [
        'Принятые заказы',
        'Готовятся',
        'Готовы',
        'Доставляемые заказы',
    ];

    public static $mobileTabsNames = [
        'Принятые',
        'Готовятся',
        'Готовы',
        'Доставляются'
    ];

    public $orderStatuses = [
        'N' => 'accepted',
        'C' => 'canceled',
        'W' => 'waiting',
        'P' => 'processing',
        'R' => 'ready',
        'D' => 'delivered',
        'F' => 'finished'
    ];

    public function __construct()
    {
        CModule::IncludeModule('sale');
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

    public function getStatusName($status)
    {
        return self::$statusNames[$status];
    }

    /**
     * Заказ отменен
     * @param $orderID
     * @throws Main\ArgumentException
     * @throws Main\ArgumentNullException
     * @throws Main\ArgumentOutOfRangeException
     * @throws Main\NotImplementedException
     */
    public function cancelState($orderID)
    {
        $order = Order::load($orderID);
        $order->setField('STATUS_ID', 'C');
        $order->save();
    }

    /**
     * Устанавливает статус заказа "Оформлен"
     * @param $orderID
     * @throws Main\ArgumentException
     * @throws Main\ArgumentNullException
     * @throws Main\ArgumentOutOfRangeException
     * @throws Main\NotImplementedException
     */
    public function acceptState($orderID)
    {
        $order = Order::load($orderID);
        $order->setField('STATUS_ID', 'N');
        $order->save();
    }

    /**
     * Заказ принят в работу
     * @param $orderID
     * @throws Main\ArgumentException
     * @throws Main\ArgumentNullException
     * @throws Main\ArgumentOutOfRangeException
     * @throws Main\NotImplementedException
     */
    public function processState($orderID)
    {
        $order = Order::load($orderID);
        $order = $this->_changeTime($order, 'N');
        $order->setField('STATUS_ID', 'P');
        $order->save();
    }

    /**
     * Заказ приготовлен
     * @param $orderID
     * @throws Main\ArgumentException
     * @throws Main\ArgumentNullException
     * @throws Main\ArgumentOutOfRangeException
     * @throws Main\NotImplementedException
     */
    public function readyState($orderID)
    {
        $order = Order::load($orderID);
        $order = $this->_changeTime($order, 'P');
        $order->setField('STATUS_ID', 'R');

        $collection = $order->getShipmentCollection()->getNotSystemItems();

        foreach ($collection as $shipment)
        {
            $result = $shipment->setField('ALLOW_DELIVERY', 'Y');

            if ($result->isSuccess()) {
                $order->save();
            } else {
                CEnvironment::dump($result->getErrorMessages());
            }
        }
    }

    /**
     * Заказ отправлен клиенту
     * @param $orderID
     * @throws Main\ArgumentException
     * @throws Main\ArgumentNullException
     * @throws Main\ArgumentOutOfRangeException
     * @throws Main\NotImplementedException
     */
    public function deliveryState($orderID)
    {
        $order = Order::load($orderID);
        $order = $this->_changeTime($order, 'R');
        $order->setField('STATUS_ID', 'D');
        $order->save();
    }

    /**
     * Заказ завершен
     * @param $orderID
     * @throws Main\ArgumentException
     * @throws Main\ArgumentNullException
     * @throws Main\ArgumentOutOfRangeException
     * @throws Main\NotImplementedException
     */
    public function finishState($orderID)
    {
        $order = Order::load($orderID);
        $order = $this->_changeTime($order, 'D');
        $order->setField('STATUS_ID', 'F');

        $collection = $order->getShipmentCollection()->getNotSystemItems();

        foreach ($collection as $shipment)
        {
            $result = $shipment->setField('DEDUCTED', 'Y');

            if ($result->isSuccess()) {
                $order->save();
            } else {
                CEnvironment::dump($result->getErrorMessages());
            }
        }
    }

    private function _changeTime(Order $order, $statusID)
    {
        if (array_key_exists($statusID, self::$fixTimeStatusesFields)) {
            $time = CDateTimeHelper::getOrderTimeDifferenceObject($order->getField('DATE_UPDATE'));
            $collection = $order->getPropertyCollection();
            $timeProperty = $collection->getItemByOrderPropertyCode(self::$fixTimeStatusesFields[$statusID]);
            $timeProperty->setValue($time->format('%h:%I:%S'));
        }
        return $order;
    }

    /**
     * Заказ оплачен
     * @param $orderID
     * @throws Main\ArgumentException
     * @throws Main\ArgumentNullException
     * @throws Main\ArgumentOutOfRangeException
     * @throws Main\NotImplementedException
     */
    public function setOrderPayed($orderID)
    {
        $order = Order::load($orderID);
        $order->setField('PAYED', 'Y');
        $order->save();
    }

    /**
     * @param $number
     * @return mixed|null
     * @throws Main\ArgumentException
     * @throws Main\ArgumentNullException
     * @throws Main\NotImplementedException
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
        $order = Order::load($orderID);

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

    public function getOrdersForPlace($placeName)
    {
        $arFilter = [
            'PROPERTY_VAL_BY_CODE_PLACE' => $placeName,
            '!STATUS_ID' => ['F', 'C']
        ];
        $dbSales = CSaleOrder::GetList(Array('ID'=>"ASC"), $arFilter, false, false, []); // Array('iNumPage' => $page, 'nPageSize' => 20)
        $lastPage = $dbSales->NavPageNomer >= (int)$dbSales->NavPageCount;
        $orders = [];
        while ($arSales = $dbSales->Fetch()) {

            $order['ID'] = $arSales['ID'];
            $order['ACCOUNT_NUMBER'] = $arSales['ACCOUNT_NUMBER'];
            $order['DATE_INSERT'] = $arSales['DATE_INSERT'];
            $order['USER_ID'] = $arSales['USER_ID'];
            $order['DISCOUNT_VALUE'] = $arSales['DISCOUNT_VALUE'];
            $order['PAYED'] = $arSales['PAYED'];
            $order['PAY_SYSTEM_NAME'] = Bitrix\Sale\PaySystem\Manager::getObjectById($arSales['PAY_SYSTEM_ID'])->getField('NAME');
            $order['USER_DESCRIPTION'] = $arSales['USER_DESCRIPTION'];
            $order['STATUS_ID'] = $this->orderStatuses[$arSales['STATUS_ID']];
            $order['PRICE'] = $arSales['PRICE'];
            $order['DATE_INSERT'] = $arSales['DATE_INSERT'];
            $order['DATE_UPDATE'] = $arSales['DATE_UPDATE'];

            $db_vals = CSaleOrderPropsValue::GetList(
                [],
                ['ORDER_ID' => $order['ID']]
            );

            while ($arVals = $db_vals->Fetch()) {
                switch ($arVals["CODE"]) {
                    case "CLIENT":
                        $order["NAME"] = $arVals["VALUE"];
                        break;
                    case "PHONE":
                        $order["PHONE"] = $arVals["VALUE"];
                        break;
                    case "ADDRESS":
                        $order["ADDRESS"] = $arVals["VALUE"];
                        break;
                    case "PLACE":
                        $order["PLACE"] = $arVals["VALUE"];
                        break;
                    case "PEOPLE_NUM":
                        $order["PERSONS"] = $arVals["VALUE"];
                        break;
                    case "ORDER_TYPE":
                        $order["TYPE"] = $arVals["VALUE"];
                        break;
                    case "FOR_TIME":
                        $order["FOR_TIME"] = $arVals["VALUE"];
                        break;
                    case "DEVICE":
                        $order["DEVICE"] = $arVals["VALUE"];
                        break;
                }

                if ($order["TYPE"] == 0) {
                    $order["TYPE"] = "доставка";
                } elseif ($order["TYPE"] == 1) {
                    $order["TYPE"] = "на вынос";
                } else {
                    $order["TYPE"] = "бронирование";
                }
            }
            $order["DISHES"] = $this->getOrderBasket($order['ID']);

            $orders[$order["STATUS_ID"]][] = $order;
        }
        return $orders;
    }

    public function getOrderBasket($orderID)
    {
        $dishes = [];
        $dbBasketItems = CSaleBasket::GetList([],["ORDER_ID" => $orderID], false, false, []);
        while ($arItem = $dbBasketItems->Fetch()) {
            $dish = Array();
            $dish["NAME"] = $arItem["NAME"];
            $dish["PRICE"] = (int)substr($arItem["PRICE"], 0, -5);
            $dish["QUANTITY"] = (int)substr($arItem["QUANTITY"], 0, -3);
            $dishes[] = $dish;
        }
        return $dishes;
    }

    public function orderPayed($id, $val)
    {
        if ($val=='Y') {
            $arOrder = CSaleOrder::GetByID($id);
            $notifyText = "Заказ №".$arOrder["ACCOUNT_NUMBER"]." оплачен картой";
            $notifyText = utf($notifyText);
            send_sms('79220242417', $notifyText);
        }
    }

    public static function DiscountPickupCount($sectionID)
    {
        return false;
    }
    /*
    public function changeTime(Main\Event $event)
    {
        $order = $event->getParameter('ENTITY');
        $oldStatus = $order->getField('STATUS_ID');

        if (array_key_exists($oldStatus, self::$fixTimeStatusesFields)) {
            $time = CDateTimeHelper::getOrderTimeDifferenceObject($order->getField('DATE_UPDATE'));
            $collection = $order->getPropertyCollection();
            $timeProperty = $collection->getItemByOrderPropertyCode(self::$fixTimeStatusesFields[$oldStatus]);
            $timeProperty->setValue($time->format('%h:%I:%S'));
        }
        $event->addResult(
            new Main\EventResult(
                Main\EventResult::SUCCESS, $order
            )
        );
    }
    */
}
