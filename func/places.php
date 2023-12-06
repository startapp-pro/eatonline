<?
function printZonesInfo ($infoString) {
	$deliveryInfo = explode("*", $infoString);
    $zones = str_replace("[", "<span>", $deliveryInfo[0]);
    $zones = str_replace("]", "</span>", $zones);
    $zonesArray = explode("\r\n", $zones);
    foreach ($zonesArray as $zone) {
        if ($zone != "") {
        	echo "<div>".$zone."</div>";
        }
    }
    echo ($deliveryInfo[1]) ? "<p>".$deliveryInfo[1]."</p>" : "";
}


function placeMenuArray ($placeID) {
	CModule::IncludeModule("iblock");
	$MENU_STRUCT = Array();
	$dishTypesRes = CIBlockSection::GetList(Array(/*"left_margin"=>"asc"*/"SORT"=>"ASC"), array('IBLOCK_ID' => 4), false, Array("UF_TYPE_ICON"));
	$allTypes = Array();
	$allSubtypes = Array();
	while ($arSection = $dishTypesRes->Fetch()) {

		$dishType["ID"] = $arSection["ID"];
		$dishType["NAME"] = $arSection["NAME"];

		if ($arSection["IBLOCK_SECTION_ID"]) { // if children
			$dishType["PARENT"] = $arSection["IBLOCK_SECTION_ID"];
			$allSubtypes[$arSection["ID"]] = $dishType;

		} else { // if parent
			$dishType["ICON"] = $arSection["UF_TYPE_ICON"];
			$allTypes[$arSection["ID"]] = $dishType;
			$MENU_STRUCT[$arSection["ID"]] = '';
		}
	}

	$dishesRes = CIBlockElement::GetList(Array("SORT"=>"ASC"), 
	                                    Array('IBLOCK_ID' => 4, 'PROPERTY_DISH_PLACE' => $placeID, 'ACTIVE' => 'Y'), 
	                                    false, 
	                                    false, 
	                                    Array("ID", "NAME", "DETAIL_TEXT", "IBLOCK_SECTION_ID", "DETAIL_PICTURE", "CATALOG_PRICE_1", "CATALOG_GROUP_1", "PROPERTY_DISH_DET_WEIGHT", "PROPERTY_DISH_BY_UNITS"));

	while($ar = $dishesRes->GetNext()) {
		$dish["ID"] = $ar["ID"];
	    $dish["NAME"] = $ar["NAME"];
	    $dish["SECTION"] = $ar["IBLOCK_SECTION_ID"];
	    $dish["DETAIL_PICTURE"] = $ar["DETAIL_PICTURE"];
	    $dish["PRICE"] = $ar["CATALOG_PRICE_1"];
	    $dish["WEIGTH"] = $ar["CATALOG_WEIGHT"];
	    $dish["UNITS"] = $ar["PROPERTY_DISH_BY_UNITS_VALUE"];
	    $dish["DET_WEIGHT"] = $ar["PROPERTY_DISH_DET_WEIGHT_VALUE"];
	    $dish["DESCRIPTION"] = $ar["DETAIL_TEXT"];

	    if ($allTypes[$dish["SECTION"]]) { // if in type
	    	$allTypes[$dish["SECTION"]]["DISHES"][] = $dish;
	    	$MENU_STRUCT[$allTypes[$dish["SECTION"]]["ID"]] = $allTypes[$dish["SECTION"]];
	    } else { // if in subtype
	    	$allSubtypes[$dish["SECTION"]]["DISHES"][] = $dish;
	    }
	}
	foreach ($allSubtypes as $subtype) {
		if ($subtype["DISHES"]) {
			$parentType = $allTypes[$subtype["PARENT"]];
			if (!$MENU_STRUCT[$parentType["ID"]]) {
				$MENU_STRUCT[$parentType["ID"]] = $parentType;
			}
			$MENU_STRUCT[$parentType["ID"]]["SUBTYPES"][] = $subtype;
		}
	}
	//ksort($MENU_STRUCT);
	$MENU_STRUCT = array_diff($MENU_STRUCT, array(''));
	return $MENU_STRUCT;
}


