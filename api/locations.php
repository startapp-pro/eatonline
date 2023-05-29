<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
CModule::IncludeModule("iblock");

$res = CIBlockSection::GetList(
   array(),
   array('IBLOCK_ID'=>5),
   false,
   Array(),
   false
);	
$locations = Array();
while($ar_result = $res->GetNext()) {
	$location["id"] = (int)$ar_result["ID"];
	$location["name"] = utf($ar_result["NAME"]);
	$location["parent"] = $ar_result["IBLOCK_SECTION_ID"] ? (int)$ar_result["IBLOCK_SECTION_ID"] : 0;
	$location["sort"] = (int)$ar_result["SORT"];
	$areas = explode('<br />', str_replace("\n", "", utf($ar_result["DESCRIPTION"])));
	$location["areas"] = implode("|", $areas);
	$locations[] = $location;
}
echo json_encode($locations);
?>