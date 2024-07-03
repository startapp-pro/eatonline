<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
CModule::IncludeModule("iblock");

switch ($_REQUEST["req"]){
	
case "types":
	$res = CIBlockSection::GetList(Array("left_margin"=>"asc"), array('IBLOCK_ID' => 4), false, Array("UF_TYPE_ICON", "UF_DTYPE_COL_ICON", "UF_DTYPE_CATEGORY", "UF_HTML_ICON"));
	$dishTypes = Array();
	
	while ($arSection = $res->Fetch()) {
		$dishType = Array();
		$dishType["id"] = (int)$arSection["ID"];
		$dishType["name"] = utf($arSection["NAME"]);
		$dishType["sort"] = $arSection["SORT"];
		$dishType["emoji"] = $arSection["UF_HTML_ICON"];
		if ($arSection["DEPTH_LEVEL"] == 1) {					
			$dishType["icon"] = CFile::GetPath($arSection["UF_TYPE_ICON"]);
			if ($arSection["UF_DTYPE_COL_ICON"]) {
				$image = CFile::ResizeImageGet($arSection["UF_DTYPE_COL_ICON"], Array('width'=>150, 'height'=>150), BX_RESIZE_IMAGE_EXACT, true);
				$dishType["image"] = $image["src"];
			}
		} else {
			$dishType["parent"] = (int)$arSection["IBLOCK_SECTION_ID"];
		}
		$dishTypes[] = $dishType;
	}
	echo json_encode($dishTypes);
	break;	
	
case "list":
	if ($_REQUEST['place']) {
		$strSql = "SELECT IBLOCK_ELEMENT_ID FROM b_iblock_element_prop_s4 WHERE PROPERTY_61 = ".htmlspecialcharsbx($_REQUEST['place']);
		$res = $DB->Query($strSql);
		$dishes = Array();
		
		while($arElement = $res->GetNext()) {
			if ($arElement["IBLOCK_ELEMENT_ID"]) {
				$strSql2 = "SELECT * FROM b_iblock_element WHERE ID = ".$arElement["IBLOCK_ELEMENT_ID"];
				$res2 = $DB->Query($strSql2);
				$arElement2 = $res2->GetNext();
				if (($arElement2["ACTIVE"] == "Y") && ($arElement2["IBLOCK_ID"] == "4")) {
					
					$bigImage = CFile::GetPath($arElement2["DETAIL_PICTURE"]);
					$dishImage = CFile::ResizeImageGet($arElement2["DETAIL_PICTURE"], Array('width'=>192, 'height'=>170), BX_RESIZE_IMAGE_EXACT, false);	
					$plSql = "SELECT * FROM b_iblock_element_prop_s4 WHERE IBLOCK_ELEMENT_ID = ".$arElement2['ID'];	
					$plRes = $DB->Query($plSql);
					unset($dishProps);
					
					$dishProps["price"] = getDishPrice($arElement2["ID"]);  // !
					$dishProps["weight"] = getDishWeight($arElement2["ID"]); // !
					
					while($arProperties = $plRes->GetNext()) {

						$dishProps["weight_units"] = "гр.";
						$dishProps["detail_weight"] = trim(utf($arProperties["PROPERTY_63"]));
						$dishProps["rating"] = (int)$arProperties["PROPERTY_127"];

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
					$dish = Array();
					$dish["id"] = (int)$arElement2["ID"];
					$dish["type"] = (int)$arElement2["IBLOCK_SECTION_ID"];
					$dish["name"] = utf($arElement2["NAME"]);
					$dish["img"] = $dishImage["src"];
					$dish["bimg"] = $bigImage;
					$dish["price"] = (int)$dishProps["price"];
					$dish["weight"] = (int)$dishProps["weight"];
					$dish["rating"] = $dishProps["rating"];
					if ($dishProps["detail_weight"]) {
						$dish["dweight"] = $dishProps["detail_weight"];
					}
					$dish["sort"] = (int)$arElement2["SORT"];
					$dish["units"] = $dishProps["weight_units"];
					if ($arElement2["DETAIL_TEXT"] != "") {
						$details = utf($arElement2["DETAIL_TEXT"]);
						$dish["descr"] = str_replace(array("\r","\n"),"",$details);
					} else {
						
					}

					$dishes[] = $dish;
				}	
			}
		}	
		echo json_encode($dishes);
	} 	
	break;	

case "description":
	$strSql = "SELECT DETAIL_TEXT FROM b_iblock_element WHERE ID = ".htmlspecialcharsbx($_REQUEST['dish']);
	$res = $DB->Query($strSql);
	$arElement = $res->GetNext();
	echo json_encode(Array("description" => utf($arElement["DETAIL_TEXT"])));
	break;	
	
/*case "image":
	$strSql = "SELECT DETAIL_PICTURE FROM b_iblock_element WHERE ID = ".htmlspecialcharsbx($_REQUEST['dish']);	
	$res = $DB->Query($strSql);
	$arElement = $res->GetNext();
	$path = CFile::GetPath($arElement["DETAIL_PICTURE"]);
	echo "{\"path\": \"";
	echo $path;
	echo "\" }";
	break;	
*/
}	
?>