function placeAquiring ($placeID) {
	$db_props = CIBlockElement::GetProperty(5, $placeID, "sort", "asc", Array("CODE"=>"PLACE_ACQUIRING"));
	if($arEl = $db_props->GetNext()) {
		if ($arEl["VALUE"])
			return true;
	}
	return false;
}

function placeZonesJson ($placeID) {
	$db_props = CIBlockElement::GetProperty(5, $placeID, "sort", "asc", Array("CODE"=>"PLACE_ZONES_JSON"));
	if($arEl = $db_props->GetNext()) {
		if ($arEl["VALUE"]) {
			$path = CFile::GetPath($arEl["VALUE"]);
			return CMain::GetFileContent($_SERVER["DOCUMENT_ROOT"].$path);//file_get_contents($path);
		}
	}
	return "{}";
}


function isPlaceOpened ($openHour, $closeHour) {
	$curHour = date("G");
	if ($openHour < $closeHour) { // закрытие до полуночи
		if (($openHour <= $curHour) && ($curHour < $closeHour))
			return true;
		else
			return false;
	} elseif ($openHour > $closeHour) { // закрытие после полуночи
		if (($openHour <= $curHour) || ($curHour < $closeHour))
			return true;
		else
			return false;
	} else { // работает круглосуточно
		return true;	
	}
}


function getPlaceByDishID($dishID){
	$place = array();
	$db_props = CIBlockElement::GetProperty(4, $dishID, "sort", "asc", Array("CODE"=>"DISH_PLACE"));
	if($arEl = $db_props->GetNext()) {
		$res = CIBlockElement::GetByID($arEl["VALUE"]);
		if($ar_res = $res->GetNext()) { 
			$place["ID"] = $arEl["VALUE"];
			$place["NAME"] = $ar_res['NAME'];
			
			$placeRes = CIBlockElement::GetList(Array(), Array('IBLOCK_ID' => 5, 'ID' => $place["ID"]), false, false, 
			Array("ID", "NAME", "PROPERTY_PLACE_ADMIN_PHONES", "PROPERTY_PLACE_ADMIN_WHATSAPP", "PROPERTY_PLACE_COURIER_PHONE", "PROPERTY_PLACE_ADMIN_EMAIL", "PROPERTY_PLACE_KENGURU_USER"));
			if ($ar = $placeRes->GetNext()) {
				$place["PHONE"] = $ar["PROPERTY_PLACE_ADMIN_PHONES_VALUE"];
				$place["WHATSAPP"] = $ar["PROPERTY_PLACE_ADMIN_WHATSAPP_VALUE"];
				$place["DEL_PHONE"] = $ar["PROPERTY_PLACE_COURIER_PHONE_VALUE"];
				$place["EMAIL"] = $ar["PROPERTY_PLACE_ADMIN_EMAIL_VALUE"];
				$place["KENGURU"] = $ar["PROPERTY_PLACE_KENGURU_USER_VALUE"];
			}
		}
	}
	return $place;
}


function getPlaceByTableID($tableID){
	$place = array();
	$db_props = CIBlockElement::GetProperty(10, $tableID, "sort", "asc", Array("CODE"=>"TABLE_PLACE"));
	if($arEl = $db_props->GetNext()) {
		$res = CIBlockElement::GetByID($arEl["VALUE"]);
		if($ar_res = $res->GetNext()) { 
			$place["ID"] = $arEl["VALUE"];
			$place["NAME"] = $ar_res['NAME'];
		}
	}
	$db_props = CIBlockElement::GetProperty(5, $arEl["VALUE"], "sort", "asc", Array("CODE"=>"PLACE_ADMIN_PHONES"));
	if($arEl = $db_props->GetNext()) {
		$place["PHONE"] = $arEl["VALUE"];
	}
	return $place;
}


