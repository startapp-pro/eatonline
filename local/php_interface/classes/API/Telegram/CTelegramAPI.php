<?php

use Bitrix\Main\ArgumentException;
use Bitrix\Main\NotImplementedException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Sale\Order;

/**
 * Кастомная Api для работы с ботом telegram
 * Class CTelegramAPI
 */
class CTelegramAPI
{
    private const token = '6657642097:AAE5J0AR_Hu46bj5nl2-q14X5CGxL2Jv3fY';
    private const apiUrl = 'https://api.telegram.org/bot';

    public const adminChatID = '-950181096';
    public const MESSAGE_GREETINGS = 'Рады приветствовать в системе Eatonline!';
    public const MESSAGE_ACCEPTED_ORDERS = 'Принятые заказы: ';
    public const MESSAGE_ACCEPTED_ORDERS_NOT_FOUND = 'Активных заказов нет.';
    public const MESSAGE_INPUT_ORDER_NUMBER = 'Введите номер заказа.';
    public const MESSAGE_NEW_ORDER = 'У вас новый заказ, приступили к приготовлению!';
    public const MESSAGE_ORDER_DELIVERING = 'Ваш заказ передан службе доставки, и скоро будет у вас!';
    public const MESSAGE_ORDER_ASKING = 'Вы получили заказ?';
    public const MESSAGE_HELP = 'Помощь.';
    public const MESSAGE_DEFAULT = 'Неизвестная команда';
    public const MESSAGE_ACCESS_DENIED = 'Доступ к данным заказа запрещен!';
    public const MESSAGE_ORDER_NOT_FOUND = 'Заказ не найден';
    public const MESSAGE_NOT_REGISTERED_CHAT_ID = 'Не зарегистрирован ID чата, обратитесь в поддержку';
    public const MESSAGE_COMMENT_CHANGED = 'Комментарий к заказу успешно изменён';
    public const MESSAGE_ENTER_COMMENT = 'Введите новый комментарий';
    public const ERR_MESSAGE_COMMENT_TOO_LARGE = 'Комментарий слишком длинный (макс.192 символа), постарайтесь уместить в ограничение';
    public const ERR_MESSAGE_TIME_IS_UP = 'Время редактирования вышло';

    public const MESSAGE_ORDER_ACCEPTED = 'Заказ принят в работу, уведомление отправлено клиенту.';
    public const MESSAGE_ORDER_CANCELED = 'Заказ отменен, уведомление отправлено клиенту.';

    protected static $instance = null;

    public $response = [];

