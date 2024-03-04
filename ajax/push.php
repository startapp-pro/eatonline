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

$devices = [];
$result = [];

$action = $request->get('action') ? $request->get('action') : NULL;

$request->get('android') == 'false' ?: $devices[] = 170; // 170 - ID раздела android
$request->get('ios') == 'false' ?: $devices[] = 169; // 169 - ID раздела ios
$debug = $request->get('debug') == 'true';

$title = $request->get('title') ? $request->get('title') : '';
$message = $request->get('message') ? $request->get('message') : '';

if ($action == 'sendPushes') {

    $arFilter[] = ['IBLOCK_ID' => '13'];
    $arFilter[] = ['IBLOCK_SECTION_ID' => $devices];

    $dbResult = CIBlockElement::GetList(['ID' => 'DESC'], $arFilter);
    $androidTokens = [];

    while($res = $dbResult->GetNextElement()) {
        $arFields = $res->GetFields();
        $tokens[$arFields['IBLOCK_SECTION_ID']][] = $arFields['DETAIL_TEXT'];
    }

    if ($tokens) {

        $result['sended'] = 0;
        $result['fails'] = 0;

        if ($debug) {
            $response = CCommunicator::sendFirebasePush(
                'e5q6eQ1Dkpg:APA91bEoypFw0Pd3a0sZQzS2mT4Agbsveo5Ki8enmY62cFew7MlqDI-GNiXJ2J2MpqIorzuvhbUFTc7pHMRUpe-DYP2GBW7ZISBtbGFOJS40VSk9UHIS3PcSorj6e3dh22T5mgfl2lgb',
                CStringHelper::toWin($title),
                CStringHelper::toWin($message)
            );
            $response['success'] == 1 ? $result['sended']++ : $result['fails']++;
        } else {
            foreach ($tokens as $deviceType => $token) {
                $response = CCommunicator::sendFirebasePush(
                    $token,
                    $title,
                    $message
                );
                $response['success'] == 1 ? $result['sended']++ : $result['failed']++;
            }
        }

        $result['status'] = 'success';
    } else {
        $result = [
           'status' => 'failed',
           'error' => 'tokens not found'
        ];
    }
}
echo json_encode($result);