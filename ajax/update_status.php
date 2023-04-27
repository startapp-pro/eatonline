<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
global $USER;
if ($USER->IsAdmin() || in_array(6, $USER->GetUserGroupArray())) {
	if ($_REQUEST["order"]) {
		$orderID = getOrderIdByNumber($_REQUEST["order"]);
		CModule::IncludeModule("sale");	
		if (!CSaleOrder::StatusOrder((int)$orderID, $_REQUEST["status"])) {
			echo "fail";
		} else {
			echo "success";
		}
	}
} else {
	echo "no access";	
}
?>