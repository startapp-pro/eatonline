<?php
use Bitrix\Main;
use Bitrix\Sale\Order;
use Bitrix\Sale;

/**
 * Класс для работы с заказами
 * Class COrder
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

            CModule::IncludeModule('sale');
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

    /**
     * Метод для получения статуса для вывода на страницу
     * @param $statusID
     * @return string
     */
    public static function getStatusName($statusID)
    {
        return self::$statusNames[self::$orderStatuses[$statusID]];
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
                Logger::dump($result->getErrorMessages());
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
                Logger::dump($result->getErrorMessages());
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
     * @return Bitrix\Sale\Order|false
     * @throws Main\ArgumentException
     */
    public function getLastUserOrder($userID)
    {
        $order = false;
        $orderData = Order::getList([
            'select' => ['ID'],
            'filter' => ['=USER_ID' => $userID],
            'order' => ['ID' => 'DESC'],
            'limit' => 1
        ]);
        if ($arOrder = $orderData->fetch())
        {
            $order = Order::load($arOrder['ID']);
        }
        return $order;
    }

    /**
     * @param $number
     * @return Bitrix\Sale\Order mixed|null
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

    public function setOrderProps(Bitrix\Sale\Order $order, $arProps)
    {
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

    public function getUserOrders($userID = 0)
    {
        global $USER;
        $arResult = [];

        if (empty($userID)) {
            $userID = $USER->GetID();
        }

        $parameters = [
            'filter' => [
                "USER_ID" => $userID
            ],
            'order' => ['DATE_INSERT' => 'ASC']
        ];
        $dbRes = \Bitrix\Sale\Order::getList($parameters);
        while ($order = $dbRes->fetch())
        {
            $arResult[] = $order;
        }
        return $arResult;
    }

    public function getOrdersForPlace($placeID)
    {
        $dbSales = \Bitrix\Sale\Order::getList([
            'select' => ['*'],
            'filter' => [
                'PROPERTY.ORDER_PROPS_ID' => 19, // ID свойства PLACE_ID
                'PROPERTY.VALUE' => $placeID,
                '!STATUS_ID' => ['F', 'C']
            ],
            'order' => ['ID' => 'DESC']
        ]);
        $orders = [];
        while ($arSales = $dbSales->Fetch()) {

            $paySystem = Bitrix\Sale\PaySystem\Manager::getObjectById($arSales['PAY_SYSTEM_ID']);

            $order['ID'] = $arSales['ID'];
            $order['ACCOUNT_NUMBER'] = $arSales['ACCOUNT_NUMBER'];
            $order['DATE_INSERT'] = $arSales['DATE_INSERT'];
            $order['USER_ID'] = $arSales['USER_ID'];
            $order['DISCOUNT_VALUE'] = $arSales['DISCOUNT_VALUE'];
            $order['PAYED'] = $arSales['PAYED'];
            $order['PAY_SYSTEM_NAME'] = $paySystem ? $paySystem->getField('NAME') : 'ERROR';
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

    public static function generateStatisticsFile($placeName, $result, $dateFrom, $dateTo)
    {
        $arOrders = self::getInstance()->getOrders([
            'PROPERTY_VAL_BY_CODE_PLACE' => $placeName,
            '>=DATE_CREATE' => $dateFrom,
            '<=DATE_CREATE' => $dateTo,
            'ACTIVE_DATE' => 'Y',
            'ACTIVE' => 'Y'
        ]);

        CArrayHelper::resortArrayByDates($arOrders);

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

    /**
     *
     * @param Order $order
     * @param array|string $val
     * @return array|string
     * @throws Main\ArgumentException
     * @throws Main\NotImplementedException
     * @throws Main\ObjectPropertyException
     * @throws Main\SystemException
     */
    public function getPropertyValue(Bitrix\Sale\Order $order, $val)
    {
        $collection = $order->getPropertyCollection();
        if (is_array($val)) {
            $result = [];
            foreach ($val as $valueName) {
                $propertyValue = $collection->getItemByOrderPropertyCode($valueName);
                $result[] = $propertyValue->getValue();
            }
        } else {
            $propertyValue = $collection->getItemByOrderPropertyCode($val);
            $result = $propertyValue->getValue();
        }
        return $result;
    }

    /**
     * Отправляет email при создании заказа (Вызов в init.php)
     * @param $orderID
     * @param $val
     */
    public static function sendMail($orderID, $val)
    {
        $db_order = CSaleOrder::GetList(
            array("DATE_UPDATE" => "DESC"),
            array("ID" => $orderID)
        );

        if ($arOrder = $db_order->Fetch()) {

            $comments = " " . $arOrder['USER_DESCRIPTION'];
            $mobType = $arOrder['AFFILIATE_ID'];
            $additionalInfo = $arOrder['ADDITIONAL_INFO'];
            $orderNum = $arOrder["ACCOUNT_NUMBER"];
        }

        $itemsList = "";
        $emailItemsList = "";
        $summaryPrice = 0;

        foreach(CCart::getInstance()->getCart() as $item) {

            $dishName = str_replace("&quot;", "\"", $item->getField('NAME'));
            $itemsList .= $dishName . " x" . floor($item->getQuantity()) . ", ";
            $emailItemsList .= $dishName . " x" . floor($item->getQuantity()) . "\n";
            $summaryPrice += (int)$item->getQuantity() * $item->getPrice();
        }

        $place = CCart::getInstance()->getCurrentPlaceFields();

        $name = $_POST['ORDER_PROP_1'];
        $phone = $_POST['ORDER_PROP_3'];
        $address = $_POST['ORDER_PROP_7'];

        if ($_POST['ORDER_PROP_12']) {
            $time = " к" . $_POST['ORDER_PROP_12'] . " ";
        }

        if ($_POST['ORDER_PROP_11'] == 0 || $mobType == 0) {
            $orType = "дост.";
        }

        if ($_POST['ORDER_PROP_11'] == 1 || $mobType == 1) {
            $orType = "на вынос";
            $address = "";
        }

        if ($_POST['ORDER_PROP_11'] == 2 || $mobType == 2) {
            $orType = "столик";
            $address = "";
        }

        $_POST['ORDER_PROP_9'] = $place["NAME"];

        $payment = "";
        if (strlen($additionalInfo) > 0) {

            $tempArr = explode("|", $additionalInfo);
            $name = $tempArr[0];
            $phone = $tempArr[1];
            $address = $tempArr[2];
            $day = $tempArr[3];

            if (strpos($tempArr[4], ":") !== false) {
                $time = $tempArr[4];
            } elseif ($tempArr[4] > (time() + 600)) {
                $time = date("H:i", $tempArr[4]);
            }

            if ($tempArr[5] == "1") {
                $payment = "оплата картой курьеру";
            }
            if ($tempArr[5] == "2") {
                $payment = "оплата сбербанк онлайн";
            }
        }

        $phone = str_replace("+ 7", "+7", $phone);
        $phone = str_replace("( ", "(", $phone);
        $phone = str_replace(" )", ")", $phone);

        $orderText = $place["NAME"] . " №" . $orderNum . "(" . $orType . ") на " . $day . ": к " . $time . ' ' . $itemsList . "итого: " . $summaryPrice . "р. " . $name . " " . $phone . " " . $address . $comments;

        if ($place["PROPERTY_PLACE_ADMIN_WHATSAPP_VALUE"]) {
            $orderText = "WHATSAPP " . $orderText;
        }

        $placeOrderText = "№" . $orderNum . "(" . $orType . "): " . $time . $itemsList . "итого" . $summaryPrice . "р. " . $name . " " . $phone . " " . $address . $comments;

        $orderMailText = "Заказ №" . $orderNum . "(" . $orType . " на " . $day . "):" . PHP_EOL;
        $orderMailText .= $emailItemsList . PHP_EOL;
        $orderMailText .= "Общая сумма: " . $summaryPrice . "р." . PHP_EOL;
        $orderMailText .= "К этому времени: " . $time . PHP_EOL;
        $orderMailText .= "Имя клиента: " . $name . PHP_EOL;
        $orderMailText .= "Телефон: " . $phone . PHP_EOL;
        $orderMailText .= "Адрес: " . $address . PHP_EOL;
        $orderMailText .= "Комментарии:" . $comments . PHP_EOL;

        if (strlen($payment) > 0) {
            $orderMailText .= "\nОплата: " . $payment;
            $orderText .= ", " . $payment;
            $placeOrderText .= ", " . $payment;
        }

        $placeOrderText = str_replace("спайси", "спаиси", $placeOrderText);
        $orderText = utf($orderText);
        $placeOrderText = utf($placeOrderText);
        $orderMailText = utf($orderMailText);

        $deliveryText = "Заказ (" . $orType . ") в " . $place["NAME"] . " №" . $orderNum . " за" . $summaryPrice . "р." . $time . $name . " " . $phone . " " . $address;
        if (!$phone) $deliveryText = "Заказ (" . $orType . ") в " . $place["NAME"] . " №" . $orderNum . " за" . $summaryPrice . "р. " . $additionalInfo . $comments;
        $deliveryText = utf($deliveryText);

        if ($place["ID"] != 348) {
            if ($place["PROPERTY_PLACE_ADMIN_PHONES_VALUE"]) {
                send_sms($place["PROPERTY_PLACE_ADMIN_PHONES_VALUE"], $placeOrderText); // оповещение заведения
            }
        }

        CCommunicator::sendEmail('operator@eatonline.ru', 'EATonline', CStringHelper::toWin($orderText));
        CCommunicator::sendEmail('eatonline.anapa@yandex.ru', 'EATonline', CStringHelper::toWin($orderText));

        if ($place["PROPERTY_PLACE_ADMIN_EMAIL_VALUE"]) {
            CCommunicator::sendEmail($place["PROPERTY_PLACE_ADMIN_EMAIL_VALUE"], 'Заказ с EatOnline.ru', CStringHelper::toWin($orderMailText));
            if ($place["ID"] == 69399) { // Пример отправки на дополнительный email заведения
                CCommunicator::sendEmail("corsica24rabo@mail.ru", 'Заказ с EatOnline.ru', CStringHelper::toWin($orderMailText));
            }
        }

        if ($_POST['ORDER_PROP_11'] == 0 && $place["PROPERTY_PLACE_COURIER_PHONE_VALUE"]) {  // оповещение доставщика, можно тоже прописать
            send_sms($place["PROPERTY_PLACE_COURIER_PHONE_VALUE"], $deliveryText);
        }
    }

    /**
     * Осуществляет действия при изменении статуса заваза (Вызов в init.php)
     * @param Order $order
     * @param $val
     * @param $oldVal
     * @throws Main\SystemException
     */
    public static function onOrderStatusChanged(Order $order, $val, $oldVal)
    {
        if ($order->getField('USER_ID') == "35") {
            $deviceType = 'ios';
        } elseif ($order->getField('USER_ID') == "34") {
            $deviceType = 'android';
        } else {
            $deviceType = 'unknown';
        }

        $placeName = COrder::getInstance()->getPropertyValue($order, 'PLACE');
        $place = CPlaceHelper::getPlaceByName($placeName);

        if ($val == "P" && $oldVal == "N") {

            $placeBalance = new CPlaceBalance(CEnvironment::getParam('balanceHLBlockID'));
            $placeBalance->updatePlaceBalance($place['ID'], -$order->getPrice() * 0.1);
            if ($order->getUserId()) self::acceptNotify($order, $place, $deviceType);
        }

        if ($val == "C" && $oldVal != "C") {

            $placeBalance = new CPlaceBalance(CEnvironment::getParam('balanceHLBlockID'));
            $placeBalance->updatePlaceBalance($place['ID'], $order->getPrice() * 0.1);
            self::cancelNotify($order, $place, $deviceType);
        }
    }

    /**
     * Отправка уведомления о принятии заказа
     * @param Order $order
     * @param array $place
     * @param string $deviceType
     * @throws Main\ArgumentException
     * @throws Main\NotImplementedException
     * @throws Main\ObjectPropertyException
     * @throws Main\SystemException
     */
    public static function acceptNotify(Order $order, array $place, string $deviceType)
    {
        $notifyText = "Ваш заказ №".$order->getField('ACCOUNT_NUMBER')." принят.";

        if ($order->getId()) {

            if ($placeWhatsappPhone = $place['PROPERTY_PLACE_ADMIN_WHATSAPP_VALUE']) {
                $notifyText = "Ваш заказ №".$order->getField('ACCOUNT_NUMBER')." принят. Телефон для справок: ".$placeWhatsappPhone.'(WhatsApp)';
            }

            if ($placeContactPhone = $place['PROPERTY_PLACE_CONTACT_PHONE_VALUE']) {
                $notifyText = "Ваш заказ №".$order->getField('ACCOUNT_NUMBER')." принят. Телефон для справок: ".$placeContactPhone;
            }

            $placeMidnightPhone = $place['PROPERTY_PLACE_MIDNIGHT_PHONE_VALUE'];
            $currentHour = (int)date("G");
            if ($placeMidnightPhone && $currentHour < 10) {
                $notifyText = "Ваш заказ №".$order->getField('ACCOUNT_NUMBER')." принят. Телефон для справок: ".$placeMidnightPhone;
            }
        }

        $deviceToken = $order->getField('COMMENTS');

        self::sendNotify(
            $order->getField('ACCOUNT_NUMBER'),
            utf($notifyText),
            CStringHelper::trimTelephone(self::getInstance()->getPropertyValue($order, 'PHONE')),
            $deviceToken,
            $deviceType
        );
    }

    /**
     * Уведомление об отмене заказа
     * @param Order $order
     * @param array $place
     * @param string $deviceType
     * @throws Main\ArgumentException
     * @throws Main\NotImplementedException
     * @throws Main\ObjectPropertyException
     * @throws Main\SystemException
     */
    public static function cancelNotify(Bitrix\Sale\Order $order, array $place, string $deviceType)
    {
        $operatorPhone = "+".getOperatorPhone();
        $notifyText = "Заказ №".$order->getField('ACCOUNT_NUMBER')." отменен. Горячая линия ".$operatorPhone." (WhatsApp)";

        $deviceToken = $order->getField('COMMENTS'); // @todo  <- Неочевидно, по возможности переделать

        self::sendNotify(
            $order->getField('ACCOUNT_NUMBER'),
            utf($notifyText),
            CStringHelper::trimTelephone(self::getInstance()->getPropertyValue($order, 'PHONE')),
            $deviceToken,
            $deviceType
        );
    }

    /**
     * Отправляет уведомление о заказе (Пуш/СМС)
     * @param $deviceToken
     * @param $deviceType
     * @param $orderNumber
     * @param $phone
     * @param $text
     */
    public static function sendNotify($phone, $text, $orderNumber, $deviceToken = '', $deviceType = '')
    {
        if (strlen($deviceToken) > 160) {
            $arrNotification= [];
            $arrNotification["body"] = $text;
            $arrNotification["type"] = "order_canceled";
            $arrNotification["orderId"] = $orderNumber;
            sendFirebasePush($deviceToken, $arrNotification);
        } elseif (strlen($deviceToken) > 0) {
            sendPush($deviceType, "", $text, $deviceToken);
        } else {
            send_sms($phone, $text);
        }
    }

    /**
     * Отправка уведомления админу заведения при отмене заказа клиентом
     * @param $orderID
     * @throws Main\ArgumentException
     * @throws Main\ArgumentNullException
     * @throws Main\NotImplementedException
     * @throws Main\ObjectPropertyException
     * @throws Main\SystemException
     */
    public static function userCancelOrderNotify($orderID)
    {
        $messageHasBeenSent = false;
        $order = Order::load($orderID);

        $placeName = COrder::getInstance()->getPropertyValue($order, 'PLACE');
        $place = CPlaceHelper::getPlaceByName($placeName);

        $orderNumber = $order->getField('ACCOUNT_NUMBER');

        $message = sprintf(
            'Заказ № %s отменен клиентом. Свяжитесь по телефону: %s',
            $orderNumber,
            CStringHelper::trimTelephone(self::getInstance()->getPropertyValue($order, 'PHONE'))
        );

        // Попытка отправить сообещение в telegram
        $responsibleUsers = CUserHelper::getUsersByID($place['PROPERTIES']['PLACE_USERS']['VALUE']);
        if ($responsibleUsers) {
            foreach ($responsibleUsers as $responsibleUser) {
                if ($telegramChatID = $responsibleUser['UF_TELEGRAM_CHAT_ID']) {
                    $response = CTelegramAPI::getInstance()->sendMessage($telegramChatID, $message);
                    if ($response['ok']) {
                        $messageHasBeenSent = true;
                    }
                }
            }
        }

        // Попытка отправки сообщения на телефон @todo Приоритет должен быть в последнюю очередь
        if ($placeAdminPhone = $place['PROPERTY_PLACE_ADMIN_PHONES_VALUE'] && !$messageHasBeenSent) {
            $message = utf($message);
            self::sendNotify($placeAdminPhone, $message, $orderNumber);

        // Попытка отправить сообщение в Whatsapp. @todo после добавления шаблона реализовать. Сейчас отправляет SMS
        } elseif ($placeAdminPhone = $place['PROPERTY_PLACE_ADMIN_WHATSAPP_VALUE'] && !$messageHasBeenSent) {
            $message = utf($message);
            self::sendNotify($placeAdminPhone, $message, $orderNumber);
        }
    }

    /**
     * Формирует ссылку для изменения статуса заказа
     * (Для сообщений whatsapp)
     * @param $orderID
     * @param $action
     * @return string
     */
    public function formatLinkForChangeOrder($orderID, $action)
    {
        return sprintf(
            '%s/api/order/%s/',
            CEnvironment::getParam('fullSiteLink'),
            base64_encode(json_encode([
                0 => $orderID,
                1 => $action
            ]))
        );
    }

    /**
     * Заказ принят?
     * @param Order $order
     * @return bool
     */
    public static function isOrderAccepted(Order $order) {
        return $order->getField('STATUS_ID') == 'N';
    }

    /**
     * Заказ в работе?
     * @param Order $order
     * @return bool
     */
    public static function isOrderProcessing(Order $order) {
        return $order->getField('STATUS_ID') == 'P';
    }

    /**
     * Заказ приготовлен?
     * @param Order $order
     * @return bool
     */
    public static function isOrderReady(Order $order) {
        return $order->getField('STATUS_ID') == 'R';
    }

    /**
     * Заказ доставляется?
     * @param Order $order
     * @return bool
     */
    public static function isOrderDelivering(Order $order) {
        return $order->getField('STATUS_ID') == 'D';
    }

    /**
     * Заказ завершен?
     * @param Order $order
     * @return bool
     */
    public static function isOrderFinished(Order $order) {
        return $order->getField('STATUS_ID') == 'F';
    }

    /**
     * Повторение заказа. В случае успеха возвращает ссылку на оформление
     * (Это сделано для перехода на поддомен нужного города)
     * @param $orderNumber
     * @return bool
     * @throws Main\ArgumentException
     * @throws Main\ArgumentNullException
     * @throws Main\ArgumentOutOfRangeException
     * @throws Main\ArgumentTypeException
     * @throws Main\NotImplementedException
     * @throws Main\NotSupportedException
     * @throws Main\ObjectNotFoundException
     */
    public function repeatOrder($orderNumber)
    {
        $order = $this->getUserOrderByNumber($orderNumber);

        if ($order) {
            CSaleBasket::DeleteAll(CSaleBasket::GetBasketUserID());

            $orderBasket = $order->getBasket();

            $basket = Sale\Basket::loadItemsForFUser(
                Sale\Fuser::getId(),
                Bitrix\Main\Context::getCurrent()->getSite()
            );

            foreach ($orderBasket as $orderItem) {

                $productID = $orderItem->getProductId();
                $quantity = $orderItem->getQuantity();

                $basketItem = $basket->createItem(
                    'catalog',
                    $productID
                );

                $basketItem->setFields([
                    'QUANTITY' => $quantity,
                    'CURRENCY' => $order->getCurrency(),
                    'LID' => $order->getSiteId(),
                    'PRODUCT_PROVIDER_CLASS'=>'\CCatalogProductProvider',
                ]);
            }
            $placeID = intval($order->getPropertyCollection()->getItemByOrderPropertyCode('PLACE_ID')->getValue());

            if ($placeID) {
                $placeFields = CPlace::getInstance()->getPlaceByID($placeID);
                if ($placeFields['ACTIVE'] == 'Y') {
                    $cityID = $placeFields['IBLOCK_SECTION_ID'];
                    $city = CCity::getInstance()->searchCity($cityID);
                    $basket->save();
                    $result['link'] = sprintf('http://%s.%s/checkout/', $city['CODE'], CEnvironment::getParam('domainName'));
                } else {
                    $result['error'] = 'Place is not active';
                }
            } else {
                $result['error'] = 'У заказа не установлен ID, восстановление невозможно.';
            }
        } else {
            $result['error'] = 'Order not found';
        }
        return $result;
    }
}