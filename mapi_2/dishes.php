<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
include ("functions/global.php");
include ("functions/for_dishes.php");
CModule::IncludeModule("iblock");

// ?req=list&place=321 - получить список блюд заведения

switch ($_REQUEST["req"]){
	
case "types":
	$dishTypes = CIBlockSection::GetList(Array("left_margin"=>"asc"), array('IBLOCK_ID' => 4), false, Array("UF_TYPE_ICON", "UF_DTYPE_COL_ICON", "UF_DTYPE_CATEGORY"));
	$summary = $typesCount = $stCount = 0;
	
	echo "[";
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
			
			$category = $arSection["UF_DTYPE_CATEGORY"] ? $arSection["UF_DTYPE_CATEGORY"] : 1;
			
			if ($typesCount > 0) echo ",";
			echo "{";
			echo "\"id\": \"".$arSection["ID"]."\", ";
			echo "\"name\": \"".toUTF($arSection["NAME"])."\", ";
			echo "\"category\": ".$category.", ";
			echo "\"icon\": \"".CFile::GetPath($arSection["UF_TYPE_ICON"])."\", ";
			echo "\"image\": \"".$coloredImage["src"]."\", ";
			echo "\"sort\": \"".$arSection["SORT"]."\"";
			$typesCount++;
			
		} else {
			if ($stCount > 0) echo ","; 
			else echo ", \"subtypes\": [";
			echo "{";
			echo "\"id\": \"".$arSection["ID"]."\", ";
			echo "\"parent\": \"".$arSection["IBLOCK_SECTION_ID"]."\", ";
			echo "\"name\": \"".toUTF($arSection["NAME"])."\", ";
			echo "\"sort\": \"".$arSection["SORT"]."\"";
			echo "}";
			$stCount++;
		}
		$summary++;
	}
	echo "]}]";	
	break;	
	
case "list":
	$i=0;
	/*if ($_REQUEST['place'] == "all") {
		$strSql = "SELECT IBLOCK_ELEMENT_ID FROM b_iblock_element_prop_s4";*/
	
	if ($_REQUEST['place']) {
		$strSql = "SELECT IBLOCK_ELEMENT_ID FROM b_iblock_element_prop_s4 WHERE PROPERTY_61 = ".htmlspecialcharsbx($_REQUEST['place']);
		$res = $DB->Query($strSql);
		echo "[";
		while($arElement = $res->GetNext()) {

			if ($arElement["IBLOCK_ELEMENT_ID"]) {
		
				$strSql2 = "SELECT * FROM b_iblock_element WHERE ID = ".$arElement["IBLOCK_ELEMENT_ID"];
				$res2 = $DB->Query($strSql2);
				$arElement2 = $res2->GetNext();
				
				if (($arElement2["ACTIVE"] == "Y") && ($arElement2["IBLOCK_ID"] == "4")) {
					
					if ($i > 0) echo ",";
					echo "{";
					
					$bigImage = CFile::GetPath($arElement2["DETAIL_PICTURE"]);
					$dishImage = CFile::ResizeImageGet($arElement2["DETAIL_PICTURE"], Array('width'=>192, 'height'=>170), BX_RESIZE_IMAGE_EXACT, false);	
					//$dishImage["src"] = $bigImage;
					$plSql = "SELECT * FROM b_iblock_element_prop_s4 WHERE IBLOCK_ELEMENT_ID = ".$arElement2['ID'];	
					$plRes = $DB->Query($plSql);
					unset($dishProps);
					
					$dishProps["price"] = dishPrice($arElement2["ID"]);  // !
					$dishProps["weight"] = dishWeight($arElement2["ID"]); // !
					
					while($arProperties = $plRes->GetNext()) {
						
						$dishProps["weight_units"] = "гр.";
						$dishProps["detail_weight"] = trim(toUTF($arProperties["PROPERTY_63"]));
						
						switch ($arProperties["PROPERTY_75"]) {
							case "40":
								$dishProps["weight_units"] = "шт.";
							break;
							case "41":
								$dishProps["weight_units"] = "уп.";
							break;
							case "42":
								$dishProps["weight_units"] = "мл.";
							break;
							case "47":
								$dishProps["weight_units"] = "порц.";
							break;
						}
					}
					$dishName = toUTF($arElement2["NAME"]);
					$dishName = normalizeString($dishName);

					$details = toUTF($arElement2["DETAIL_TEXT"]);
					$details = str_replace(array("\r","\n"),"",$details);
					$details = normalizeString($details);

					echo "\"id\":".$arElement2["ID"].", ";
					echo "\"type\":\"".$arElement2["IBLOCK_SECTION_ID"]."\", ";
					echo "\"title\":\"".$dishName."\", ";
					echo "\"img\":\"".$dishImage["src"]."\", ";
					echo "\"bimg\":\"".$bigImage."\", ";
					echo "\"price\":".$dishProps["price"].", ";
					echo "\"weight\":\"".$dishProps["weight"]."\", ";
					if ($dishProps["detail_weight"]) 
						echo "\"dweight\":\"".$dishProps["detail_weight"]."\", ";
					echo "\"sort\":".$arElement2["SORT"].", ";
					echo "\"units\":\"".$dishProps["weight_units"]."\", ";
					echo "\"descr\":\"".$details."\", ";
					echo "\"del\":\"1\", ";
					echo "\"tkw\":\"1\", ";
					echo "\"res\":\"1\"";
					
					$i++;
					
					echo "}";
				}	
			}
		}	
		echo "]";
	}
		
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