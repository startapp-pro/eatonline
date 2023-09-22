<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
CModule::IncludeModule("iblock");

$currentCity = $_REQUEST["location"];
/*$res = CIBlockSection::GetByID($_REQUEST["location"]);
if($ar_res = $res->GetNext())
  if ($ar_res['IBLOCK_SECTION_ID']) 
	$currentCity = $ar_res['IBLOCK_SECTION_ID'];*/

$strSql = "SELECT * FROM b_iblock_element WHERE IBLOCK_ID = 8";	
$res = $DB->Query($strSql);
$actions = Array();

while($arElement = $res->GetNext()) {
	
	if ($arElement["ACTIVE"] == "Y") {
	
		$plSql = "SELECT * FROM b_iblock_element_property WHERE IBLOCK_ELEMENT_ID = ".$arElement['ID'];	
		$acRes = $DB->Query($plSql);
		while($arProperties = $acRes->GetNext()) {
			
			$onMain = false;
			
			switch ($arProperties['IBLOCK_PROPERTY_ID']){
				case "68":
					$actionType = $arProperties['VALUE'];
				    break;
				case "69":
					$actionPlace = $arProperties['VALUE'];
				    break;
				case "101":
					$onMain = $arProperties['VALUE'];
				    break;
			}
		}
		$image = CFile::GetByID($arElement["DETAIL_PICTURE"])->Fetch();
		$actionCityID = cityOfPlace($actionPlace);
		
		if ($onMain == 61) {
			$onMain = true;
		}

		$plSql = "SELECT * FROM b_iblock_element_property WHERE IBLOCK_PROPERTY_ID = 67 AND IBLOCK_ELEMENT_ID = ".$actionPlace;	
		$plRes = $DB->Query($plSql);
		$placeDisabled = false;
		while($arProperties = $plRes->GetNext()) {
			$placeDisabled = true;
		}
		
		$plSql = "SELECT * FROM b_iblock_element WHERE ACTIVE = 'N' AND ID = ".$actionPlace;	
		$plRes = $DB->Query($plSql);
		while($arProperties = $plRes->GetNext()) {
			$placeDisabled = true;
		}

		if ($actionCityID == $currentCity && !$placeDisabled) {
			$action["id"] = (int)$arElement["ID"];
			$action["title"] = utf($arElement["NAME"]);
			$action["terms"] = utf($arElement["PREVIEW_TEXT"]);
			$action["activeTo"] = utf($arElement["ACTIVE_TO"]);
			$action["type"] = (int)$actionType;
			$action["place"] = (int)$actionPlace;
			$action["on_main"] = $onMain;
			$action["imageWidth"] = (int)$image["WIDTH"];
			$action["imageHeight"] = (int)$image["HEIGHT"];
			$action["image"] = CFile::GetPath($arElement["DETAIL_PICTURE"]);
			$actions[] = $action;
		}
	}
}
echo json_encode($actions);	
?>