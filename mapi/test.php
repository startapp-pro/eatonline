<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
include ("functions/global.php");
include ("functions/for_orders.php");
CModule::IncludeModule("iblock");

if (send_sms("79615918264", "2 Яки спаиси с креветкой"))
	echo "{\"result\": \"";
	echo "sented";
	echo "\" }";		
	
?>