    public static function getInstance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Обрабатывает данные, пришедшие от telegram
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function init()
    {
        $incomingMessage = '';
        $chatID = self::adminChatID;
        $sendData = [];
        $data = json_decode(file_get_contents('php://input'), true);

        if (array_key_exists('message', $data)) {
            $chatID = $data['message']['chat']['id'];
            $incomingMessage = CStringHelper::toWin($data['message']['text']);

        } elseif (array_key_exists('callback_query', $data)) {
            $chatID = $data['callback_query']['message']['chat']['id'];
            $incomingMessage = $data['callback_query']['data'];
        }

        /*
                $command = preg_replace("/\/[a-zA-Z0-9]+", '', $message);
                if (method_exists($this, $command)) {
                    $this->$command;
                } else {
                    $this->sendData['text'] = self::convertToUTF(self::DEFAULT);
                }
        */
        // @todo пока на коленке, возможно придумается вариант поинтереснее - без конструкции switch
        $sendData['chat_id'] = $chatID;

        $userData = CUserHelper::getUserByChatID($chatID);

        // Проверка наличия начатого диалога и если не пришел аналогичный запрос
        if ($userData['UF_WAITING_ANSWER']) {

            switch ($userData['UF_WAITING_ANSWER']) {

                // Обновление заказа
                case 'updateOrderComment':

                $order = COrder::getInstance()->getLastUserOrder($userData['ID']);

                CEnvironment::log('tel.DESC', $order->getField('USER_DESCRIPTION'), '/local/php_interface/classes/API/Telegram/telegram.log');
                CEnvironment::log('tel.MESS', $incomingMessage, '/local/php_interface/classes/API/Telegram/telegram.log');

                if (COrder::isOrderAccepted($order) || COrder::isOrderProcessing($order)) {

                    if (mb_strlen($incomingMessage) < 192) {

                        $order->setField('USER_DESCRIPTION', $incomingMessage);
                        $order->save();
                        $sendData['text'] = iconv('WINDOWS-1251', 'UTF-8', self::MESSAGE_COMMENT_CHANGED);

                        $collection = $order->getPropertyCollection();
                        $propPlace = $collection->getItemByOrderPropertyCode('PLACE');
                        $placeFields = CPlaceHelper::getPlaceByName($propPlace->getValue());
                        $placeAdmin = CUserHelper::getInstance()->getUserData($placeFields['PROPERTY_PLACE_ADMIN_VALUE']);

                        // Если у заведения зарегистрирован ID чата телеграмм - отправляем уведомление об измененном комменте
                        if ($placeChatID = $placeAdmin['UF_TELEGRAM_CHAT_ID']) {
                            $this->sendMessage($placeChatID, sprintf('Клиент обновил комментарий к заказу №%s: %s', $order->getField('ACCOUNT_NUMBER'), $incomingMessage));
                        } else {
                            $fields = [
                                'ORDER_NUMBER' => $order->getField('ACCOUNT_NUMBER'),
                                'NEW_COMMENT'  => $incomingMessage
                            ];
                            CWhatsappAPI::sendCommentChange($placeFields['PROPERTY_PLACE_ADMIN_WHATSAPP'], $fields);
                        }

                        // Очистка поля диалога
                        CUserHelper::getInstance()->setBotCommand($userData['ID'], '');

                    } else {
                        // Комментарий слишком длинный
                        $sendData['text'] = iconv('WINDOWS-1251', 'UTF-8', self::ERR_MESSAGE_COMMENT_TOO_LARGE);
                    }
                } else {
                    // Время редактирования вышло (Статус заказа не "принят" и не "в процессе"
                    $sendData['text'] = iconv('WINDOWS-1251', 'UTF-8', self::ERR_MESSAGE_TIME_IS_UP);

                    CUserHelper::getInstance()->setBotCommand($userData['ID'], '');
                }
                $this->requestToTelegram($sendData, 'sendMessage');
                break;
            }

        } else {

            // Ответные реакции бота
            switch ($incomingMessage) {

                // Старт (регистрация чата, отправка меню)
                case (preg_match('/^\/start(.+)$/', $incomingMessage, $matches) ? true : false):

                    preg_match('/^(\d+)&(\d+)$/', base64_decode($matches[1]), $params);
                    if ($userID = stripcslashes($params[1])) {
                        CUserHelper::saveUserChatID($userID, $chatID);
                    }

                    if ($placeID = stripcslashes($params[2])) {
                        CPlace::getInstance()->savePlaceTelegramChatID($placeID, $chatID);
                    }

                    if (CUserHelper::getInstance()->isUserPlaceAdmin($userID)) {

                        $activeOrders = iconv('WINDOWS-1251', 'UTF-8', 'Оформленные заказы');

                        $justKeyboard = $this->getKeyBoard([[
                            ['text' => $activeOrders]
                        ]]);
                    } else {

                        $orderStatus = iconv('WINDOWS-1251', 'UTF-8', 'Статус заказа');
                        $changeComment = iconv('WINDOWS-1251', 'UTF-8', 'Изменить комментарий');

                        $justKeyboard = $this->getKeyBoard([[
                            ['text' => $orderStatus, 'callback_data' => COrder::getInstance()->getLastUserOrder($userID)],
                            ['text' => $changeComment]
                        ]]);
                    }

                    $sendData['text'] = iconv('WINDOWS-1251', 'UTF-8', self::MESSAGE_GREETINGS);
                    $sendData['reply_markup'] = $justKeyboard;
                    $this->requestToTelegram($sendData, 'sendMessage');
                    break;

                //Помощь
                case iconv('WINDOWS-1251', 'UTF-8', 'Помощь'): // Жуткие костыли с кодировкой
                    $sendData['text'] = iconv('WINDOWS-1251', 'UTF-8', self::MESSAGE_HELP);
                    $this->requestToTelegram($sendData, 'sendMessage');
                    break;

                // Вывод активных заказов для заведения
                case iconv('WINDOWS-1251', 'UTF-8', 'Активные заказы'):

                    $orders = COrder::getInstance()->getOrders([
                        'PROPERTY_VAL_BY_CODE_PLACE' => CUserHelper::getInstance()->getUserData($userData['ID'])['WORK_COMPANY'],
                        'STATUS_ID' => ['N'],
                    ]);

                    if (count($orders) > 0) {

                        $activeOrders = [];
                        foreach ($orders as $order) {
                            $activeOrders[] = [
                                'text' => iconv('WINDOWS-1251', 'UTF-8', $order['ACCOUNT_NUMBER']),
                                'callback_data' => $order['ACCOUNT_NUMBER']
                            ];
                        }

                        $sendData['reply_markup'] = $this->getInlineKeyBoard([$activeOrders]);
                        $sendData['text'] = iconv('WINDOWS-1251', 'UTF-8', self::MESSAGE_ACCEPTED_ORDERS);

                    } else {
                        $sendData['text'] = iconv('WINDOWS-1251', 'UTF-8', self::MESSAGE_ACCEPTED_ORDERS_NOT_FOUND);
                    }

                    $this->requestToTelegram($sendData, 'sendMessage');
                    break;

                // Изменить комментарий последнего заказа
                case (preg_match('/^Изменить комментарий/', $incomingMessage) ? true : false):

                    if ($order = COrder::getInstance()->getLastUserOrder($userData['ID'])) {

                        if (COrder::isOrderAccepted($order) || COrder::isOrderProcessing($order)) {

                            $comment = $order->getField('USER_DESCRIPTION');
                            $message = sprintf('Ваш прошлый комментарий: %s. %s', $comment, self::MESSAGE_ENTER_COMMENT);

                            CUserHelper::getInstance()->setBotCommand($userData['ID'], 'updateOrderComment');
                        } else {
                            $message = self::ERR_MESSAGE_TIME_IS_UP;
                        }
                    } else {
                        $message = self::MESSAGE_ORDER_NOT_FOUND;
                    }

                    $sendData['text'] = iconv('WINDOWS-1251', 'UTF-8', $message);

                    $this->requestToTelegram($sendData, 'sendMessage');
                    break;

                // Ответ заведения на оформленный заказ (принять/отклонить)
                case (preg_match('/^answer_(.+)_(yes|nop)/', $incomingMessage, $matches) ? true : false):

                    $orderID = base64_decode($matches[1]);
                    $answer = $matches[2];

                    // @todo Сделать обработку для защиты от несанкционированного доступа!

                    if ($answer == 'yes') {
                        COrder::getInstance()->processState($orderID);
                        $sendData['text'] = iconv('WINDOWS-1251', 'UTF-8', self::MESSAGE_ORDER_ACCEPTED);
                    } else {
                        COrder::getInstance()->cancelState($orderID);
                        $sendData['text'] = iconv('WINDOWS-1251', 'UTF-8', self::MESSAGE_ORDER_CANCELED);
                    }
                    $this->requestToTelegram($sendData, 'sendMessage');
                    break;

                // Узнать статус заказа по номеру
                case (preg_match('/^[\d]{5,}$/', $incomingMessage) ? true : false) :

                    if ($user = CUserHelper::getUserByChatID($chatID)) { // Нашли пользователя?

                        if ($order = COrder::getInstance()->getUserOrderByNumber($incomingMessage)) { // Наши заказ с таким номером?

                            if ($order->getUserId() == $user['ID']) { // Это действительно заказ этого пользователя?

                                $sendData['text'] = iconv('WINDOWS-1251', 'UTF-8', 'Статус заказа №' . $incomingMessage . ': ' . COrder::$statusNames[COrder::getInstance()->getOrderStatus($incomingMessage)]);

                            } else { // Если заказ другого пользотваеля
                                $sendData['text'] = iconv('WINDOWS-1251', 'UTF-8', self::MESSAGE_ACCESS_DENIED);
                            }
                        } else { // Если такого заказа не существует
                            $sendData['text'] = iconv('WINDOWS-1251', 'UTF-8', self::MESSAGE_ORDER_NOT_FOUND);
                        }
                    } else { // Пользователь с таким ID чата не найден
                        $sendData['text'] = iconv('WINDOWS-1251', 'UTF-8', self::MESSAGE_NOT_REGISTERED_CHAT_ID);
                    }
                    $this->requestToTelegram($sendData, "sendMessage");
                    break;

                // Отправка статуса заказа
                case (preg_match('/^Статус заказа/', $incomingMessage) ? true : false):
                    $order = COrder::getInstance()->getLastUserOrder($userData['ID']);
                    $statusID = $order->getField('STATUS_ID');
                    $sendData['text'] = iconv('WINDOWS-1251', 'UTF-8', 'Статус заказа №' . $incomingMessage . ': ' . COrder::$statusNames[COrder::$orderStatuses[$statusID]]);
                    break;

                default:
                    CEnvironment::log('telegram', $incomingMessage, '/local/php_interface/classes/API/Telegram/telegram.log');
                    $sendData['text'] = iconv('WINDOWS-1251', 'UTF-8', self::MESSAGE_DEFAULT);
                    $this->requestToTelegram($sendData, "sendMessage");
                    break;
            }
        }

        $sendData['text'] = iconv('WINDOWS-1251', 'UTF-8', $sendData['text']);
        $this->setFileLog($sendData);
    }

