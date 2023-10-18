<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
CModule::IncludeModule("iblock");
CModule::IncludeModule('highloadblock');

switch ($_REQUEST["type"]){
case "settings": // old
	$settings["operator"] = getOperatorPhone();
	$settings["owner"] = getAdminPhone();
	$settings["hotline"] = "88002009113";
	
	$aboutPage = Array("name"=>"О нас", "path" => "/about", "endpoint" => "/config.php?type=about");
	$settings["info_pages"][] = $aboutPage;
	
	$cashbackPage = Array("name"=>"Кэшбэк от EATonline", "path" => "/cashback", "endpoint" => "/config.php?type=cashback");
	$settings["info_pages"][] = $cashbackPage;
	
	$agreementPage = Array("name"=>"Пользовательское соглашение", "path" => "/agreement", "endpoint" => "/config.php?type=agreement");
	$settings["info_pages"][] = $agreementPage;
	
	$partnersPage = Array("name"=>"Для партнеров", "path" => "/partners", "endpoint" => "/config.php?type=partnership");
	$settings["info_pages"][] = $partnersPage;
	
	echo json_encode($settings);
	break;
case "about_pages": // old
	$settings["operator"] = getOperatorPhone();
	$settings["owner"] = getAdminPhone();
	
	$aboutPage = Array("name"=>"О нас", "path" => "/about", "endpoint" => "/config.php?type=about");
	$settings["info_pages"][] = $aboutPage;
	
	$agreementPage = Array("name"=>"Пользовательское соглашение", "path" => "/agreement", "endpoint" => "/config.php?type=agreement");
	$settings["info_pages"][] = $agreementPage;

	$partnersPage = Array("name"=>"О сервисе", "path" => "/service", "endpoint" => "/config.php?type=service");
	$settings["info_pages"][] = $partnersPage;
	
	$partnersPage = Array("name"=>"Для партнеров", "path" => "/partners", "endpoint" => "/config.php?type=partnership");
	$settings["info_pages"][] = $partnersPage;
	
	echo json_encode($settings);
	break;
case "about":
	$pathToFile = $_SERVER['DOCUMENT_ROOT']."/include/about_page.php";
	if (file_exists($pathToFile)) {
	    $fileContent = utf(file_get_contents($pathToFile));
	    echo json_encode(Array("text" => $fileContent));
	} else {
		echo json_encode(Array("error" => "no file"));
	}
	break;

case "service":
	$pathToFile = $_SERVER['DOCUMENT_ROOT']."/include/about_service.php";
	if (file_exists($pathToFile)) {
		$fileContent = utf(file_get_contents($pathToFile));
		echo json_encode(Array("text" => $fileContent));
	} else {
		echo json_encode(Array("error" => "no file"));
	}
	break;
	
case "cashback":
	$pathToFile = $_SERVER['DOCUMENT_ROOT']."/include/cashback.php";
	if (file_exists($pathToFile)) {
	    $fileContent = utf(file_get_contents($pathToFile));
	    echo json_encode(Array("text" => $fileContent));
	} else {
		echo json_encode(Array("error" => "no file"));
	}
	break;
	
case "agreement":
	$pathToFile = $_SERVER['DOCUMENT_ROOT']."/include/agreement.php";
	if (file_exists($pathToFile)) {
	    $fileContent = utf(file_get_contents($pathToFile));
	    echo json_encode(Array("text" => $fileContent));
	} else {
		echo json_encode(Array("error" => "no file"));
	}
	break;
	
case "partnership":
	$pathToFile = $_SERVER['DOCUMENT_ROOT']."/include/for_partners.php";
	if (file_exists($pathToFile)) {
	    $fileContent = utf(file_get_contents($pathToFile));
	    echo json_encode(Array("text" => $fileContent));
	} else {
		echo json_encode(Array("error" => "no file"));
	}
	break;
	
default:
	echo json_encode(Array("error" => "no type"));
	break;
}
?>