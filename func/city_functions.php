<?
function cityNameByIP() {
	
	$url = 'http://ipgeobase.ru:7020/geo?ip='.$_SERVER['REMOTE_ADDR'];
	$ch = curl_init(); 
	curl_setopt($ch, CURLOPT_HEADER, 0); 
	curl_setopt($ch, CURLOPT_TIMEOUT, 1); 
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
	curl_setopt($ch, CURLOPT_URL, $url); 
	$result = curl_exec($ch); 
	curl_close($ch); 

	preg_match('/<city(.*)?>(.*)?<\/city>/', $result, $city);
	return $city[2];
}

function saveCity ($cityCode) {
	//$_SESSION['CITY_CODE'] = $cityCode;
	global $APPLICATION;
	$APPLICATION->set_cookie("CITY_CODE", $cityCode, time()+60*60*24*30*12*2, "", $_SERVER['HTTP_HOST']);
}

function saveDistrict ($districtCode) {
	//$_SESSION['DISTRICT_CODE'] = $districtCode;
	global $APPLICATION;
	$APPLICATION->set_cookie("DISTRICT_CODE", $districtCode, time()+60*60*24*30*12*2, "", $_SERVER['HTTP_HOST']);
}


function getSavedCity() {
	global $APPLICATION;
	$CITY_CODE = $APPLICATION->get_cookie("CITY_CODE");
	//if (!$CITY_CODE) $CITY_CODE = $_SESSION['CITY_CODE'];
	return $CITY_CODE;
}

function getSavedDistrict() {
	global $APPLICATION;
	$DISTRICT_CODE = $APPLICATION->get_cookie("DISTRICT_CODE");
	//if (!$DISTRICT_CODE) $DISTRICT_CODE = $_SESSION['DISTRICT_CODE'];
	return $DISTRICT_CODE;
}

function cityIDbyURL() {

	CModule::IncludeModule('iblock');
	$domains = explode(".", $_SERVER["SERVER_NAME"]);
	if (count($domains) > 2) {
		$cityCode = $domains[0];
		saveCity($cityCode);
	} else {
		$cityCode = getSavedCity();
		if (!$cityCode) {
			$cityCode = "anapa";
			// $ipCity = cityNameByIP();
            $ipCity = NULL;
			saveDistrict(false);
			$rs = CIBlockSection::GetList(
			   array('SECTION'=>'ASC'),
			   array('IBLOCK_ID'=>5),
			   false,
			   Array("CODE", "NAME"),
			   false
			);
			while($ar_result = $rs->GetNext()) {
				if ($ipCity == $ar_result["NAME"]){
					$cityCode = $ar_result["CODE"];
				}
			}
		}
	}
	
	$rs = CIBlockSection::GetList(array('SECTION'=>'ASC'), array('IBLOCK_ID' => 5, 'CODE' => $cityCode), false, Array(), false);
	if ($ar_result = $rs->GetNext()) {
		$cityID = $ar_result["ID"];
	}

	$code = false;
	
	if ($_REQUEST["district"]) {
		$code = $_REQUEST["district"];
		saveDistrict($code);
	} else {
		global $APPLICATION;
		if ($APPLICATION->GetCurPage(false) == SITE_DIR/* || $APPLICATION->GetCurPage(false) == "/mob/"*/) {
			saveDistrict(false); // clear district if main page
		} else {
			$getSavedDistrict = getSavedDistrict();
			if ($getSavedDistrict) {
				$code = $getSavedDistrict;
			}
		}
	}
	
	if ($code) {
		//writeToLog ("district code", $code);
		$rs = CIBlockSection::GetList(array('SECTION'=>'ASC'), array('IBLOCK_ID' => 5, 'CODE' => $code), false, Array(), false);
		if ($ar_result = $rs->GetNext()) {
			$districtCityID = $ar_result["IBLOCK_SECTION_ID"];
			$districtID = $ar_result["ID"];

			if ($cityID == $districtCityID) {
				$cityID = $districtID;
			}
		}
	}
	
	return $cityID;
}


function cityName($id) {
	if(CModule::IncludeModule("iblock")) {
		$res = CIBlockSection::GetByID($id);
		if($ar_res = $res->GetNext()) {
			//dump($ar_res);
			if ($ar_res["DEPTH_LEVEL"] > 1) {
				$res2 = CIBlockSection::GetByID($ar_res["IBLOCK_SECTION_ID"]);
				if($par_res = $res2->GetNext())
					$name = $par_res["EXTERNAL_ID"].", ".$ar_res["NAME"];
			} else {
				$name = $ar_res["EXTERNAL_ID"];
			}
		}
		return $name;
	}
}

