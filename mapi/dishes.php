<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
include ("functions/global.php");
include ("functions/for_dishes.php");
CModule::IncludeModule("iblock");

// ?req=list&place=321 - получить список блюд заведения

switch ($_REQUEST["req"]){
	
case "types":
	$dishTypes = CIBlockSection::GetList(Array("left_margin"=>"asc"), array('IBLOCK_ID' => 4), false, Array("UF_TYPE_ICON", "UF_DTYPE_COL_ICON"));
	$summary = $typesCount = $stCount = 0;
	
	echo "{\"types\": [";
	while ($arSection = $dishTypes->Fetch()) {
		if ($arSection["DEPTH_LEVEL"] == 1) {
									
			if ($stCount > 0) echo "]}";
			elseif ($typesCount > 0) echo "}";
			$stCount = 0;
			
			if ($arSection["UF_DTYPE_COL_ICON"]) {
				$coloredImage = CFile::ResizeImageGet($arSection["UF_DTYPE_COL_ICON"],
				Array('width'=>150, 'height'=>150), BX_RESIZE_IMAGE_EXACT, true);
			} else {
				$coloredImage["src"] = "";
			}
			
			if ($typesCount > 0) echo ",";
			echo "{";
			echo "\"id\": \"".$arSection["ID"]."\", ";
			echo "\"name\": \"".toUTF($arSection["NAME"])."\", ";
			echo "\"icon\": \"".CFile::GetPath($arSection["UF_TYPE_ICON"])."\", ";
			echo "\"image\": \"".$coloredImage["src"]."\", ";
			echo "\"sort\": \"".$arSection["SORT"]."\"";
			$typesCount++;
			
		} else {
			if ($stCount > 0) echo ","; 
			else echo ", \"subtypes\": [";
			echo "{";
			echo "\"id\": \"".$arSection["ID"]."\", ";
			echo "\"name\": \"".toUTF($arSection["NAME"])."\", ";
			echo "\"sort\": \"".$arSection["SORT"]."\"";
			echo "}";
			$stCount++;
		}
		$summary++;
	}
	echo "]}], \"count\":\"".$summary."\"}";	
	break;	
	
case "list":
	$i=0;
	$strSql = "SELECT IBLOCK_ELEMENT_ID FROM b_iblock_element_property WHERE IBLOCK_PROPERTY_ID = 61 AND VALUE = ".htmlspecialcharsbx($_REQUEST['place']);
	$res = $DB->Query($strSql);
	
	echo "{\"dishes\": [";
	while($arElement = $res->GetNext()) {
		$strSql2 = "SELECT * FROM b_iblock_element WHERE ID = ".$arElement["IBLOCK_ELEMENT_ID"];
		$res2 = $DB->Query($strSql2);
		$arElement2 = $res2->GetNext();
		
		if (($arElement2["ACTIVE"] == "Y") && ($arElement2["IBLOCK_ID"] == "4")) {
			
			if ($i > 0) echo ",";
			echo "{";
			
			$dishImage = CFile::ResizeImageGet($arElement2["DETAIL_PICTURE"], Array('width'=>192, 'height'=>170), BX_RESIZE_IMAGE_EXACT, true);	
			$plSql = "SELECT * FROM b_iblock_element_property WHERE IBLOCK_ELEMENT_ID = ".$arElement2['ID'];	
			$plRes = $DB->Query($plSql);
			unset($dishProps);
			
			$dishProps["price"] = dishPrice($arElement2["ID"]);  // !
			$dishProps["weight"] = dishWeight($arElement2["ID"]); // !
			
			while($arProperties = $plRes->GetNext()) {
				switch ($arProperties['IBLOCK_PROPERTY_ID']){
					case "63":
						$dishProps["detail_weight"] = toUTF($arProperties['VALUE']);
					break;
					case "75":
						$dishProps["weight_units"] = toUTF($arProperties['VALUE']);
					break;
				}
			}
			$dishName = toUTF($arElement2["NAME"]);
			$dishName = normalizeString($dishName);
			
			$sRes = GetIBlockSectionPath(4, $arElement2["IBLOCK_SECTION_ID"]);
			$sectionInfo = $sRes->GetNext();

			echo "\"id\": \"".$arElement2["ID"]."\", ";
			if ($sectionInfo["ID"] == $arElement2["IBLOCK_SECTION_ID"]) {
				echo "\"type\": \"".$arElement2["IBLOCK_SECTION_ID"]."\", ";
			} else {
				echo "\"type\": \"".$sectionInfo["ID"]."\", ";
				echo "\"stype\": \"".$arElement2["IBLOCK_SECTION_ID"]."\", ";
			}
			echo "\"name\": \"".$dishName."\", ";
			echo "\"img\": \"".$dishImage["src"]."\", ";
			echo "\"price\": \"".$dishProps["price"]."\", ";
			echo "\"weight\": \"".$dishProps["weight"]."\", ";
			if ($dishProps["detail_weight"]) 
				echo "\"dweight\": \"".$dishProps["detail_weight"]."\", ";
			if ($arElement2["SORT"] != "500") 
				echo "\"sort\": \"".$arElement2["SORT"]."\", ";
			if ($dishProps["weight_units"]) 
				echo "\"units\": \"".$dishProps["weight_units"]."\", ";
			echo "\"del\": \"1\", ";
			echo "\"tkw\": \"1\", ";
			echo "\"res\": \"1\"";
			
			$i++;
			
			echo "}";
		}	
		
	}	
	echo "], \"count\":\"".$i."\"}";	
	break;	
	
case "description":
	$strSql = "SELECT DETAIL_TEXT FROM b_iblock_element WHERE ID = ".htmlspecialcharsbx($_REQUEST['dish']);
	$res = $DB->Query($strSql);
	$arElement = $res->GetNext();
	echo "{\"description\": \"";
  	echo normalizeString(toUTF($arElement["DETAIL_TEXT"]));
  	echo "\" }";
	break;	
	
case "image":
	$strSql = "SELECT DETAIL_PICTURE FROM b_iblock_element WHERE ID = ".htmlspecialcharsbx($_REQUEST['dish']);	
	$res = $DB->Query($strSql);
	$arElement = $res->GetNext();
	$path = CFile::GetPath($arElement["DETAIL_PICTURE"]);
	echo "{\"path\": \"";
	echo $path;
	echo "\" }";
	break;	

}	
?>