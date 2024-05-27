<? require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');
/** @global $APPLICATION CMain */

use Bitrix\Main\Application;
header('Content-Type: text/html; charset=UTF-8');

define('STOP_STATISTICS', true);
define('NO_AGENT_CHECK', true);

$request = Application::getInstance()->getContext()->getRequest()->getValues();

$mess = $request['name'] ? sprintf('Имя: %s%s', CStringHelper::toWin($request['name']), PHP_EOL) : '';
$mess .= $request['placeName'] ? sprintf('Название заведения: %s%s', CStringHelper::toWin($request['placeName']), PHP_EOL) : '';
$mess .= $request['placePage'] ? sprintf('Сайт заведения: %s%s', CStringHelper::toWin($request['placePage']), PHP_EOL) : '';
$mess .= $request['phone'] ? sprintf('Номер телефона: %s%s', CStringHelper::toWin($request['phone']), PHP_EOL) : '';
$mess .= $request['city'] ? sprintf('Город: %s%s', CStringHelper::toWin($request['city']), PHP_EOL) : '';
$mess .= $request['email'] ? sprintf('Электронная почта: %s%s', CStringHelper::toWin($request['email']), PHP_EOL) : '';
$mess .= $request['placeAddress'] ? sprintf('Адрес заведения: %s%s', CStringHelper::toWin($request['placeAddress']), PHP_EOL) : '';
$mess .= $request['comment'] ? sprintf('Комментарий: %s%s', CStringHelper::toWin($request['comment']), PHP_EOL) : '';

$result = mail(
    'boost@bk.ru',
    'Новая заявка',
    $mess
);

echo json_encode(['success' => $result]);