function getPlaceTablesScheme ($placeID){
	global $DB;
	$q = "SELECT VALUE FROM b_iblock_element_property WHERE IBLOCK_PROPERTY_ID = 51 AND `IBLOCK_ELEMENT_ID` = ".$placeID;
	$res = $DB->Query($q);
	$row = $res->Fetch();
	return $row["VALUE"];
}


function placePublicPhone ($placeID) { // TO REMOVE
	/*$db_props = CIBlockElement::GetProperty(5, $placeID, "sort", "asc", Array("CODE"=>"PLACE_PUBLIC_PHONE"));
	if($arEl = $db_props->GetNext()) {
		if ($arEl["VALUE"]) {
			$db_props = CIBlockElement::GetProperty(5, $placeID, "sort", "asc", Array("CODE"=>"PLACE_ADMIN_PHONES"));
			if($arEl = $db_props->GetNext()) {
				return $arEl["VALUE"];
			}
		}
	}*/
	return false;
}

function placeMidnightPhone ($placeID) {
	$db_props = CIBlockElement::GetProperty(5, $placeID, "sort", "asc", Array("CODE"=>"PLACE_MIDNIGHT_PHONE"));
	if($arEl = $db_props->GetNext()) {
		if ($arEl["VALUE"]) {
			return $arEl["VALUE"];
		}
	}
	return false;
}

function numberOfTables($placeId) {
	$artables = CIBlockElement::GetList(
			Array("SORT"=>"ASC"), 
			Array('IBLOCK_ID'=> 10, 
				'PROPERTY' => array("TABLE_PLACE"=>$placeId)
			)
		);
	$count = 0;
	while($el = $artables->Fetch()):
		$count++;
	endwhile;
	return $count;
}


function getKitchenName($ID) {
	$obElement = CIBlockElement::GetByID($ID);
	if($arEl = $obElement->GetNext()) return $arEl["NAME"];
}


function getPlaceName($ID) {
	CModule::IncludeModule("iblock");
	$obElement = CIBlockElement::GetByID($ID);
	if($arEl = $obElement->GetNext()) return $arEl["NAME"];
}


function checkOutputDays ($daysArray) {
	$today = date("d.m.Y");
	$todayOutput = false;
	foreach($daysArray as $day) {
		if ($day == $today) $todayOutput = true;
	}
	return $todayOutput;
}


function getTablesOfPlace ($placeID) {
	$tables = Array();
	$arrTables = CIBlockElement::GetList(Array(), 
										 Array('IBLOCK_ID'=> 10, 'PROPERTY' => array("TABLE_PLACE"=>$placeID)), 
										 false, 
										 false, 
										 Array("NAME", "ID", "CATALOG_PRICE_1", "CATALOG_GROUP_1", "DETAIL_PICTURE"));
	while($tableData = $arrTables->Fetch()) {
		$table["ID"] = $tableData["ID"];
		$table["NAME"] = $tableData["NAME"];
		$table["IMAGE"] = CFile::GetPath($tableData["DETAIL_PICTURE"]);
		$table["PRICE"] = $tableData["CATALOG_PRICE_1"];
		$tables[] = $table;
	}
	return $tables;
}

function isPlacePremium ($premiumFromString, $premiumForString) {
	$premium = false;
	if ($premiumFromString && $premiumForString) {
		$premiumFrom = DateTime::createFromFormat('d.m.Y', $premiumFromString);
		$premiumFor = DateTime::createFromFormat('d.m.Y', $premiumForString);
		$now = new DateTime();
		if ($premiumFrom <= $now && $now <= $premiumFor) {
			$premium = true;
		}
	}
	
	return $premium;
}

