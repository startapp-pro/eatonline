<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
include ("functions/global.php");
CModule::IncludeModule("iblock");

switch ($_REQUEST["req"]){	
case "register":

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
	$rec_name = toWIN("Новое устройство");
	
	$recordArray = Array(
	  "MODIFIED_BY"    => $deviceUser,     
	  "IBLOCK_SECTION_ID" => $deviceSection,
	  "IBLOCK_ID"      => 13,
	  "PROPERTY_VALUES"=> $PROP,
	  "NAME"           => $rec_name,
	  "ACTIVE"         => "Y",
	  "DETAIL_TEXT"    => $_REQUEST['token'],
	  "PROPERTY_VALUES" => array(89 => $_REQUEST['location'])
	);
	
	echo "{\"record_id\": \"";
	if($RECORD_ID = $el->Add($recordArray))
	  echo $RECORD_ID;
	else
	  echo "0";
	echo "\" }";  
	  
	break;	
	
case "change_status":
	
	$el = new CIBlockElement;
	$propArray = Array("ACTIVE" => $_REQUEST['status']);
	
	if ($_REQUEST['name']) $propArray["NAME"] = toWIN($_REQUEST['name']);
	if ($_REQUEST['phone']) $propArray["NAME"] .=" - ".$_REQUEST['phone'];
	
	if ($res = $el->Update($_REQUEST['record_id'], $propArray)) {
		echo $res;
	}
	
	break;	

}	
?>