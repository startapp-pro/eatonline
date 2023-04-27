<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");?>
<?
$order = $_REQUEST["order"];
$accept = $_REQUEST["accept"];
$status = getOrderStatus($order); 

if ($status == "P" || $status == "N") {
	$orderID = getOrderIdByNumber($order);
	CModule::IncludeModule("sale");	
	if ($accept == "true") {
		if (CSaleOrder::StatusOrder((int)$orderID, "F")) {
			echo "заказ принят";
		} else {
			echo "fail";
		}
	} else {
		if (CSaleOrder::StatusOrder((int)$orderID, "C")) {
			echo "заказ отменен";
		} else {
			echo "fail";
		}
	}
} else {
	echo "статус уже изменен";
}


?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>