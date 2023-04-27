<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
include ("functions/global.php");
CModule::IncludeModule("iblock");


$currentCity = $_REQUEST["location"];
$res = CIBlockSection::GetByID($_REQUEST["location"]);
if($ar_res = $res->GetNext())
  if ($ar_res['IBLOCK_SECTION_ID']) 
	$currentCity = $ar_res['IBLOCK_SECTION_ID'];


$i=0;
$strSql = "SELECT * FROM b_iblock_element WHERE IBLOCK_ID=8";	
$res = $DB->Query($strSql);

echo "{\"actions\": [";
while($arElement = $res->GetNext()) {
	
	if ($arElement["ACTIVE"] == "Y") {
	
		$plSql = "SELECT * FROM b_iblock_element_property WHERE IBLOCK_ELEMENT_ID = ".$arElement['ID'];	
		$acRes = $DB->Query($plSql);
		while($arProperties = $acRes->GetNext()) {
			
			
			switch ($arProperties['IBLOCK_PROPERTY_ID']){
				case "68":
					$actionType = $arProperties['VALUE'];
				break;
				case "69":
					$actionPlace = $arProperties['VALUE'];
				break;
			}
		}
		$image = CFile::GetByID($arElement["DETAIL_PICTURE"])->Fetch();
		$actionCityID = cityOfPlace($actionPlace);
		
		if ($actionCityID == $currentCity) {
			if ($i > 0) echo ",";
			echo "{";
			
				echo "\"name\": \"".toUTF($arElement["NAME"])."\", ";
				echo "\"type\": \"".$actionType."\", ";
				echo "\"place\": \"".$actionPlace."\", ";
				echo "\"image_width\": \"".$image["WIDTH"]."\", ";
				echo "\"image_height\": \"".$image["HEIGHT"]."\", ";
				echo "\"image\": \"".CFile::GetPath($arElement["DETAIL_PICTURE"])."\"";
			
			echo "}";
			$i++;
		}
	}
}
echo "], \"count\":\"".$i."\"}";	



	
?>