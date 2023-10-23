<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
/**
 * @global $USER
 * @var $APPLICATION
 */

use Bitrix\Main\Application;

$request = Application::getInstance()->getContext()->getRequest();

$orderNumber = $request->get('orderNumber') ? $request->get('orderNumber') : NULL;
$newComment = $request->get('newComment') ? $request->get('newComment') : NULL;

$response = [];
// Обновление комментария заказа
if ($orderNumber && $newComment) {

    if ($order = COrder::getInstance()->getUserOrderByNumber($orderNumber)) {

        // Проверка доступа
        if ($order->getUserId() !== $USER->getId() && !$USER->isAdmin()) {

        // Ограничение количества символов
            if (mb_strlen($newComment) < 192) {

                $order->setField('USER_DESCRIPTION', CStringHelper::toWin($newComment));
                $order->save();
                $response['SUCCESS'] = true;

            } else {
                $response['ERROR'] = '003'; // wrong string length
            }
        } else {
            $response['ERROR'] = '002'; // access denied
        }
    } else {
        $response['ERROR'] = '001'; // order not found
    }

    echo json_encode($response);
}

if ($_REQUEST['number']) {
	$strSql = "SELECT STATUS_ID FROM b_sale_order WHERE ACCOUNT_NUMBER = ".htmlspecialcharsbx($_REQUEST['number']);
	$res = $DB->Query($strSql);
	$arElement = $res->GetNext();
	
	if ($arElement["STATUS_ID"] == "F") {
		$arElement["STATUS_ID"] = "P";	
	}
	
	echo $arElement["STATUS_ID"];
}
?>