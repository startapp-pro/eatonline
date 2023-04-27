<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
include ("functions/global.php");
include ("functions/for_auth.php");
CModule::IncludeModule("iblock");
global $USER;


switch ($_REQUEST["action"]){
	
case "register":

	$rsUser = CUser::GetByLogin(trimTelephone($_REQUEST['phone']));
	$arUser = $rsUser->Fetch();

	if ($arUser) {
		die ('{"result":"fail", "reason":"login busy"}');
	} else {
		
		if ($_REQUEST["role"] == "place") {
			$roleID = 8;
		} elseif ($_REQUEST["role"] == "client") {
			$roleID = 5;
		} else {
			die ('{"result":"fail", "reason":"unknown role"}');
		}
		
		$user = new CUser;
		$arFields = Array(
		  //"LAST_NAME"         => "",
		  "NAME"     		  => toWIN($_REQUEST['name']),
		  "EMAIL"             => trimTelephone($_REQUEST['phone'])."@eatonline.ru",
		  "LOGIN"             => trimTelephone($_REQUEST['phone']),
		  "LID"               => "ru",
		  "ACTIVE"            => "Y",
		  "GROUP_ID"          => array("GROUP_ID" => $roleID),
		  "PASSWORD"          => $_REQUEST['password'],
		  "CONFIRM_PASSWORD"  => $_REQUEST['password'],
		  "PERSONAL_PHOTO"    => false,
		  "PERSONAL_MOBILE"    => $_REQUEST['phone']
		);

		$ID = $user->Add($arFields);

		if (intval($ID) > 0) {
			$arFields = Array("GROUP_ID" => array("GROUP_ID" => $roleID));
			$user->Update($ID, $arFields);
			$USER = new CUser;
			$USER->Login(trimTelephone($_REQUEST["phone"]), $_REQUEST["password"], "Y", "Y");

			die ('{"result":"success", "hash":"'.getPasswordHash($USER->GetID()).'", "id":"'.$USER->GetID().'"}');
		} else {
			die ('{"result":"fail", "reason":"empty id"}');
		}
	}

	break;
	
case "restore":

	$rsUser = CUser::GetByLogin(trimTelephone($_REQUEST['phone']));
	$arUser = $rsUser->Fetch();

	if ($arUser) {
		$tempPassword = randomPassword();
		
		$fields = Array();
		$fields["PASSWORD"] = $tempPassword;
		$fields["CONFIRM_PASSWORD"] = $tempPassword;
		
		$user = new CUser;
		//$user->Update($arUser["ID"], $fields);
		
		$resendTime = checkResendTime($_REQUEST['phone']);
		echo $resendTime;
		
		die ('{"result":"success", "new_password":"'.$tempPassword.'"}');
	} else {
		die ('{"result":"fail", "reason":"not registered"}');
	}
	
	break;

case "authorise":
	
	if (!is_object($USER)) 
		$USER = new CUser;
	
	if ($_REQUEST["password"]) {
		$arAuthResult = $USER->Login(trimTelephone($_REQUEST["phone"]), $_REQUEST["password"], "Y", "Y");
		($userID = $USER->GetID()) or die ('{"result":"fail", "reason":"not authorised"}');
		$hash = getPasswordHash($userID);
	} elseif ($_REQUEST["hash"]) {
		$arAuthResult = $USER->LoginByHash(trimTelephone($_REQUEST["phone"]), $_REQUEST["hash"]);
	} else {
		$arAuthResult = false;
	}
	
	$APPLICATION->arAuthResult = $arAuthResult;

	if (in_array(1, $USER->GetUserGroupArray())) {
		$role = "admin";
	} elseif (in_array(6, $USER->GetUserGroupArray())) {
		$role = "operator";
	} elseif (in_array(8, $USER->GetUserGroupArray())) {
		$role = "place";
	} elseif (in_array(5, $USER->GetUserGroupArray())) {
		$role = "client";
	} else {
		die ('{"result":"fail", "reason":"unknown role"}');
	}
	
	if ($arAuthResult === true) {
		die ('{"result":"success", "hash":"'.$hash.'", "id":"'.$USER->GetID().'", "first_name":"'.toUTF($USER->GetParam("FIRST_NAME")).'", "role":"'.$role.'"}');
	} else {
		die ('{"result":"fail", "reason":"not authorised"}');
	}
	
	break;

case "update":
	
	($userID = $USER->GetID()) or die ('{"status":"not_authorised"}');
	$fields = Array();
	$hash = "";
	
	if ($_REQUEST["new_password"]) {
		$fields["PASSWORD"] = $_REQUEST["new_password"];
		$fields["CONFIRM_PASSWORD"] = $_REQUEST["new_password"];
	} else {
		die ('{"result":"fail", "reason":"no password"}');
	}
	
	$USER->Update($userID, $fields);
	
	if ($_REQUEST["new_password"]) {
		$USER->Login($USER->GetLogin(), $_REQUEST["new_password"], "Y", "Y");
		$hash = getPasswordHash($userID);
	} else {
		die ('{"result":"fail", "reason":"no password"}');
	}
	die ('{"result":"success", "hash":"'.$hash.'"}');
	break;

case "role":
	if (in_array(1, $USER->GetUserGroupArray())) {
		die ('{"result":"admin"}');
	} elseif (in_array(6, $USER->GetUserGroupArray())) {
		die ('{"result":"operator"}');
	} elseif (in_array(8, $USER->GetUserGroupArray())) {
		die ('{"result":"place"}');
	} elseif (in_array(5, $USER->GetUserGroupArray())) {
		die ('{"result":"client"}');
	} else {
		die ('{"result":"not_authorised"}');
	}
	break;
	
case "logout":
	$USER->Logout();
	die ('{"result":"success"}');
	break;
	
default:
	die ('{"result":"fail", "reason":"no action"}');
	break;
}	


?>