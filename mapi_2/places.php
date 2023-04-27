<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
include ("functions/global.php");
include ("functions/for_places.php");
CModule::IncludeModule("iblock");

// ?req=list&location=17 - получить список заведений города
// ?req=zones&place=17&width=300&height=500 - вывести зоны доставки заведения



switch ($_REQUEST["req"]){
case "list":
	$result = CIBlockElement::GetList(
		Array(), 
		Array("IBLOCK_ID"=>5, "SECTION_ID"=>$_REQUEST["location"]), 
		false, 
		false, 
		Array()
	);
	$plCount = 0;	
	
	$actionsArray = allActions();
		
	echo "[";
	while($ar_result = $result->GetNext()){
		$placeProperties = placeProperties($ar_result["ID"]);
				
		if (($ar_result["ACTIVE"] == "Y") && ($placeProperties["soon"] != "32")) {
		
			if ($plCount > 0) echo ",";
			echo "{";
			
				echo "\"id\": \"".$ar_result["ID"]."\", ";
				echo "\"title\": \"".normalizeString(toUTF(trimCityName($ar_result["NAME"])))."\", ";
				echo "\"type\": \"".$placeProperties["type"]."\", ";
				echo "\"kitchens\": \"".$placeProperties["kitchens"]."\", ";
				echo "\"delivery\": \"".$placeProperties["delivery"]."\", ";
				echo "\"takeaway\": \"".$placeProperties["takeaway"]."\", ";
				echo "\"reserv\": \"\", ";
				echo "\"address\": \"".$placeProperties["address"]."\", ";
				echo "\"dprice\": ".(int)$placeProperties["delivery_price"].", ";
				echo "\"dfrom\": ".(int)$placeProperties["free_delivery_from"].", ";
				echo "\"morder\": ".(int)$placeProperties["min_order"].", ";
				echo "\"wtime\": \"".$placeProperties["work_time"]."\", ";
				echo "\"ophour\": ".(int)$placeProperties["open_hour"].", ";
				echo "\"clhour\": ".(int)$placeProperties["close_hour"].", ";
				echo "\"logo\": \"".$placeProperties["logo"]."\", ";
				echo "\"back\": \"".$placeProperties["background"]."\", ";
				echo "\"coordinates\": \"".$placeProperties["xpos"]."|".$placeProperties["ypos"]."\", ";
				//echo "\"bonus\": \"".$actionsArray[$ar_result["ID"]]["type"]."\", ";
				echo "\"updated\": \"".$placeProperties["last_update"]."\", ";
				echo "\"output\": \"".$placeProperties["output_day"]."\", ";
				echo "\"payment\": \"".$placeProperties["card_payment"]."\", ";
				echo "\"sber\": \"".$placeProperties["sber_payment"]."\", ";
				echo "\"cterminal\": \"".$placeProperties["courier_payment"]."\", ";
				echo "\"footnote\": \"".normalizeString(toUTF($placeProperties["footnote"]))."\"";

			echo "}";
			$plCount++;
		}
	}
	echo "]";
	break;
case "zones":
	header('Content-Type: text/html; charset=utf-8');
	$sid = deliveryZonesSid(htmlspecialcharsbx($_REQUEST['place']));
	echo "<html>
	<head>
	<style>
	.ymaps-2-1-53-ground-pane,  
	.ymaps-2-1-54-ground-pane,
	.ymaps-2-1-55-ground-pane,
	.ymaps-2-1-56-ground-pane,
	.ymaps-2-1-57-ground-pane,
	.ymaps-2-1-58-ground-pane {
		-webkit-filter: grayscale(100%);
		   -moz-filter: grayscale(100%);
		    -ms-filter: grayscale(100%);
		     -o-filter: grayscale(100%);
		        filter: grayscale(100%);
	}</style>
	<script>
	function init () {
		//console.log(ym);
	}
	</script>
	</head>
	<body style='margin:0' onload='init()'>
	<script type='text/javascript' charset='utf-8' async src='https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor".$sid."&amp;width=".htmlspecialcharsbx($_REQUEST['width'])."&amp;height=".htmlspecialcharsbx($_REQUEST['height'])."&amp;lang=ru_RU&amp;scroll=true&amp;apikey=dbeee137-f1da-4ad4-85b6-9056f9062283'></script>
	</body></html>";
	break;
case "scheme":
	header('Content-Type: text/html; charset=utf-8');
	include ("include/svg_frame_sizes.php");

	$svgName = svgSchemePath(htmlspecialcharsbx($_REQUEST['place']));
	$frame = svgFrameSizes(htmlspecialcharsbx($_REQUEST['place']));
	
	echo "<style type='text/css'>
	body {margin: 10pt 0 0pt 0; background: url(include/tkan.jpg); width: ".$frame['width']."px; height: ".$frame['height']."px;}
	</style>";
	echo "<iframe onLoad='injectJS()' name='myiframe' style='height: ".$frame['height']."px; width: ".$frame['width']."px; margin-top: ".$frame['top']."px; margin-left: ".$frame['left']."px; border: none; overflow: hidden;' scrolling='no'  src='../".$svgName."'></iframe>";	
	echo "<script>
	function injectJS() {
	var iFrameHead = window.frames['myiframe'].document.getElementsByTagName('svg')[0];     
	var domain = '';
    var myscript = document.createElement('script');
    myscript.type = 'text/javascript';";
	
	if ($_REQUEST['add_domain']) echo "myscript.src = '../../../mapi/include/scheme_actions_android.js';";
	else echo "myscript.src = '../../../mapi/include/scheme_actions.js';";

	echo
	"var mystyle = document.createElement('link');
	mystyle.rel = 'stylesheet';
	mystyle.type = 'text/css';
	mystyle.href = '../../../mapi/include/active_table_style.css'; 
    iFrameHead.appendChild(myscript);
    iFrameHead.appendChild(mystyle);
	iFrameHead.style.width = ".$frame['width'].";
	iFrameHead.style.height = ".$frame['height'].";
    }    
	</script>";
	
	break;
case "gallery":

	$i=0;
	$strSql = "SELECT * FROM b_iblock_element_property WHERE IBLOCK_PROPERTY_ID=48 AND IBLOCK_ELEMENT_ID = ".htmlspecialcharsbx($_REQUEST['place']);
	$res = $DB->Query($strSql);
	
	echo "[";
	while($arElement = $res->GetNext()) {
		if ($i > 0) echo ",";
		echo "{";
			$image = CFile::GetByID($arElement["VALUE"])->Fetch();
			echo "\"link\": \"".CFile::GetPath($arElement["VALUE"])."\", ";
			echo "\"width\": ".$image["WIDTH"].", ";
			echo "\"height\": ".$image["HEIGHT"]."";
		echo "}";
		$i++;
	}
	echo "]";
	break;
case "action":
	$allActions = allActions();
	echo "{\"path\": \"";
	echo CFile::GetPath($allActions[$_REQUEST['place']]["pic"]);
	echo "\" }";
	break;
}	


?>