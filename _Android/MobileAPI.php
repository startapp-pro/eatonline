<?

// подключение ядра битрикса 


include ("settings.php");
mysql_connect($host, $user, $pswd);
mysql_select_db($database); 

$encoding = 'utf8';
$domain = $_SERVER['HTTP_HOST'];

mysql_query("SET character_set_results = '$encoding', character_set_client = '$encoding', character_set_connection = '$encoding', character_set_database = '$encoding', character_set_server = '$encoding'");


include ("PlacesAPI.php");

switch ($_GET["MobileRequest"]){
	case "getListPlaces":
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
	CModule::IncludeModule("iblock"); 
	include ("bitrix_functions.php");
		$m = GetPlacesList();
		//print_r($m);
		echo "<places>";
		foreach ($m as $place){
			$place ['PLACE_TYPE'] = implode ('-', $place ['PLACE_TYPE']);
			if (!$place["PLACE_COMINGSOON"]) {
				include "place_out.htm";
			}
		}
		echo "</places>";
		break;		
	case "GetDishes":
		require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
		CModule::IncludeModule("iblock");
		$dishTypes = CIBlockSection::GetList(Array("left_margin"=>"asc"), array('IBLOCK_ID' => 4), false, Array());
	
		echo "<dishes>";
		
		while ($arSection = $dishTypes->Fetch()) {
	
			//dump($arSection);
			
			if ($arSection["DEPTH_LEVEL"] == 1) {
	
				echo "<dish>";
					$stCount = 0;
		
					echo "<parent>0</parent>";
					echo "<id>".$arSection["ID"]."</id>";
					echo "<name>".$arSection["NAME"]."</name>";
					echo "<count>".$stCount."</count>";
					
					
				
				echo "</dish>";
				
			}	
	
		}	

		echo "</dishes>";
		break;		
		
		//Логотип заведения
	case "getImage":
		$fid = GetLogoSrcByPlaceId(htmlspecialcharsbx($_GET['PlaceID']));		
		die ( implode('', file('..'.$fid)) );
		break;
	
	//Получить блюда из заведения
	case "getEatByPlace":
		//require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
		
		include ("place_dishes_functions.php");
		include ("bitrix_functions.php");
		
		ob_start ();
		GetEatByPlace($_GET['PlaceID']);
		$s = ob_get_clean();
		ob_end_flush();
		
		$s = str_replace('&quot;', '"', $s);
		$s = str_replace('&lt;', ' ', $s);
		$s = str_replace('&rt;', ' ', $s);
		$s = str_replace('&#40;', ' ', $s);
		$s = str_replace('&#41;', ' ', $s);
		$s = str_replace('&nbsp;', ' ', $s);
		$s = str_replace('></', '> </', $s);
		$s = str_replace('&', '"', $s);
		echo $s;
		
		break;
		
	case "getDishIcon":
		require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
		include ("bitrix_functions.php");
		
		//echo $_GET['dish'];
		//echo GetTypeIcon($_GET['dish']);
		
		echo (implode('', file('../'.GetTypeIcon(htmlspecialcharsbx($_GET['dish'])))));
		
		
		break;
	case "get_image":		
		die (implode('', file('../'.htmlspecialcharsbx($_GET['file']))));
		break;
	case "allActions":

		include ("bitrix_functions.php");
		GetActions();
		break;
	
	case "getListPlacesType":
		require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
		include ("bitrix_functions.php");
		GetPlaceTypes();
		break;
	case "get_table_name":
		require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
		$strSql = "SELECT NAME FROM b_iblock_element WHERE ID = ".htmlspecialcharsbx($_GET['table']);
		$res = $DB->Query($strSql);
		$arElement = $res->GetNext();
		echo $arElement["NAME"];
		break;	
		
	case "get_table_photo":
		require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
		$strSql = "SELECT DETAIL_PICTURE FROM b_iblock_element WHERE ID = ".htmlspecialcharsbx($_GET['table']);
		$res = $DB->Query($strSql);
		$arElement = $res->GetNext();
		$path = "http://".$domain.CFile::GetPath($arElement["DETAIL_PICTURE"]);
		$res = implode(file($path));
		die ($res);
		break;
		
	case "getPlaceBackground":
		require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
		$strSql = "SELECT VALUE FROM b_iblock_element_property WHERE IBLOCK_PROPERTY_ID = 54 AND IBLOCK_ELEMENT_ID = ".htmlspecialcharsbx($_GET['id']);
		$res = $DB->Query($strSql);
		$arElement = $res->GetNext();
		$path = "http://".$domain.CFile::GetPath($arElement["VALUE"]);	
		$res = implode(file($path));
		die ($res);
		break;	
		
	case "getEatImage":
		require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
		
		$strSql = "SELECT DETAIL_PICTURE FROM b_iblock_element WHERE ID = ".htmlspecialcharsbx($_GET['R_ID']);
		$res = $DB->Query($strSql);
		$arElement = $res->GetNext();
		$dImage = CFile::ResizeImageGet($arElement["DETAIL_PICTURE"], Array('width'=>192, 'height'=>170), BX_RESIZE_IMAGE_EXACT, true);
		$path = "http://".$domain.$dImage["src"];
		$res = implode(file($path));
		die ($res);	
		break;	
	
	case "sendSMS":
		require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
		
		$phone = preg_replace('/[^0-9]/', '', htmlspecialcharsbx($_GET['phone']));
		$phone = "7".substr($phone, 1);
		$smstext = "Ваш проверочный код ".htmlspecialcharsbx($_GET['code']);
		echo send_sms($phone, $smstext);

		break;	
		
	case "Check":		
		$query = "SELECT STATUS_ID FROM b_sale_order WHERE ACCOUNT_NUMBER = ".htmlspecialcharsbx($_GET['OrderID']);
		$result = mysql_query($query);
		$status = mysql_fetch_row($result);

		if ($status[0] == "N") echo "1";
		if ($status[0] == "P") echo "2";
	
		break;	
		
	case "get_zones":		

		$query = "SELECT VALUE FROM b_iblock_element_property WHERE IBLOCK_PROPERTY_ID = 56 AND `IBLOCK_ELEMENT_ID` = ".htmlspecialcharsbx($_GET['PlaceID']);
		$result = mysql_query($query);
		$sid = mysql_fetch_row($result);  		
		
		die ("<html><head><style></style></head><body style='margin:0'>
	<script type='text/javascript' charset='utf-8' src='//api-maps.yandex.ru/services/constructor/1.0/js/?sid=".$sid[0]."&width=".htmlspecialcharsbx($_GET['width'])."&height=".htmlspecialcharsbx($_GET['height'])."'></script></body></html>");
		break;	
		
	case "toDevelopersMessage":		
		mail('solyanic@rambler.ru', 'Сообщение из приложения', $_GET['text']);
		mail('yurtod@yandex.ru', 'Сообщение из приложения', $_GET['text']);
		echo "sended";
	
		break;

	case "ToOrder":		
		
		require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
		CModule::IncludeModule("iblock");
		CModule::IncludeModule('sale');
		CModule::IncludeModule("catalog");
		include ("orders_creation.php");
		CSaleBasket::DeleteAll(CSaleBasket::GetBasketUserID(), False);
		
		
		$sep = $_REQUEST['ctime']/1000 - time();		
		$orderInfo = array(
			'place_id'      => $_REQUEST['place_id'], //  ID заведения
			'type'          => $_REQUEST['type'],      //  Тип заказа (0 - доставка, 1 - на вынос, 2 - бронирование)
			'name'     	    => $_REQUEST['name'],    //  Имя клиента
			'address'       => $_REQUEST['address'], //  Адрес
			'phone'         => $_REQUEST['phone'],   //  Телефон
			'count_clients' => 1,  //  Число человек
			'time'          => ($_REQUEST['time'] / 1000 - $sep),       //  Время, на которое заказано...
			'comments'      => $_REQUEST['comments']  //  Комментарии к заказу.
		);
		
		$orderInfo['name'] = iconv ( 'utf8', 'WINDOWS-1251',  $orderInfo['name']);
		$orderInfo['address'] = iconv ( 'utf8', 'WINDOWS-1251',  $orderInfo['address']);
		$orderInfo['comments'] = iconv ( 'utf8', 'WINDOWS-1251',  $orderInfo['comments']);
		
		$USER->Authorize(34);
		$orderPrice = 0;
		
		for ($i = 1; $i<=$_REQUEST['count']; $i++) {
			if ($_REQUEST["t$i"] == "product") {
				$orderPrice += addDishToOrder($_REQUEST["id$i"], $_REQUEST["c$i"]);
			} else {
				$orderPrice += addTableToOrder($_REQUEST["id$i"]);
			}
		} 	
		
		$additionalInfo = "";
		if ($orderInfo["time"] > (time()+600)) {
			$additionalInfo = "k".date("H:i" , $orderInfo["time"])." ";
		}
		
		$additionalInfo .= $orderInfo["name"]." ".$orderInfo["phone"]." ".$orderInfo["address"];
		
		$orderFields = array(
			"LID" => "s1",
			"PERSON_TYPE_ID" => 1,
			"PAYED" => "N",
			"CANCELED" => "N",
			"STATUS_ID" => "N",
			"PRICE" => $orderPrice,
			"CURRENCY" => "RUB",
			"USER_ID" => IntVal($USER->GetID()),
			"PAY_SYSTEM_ID" => 1,
			"PRICE_DELIVERY" => 0.00,
			"DISCOUNT_VALUE" => 0.00,
			"TAX_VALUE" => 0.00,
			"USER_DESCRIPTION" => $orderInfo['comments'],
			"ADDITIONAL_INFO" => $additionalInfo,
			"COMMENTS" => "device token",
		);
		
		$ORDER_ID = CSaleOrder::Add($orderFields);
		
		setClientNameToOrder($ORDER_ID, $orderInfo["name"]);
		setTelephoneToOrder($ORDER_ID, $orderInfo["phone"]);
		setAddressToOrder($ORDER_ID, $orderInfo["address"]);
		setPlaceToOrder($ORDER_ID, placeNameByID($orderInfo["place_id"])); 
		setPeopleCountOrder($ORDER_ID, $orderInfo["count_clients"]);
		setOrderType($ORDER_ID, $orderInfo["type"]);
		setOrderTime($ORDER_ID, date("H:i" , $orderInfo["time"]));  
		
		CSaleBasket::OrderBasket($ORDER_ID, false, "s1");
		$USER->Logout();
		
		$db_order = CSaleOrder::GetList(
			array("DATE_UPDATE" => "DESC"),
			array("ID" => $ORDER_ID)
		);
		if ($arOrder = $db_order->Fetch()) {
			$orderNum = $arOrder["ACCOUNT_NUMBER"];
		}	
		echo $orderNum;
	
			break;
		
		case "get_SVG_scheme_file":
		
			require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");		
			include ("bitrix_functions.php");
			
			$svgName = getSvgSchemePath(htmlspecialcharsbx($_GET['PlaceID']));
			$frame = svgFrameSizes(htmlspecialcharsbx($_GET['PlaceID']));
			$res = implode(file( '../'.$svgName ));
			$res = iconv("utf-8", "windows-1251", $res);
			
			$res ='<html>
			<style>
			.choise_table.busy
			{opacity: 0.5;}
			
			.choise_table.select,
			.choise_table.select rect,
			.choise_table.select path
			{
			fill: #6B6B6B!important;
			}
			</style>
			'.$res.'
			
			<script type="text/javascript">'.implode(file("SVG.js")).'</script></html>';
			
			
			die ($res);
				
					break;
		case "get_SVG_scheme":
			require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");		
			include ("bitrix_functions.php");
			
			$frame = svgFrameSizes(htmlspecialcharsbx($_GET['PlaceID']));

			$res = "<iframe style='height: ".$frame['height']."px; width: ".$frame['width']."px; margin-top: -".$frame['top']."px; margin-left: -".$frame['left']."px; border: none; overflow: hidden;' scrolling='no' src='/Android/MobileAPI.php?MobileRequest=get_SVG_scheme_file&PlaceID=".htmlspecialcharsbx($_GET['PlaceID'])."'><div></div></iframe>";
			
			
			$res ='<html>
			<style>
			.choise_table.busy
			{opacity: 0.5;}
			
			.choise_table.select,
			.choise_table.select rect,
			.choise_table.select path
			{
			fill: #6B6B6B!important;
			}
			</style>
			'.$res;
			die ($res);
		break;
		
		case "registerDeviceForPush":
			require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
			CModule::IncludeModule("iblock");
			$el = new CIBlockElement;
			$PROP = array();
			//$rec_name = iconv('UTF-8', 'WINDOWS-1251', "Новое устройство");
			$rec_name = "Новое устройство";
			
			$recordArray = Array(
			  "MODIFIED_BY"    => 34, 
			  "IBLOCK_SECTION_ID" => 170,
			  "IBLOCK_ID"      => 13,
			  "PROPERTY_VALUES"=> $PROP,
			  "NAME"           => $rec_name,
			  "ACTIVE"         => "Y",
			  "DETAIL_TEXT"    => $_REQUEST['token']
			);
			if($RECORD_ID = $el->Add($recordArray))
			  echo "<rec>".$RECORD_ID."</rec>";
			else
			  echo "0";
		break;
		
		case "changePushSubscribeStatus":
			require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
			CModule::IncludeModule("iblock");
			$el = new CIBlockElement;
			
			$propArray = Array("ACTIVE" => $_REQUEST['status']);
			if ($_REQUEST['name']) $propArray["NAME"] = iconv('UTF-8', 'WINDOWS-1251', $_REQUEST['name']);
			if ($_REQUEST['phone']) $propArray["NAME"] .=" - ".$_REQUEST['phone'];
			if ($res = $el->Update($_REQUEST['record_id'], $propArray)) {
				echo $res;
			}
			
		break;
		
} 


//Обработка ошибок
if ($_GET['MobileRequest'] == 'ErrorReport'){

	$f= fopen("android_error_log.txt", "a");
		$error = "=============================\r\n";
		$error .= "Time: ".date('l jS \of F Y h:i:s A')."\r\n";
		$error .= "Type of error: ".$_GET['TypeOfError']."\r\n";
		$error .= "Text of error: ".$_GET['TextOfError']."\r\n";
		$error .= "Stack: ".$_GET['Stack']."\r\n";
		$error .= "User: ".iconv ('utf8', 'CP1251', $_GET['User'])."\r\n";
	//		echo $error;
		fputs($f, $error);
	fclose($f);
}


?>
