<? require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');
/** @global $APPLICATION CMain */

use Bitrix\Main\Application;
header('Content-Type: text/html; charset=UTF-8');

define('STOP_STATISTICS', true);
define('NO_AGENT_CHECK', true);

$request = Application::getInstance()->getContext()->getRequest()->getValues();

$result = mail(
    'admin@eatonline.ru',
    'Новая заявка',
    sprintf(
"Имя: %s\n
Название заведения: %s\n
Сайт заведения: %s\n
Номер телефона: %s\n
Город: %s\n
Электронная почта: %s\n
Адрес заведения: %s\n
Комментарий: %s\n",
$request['name'] ? CStringHelper::convertToWin($request['name']) : 'не указано',
$request['placeName'] ? CStringHelper::convertToWin($request['placeName']) : 'не указано',
$request['placePage'] ? CStringHelper::convertToWin($request['placePage']) : 'не указан',
$request['phone'] ? $request['phone'] : 'не указан',
$request['city'] ? CStringHelper::convertToWin($request['city']) : 'не указан',
$request['email'] ? CStringHelper::convertToWin($request['email']) : 'не указана',
$request['placeAddress'] ? CStringHelper::convertToWin($request['placeAddress']) : 'не указан',
$request['comment'] ? CStringHelper::convertToWin($request['comment']) : 'не указан'
));

echo json_encode(['success' => $result]);
