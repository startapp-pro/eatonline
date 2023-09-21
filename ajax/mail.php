<? require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');
/** @global $APPLICATION CMain */

use Bitrix\Main\Application;
header('Content-Type: text/html; charset=UTF-8');

define('STOP_STATISTICS', true);
define('NO_AGENT_CHECK', true);

$request = Application::getInstance()->getContext()->getRequest()->getValues();

$result = mail(
    'boost@bk.ru',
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
$request['name'] ? CStringHelper::toWin($request['name']) : 'не указано',
$request['placeName'] ? CStringHelper::toWin($request['placeName']) : 'не указано',
$request['placePage'] ? CStringHelper::toWin($request['placePage']) : 'не указан',
$request['phone'] ? $request['phone'] : 'не указан',
$request['city'] ? CStringHelper::toWin($request['city']) : 'не указан',
$request['email'] ? CStringHelper::toWin($request['email']) : 'не указана',
$request['placeAddress'] ? CStringHelper::toWin($request['placeAddress']) : 'не указан',
$request['comment'] ? CStringHelper::toWin($request['comment']) : 'не указан'
));

echo json_encode(['success' => $result]);