    /**
     * Отправляет сообщение в чат телеграм. При ошибке - отчитывается в лог
     * @param $chatID
     * @param $text
     * @param $keyboard
     * @return array|bool
     */
    public function sendMessage($chatID, $text, $keyboard = false)
    {
        $query = [
            'chat_id' 	=> $chatID,
            'text'  	=> iconv('WINDOWS-1251', 'UTF-8', $text)
        ];

        if ($keyboard) {

            $accept = iconv('WINDOWS-1251', 'UTF-8', 'Принять');
            $cancel = iconv('WINDOWS-1251', 'UTF-8', 'Отменить');

            $query['reply_markup'] = $this->getInlineKeyBoard([[
                ['text' => $accept, 'url' => sprintf('tel:%s', '79220242417')],
                ['text' => $cancel, 'url' => sprintf('https://eatonline.ru/status/%s/', 55555)]
            ]]);
        }

        $response = $this->requestToTelegram($query, 'sendMessage');

        if (!$response['ok']) {
            CEnvironment::log('Telegram', $response['description'],'CTelegram.log');
        }

        return $response;
    }

    /**
     * Отправляет уведомление заведению о новом заказе
     * @param $telegramChatID
     * @param Order $order
     * @param $messageFields
     * @return false|mixed
     */
    public function askAboutNewOrder($telegramChatID, Order $order, $messageFields)
    {
        $message = sprintf(
            'Добрый день! В %s поступил заказ №%s, на %s, к %s.%s',
            $messageFields['PLACE_NAME'],
            $order->getField('ACCOUNT_NUMBER'),
            $messageFields['CLIENT_DAY'],
            $messageFields['CLIENT_TIME'],
            PHP_EOL
        );

        $comment = $messageFields['COMMENT'] ? $messageFields['COMMENT'] : 'Нет';

        $message .= $messageFields['DISHES'] . PHP_EOL;
        $message .= 'Итого: ' . $messageFields['PRICE'] . 'р. ' . PHP_EOL;
        $message .= $messageFields['PAY_SYSTEM'] . PHP_EOL;
        $message .= 'Клиент: ' . PHP_EOL;
        $message .= $messageFields['CLIENT_NAME'] . ' ' . $messageFields['CLIENT_PHONE'] . PHP_EOL;
        $message .= 'Комментарий к заказу: ' . $comment . PHP_EOL;
        $message .= 'Обязательно свяжитесь с клиентом для подтверждения заказа - чтобы клиент не волновался и знал, что заказ принят в работу';
/*
        $accept = iconv('WINDOWS-1251', 'UTF-8', 'Принять');
        $cancel = iconv('WINDOWS-1251', 'UTF-8', 'Отменить');

        $encodedOrderID = base64_encode($order->getId());

        $inlineKeyboard = $this->getInlineKeyBoard([[
            ['text' => $accept, 'callback_data' => sprintf('answer_%s_yes', $encodedOrderID)],
            ['text' => $cancel, 'callback_data' => sprintf('answer_%s_nop', $encodedOrderID)]
        ]]);
*/
        $sendData = [
            'chat_id' => $telegramChatID,
            'text' => iconv('WINDOWS-1251', 'UTF-8', $message),
            // 'reply_markup' => $inlineKeyboard,
        ];

        return $this->requestToTelegram($sendData, "sendMessage");
    }