function getPlaceProperties($placeID) {
	global $DB;
	$plSql = "SELECT * FROM b_iblock_element_property WHERE IBLOCK_ELEMENT_ID = ".$placeID;	
	$plRes = $DB->Query($plSql);
	unset($placeProps);

	$obElement = CIBlockElement::GetByID($placeID);
	if($arEl = $obElement->GetNext()) {
		$placeProps["about"] = $arEl["DETAIL_TEXT"];
		$back = CFile::GetPath($arEl["DETAIL_PICTURE"]);
		$placeProps["detail_image"] = $back;
	}
	
	while($arProperties = $plRes->GetNext()) {
		switch ($arProperties['IBLOCK_PROPERTY_ID']){
			case "55":
				$placeProps["last_update"] = strtotime($arProperties['VALUE']);
			break;
			case "40":
				$placeProps["address"] = $arProperties['VALUE'];
			break;
			case "47":
				if ($prevVal < $arProperties['VALUE']) {
					$placeProps["type"] .= getPropertyNameByID($arProperties['VALUE'])."-";
				} else {
					$placeProps["type"] = getPropertyNameByID($arProperties['VALUE'])."-".$placeProps["type"];
				}
				$prevVal = $arProperties['VALUE'];
			break;
			case "46":
				$placeProps["kitchens"] .= getElementNameById($arProperties['VALUE']).", ";
			break;
			case "52":
				$placeProps["delivery_price"] = (int)$arProperties['VALUE'];
			break;
			case "86":
				$placeProps["free_delivery_from"] = (int)$arProperties['VALUE'];
			break;
			case "50":
				$placeProps["min_order"] = (int)$arProperties['VALUE'];
			break;
			case "53":
				$placeProps["work_time"] = $arProperties['VALUE'];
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
				$placeProps["open_hour"] = (int)$arProperties['VALUE'];
			break;
			case "88":
				$placeProps["close_hour"] = (int)$arProperties['VALUE'];
			break;
			case "90":
				$placeProps["footnote"] = $arProperties['VALUE'];
			break;
			case "92":
				$output_days[] = $arProperties;
			break;
			case "98":
				if ($arProperties['VALUE'])	$placeProps["card_payment"] = 1;
			break;	
			case "109":
				if ($arProperties['VALUE'])	$placeProps["courier_payment"] = 1;
			break;
			case "110":
				if ($arProperties['VALUE'])	$placeProps["sber_payment"] = 1;
			case "112":
				$placeProps["delivery_time"] = $arProperties['VALUE'];
				$placeProps["delivery_time_average"] = CPlace::getDeliveryTimeAverage($placeProps["delivery_time"]);
				break;
			case "114":
				if (strlen($arProperties['VALUE']) == 10) {
					$premiumFrom = DateTime::createFromFormat("Y-m-d", $arProperties['VALUE']);
					$premiumFrom->setTime(0, 0);
				}
			case "115":
				if (strlen($arProperties['VALUE']) == 10) {
					$premiumFor = DateTime::createFromFormat("Y-m-d", $arProperties['VALUE']);
					$premiumFor->setTime(0, 0);
					$premiumFor->modify('+1 day');
				}
			break;
		}	
	}
	
	$placeProps["output_day"] = false;
	foreach ($output_days as $date) {
		if ($date["VALUE"] == date("Y-m-d")) $placeProps["output_day"] = 1;
	}
	
	$placeProps["type"] 	= substr($placeProps["type"],0,-1);
	$placeProps["kitchens"] = substr($placeProps["kitchens"],0,-2);
	
	$placeProps["premium"] = false;
	if (!empty($premiumFrom) && !empty($premiumFor)) {
		$currentDate = new DateTime();
		$placeProps["premium"] = ($premiumFrom < $currentDate && $currentDate < $premiumFor);
	}
	
	if ($soon != "32") {
		$logoArr = CFile::ResizeImageGet($logoId, Array('width'=>298, 'height'=>264), BX_RESIZE_IMAGE_EXACT, true);
		$placeProps["logo"] = $logoArr["src"];
		return $placeProps;
	} else {
		return false;
	}
}


?>