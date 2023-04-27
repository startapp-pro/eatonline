<?
function dump($var, $die = false, $all = false) {
	global $USER;
	if( ($USER->GetID() == 1) || ($all == true)) {
	?>
		<font style=В»text-align: left; font-size: 10px;В»><pre><?var_dump($var)?></pre></font><br>
	<?	}
	if($die)
	{
	die;
	}
}

function writeToLog ($tag, $string) {
	define("LOG_FILENAME", $_SERVER["DOCUMENT_ROOT"]."/log.txt");
	AddMessage2Log($string, $tag);
}

function writeToOperatorLog ($tag, $string) {
	define("LOG_FILENAME", $_SERVER["DOCUMENT_ROOT"]."/operator_log");
	AddMessage2Log($string, $tag);
}

function utf ($string){
	$string = iconv('WINDOWS-1251', 'UTF-8', $string);
	return $string;
}

function win ($string){
	$string = iconv('UTF-8', 'WINDOWS-1251', $string);
	return $string;
}

function cropImage($imageID, $width, $height, $proportional = false) {
	$IMAGE = CFile::ResizeImageGet($imageID, 
                Array('width'=>$width, 'height'=>$height), 
                ($proportional) ? BX_RESIZE_IMAGE_PROPORTIONAL : BX_RESIZE_IMAGE_EXACT, true);
	return $IMAGE["src"];
	//return file_get_contents("http://eatonline.ru/img_resizer.php?image_id=$imageID&width=$width&height=$height&proportional=$proportional");
}

function convertPNGurlToBase64 ($url) {
	return "data:image/png;base64,".base64_encode(file_get_contents($_SERVER["DOCUMENT_ROOT"].$url));
}

function getSessionHash() {
	$userAgent = getallheaders()["User-Agent"];
	return md5(serialize($userAgent));
}

function getPasswordHash($userID) {
	$rsUser = CUser::GetByID($userID);
	$arUser = $rsUser->Fetch();
	if (!$arUser["ID"]) {
		return "false";
	} else {
		global $DB;
		$strSql = "SELECT STORED_HASH FROM b_user_stored_auth WHERE USER_ID = ".$userID;
		$res = $DB->Query($strSql);
		$arr = $res->GetNext();
		return $arr["STORED_HASH"];
	}
	
}

function getUserInfo() {
	global $USER;
	$rsUser = CUser::GetByID(CUser::GetID());
	return $rsUser->Fetch();
}

function drawSVG($svgName) {
	$pathToFile = $_SERVER['DOCUMENT_ROOT']."/include/svg/".$svgName;
	if (file_exists($pathToFile)) {
	    $GetContentFile = file_get_contents($pathToFile);
	    echo $GetContentFile;
	}
}

function allSvgMarkers() {
	CModule::IncludeModule('iblock');
	$markersMap;
	$baseMarkers = CIBlockElement::GetList(Array(), Array('IBLOCK_ID'=> 11, 'ACTIVE'=>'Y'), false, false, Array("ID", "PROPERTY_SVG"));
	while($ob = $baseMarkers->GetNextElement()) {
		$marker = $ob->GetFields();
		$markersMap[$marker["ID"]] = CFile::GetPath($marker["PROPERTY_SVG_VALUE"]);
	}
	return $markersMap;
}

function elementActive ($elementID) {
	if(!CModule::IncludeModule("iblock"))
		return false;
	$res = CIBlockElement::GetByID($elementID);
	if($ar_res = $res->GetNext()) {
		if ($ar_res["ACTIVE"] == "Y")
			return true;
		else 
			return false;
	} else 
		return false;
}


function getElementIblock ($id) {
	CModule::IncludeModule('iblock');
	$res = CIBlockElement::GetByID($id);
	if($ar_res = $res->GetNext()) return $ar_res["IBLOCK_ID"];
	else return false;
}

function getElementIDbyName($name) {
	CModule::IncludeModule('iblock');
	$arFilter = array('NAME' => $name, 'ACTIVE' => 'Y');
	$res = CIBlockElement::GetList(array(), $arFilter, false, false, array('ID'));
	if($element = $res->GetNext()) {
		return $element["ID"];
	}
	return false;
}

function getElementNameById($id) {
	global $DB;
	$q = "SELECT NAME FROM b_iblock_element WHERE ID = ".$id;	
	$res = $DB->Query($q);
	$row = $res->Fetch();
	return $row["NAME"];
}

function getPropertyNameByID($id){
	global $DB;
	$q = "SELECT VALUE FROM b_iblock_property_enum WHERE ID = ".$id;	
	$res = $DB->Query($q);
	$row = $res->Fetch();
	return $row["VALUE"];
}

