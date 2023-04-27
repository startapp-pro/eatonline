<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
include ("functions/global.php");
CModule::IncludeModule("iblock");

$i=0;
$strSql = "SELECT IBLOCK_ELEMENT_ID FROM b_iblock_element_property WHERE VALUE = ".htmlspecialcharsbx($_REQUEST['place']);
$res = $DB->Query($strSql);

echo "{\"tables\": [";
while($arElement = $res->GetNext()) {

	$strSql2 = "SELECT * FROM b_iblock_element WHERE ID = ".$arElement["IBLOCK_ELEMENT_ID"];
	$res2 = $DB->Query($strSql2);
	$arElement2 = $res2->GetNext();
	
	if (($arElement2["ACTIVE"] == "Y") && ($arElement2["IBLOCK_ID"] == "10")) {
			
		$tName = toUTF($arElement2["NAME"]);
		$tName = normalizeString($tName);
		
		if ($i > 0) echo ",";
		echo "{";
		echo "\"id\": \"".$arElement2["ID"]."\", ";
		echo "\"name\": \"".$tName."\", ";
		echo "\"img\": \"".CFile::GetPath($arElement2["DETAIL_PICTURE"])."\", ";
		echo "\"price\": \"0\"";
		echo "}";
		$i++;
	}
}
echo "], \"count\":\"".$i."\"}";
	
?>