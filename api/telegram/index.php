<? require($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');
// header('Content-type: application/json; charset=utf-8');
use Bitrix\Main\Application;

$request = Application::getInstance()->getContext()->getRequest();

file_put_contents(__DIR__ . '/message.txt', print_r($request->getValues(), true));

/*
if ($message = $request->get('message')) {
    $result = CTelegram::getInstance()->sendMessage(950181096, $message);
}

CFG::dump($result, true, false);
*/