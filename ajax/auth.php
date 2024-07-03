<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
/**
 * @var $APPLICATION
 * @var $USER
 */

define("NO_KEEP_STATISTIC", "Y");
define("NO_AGENT_STATISTIC","Y");
define("NOT_CHECK_PERMISSIONS", true);

use Bitrix\Main\Application;

$request = Application::getInstance()->getContext()->getRequest();

$action = $request->get('action') ? $request->get('action') : NULL;
$phone  = $request->get('phone')  ? $request->get('phone')  : NULL;
$code   = $request->get('code')   ? $request->get('code')   : NULL;
$debug  = $request->get('debug') || $USER->IsAdmin() ? $request->get('debug')  : NULL;
$sms = $request->get('sms') == 'true' ? true : false;


if ($phone) {
	if ($code) {
		$result = checkCode($phone, $code);
		if ($result['result'] == 'already' || $result['result'] == 'created') {
		    $user = CUserHelper::findUserByPhone(CWebSMS::trimPhone($phone));
            $USER->Authorize($user['ID'], true);
            $result['status'] = 'success';
        } else {
            $result['status'] = 'fail';
        }
	} else {
		$result = sentCheckingCode($phone, $debug, $sms);

        $result['status'] = 'success';
        $result['phone'] = $phone;
	}
	echo json_encode($result);
} elseif ($action == 'logout') {
    $USER->Logout();
    $result['status'] = 'success';
    echo json_encode($result);
} elseif ($_REQUEST["login"] && $_REQUEST["password"]) {

	global $USER;
	if (!is_object($USER)) $USER = new CUser;
	$arAuthResult = $USER->Login($_REQUEST["login"], $_REQUEST["password"], "Y", "Y");

	$APPLICATION->arAuthResult = $arAuthResult;
	if ($arAuthResult === true) {
		$hash = $USER->GetSessionHash();
		$role = "other";
		if (in_array(1, $USER->GetUserGroupArray())) {
			$role = "admin";
		} elseif (in_array(6, $USER->GetUserGroupArray())) {
			$role = "operator";
		} elseif (in_array(8, $USER->GetUserGroupArray())) {
			$role = "place";
		} elseif (in_array(5, $USER->GetUserGroupArray())) {
			$role = "client";
		}
		echo json_encode(Array("role" => $role, "hash" => $hash));
	} else {
		echo json_encode(Array("error" => utf($arAuthResult["MESSAGE"])));
	}
} else {
	echo json_encode(Array("error" => "unknown request"));
}