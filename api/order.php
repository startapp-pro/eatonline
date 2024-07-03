<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
/**
 * http://temryuk.eatonline.local/api/order/WzY2Njc2LCJhY2NlcHQiXQ==/
 * http://temryuk.eatonline.local/api/order/WzY2Njc2LCJwcm9jZXNzIl0=/
 *
 * Скрипт для обработки ссылок из whatsapp - приём/отмена заказа
 * В query base64-кодированный массив
 * [0] - ID заказа
 * [1] - Статус, в который будет переведен заказ
 * $query = base64_encode('params[]=accept&params[]=1');
 * @global CUser $USER
 * @global CMain $APPLICATION
 */

use Bitrix\Main\Application;
$request = Application::getInstance()->getContext()->getRequest();

$query = base64_decode($request->get('query'));
$params = json_decode($query);

$orderID = $params[0];
$command = sprintf('%sState', $params[1]);

if ($command && in_array($command, COrder::$availableActions)) {

    COrder::getInstance()->$command($orderID);

    CEnvironment::log(
        $command,
        sprintf('orderID: %s', $orderID),
        'WhatsAppLinks.log'
    );
} else {
    CEnvironment::log(
        'ACCESS_ERROR',
        $request->get('query'),
        'WhatsAppLinks.log'
    );
}
