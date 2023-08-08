<? require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
use Bitrix\Main\Application;

header("Content-type: application/vnd.ms-excel");
header('Content-Disposition: attachment; filename=01simple.xls');
header('Cache-Control: max-age=0');
header("Pragma: no-cache");
header("Expires: 0");

$request = Application::getInstance()->getContext()->getRequest();

if ($request->get('res')) {

    $placeName = CUserHelper::getInstance()->getUserData()['WORK_COMPANY'];

    COrder::generateStatisticsFile(
        $placeName,
        $request->get('res'),
        date('m/d/Y', strtotime($request->get('dateFrom'))),
        date('m/d/Y', strtotime($request->get('dateTo')))
    );
}