    /**
     * Задает односложный вопрос
     * @param $chatID
     * @param $text
     */
    public function askQuestion($chatID, $text)
    {
        $accept = iconv('WINDOWS-1251', 'UTF-8', 'Принять');
        $cancel = iconv('WINDOWS-1251', 'UTF-8', 'Отменить');

        $inlineKeyboard = $this->getInlineKeyBoard([[
            ['text' => $accept, 'callback_data' => 'answer_yes'],
            ['text' => $cancel, 'callback_data' => 'answer_nop']
        ]]);

        $sendData = [
            'chat_id' => $chatID,
            'text' => $text,
            'reply_markup' => $inlineKeyboard,
        ];

        $this->requestToTelegram($sendData, "sendMessage");
    }

    /**
     * Кнопки в сообщении
     * @param $data
     * @return string
     */
    private function getInlineKeyBoard($data)
    {
        $inlineKeyboard = array(
            'inline_keyboard' => $data,
            'resize_keyboard' => true,
        );
        return json_encode($inlineKeyboard);
    }

    /**
     * Кнопки под строкой ввода
     * @param $data
     * @return string
     */
    private function getKeyBoard($data)
    {
        $keyboard = [
            "keyboard" => $data,
            "resize_keyboard" => true
        ];
        return json_encode($keyboard);
    }

    private function setFileLog($data)
    {
        $fh = fopen('message.txt', 'a') or die('can\'t open file');
        ((is_array($data)) || (is_object($data))) ? fwrite($fh, print_r($data, TRUE) . "\n") : fwrite($fh, $data . "\n");
        fclose($fh);
    }

    /**
     * Отправляем запрос в Телеграмм
     * @param $data
     * @param string $type
     * @return mixed
     */
    public function requestToTelegram($data, string $type)
    {
        $result = null;

        if (is_array($data)) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, self::apiUrl . self::token . '/' . $type);
            curl_setopt($ch, CURLOPT_POST, count($data));
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $result = curl_exec($ch);
            curl_close($ch);
        }
        return json_decode($result, true);
    }
}