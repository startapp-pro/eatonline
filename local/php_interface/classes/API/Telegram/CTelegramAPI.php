<?php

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
    public const MESSAGE_INPUT_ORDER_NUMBER = 'Введите номер заказа.';
    public const MESSAGE_ORDER_ASK = 'Вам пришел заказ?';
    public const MESSAGE_NEW_ORDER = 'У вас новый заказ, приступили к приготовлению!';
    public const MESSAGE_ORDER_DELIVERINGE = 'Ваш заказ передан службе доставки, и скоро будет у вас!';
    public const MESSAGE_ORDER_ASKING = 'Вы получили заказ?';
    public const MESSAGE_HELP = 'Помощь.';
    public const MESSAGE_DEFAULT = 'Неизвестная команда';
    public const MESSAGE_ACCESS_DENIED = 'Доступ к данным заказа запрещен';
    public const MESSAGE_ORDER_NOT_FOUND = 'Заказ не найден';
    public const MESSAGE_NOT_REGISTERED_CHAT_ID = 'Не зарегистрирован ID чата, обратитесь в поддержку';

    public const MESSAGE_ORDER_ACCEPTED = 'Заказ принят в работу, уведомление отправлено клиенту.';
    public const MESSAGE_ORDER_CANCELED = 'Заказ отменен, уведомление отправлено клиенту.';

    private static $commands = [

        // Команды получения статуса заказа
        'статус заказа' => 'getOrderStatus',
        'getStatus' => 'getOrderStatus',

        // Команды изменения статуса заказа
        'accept'    => 'acceptState',
        'waiting'   => 'waitingState',
        'process'   => 'processState',
        'cancel'    => 'cancelState',
        'ready'     => 'readyState',
        'delivery'  => 'deliveryState',
        'finish'    => 'finishState',

        // Команды на установление заказа "оплачен"
        'payed'     => 'setOrderPayed',
    ];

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
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function init()
    {
        $incomingMessage = '';
        $chat_id = self::adminChatID;
        $sendData = [];
        $data = json_decode(file_get_contents('php://input'), true);

        if (array_key_exists('message', $data)) {
            $chat_id = $data['message']['chat']['id'];
            $incomingMessage = $data['message']['text'];

        } elseif (array_key_exists('callback_query', $data)) {
            $chat_id = $data['callback_query']['message']['chat']['id'];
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
        $sendData['chat_id'] = $chat_id;

        switch ($incomingMessage) {
            case (preg_match('/^\/start(.+)$/', $incomingMessage, $matches) ? true : false):

                if ($userID = base64_decode(stripcslashes($matches[1]))) {
                    CUserHelper::saveUserChatID($userID, $chat_id);
                }

                if (CUserHelper::getInstance()->isUserPlaceAdmin($userID)) {
                    $justKeyboard = $this->getKeyBoard([[
                        ['text' => 'Управление заказом'],
                        ['text' => 'Помощь']
                    ]]);

                } else {
                    $justKeyboard = $this->getKeyBoard([[
                        ['text' => 'Параметры'],
                        ['text' => 'Помощь']
                    ]]);
                }

                $sendData['text'] = self::MESSAGE_GREETINGS;
                $sendData['reply_markup'] = $justKeyboard;
                $this->requestToTelegram($sendData, 'sendMessage');

                if (COrder::getInstance()->get)
                break;
            case 'S':
                $sendData['text'] = self::MESSAGE_INPUT_ORDER_NUMBER;
                $this->requestToTelegram($sendData, 'sendMessage');
                break;
            case 'Параметры':
                $sendData['text'] = self::MESSAGE_ORDER_ASKING;
                $this->requestToTelegram($sendData, 'sendMessage');
                break;
            case 'Помощь':
                $sendData['text'] = self::MESSAGE_HELP;
                $this->requestToTelegram($sendData, 'sendMessage');
                break;
            case 'askOrder':

                $inlineKeyboard = $this->getInlineKeyBoard([[
                    ['text' => 'Да', 'callback_data' => 'answer_yes'],
                    ['text' => 'Нет', 'callback_data' => 'answer_nop']
                ]]);

                $sendData['text'] = self::MESSAGE_ORDER_ASK;
                $sendData['reply_markup'] = $inlineKeyboard;
                $this->requestToTelegram($sendData, 'sendMessage');
                break;
            case (preg_match('/^answer_([\d]{5,})_(yes|nop)/', $incomingMessage, $matches) ? true : false):

                $orderID = $matches[2];
                $answer = $matches[3];

                if ($answer == 'yes') {
                    COrder::getInstance()->processState($orderID);
                    $sendData['text'] = self::MESSAGE_ORDER_ACCEPTED;
                } else {
                    COrder::getInstance()->cancelState($orderID);
                    $sendData['text'] = self::MESSAGE_ORDER_CANCELED;
                }
                $this->requestToTelegram($sendData, 'sendMessage');
                break;
            case (preg_match('/^[\d]{5,}$/', $incomingMessage) ? true : false) :

                if ($user = CUserHelper::getUserByChatID($chat_id)) { // Нашли пользователя?

                    if ($order = COrder::getInstance()->getUserOrderByNumber($incomingMessage)) { // Наши заказ с таким номером?

                        if ($order->getUserId() == $user['ID']) { // Это действительно заказ этого пользователя?

                            $sendData['text'] = 'Статус заказа: ' . COrder::getInstance()->getOrderStatus($incomingMessage);

                        } else { // Если заказ другого пользотваеля
                            $sendData['text'] = self::MESSAGE_ACCESS_DENIED . $incomingMessage;
                        }
                    } else { // Если такого заказа не существует
                        $sendData['text'] = self::MESSAGE_ORDER_NOT_FOUND;
                    }
                } else { // Пользователь с таким ID чата не найден
                    $sendData['text'] = self::MESSAGE_NOT_REGISTERED_CHAT_ID;
                }
                break;
            default:
                $sendData['text'] = self::MESSAGE_DEFAULT;
                $this->requestToTelegram($sendData, "sendMessage");
                break;
        }
        // лог
        $this->setFileLog($sendData);
    }

    /**
     * Отправляет сообщение в чат телеграм. Если не выходит - ошибку в админский
     * @param $chatID
     * @param $text
     * @return array
     */
    public function sendMessage($chatID, $text)
    {
        $query = [
            'chat_id' 	=> $chatID,
            'text'  	=> self::convertToUTF($text),
            'parse_mode' => 'html'
        ];

        $response = $this->requestToTelegram($query, "sendMessage");

        // Если сообщение не удалось отправить - отправляем ошибку в админскую группу
        if ($response['ok'] == false) {

            $query['chat_id'] = self::adminChatID;
            $query['text'] = $response['description'];

            $response = $this->requestToTelegram($query, "sendMessage");
        }

        return $response;
    }

    public function askAboutFinishOrder(\Bitrix\Sale\Order $order)
    {
        $collection = $order->getPropertyCollection();
        $propPlace = $collection->getItemByOrderPropertyCode('PLACE');
        $placeFields = CPlaceHelper::getPlaceByName($propPlace->getValue());
        $placeAdmin = CUserHelper::getInstance()->getUserData($placeFields['PROPERTY_PLACE_ADMIN_VALUE']);

        // Если у заведения зарегистрирован ID чата телеграмм - отправляем уведомление о новом заказе
        if ($telegramChatID = $placeAdmin['UF_TELEGRAM_CHAT_ID']) {

            $message = sprintf(
                'Добрый день! В %s поступил заказ №%s.',
                $placeFields['NAME'],
                $order->getField('ACCOUNT_NUMBER')
            );

            $inlineKeyboard = $this->getInlineKeyBoard([[
                ['text' => 'Принять', 'callback_data' => sprintf('answer_%s_yes', $order->getId())],
                ['text' => 'Отменить', 'callback_data' => printf('answer_%s_nop', $order->getId())]
            ]]);

            $sendData = [
                'chat_id' => $telegramChatID,
                'text' => $message,
                'reply_markup' => $inlineKeyboard,
            ];

            $this->requestToTelegram($sendData, "sendMessage");
        }
    }

    public function askAboutNewOrder(\Bitrix\Sale\Order $order)
    {
        $collection = $order->getPropertyCollection();
        $propPlace = $collection->getItemByOrderPropertyCode('PLACE');
        $placeFields = CPlaceHelper::getPlaceByName($propPlace->getValue());
        $placeAdmin = CUserHelper::getInstance()->getUserData($placeFields['PROPERTY_PLACE_ADMIN_VALUE']);

        // Если у заведения зарегистрирован ID чата телеграмм - отправляем уведомление о новом заказе
        if ($telegramChatID = $placeAdmin['UF_TELEGRAM_CHAT_ID']) {

            $message = sprintf(
                'Добрый день! В %s поступил заказ №%s.',
                $placeFields['NAME'],
                $order->getField('ACCOUNT_NUMBER')
            );

            $inlineKeyboard = $this->getInlineKeyBoard([[
                ['text' => 'Принять', 'callback_data' => sprintf('answer_%s_yes', $order->getId())],
                ['text' => 'Отменить', 'callback_data' => printf('answer_%s_nop', $order->getId())]
            ]]);

            $sendData = [
                'chat_id' => $telegramChatID,
                'text' => $message,
                'reply_markup' => $inlineKeyboard,
            ];

            $this->requestToTelegram($sendData, "sendMessage");
        }
    }

    /**
     * Задает односложный вопрос
     * @param $chatID
     * @param $text
     */
    public function askQuestion($chatID, $text)
    {
        $inlineKeyboard = $this->getInlineKeyBoard([[
            ['text' => 'Да', 'callback_data' => 'answer_yes'],
            ['text' => 'Нет', 'callback_data' => 'answer_nop']
        ]]);

        $sendData = [
            'chat_id' => $chatID,
            'text' => $text,
            'reply_markup' => $inlineKeyboard,
        ];

        $this->requestToTelegram($sendData, "sendMessage");
    }

    /**
     * Конвертирует строку из UTF-8 в WIN-1251
     * @todo убрать в CStringHelper
     * @param $string
     * @return false|string
     */
    public static function convertToUTF($string)
    {
        return iconv('WINDOWS-1251', 'UTF-8', $string);
    }

    /** Меняем клавиатуру Vote
     * @param $data
     * @param $emoji
     * @param $callback_query_id
     */
    private function changeVote($data, $emoji, $callback_query_id)
    {
        $text = $this->requestToTelegram($data, 'editMessageReplyMarkup')
            ? self::convertToUTF('Вы проголосовали ') . hex2bin($emoji)
            : self::convertToUTF('Непредвиденная ошибка, попробуйте позже.');

        $this->requestToTelegram([
            'callback_query_id' => $callback_query_id,
            'text' => $text,
            'cache_time' => 30,
        ], 'answerCallbackQuery');
    }

    /**
     * Устанавливаем новые значения Vote
     * @param $data
     * @return string
     */
    private function setParams($data)
    {
        $params = explode("_", $data);
        $params[1] ? $params[2]++ : $params[3]++;
        $arr[] = $this->getInlineKeyBoard([[
            ['text' => hex2bin('F09F918D') . ' ' . $params[2], 'callback_data' => 'vote_1_' . $params[2] . '_' . $params[3]],
            ['text' => hex2bin('F09F918E') . ' ' . $params[3], 'callback_data' => 'vote_0_' . $params[2] . '_' . $params[3]]
        ]]);
        $arr[] = $params[1] ? 'F09F918D' : 'F09F918E';
        return $arr;
    }

    /**
     * Кнопки под строкой ввода
     * @param $data
     * @return string
     */
    private function getInlineKeyBoard($data)
    {
        $inlineKeyboard = array(
            "inline_keyboard" => $data,
        );
        return json_encode($inlineKeyboard);
    }

    /**
     * Кнопки в сообщении
     * @param $data
     * @return string
     */
    private function getKeyBoard($data)
    {
        $keyboard = array(
            "keyboard" => $data,
            "one_time_keyboard" => false,
            "resize_keyboard" => true
        );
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
    private function requestToTelegram($data, string $type)
    {
        $result = null;

        if (is_array($data)) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, self::apiUrl . self::token . '/' . $type);
            curl_setopt($ch, CURLOPT_POST, count($data));
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            $result = curl_exec($ch);
            curl_close($ch);
        }
        return $result;
    }
}