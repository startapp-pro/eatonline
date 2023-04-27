<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
include ("functions/global.php");
CModule::IncludeModule("iblock");

$recordID = false;
if (strlen($_REQUEST["token"]) > 0) {
	$devicesRes = CIBlockElement::GetList(Array(), Array('IBLOCK_ID'=> 13, 'DETAIL_TEXT' => $_REQUEST['token']), false, false, Array("ID"));
	if ($device = $devicesRes->GetNext()) {
		$recordID = $device["ID"];
	}
}

$result = "unknown";

switch ($_REQUEST["action"]){	
	case "subscribe":
		if (!$recordID) {
			$el = new CIBlockElement;
			$PROP = array();
			if ($_REQUEST['device'] == "android") {
				$deviceSection = 170;
				$deviceUser = 34;
			} elseif ($_REQUEST['device'] == "ios") {
				$deviceSection = 169;
				$deviceUser = 35;
			} else {
				$deviceSection = 222;
				$deviceUser = 260;
			}
			$recordArray = Array(
				"MODIFIED_BY"    => $deviceUser,     
				"IBLOCK_SECTION_ID" => $deviceSection,
				"IBLOCK_ID"      => 13,
				"PROPERTY_VALUES"=> array(),
				"NAME"           => "Mapi_2 ".$_REQUEST['device']." client",
				"ACTIVE"         => "Y",
				"DETAIL_TEXT"    => $_REQUEST['token'],
				"PROPERTY_VALUES" => array(89 => $_REQUEST['location'])
			);
			if($RECORD_ID = $el->Add($recordArray)) {
				$result = "subscribed";
			}
		} else {
			$result = "already";
		}	  
	break;	

	case "unsubscribe":

		if ($recordID) {
			if(CIBlockElement::Delete($recordID)) {
				$result = "unsubscribed";
			}
		}
		
	break;	
}

echo "{\"result\": \"".$result."\"}";
?>