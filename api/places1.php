<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
CModule::IncludeModule("iblock");

switch ($_REQUEST["req"]){
case "list":
	$result = CIBlockElement::GetList(Array(), Array("IBLOCK_ID"=>5, "SECTION_ID"=>$_REQUEST["location"]), false, false, Array());
	$places = Array();
	while($ar_result = $result->GetNext()){
		$place = Array();
		$placeProperties = getPlaceProperties($ar_result["ID"]);
		if (($ar_result["ACTIVE"] == "Y") && ($placeProperties["soon"] != "32")) {
			$place["id"] = (int)$ar_result["ID"];
			$place["name"] = utf(trimCityName($ar_result["NAME"]));
			$place["type"] = utf($placeProperties["type"]);
			$place["about"] = utf($placeProperties["about"]);
			$place["kitchens"] = utf($placeProperties["kitchens"]);
			$place["address"] = utf($placeProperties["address"]);
			$place["dprice"] = $placeProperties["delivery_price"];
			$place["dfrom"] = $placeProperties["free_delivery_from"];
			$place["morder"] = $placeProperties["min_order"];
			$place["wtime"] = utf($placeProperties["work_time"]);
			$place["dtime"] = utf($placeProperties["delivery_time"]);
			$place["dta"] = (int)$placeProperties["delivery_time_average"];
			$place["ophour"] = $placeProperties["open_hour"];
			$place["clhour"] = $placeProperties["close_hour"];
			$place["logo"] = $placeProperties["logo"];
			$place["back"] = $placeProperties["background"];
			$place["dimage"] = $placeProperties["detail_image"];
			$place["coordinates"] = $placeProperties["xpos"]."|".$placeProperties["ypos"];
			$place["updated"] = (string)$placeProperties["last_update"];
			$place["output"] = boolval($placeProperties["output_day"]);
			$place["payment"] = boolval($placeProperties["card_payment"]);
			$place["sber"] = boolval($placeProperties["sber_payment"]);
			$place["cterminal"] = boolval($placeProperties["courier_payment"]);
			$place["footnote"] = utf($placeProperties["footnote"]);
			$place["premium"] = $placeProperties["premium"];
			$place["opened"] = $placeProperties["is_opened"];
			$places[] = $place;
		}
	}
	echo json_encode($places);
	break;
	case "zones":
		echo placeZonesJson($_REQUEST["place"]);
		break;
}	
?>