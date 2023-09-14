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

    public static $historyTabs = [
        0 => 'F',
        1 => 'C'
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

    public static $orderStatuses = [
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

    /**
     * Конвертирует секунды во время
     * @param $seconds
     * @return false|string
     */
    private static function _getMin($seconds)
    {
        return date("i мин s сек", mktime(0, 0, $seconds));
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

        $this->_sendStatusToTelegram($order);
    }

    /**
     * Устанавливает статус заказа "Оформлен", отправляет уведомление в telegram
     * @param $orderID
     * @throws Main\ArgumentException
     * @throws Main\ArgumentNullException
     * @throws Main\ArgumentOutOfRangeException
     * @throws Main\NotImplementedException
     * @throws Main\ObjectPropertyException
     * @throws Main\SystemException
     */
    public function acceptState($orderID)
    {
        $order = Order::load($orderID);
        $order->setField('STATUS_ID', 'N');
        $order->save();

        CTelegramAPI::getInstance()->askAboutNewOrder($order);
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

        $this->_sendStatusToTelegram($order);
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

        $this->_sendStatusToTelegram($order);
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

        $this->_sendStatusToTelegram($order);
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

        $userID = $order->getField('USER_ID');

        // Если у пользователя имеется ID чата телеграмм - отправляем уведомление
        if ($telegramChatID = CUserHelper::getInstance()->getUserData($userID)['UF_TELEGRAM_CHAT_ID']) {

            CTelegramAPI::getInstance()->askQuestion($telegramChatID, 'Вы получили заказ?');
        }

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

    /**
     * Отправить статус заказа в телеграм
     * @param $order
     */
    private function _sendStatusToTelegram($order)
    {
        $userID = $order->getField('USER_ID');

        // Если у пользователя имеется ID чата телеграмм - отправляем уведомление
        if ($telegramChatID = CUserHelper::getInstance()->getUserData($userID)['UF_TELEGRAM_CHAT_ID']) {

            $statusCode = self::$orderStatuses[$order->getField('STATUS_ID')];
            $statusName = self::$statusNames[$statusCode];
            $message = sprintf('Ваш заказ №%s %s.', $order->getField('ACCOUNT_NUMBER'), $statusName);
            CTelegramAPI::getInstance()->sendMessage($telegramChatID, $message);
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
     * Возвращает последний заказ пользователя
     * @param $userID
     * @return false|mixed
     * @throws Main\ArgumentException
     */
    public function getLastUserOrder($userID)
    {
        $lastOrderId = false;
        $orderData = Order::getList([
            'select' => ['ID'],
            'filter' => ['=USER_ID' => $userID],
            'order' => ['ID' => 'DESC'],
            'limit' => 1
        ]);
        if ($order = $orderData->fetch())
        {
            $lastOrderId = $order['ID'];
        }
        return $lastOrderId;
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
        return self::$orderStatuses[$order->getField('STATUS_ID')];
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

    public function getOrders($arFilter)
    {
        $orders =[];
        $dbSales = CSaleOrder::GetList(Array('ID'=>'ASC'), $arFilter, false, false, ['*']);

        while ($arSales = $dbSales->Fetch()) {

            $db_vals = CSaleOrderPropsValue::GetList(
                [],
                ['ORDER_ID' => $arSales['ID']]
            );

            $props = [];
            while ($arVals = $db_vals->Fetch()) {
                $props[] = $arVals;
            }

            $arSales['PROPERTIES'] = $props;
            $arSales['DISHES'] = $this->getOrderBasket($arSales['ID']);

            $orders[] = $arSales;
        }
        return $orders;
    }

    public function getOrdersForPlace($placeName)
    {
        $arFilter = [
            'PROPERTY_VAL_BY_CODE_PLACE' => $placeName,
            '!STATUS_ID' => ['F', 'C']
        ];
        $dbSales = CSaleOrder::GetList(Array('ID'=>"ASC"), $arFilter, false, false, []); // Array('iNumPage' => $page, 'nPageSize' => 20)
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
            $order['STATUS_ID'] = self::$orderStatuses[$arSales['STATUS_ID']];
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

    public static function getOrdersStatistic($ordersByDate)
    {
        $i = 0;
        $statistics = [];

        foreach ($ordersByDate as $date => $order) {

            $downtime_n = 0;
            $processing_time = 0;
            $downtime_r = 0;
            $dishesAverage = 0;
            $countOrders = count($ordersByDate[$date]);

            foreach ($order as $k => $item) {

                $downtime_n += $item['PROPERTIES']['DOWNTIME_N']['VALUE'];
                $processing_time += $item['PROPERTIES']['PROCESSING_TIME']['VALUE'];
                $downtime_r += $item['PROPERTIES']['DOWNTIME_R']['VALUE'];
                $dishesAverage += $item['PROPERTIES']['TOTAL_COUNT']['VALUE'];
            }

            $statistics[$i]['DATE'] = $date;
            $statistics[$i]['SEC1'] = $downtime_n / $countOrders;
            $statistics[$i]['SEC2'] = $processing_time / $countOrders;
            $statistics[$i]['SEC3'] = $downtime_r / $countOrders;
            $statistics[$i]['TIME1'] = self::_getMin(intval($downtime_n / $countOrders));
            $statistics[$i]['TIME2'] = self::_getMin(intval($processing_time / $countOrders));
            $statistics[$i]['TIME3'] = self::_getMin(intval($downtime_r / $countOrders));
            $statistics[$i]['COL'] = $countOrders;
            $statistics[$i]['TOV'] = ($dishesAverage / $countOrders);

            $i++;
        }

        return array_reverse($statistics);
    }

    /**
     * Применяет сортировку массива $array по полю $fieldName
     * @param $array
     * @param $fieldName
     */
    public static function resortArrayByField(&$array, $fieldName)
    {
        foreach ($array as $key => $item) {
            $array[$item[$fieldName]][] = $item;
            unset($array[$key]);
        }
    }

    /**
     * Применяет сортировку массива $array по полю $fieldName
     * @param $orders
     */
    public static function resortArrayByDates(&$orders)
    {
        foreach ($orders as $key => $order) {

            $date = strtotime($order['DATE_INSERT']);
            $date2 = date('d.m', $date);
            $date3 = date('m.Y', $date);

            if (COrder::$orderStatuses[$order['STATUS_ID']] == 'finished' || COrder::$orderStatuses[$order['STATUS_ID']] == 'dontIssued') {

                $orders['BY_DAYS'][$date2][] = $order;
                $orders['BY_MONTHS'][$date3][] = $order;
            }

            unset($orders[$key]);
        }
    }

    public static function generateStatisticsFile($placeName, $result, $dateFrom, $dateTo)
    {
        $arOrders = self::getInstance()->getOrders([
            'PROPERTY_VAL_BY_CODE_PLACE' => $placeName,
            '>=DATE_CREATE' => $dateFrom,
            '<=DATE_CREATE' => $dateTo,
            'ACTIVE_DATE' => 'Y',
            'ACTIVE' => 'Y'
        ]);

        self::resortArrayByDates($arOrders);

        $outputOrders = $result == 'month' ? self::getOrdersStatistic($arOrders['BY_MONTHS']) : self::getOrdersStatistic($arOrders['BY_DAYS']);

        if (CModule::IncludeModule("nkhost.phpexcel")) {
            global $PHPEXCELPATH;

            require_once($PHPEXCELPATH . '/PHPExcel.php');
            require_once($PHPEXCELPATH . '/PHPExcel/Writer/Excel2007.php');

            foreach ($outputOrders as $index => $item) {
                $outputOrders[$index]['DATE'] = str_replace('.', '/', $item['DATE']);
            }

            $objPHPExcel = new PHPExcel();

            $objPHPExcel->setActiveSheetIndex(0)
                ->setCellValue('A1', 'Дата');
            $objPHPExcel->setActiveSheetIndex(0)
                ->setCellValue('B1', 'Заказов за день');
            $objPHPExcel->setActiveSheetIndex(0)
                ->setCellValue('C1', 'Ср. время пролёживания поступившего заказа');
            $objPHPExcel->setActiveSheetIndex(0)
                ->setCellValue('D1', 'Ср. время приготовления ');
            $objPHPExcel->setActiveSheetIndex(0)
                ->setCellValue('E1', 'Ср. время пролёживания готового заказа');
            $objPHPExcel->setActiveSheetIndex(0)
                ->setCellValue('F1', 'Среднее количество позиций в заказе');
            $i = 2;
            foreach ($outputOrders as $index => $item) {

                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValue('A' . $i, $item['DATE']);
                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValue('B' . $i, $item['COL']);
                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValue('C' . $i, $item['TIME1']);
                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValue('D' . $i, $item['TIME2']);
                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValue('E' . $i, $item['TIME3']);
                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValue('F' . $i, intval($item['TOV']));
                $i++;
            }

            $objPHPExcel->getActiveSheet()->setTitle('Simple');
            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
            $objWriter->save('php://output');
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
