<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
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