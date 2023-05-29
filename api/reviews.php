<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
//include ("functions/global.php");

switch ($_REQUEST["req"]){	
	case "list":
		//echo json_encode(getPlaceReviews($_REQUEST['place']));
		echo json_encode(getLastReviews());
		break;	
	case "add":
		echo createReview($_REQUEST['order'], $_REQUEST['place'], $_REQUEST['text'], empty($_REQUEST['negative']));
		break;	
	default:
		echo json_encode(Array("error" => "no type"));
}
?>