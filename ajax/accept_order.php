<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 

writeToLog ("StatusOrder update", "go");

if ($_REQUEST["number"]) {
	$delay = rand(30, 50);
	writeToLog ("StatusOrder update", "sleep for: ".$delay);
	sleep($delay);
	$orderID = getOrderIdByNumber($_REQUEST["number"]);
	
	CModule::IncludeModule("sale");	
	if (!CSaleOrder::StatusOrder((int)$orderID, "P")) {
		writeToLog ("StatusOrder update", "order ".$orderID." update failed");
	} else {
		writeToLog ("StatusOrder update", "order ".$orderID." accepted");
	}
	
}


?>