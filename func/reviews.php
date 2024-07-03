<?
function createReview($orderId, $placeId, $text, $positive = true) {
	global $USER;
	CModule::IncludeModule("iblock");
	CModule::IncludeModule('sale');
	
	$el = new CIBlockElement;
	$PROP = array();
	$PROP[117] = $placeId; 
	$PROP[118] = $positive ? 71 : 72;
	$arOrder = CSaleOrder::GetByID($orderId);
	$PROP[119] = ucwords($arOrder["USER_NAME"]);
	$recordArray = Array(
		"MODIFIED_BY"    => $USER->GetID(),     
		"IBLOCK_SECTION_ID" => false,
		"IBLOCK_ID"      => 15,
		"PROPERTY_VALUES"=> array(),
		"NAME"           => $orderId,
		"ACTIVE"         => "Y",
		"PREVIEW_TEXT"    => getOrderItemsText($orderId),
		"DETAIL_TEXT"    => win($text),
		"PROPERTY_VALUES" => $PROP
	);
	if($RECORD_ID = $el->Add($recordArray)) {
		return json_encode(Array("result" => "added"));
	} else {
		return json_encode(Array("result" => "failed"));
	}
}

function getLastReviews() {
	$props = Array("NAME", "PREVIEW_TEXT", "DETAIL_TEXT", "PROPERTY_REVIEW_RATE", "PROPERTY_REVIEW_AUTHOR", "PROPERTY_REVIEW_PLACE");
	$res = CIBlockElement::GetList(Array(), Array('IBLOCK_ID' => 15), false, false, $props);
	$reviews = Array();
	while($reviewData = $res->Fetch()) {
		$review = Array();
		$review["dishes"] = utf($reviewData["PREVIEW_TEXT"]);
		$review["text"] = utf($reviewData["DETAIL_TEXT"]);
		$review["like"] = $reviewData["PROPERTY_REVIEW_RATE_VALUE"] == "like";
		$review["name"] = utf($reviewData["PROPERTY_REVIEW_AUTHOR_VALUE"]);
		$review["place"] = (int)$reviewData["PROPERTY_REVIEW_PLACE_VALUE"];
		$reviews[] = $review;	
	}
	return $reviews;
}

function getAllReviews($locationId) {
	$props = Array("ID", "NAME", "PREVIEW_TEXT", "DETAIL_TEXT", "PROPERTY_REVIEW_RATE", "PROPERTY_REVIEW_AUTHOR", "PROPERTY_REVIEW_PLACE", "CREATED_DATE");
	$res = CIBlockElement::GetList(Array(), Array('IBLOCK_ID' => 15), false, false, $props);
	$reviews = Array();
	while($reviewData = $res->Fetch()) {
		$placeId = (int)$reviewData["PROPERTY_REVIEW_PLACE_VALUE"];
		$cityID = cityOfPlace($placeId);
		if ($cityID == $locationId) {
			$review = Array();
			$review["id"] = (int)$reviewData["ID"];
			$review["text"] = utf($reviewData["DETAIL_TEXT"]);
			$review["rate"] = (int)$reviewData["PROPERTY_REVIEW_RATE_VALUE"];
			$review["name"] = utf($reviewData["PROPERTY_REVIEW_AUTHOR_VALUE"]);
			$review["place"] = $placeId;
			$review["date"] = $reviewData["CREATED_DATE"];
			$reviews[] = $review;
		}	
	}
	return $reviews;
}

function getPlaceReviews($placeId) {
	$props = Array("NAME", "PREVIEW_TEXT", "DETAIL_TEXT", "PROPERTY_REVIEW_RATE", "PROPERTY_REVIEW_AUTHOR");
	$res = CIBlockElement::GetList(Array(), Array('IBLOCK_ID' => 15, 'PROPERTY_REVIEW_PLACE' => $placeId), false, false, $props);
	$reviews = Array();
	while($reviewData = $res->Fetch()) {
		$review = Array();
		$review["dishes"] = utf($reviewData["PREVIEW_TEXT"]);
		$review["text"] = utf($reviewData["DETAIL_TEXT"]);
		$review["like"] = $reviewData["PROPERTY_REVIEW_RATE_VALUE"] == "like";
		$review["name"] = utf($reviewData["PROPERTY_REVIEW_AUTHOR_VALUE"]);
		$reviews[] = $review;	
	}
	return $reviews;
}

?>