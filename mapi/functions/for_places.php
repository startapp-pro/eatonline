<?

function placeProperties($placeID) {
	global $DB;
	$plSql = "SELECT * FROM b_iblock_element_property WHERE IBLOCK_ELEMENT_ID = ".$placeID;	
	$plRes = $DB->Query($plSql);
	unset($placeProps);
	
	while($arProperties = $plRes->GetNext()) {
		switch ($arProperties['IBLOCK_PROPERTY_ID']){
			case "55":
				$placeProps["last_update"] = dateToUnix($arProperties['VALUE']);
			break;
			case "40":
				$placeProps["address"] = toUTF($arProperties['VALUE']);
			break;
			case "47":
				if ($prevVal < $arProperties['VALUE']) {
					$placeProps["type"] .= propertyNameByID($arProperties['VALUE'])."-";
				} else {
					$placeProps["type"] = propertyNameByID($arProperties['VALUE'])."-".$placeProps["type"];
				}
				$prevVal = $arProperties['VALUE'];
			break;
			case "46":
				$placeProps["kitchens"] .= nameByID($arProperties['VALUE']).", ";
			break;
			case "42":
				if ($arProperties['VALUE'])	$placeProps["delivery"] = 1;
			break;
			case "43":
				if ($arProperties['VALUE'])	$placeProps["takeaway"] = 1;
			break;
			case "52":
				$placeProps["delivery_price"] = $arProperties['VALUE'];
			break;
			case "86":
				$placeProps["free_delivery_from"] = $arProperties['VALUE'];
			break;
			case "50":
				$placeProps["min_order"] = $arProperties['VALUE'];
			break;
			case "53":
				$placeProps["work_time"] = toUTF($arProperties['VALUE']);
			break;
			case "39":
				$logoId = $arProperties['VALUE'];
			break;
			case "41":
				$coords = explode(",",$arProperties['VALUE']); 
				$placeProps["xpos"] = $coords[1];
				$placeProps["ypos"] = $coords[0];
			break;
			case "54":
				$placeProps["background"] = CFile::GetPath($arProperties['VALUE']);
			break;
			case "67":
				$placeProps["soon"] = $arProperties['VALUE'];
			break;
			case "87":
				$placeProps["open_hour"] = $arProperties['VALUE'];
			break;
			case "88":
				$placeProps["close_hour"] = $arProperties['VALUE'];
			break;
			case "90":
				$placeProps["footnote"] = $arProperties['VALUE'];
			break;
			case "92":
				$output_days[] = $arProperties;
			break;
		}	
	}
	
	$placeProps["output_day"] = false;
	foreach ($output_days as $date) {
		if ($date["VALUE"] == date("Y-m-d")) $placeProps["output_day"] = 1;
	}
	
	$placeProps["type"] 	= substr($placeProps["type"],0,-1);
	$placeProps["kitchens"] = substr($placeProps["kitchens"],0,-2);
	
	if ($soon != "32") {
		$logoArr = CFile::ResizeImageGet($logoId, Array('width'=>298, 'height'=>264), BX_RESIZE_IMAGE_EXACT, true);
		$placeProps["logo"] = $logoArr["src"];
		return $placeProps;
	} else {
		return false;
	}
}

function deliveryZonesSid($place_id){
	global $DB;
	$q = "SELECT VALUE FROM b_iblock_element_property WHERE IBLOCK_PROPERTY_ID = 56 AND `IBLOCK_ELEMENT_ID` = ".$place_id;	
	$res = $DB->Query($q);
	$row = $res->Fetch();
	return toUTF($row["VALUE"]);
}


function svgSchemePath($place_id){
	global $DB;
	$q = "SELECT VALUE FROM b_iblock_element_property WHERE IBLOCK_PROPERTY_ID = 51 AND `IBLOCK_ELEMENT_ID` = ".$place_id;
	$res = $DB->Query($q);
	$row = $res->Fetch();	
	return CFile::GetPath($row["VALUE"]);	
}


?>