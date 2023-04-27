<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 

if ($_REQUEST["phone"]) {
	if ($_REQUEST["code"]) {
		$result = checkCode($_REQUEST["phone"], $_REQUEST["code"]);
	} else {
		$result = sentCheckingCode($_REQUEST["phone"]);
	}
	echo json_encode($result);
} elseif ($_REQUEST["login"] && $_REQUEST["password"]) {
	
	global $USER;
	if (!is_object($USER)) $USER = new CUser;
	$arAuthResult = $USER->Login($_REQUEST["login"], $_REQUEST["password"], "Y", "Y");

	$APPLICATION->arAuthResult = $arAuthResult;
	if ($arAuthResult === true) {
		$hash = $USER->GetSessionHash();
		$role = "other";
		if (in_array(1, $USER->GetUserGroupArray())) {
			$role = "admin";
		} elseif (in_array(6, $USER->GetUserGroupArray())) {
			$role = "operator";
		} elseif (in_array(8, $USER->GetUserGroupArray())) {
			$role = "place";
		} elseif (in_array(5, $USER->GetUserGroupArray())) {
			$role = "client";
		}
		echo json_encode(Array("role" => $role, "hash" => $hash));
	} else {
		echo json_encode(Array("error" => utf($arAuthResult["MESSAGE"])));
	}
} else {
	echo json_encode(Array("error" => "unknown request"));
}



?>