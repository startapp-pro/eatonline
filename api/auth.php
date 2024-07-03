<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
CModule::IncludeModule("iblock");

switch ($_REQUEST["req"]){
case "code":
	$result = sentCheckingCode($_REQUEST["phone"], $_REQUEST["debug"]);
	echo json_encode($result);
	break;
case "check_code":
	$result = checkCode($_REQUEST["phone"], $_REQUEST["code"]);
	if ($result["hash"]) {
		echo json_encode(Array(
			"hash" => $result["hash"],
			"user_id" => $result["userId"],
			"name" => $result["userName"],
			"email" => $result["email"]
		));
	} else {
		echo json_encode(Array("error" => $result["error"]));
	}
	break;
case "login":
	$result = loginByHash($_REQUEST["phone"], $_REQUEST["hash"]);
	if ($result === true) {
		echo json_encode(Array("result" => "success"));
	} else {
		echo json_encode(Array("error" => utf($result["MESSAGE"])));
	}
	break;
case "update_profile":
	$result = udateProfile($_REQUEST["hash"], $_REQUEST["name"], $_REQUEST["email"]);
	echo json_encode(Array("result" => "success"));
	break;
}	
?>