function checkForBan($clientPhone) {   // находится ли пользователь в черном списке
	CModule::IncludeModule("iblock");
	$banned = false;
	$clientPhone = trimTelephone($clientPhone);
	$blackListPhones = CIBlockElement::GetList(Array(), Array('IBLOCK_ID'=> 12, 'ACTIVE'=>'Y'), false, false, Array("NAME"));
	while($ob = $blackListPhones->GetNextElement()) {
		$arrPhone = $ob->GetFields();
		$phone = trimTelephone($arrPhone["NAME"]);
		if ($clientPhone == $phone) $banned = true;
	}
	return $banned;
}

function markerByID($ID, $size){
	$res = CIBlockElement::GetByID($ID);
	$iconSize = 44;
	if ($size) {
		$iconSize = $size;
	}
	if($ar_res = $res->GetNext()) { 
		$image = CFile::ResizeImageGet($ar_res["DETAIL_PICTURE"], Array('width'=>$iconSize, 'height'=>$iconSize), BX_RESIZE_IMAGE_EXACT, false);
		return $image["src"];
	}
}

function trimTelephone($tele) {
	$tele = @ trim ($tele);
	$tele = str_replace(' ','',$tele);
	$tele = str_replace('/\s/','',$tele);
	$tele = str_replace('(','',$tele);
	$tele = str_replace(')','',$tele);
	$tele = str_replace('-','',$tele);
	$tele = str_replace('+','',$tele);
	return substr_replace($tele, "7", 0, 1);
}

function formatTelephone($phone) {
	$phone = substr_replace($phone, "+", 0, 0);
	$phone = substr_replace($phone, " (", 2, 0);
	$phone = substr_replace($phone, ") ", 7, 0);
	$phone = substr_replace($phone, "-", 12, 0);
	$phone = substr_replace($phone, "-", 15, 0);
	return $phone;
}

function randomPassword($length = 8, $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') {
    return substr(str_shuffle($chars), 0, $length);
}

function createUser($phone, $name) {
	$phone = trimTelephone($phone);
	$formattedPhone = formatTelephone($phone);
	$password = randomPassword();
	$rsUser = CUser::GetByLogin($phone);
	$arUser = $rsUser->Fetch();
	
	if (!$arUser) {
		
		$user = new CUser;
		$arFields = Array(
		  "NAME"     		  => $name,
		  "EMAIL"             => $phone."@eatonline.ru",
		  "LOGIN"             => $phone,
		  "LID"               => "ru",
		  "ACTIVE"            => "Y",
		  "GROUP_ID"          => array("GROUP_ID" => 5),
		  "PASSWORD"          => $password,
		  "CONFIRM_PASSWORD"  => $password,
		  "PERSONAL_MOBILE"    => $formattedPhone,
		);

		$ID = $user->Add($arFields);

		if (intval($ID) > 0) {
			$arFields = Array("GROUP_ID" => array("GROUP_ID" => 5));
			$user->Update($ID, $arFields);
			return "created";
		} else {
			return "failed";
		}
		
	} else {
		return "already";
	}
	
}
 


function getParentSection($ID) {
	$res = CIBlockSection::GetByID($ID);
	if($ar_res = $res->GetNext())
		return $ar_res['IBLOCK_SECTION_ID'];
}


function getElementSection($ID) {
	if(CModule::IncludeModule("iblock")){
		$res = CIBlockElement::GetByID($ID);
		if($arRes = $res->Fetch()) {
			$res = CIBlockSection::GetByID($arRes["IBLOCK_SECTION_ID"]);
			if($arRes = $res->Fetch()) {
				return $arRes;
			}
		}
	}
}


function iblockNameByID ($id){
	global $DB;
	$q = "SELECT NAME FROM b_iblock_element WHERE ID = ".$id;	
	$res = $DB->Query($q);
	$row = $res->Fetch();
	return $row["NAME"];
}


function generateToken() {
	$chars = 'abdefhiknrstyzABDEFGHKNQRSTYZ23456789';
	$numChars = strlen($chars);
	$string = '';
	for ($i = 0; $i < 16; $i++) {
		$string .= substr($chars, rand(1, $numChars) - 1, 1);
	}
	return $string;
}


function setPageTitle ($title) {
	global $APPLICATION;
	$APPLICATION->SetTitle($title." - EATonline.ru");
}

function getOperatorPhone ($formatted = false) {
	$phone = COption::GetOptionString("askaron.settings", "UF_OPERATOR_PHONE");
	if ($formatted) {
		return formatTelephone($phone);
	} else {
		return $phone;
	}
}

function getAdminPhone ($formatted = false) {
	$phone = COption::GetOptionString("askaron.settings", "UF_ADMIN_PHONE");
	if ($formatted) {
		return formatTelephone($phone);
	} else {
		return $phone;
	}
}

?>