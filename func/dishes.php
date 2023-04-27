<?
function getDishPrice($id){
	global $DB;
	$q = "SELECT PRICE FROM b_catalog_price WHERE PRODUCT_ID = ".$id;
	$res = $DB->Query($q);
	$row = $res->Fetch();	
	return substr($row["PRICE"],0,-3);
}

function getDishWeight($id){
	global $DB;
	$q = "SELECT WEIGHT FROM b_catalog_product WHERE ID = ".$id;
	$res = $DB->Query($q);
	$row = $res->Fetch();	
	return $row["WEIGHT"];
}

function dishWeightUnits ($dishID) {
	$db_props = CIBlockElement::GetProperty(4, $dishID, false, false, Array("CODE"=>"DISH_BY_UNITS"));
	if($arEl = $db_props->GetNext()) {
		if ($arEl["VALUE"]) {
			return $arEl["VALUE_ENUM"];
		}
	}
	return "ãð.";
}

function numberOfDishes($placeId, $dType) {
	$sect = CIBlockSection::GetList(
			Array(), 
			Array(
				'IBLOCK_ID'=> 4, 
				'ID'=> $dType,
				'ACTIVE'     => 'Y',
                /*'CNT_ACTIVE' => 'Y',*/
				'PROPERTY' => array("DISH_PLACE"=>$placeId)
			), 
			true, 
			array('NAME')
		);
	while($el = $sect->Fetch()):
		$count += $el["ELEMENT_CNT"];
	endwhile;
	return $count;
}

function numberOfDishesInCity($cityId, $dType) {
	$arFilter = array(
		'IBLOCK_ID' => 5,
		'SECTION_ID' => $cityId,
		'ACTIVE' => 'Y',
	);
	$arItems = array();
	$dbItems = CIBlockElement::GetList(array(), $arFilter, false, false, array());
	$dCount = 0;
	while($arItem = $dbItems->Fetch()) {
		$dCount += numberOfDishes($arItem["ID"], $dType);
	}
	return $dCount;
}


function getDtypeName($ID) {
	CModule::IncludeModule("iblock");
	$res = CIBlockSection::GetByID($ID);
	if($ar_res = $res->GetNext()) 
		return $ar_res["NAME"];
}

function getDtypeSeoTitle($ID) {
	/*$res = CIBlockSection::GetByID($ID);
	if($ar_res = $res->GetNext()) {
		
	}*/
	$ipropValues = new \Bitrix\Iblock\InheritedProperty\SectionValues(4, $ID);
	$seoValues = $ipropValues->getValues();
	return $seoValues["SECTION_META_TITLE"];
}


function searchDishes ($searchString) {
	$resultPlaces = Array();
	/*$dishesRes = CIBlockElement::GetList(Array("SORT"=>"RAND"), 
	                                     Array('IBLOCK_ID' => 4, 'ACTIVE' => 'Y', '%NAME' => $searchString), 
	                                     false, 
	                                     Array("nTopCount" => 20), 
	                                     Array("ID", "NAME", "DETAIL_TEXT", "DETAIL_PICTURE", "CATALOG_PRICE_1", "CATALOG_GROUP_1", "PROPERTY_DISH_DET_WEIGHT", "PROPERTY_DISH_BY_UNITS", "PROPERTY_DISH_PLACE"));

	$i = 0;
	while($ar = $dishesRes->GetNext()) {
		$dish["ID"] = $ar["ID"];
		$dish["NAME"] = $ar["NAME"];
	    $dish["DETAIL_PICTURE"] = $ar["DETAIL_PICTURE"];
	    $dish["PRICE"] = $ar["CATALOG_PRICE_1"];
	    $dish["WEIGTH"] = $ar["CATALOG_WEIGHT"];
	    $dish["OTHER_UNITS"] = $ar["PROPERTY_DISH_BY_UNITS_VALUE"];
	    $dish["DET_WEIGHT"] = $ar["PROPERTY_DISH_DET_WEIGHT_VALUE"];
	    $dish["DESCRIPTION"] = $ar["DETAIL_TEXT"];

	    if (count($resultPlaces[$ar["PROPERTY_DISH_PLACE_VALUE"]]["DISHES"]) < 10) {
	    	$resultPlaces[$ar["PROPERTY_DISH_PLACE_VALUE"]]["DISHES"][] = $dish;
	    }

	    $i++;
	}

	foreach ($resultPlaces as $key => $value) {

		$yes = iconv('UTF-8', 'WINDOWS-1251', "Ð´Ð°");
		$placeRes = CIBlockElement::GetList(Array(), 
								   Array("IBLOCK_ID" => 5, "ID" => $key, "SECTION_ID" => currentCity(), 'ACTIVE' => 'Y', "!PROPERTY_PLACE_COMINGSOON_VALUE" => $yes),
								   false,
								   false,
								   Array("NAME", 
								   	"DETAIL_PAGE_URL",
								   	"PROPERTY_PLACE_LOGO",
								   	"PROPERTY_PLACE_TYPE", 
								   	"PROPERTY_PLACE_ADRESS", 
								   	"PROPERTY_PLACE_MIN_ORDER", 
								   	"PROPERTY_PLACE_FREE_DELIVERY_FROM", 
								   	"PROPERTY_PLACE_DELIVERY_PRICE", 
								   	"PROPERTY_PLACE_WORK_TIME_TEXT", 
								   	"PROPERTY_PLACE_CLOSE_HOUR", 
								   	"PROPERTY_PLACE_OPEN_HOUR", 
								   	"PROPERTY_PLACE_ZONES_INFO", 
								   	"PROPERTY_PLACE_OUTPUTS", 
								   	"PROPERTY_PLACE_ACQUIRING", 
								   	"PROPERTY_PLACE_DELIVERY_INFO", 
								   	"PROPERTY_PLACE_DELIVERY", 
								   	"PROPERTY_PLACE_TAKEAWAY", 
								   	"PROPERTY_PLACE_INTERRIORS"));
		if ($ob = $placeRes->GetNext()){

		    $value["PLACE_INFO"] = $ob;
		    while ($else = $placeRes->GetNext()){
		    	if (strpos($value["PLACE_INFO"]["PROPERTY_PLACE_TYPE_VALUE"], $else["PROPERTY_PLACE_TYPE_VALUE"]) === false)
		    		$value["PLACE_INFO"]["PROPERTY_PLACE_TYPE_VALUE"] .= "-".$else["PROPERTY_PLACE_TYPE_VALUE"];
		    } 
		    $resultPlaces[$key] = $value;
		} else {
			unset($resultPlaces[$key]);
		}
	}

	//dump($resultPlaces);*/

	return $resultPlaces;
}


?>