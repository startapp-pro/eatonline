<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
CModule::IncludeModule("sale");
CModule::IncludeModule("catalog");

$strSql = "SELECT * FROM b_iblock_element WHERE ID = ".htmlspecialcharsbx($_REQUEST["table"]);
$res = $DB->Query($strSql);
$arElement = $res->GetNext();

if (($arElement["ACTIVE"] == "Y") && ($arElement["IBLOCK_ID"] == "10")) {
	$tName = $arElement["NAME"];
	$tImage = CFile::GetPath($arElement["DETAIL_PICTURE"]);

	$priceArr = CPrice::GetBasePrice($_REQUEST["table"]);
	$tPrice = floor($priceArr["PRICE"]);
	echo '{"price": '.$tPrice.', "title": "'.$tName.'", "image": "'.$tImage.'"}';
} else {
	echo 'fail';
}

?>