function citiesInfo() {
	$CITIES;
	if(CModule::IncludeModule("iblock")) {
		$bxCities = CIBlockSection::GetList(Array(), array('IBLOCK_ID' => 5), false, Array("UF_CITY_COORDINATES"));
		while ($arSection = $bxCities->Fetch()) {
			//dump($arSection);

			$CITIES[$arSection["ID"]]["NAME"] = $arSection["NAME"];
			$mapCoordinates = explode(",", $arSection["UF_CITY_COORDINATES"]);
			if (count($mapCoordinates) == 3) {
				$CITIES[$arSection["ID"]]["LAT"] = $mapCoordinates[0];
				$CITIES[$arSection["ID"]]["LON"] = $mapCoordinates[1];
				$CITIES[$arSection["ID"]]["ZOOM"] = $mapCoordinates[2];
			}
		}
		return $CITIES;
	}
}

function cityNameMob($id) {
	if(CModule::IncludeModule("iblock")) {
		$res = CIBlockSection::GetByID($id);
		if($ar_res = $res->GetNext()) {
			//dump($ar_res);
			if ($ar_res["DEPTH_LEVEL"] > 1) {
				$res2 = CIBlockSection::GetByID($ar_res["IBLOCK_SECTION_ID"]);
				if($par_res = $res2->GetNext())
					$name["parent"] = $par_res["NAME"];
					$name["child"] = $ar_res["NAME"];
			} else {
				$name["parent"] = $ar_res["NAME"];
			}
		}
		return $name;
	}
}

function setCity ($city) {
	$_SESSION['CITY_ID']=$city;
	global $APPLICATION;
	$APPLICATION->set_cookie("CITY_ID", $city, time()+60*60*24*30*12*2, "", $_SERVER['HTTP_HOST']);
	//die(cityName($city));
}

function clearCity() {
	$_SESSION['CITY_ID'] = false;
	global $APPLICATION;
	$APPLICATION->set_cookie("CITY_ID", false, time()+60*60*24*30*12*2, "", $_SERVER['HTTP_HOST']);
}

function currentCity() {
	/*global $APPLICATION;
	$CITY_ID = $APPLICATION->get_cookie("CITY_ID");
	if (!$CITY_ID) $CITY_ID = $_SESSION['CITY_ID'];
	if (!$CITY_ID) $CITY_ID = 17;*/
	return cityIDbyURL();
}

function citySetted() {
	global $APPLICATION;
	if ($APPLICATION->get_cookie("CITY_CODE") || $APPLICATION->get_cookie("CITY_ID")) 
		return true;
	else 
		return false;
}


function numberOfPlacesInCity($cityId) {
	$arFilter = array(
		'IBLOCK_ID' => 5,
		'SECTION_ID' => $cityId,
		'ACTIVE' => 'Y'/*,
		'PROPERTY_PLACE_COMINGSOON' => false,*/
	);
	$dbItems = CIBlockElement::GetList(array(), $arFilter, false, false, array());
	$dCount = 0;
	while($arItem = $dbItems->Fetch()) {
		$dCount ++;
	}
	return $dCount;
}

function numberOfPlacesInCityWithoutSoon($cityId) {
	$arFilter = array(
		'IBLOCK_ID' => 5,
		'SECTION_ID' => $cityId,
		'ACTIVE' => 'Y',
		'PROPERTY_PLACE_COMINGSOON' => false,
	);
	$dbItems = CIBlockElement::GetList(array(), $arFilter, false, false, array());
	$dCount = 0;
	while($arItem = $dbItems->Fetch()) {
		$dCount ++;
	}
	return $dCount;
}

function checkTextForCityBelonging($text) {
	if (strpos($text, '{') !== false) {
		try {
			$texts = json_decode(iconv('WINDOWS-1251', 'UTF-8', $text), true);
		} catch (Exception $e) {
			//dump($e);
		}
		//dump($texts);
		$curCity = cityNameMob($GLOBALS["CURRENT_CITY"]);
		$text = "";
		$childCityKey = iconv('WINDOWS-1251', 'UTF-8', $curCity["child"]);
		$parentCityKey = iconv('WINDOWS-1251', 'UTF-8', $curCity["parent"]);

		$text = $texts[$childCityKey] or $text = $texts[$parentCityKey];
		
		$text = iconv('UTF-8', 'WINDOWS-1251', $text);
	} 
	return $text;	
}

function trimCityName ($placeName) {
	$placeName = preg_replace("/\\[.+\\]/m","",$placeName);
	if (substr($placeName, -1) == " ") {
		$placeName = substr($placeName, 0, -1);
	}
	return $placeName;	
}	


function cityOfPlace ($id){
	global $DB;
	$q = "SELECT IBLOCK_SECTION_ID FROM b_iblock_element WHERE ID = ".$id;	
	$res = $DB->Query($q);
	$row = $res->Fetch();
	return $row["IBLOCK_SECTION_ID"];
}


function currentCityActions() {
	$currentCity = currentCity();
	$actions = array();
	foreach(allActions() as $action) {
		$actionCityID = cityOfPlace($action["place"]);
		if ($actionCityID == $currentCity) {
			$actions[$action["place"]] = $action;
		}
	}
	return $actions;
}

?>