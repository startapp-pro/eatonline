<?php

include ("MobileAPI_settings.php");

$domain = $_SERVER['HTTP_HOST'];

// подключение ядра битрикса 
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 

$dbh = mysql_connect($host, $user, $pswd) or die("Не могу соединиться с MySQL.");
mysql_select_db($database) or die("Не могу подключиться к базе.");
//mysql_query ("set character_set_results='utf8'");


include ("place_info_functions.php");
include ("svg_frame_sizes.php");
include ("place_dishes_functions.php");
/*
include ("place_tables_functions.php");

include ("orders.php");
include ("order_info_functions.php");*/


function dateToUnix ($dateStr) {

	$arr = explode(" ",$dateStr); 
	$arr_date=explode("-",$arr[0]); 
	$arr_time=explode(":",$arr[1]); 	
	return mktime($arr_time[0], $arr_time[1], $arr_time[2], $arr_date[1], $arr_date[2], $arr_date[0] ); 

}



//-------------- получить список всех заведений
if ($_GET['MobileRequest'] == 'getListPlaces'){
	
	$i = 0;
		
	$strSql = 	"SELECT * FROM b_iblock_element WHERE IBLOCK_ID=5";	
	$res = $DB->Query($strSql);
	while($arElement = $res->GetNext()) {
		if ($arElement["ACTIVE"] == "Y") {
			
			if (($arElement["IBLOCK_SECTION_ID"] == 17) || ($arElement["IBLOCK_SECTION_ID"] == 213)) {
				
				$soon = "0";
				
				$plSql = "SELECT * FROM b_iblock_element_property WHERE IBLOCK_ELEMENT_ID = ".$arElement['ID'];	
				$plRes = $DB->Query($plSql);

				unset($placeProps);
				$placeProps["name"] = iconv('WINDOWS-1251', 'UTF-8', $arElement["NAME"]);
				
				while($arProperties = $plRes->GetNext()) {
					switch ($arProperties['IBLOCK_PROPERTY_ID']){
						case "55":
							$placeProps["upd"] = dateToUnix($arProperties['VALUE']);
						break;
						case "40":
							$placeProps["adr"] = iconv('WINDOWS-1251', 'UTF-8', $arProperties['VALUE']);
						break;
						case "47":
							if ($prevVal < $arProperties['VALUE']) {
								$placeProps["type"] .= propNameByID($arProperties['VALUE'])."-";
							} else {
								$placeProps["type"] = propNameByID($arProperties['VALUE'])."-".$placeProps["type"];
							}
							$prevVal = $arProperties['VALUE'];
						break;
						case "46":
							$placeProps["kitc"] .= kitchenNameByID($arProperties['VALUE']).", ";
						break;
						case "42":
							if ($arProperties['VALUE'])	$placeProps["del"] = 1;
						break;
						case "43":
							if ($arProperties['VALUE'])	$placeProps["take"] = 1;
						break;
						case "44":
							if ($arProperties['VALUE'])	$placeProps["bro"] = 1;
						break;
						case "52":
							$placeProps["dprc"] = $arProperties['VALUE'];
						break;
						case "50":
							$placeProps["mord"] = $arProperties['VALUE'];
						break;
						case "53":
							$placeProps["twt"] = iconv('WINDOWS-1251', 'UTF-8', $arProperties['VALUE']);
						break;
						case "39":
							$logoId = $arProperties['VALUE'];
						break;
						case "41":
							$coords = explode(",",$arProperties['VALUE']); 
							$placeProps["xpos"] = $coords[1];
							$placeProps["ypos"] = $coords[0];
						break;
						case "54":
							$placeProps["bg"] = CFile::GetPath($arProperties['VALUE']);
						break;
						case "67":
							$soon = $arProperties['VALUE'];
						break;
					}
				}
				if ($soon != "32") {

					$logoArr = CFile::ResizeImageGet($logoId, Array('width'=>298, 'height'=>264), BX_RESIZE_IMAGE_EXACT, true);
					$placeProps["logo"] = $logoArr["src"];
					
					$placeProps["type"] = iconv('WINDOWS-1251', 'UTF-8', substr($placeProps["type"],0,-1));
					$placeProps["kitc"] = iconv('WINDOWS-1251', 'UTF-8', substr($placeProps["kitc"],0,-2));
					
					
					$prodCounts= getPlaceDishesAndTablesCount($arElement["ID"]);
					$placeProps["pnum"] = $prodCounts[0];
					$placeProps["tnum"] = $prodCounts[1];
					
					
					echo "<upd>".$placeProps["upd"]."</upd>";  // время последнего обновления заведения
					echo "<id>".$arElement["ID"]."</id>";  // ид заведения
					echo "<type>".$placeProps["type"]."</type>";  // тип заведения
					echo "<name>".$placeProps["name"]."</name>";  // название заведения
					echo "<kitc>".$placeProps["kitc"]."</kitc>";  // кухни 
					echo "<del>".$placeProps["del"]."</del>";  // наличие доставки
					echo "<take>".$placeProps["take"]."</take>";  // наличие "навыноса"
					echo "<bro>".$placeProps["bro"]."</bro>";  // бронирование
					echo "<adr>".$placeProps["adr"]."</adr>";  //  адрес заведения
					echo "<dprc>".$placeProps["dprc"]."</dprc>";  // стоимость доставки
					echo "<mord>".$placeProps["mord"]."</mord>";  // минимальный заказ
					echo "<twt>".$placeProps["twt"]."</twt>";  // время работы текстом
					echo "<oph>10</oph>";  // час открытия
					echo "<clh>24</clh>";  // час закрытия
					echo "<pnum>".$placeProps["pnum"]."</pnum>";  // количество блюд 
					echo "<tnum>".$placeProps["tnum"]."</tnum>";  // количество столов
					echo "<logo>".$placeProps["logo"]."</logo>";  // картинка логотипа
					echo "<xpos>".$placeProps["xpos"]."</xpos>";  // х-координата
					echo "<ypos>".$placeProps["ypos"]."</ypos>";  // y-координата
					echo "<bg>".$placeProps["bg"]."</bg>";  // картинка фона
					echo "<pl_end>";
					$i++;
				}
			}	
		}
		
	}	
	
	echo "<plcount>".$i."</plcount>";
}
//-----------------------------------------------------------------------------



//-----------------------------------------------------------------------------
if ($_GET['MobileRequest'] == 'showZones'){
	$sid = deliveryZonesSid(htmlspecialcharsbx($_GET['placeTid']));
	echo "<html><head><style></style></head><body style='margin:0'>
	<script type='text/javascript' charset='utf-8' src='//api-maps.yandex.ru/services/constructor/1.0/js/?sid=".$sid."&width=".htmlspecialcharsbx($_GET['width'])."&height=".htmlspecialcharsbx($_GET['height'])."'></script></body></html>";
}


//-----------------------------------------------------------------------------
if ($_GET['MobileRequest'] == 'showScheme'){
	$svgName = getSvgSchemePath(htmlspecialcharsbx($_GET['PlaceID']));
	$frame = svgFrameSizes(htmlspecialcharsbx($_GET['PlaceID']));
		
	echo "<style type='text/css'>
	body {margin: 10pt 0 0pt 0}
	</style>";
	
	echo "<iframe onLoad='injectJS()' name='myiframe' style='height: ".$frame['height']."px; width: ".$frame['width']."px; margin-top: -".$frame['top']."px; margin-left: -".$frame['left']."px; border: none; overflow: hidden;' scrolling='no'  src='../".$svgName."'></iframe>";
	
	echo "<script>
	function injectJS() {
	var iFrameHead = window.frames['myiframe'].document.getElementsByTagName('svg')[0];        
    var myscript = document.createElement('script');
    myscript.type = 'text/javascript';
	myscript.src = '../../../APPLE_API/scheme_actions.js'; 
	
	var mystyle = document.createElement('link');
	mystyle.rel = 'stylesheet';
	mystyle.type = 'text/css';
	mystyle.href = '../../../APPLE_API/active_table_style.css'; 
	
    iFrameHead.appendChild(myscript);
    iFrameHead.appendChild(mystyle);

    }    
	</script>";
	
}
//-----------------------------------------------------------------------------



//-------------- получить описание блюда
if ($_GET['MobileRequest'] == 'getDishDescription'){
	$strSql = 	"SELECT DETAIL_TEXT FROM b_iblock_element WHERE ID = ".htmlspecialcharsbx($_GET['dishID']);	
	$res = $DB->Query($strSql);
	$arElement = $res->GetNext();
  	echo iconv('WINDOWS-1251', 'UTF-8', $arElement["DETAIL_TEXT"]);
}


//-------------- получить список всех типов блюд
if ($_GET['MobileRequest'] == 'getAllDishTypes'){

	CModule::IncludeModule("iblock");
	$dishTypes = CIBlockSection::GetList(Array("left_margin"=>"asc"), array('IBLOCK_ID' => 4), false, Array("UF_TYPE_ICON"));
		
	$summary = $typesCount = $stCount = 0;
	while ($arSection = $dishTypes->Fetch()) {
	
		if ($arSection["DEPTH_LEVEL"] == 1) {
	
			if ($stCount > 0) echo "<snum>".$stCount."</snum><tp>";
			elseif ($typesCount > 0) echo "<tp>";
			$stCount = 0;
			
			echo "﻿﻿﻿﻿﻿<tnm>".iconv('WINDOWS-1251', 'UTF-8', $arSection["NAME"])."</tnm>";
			echo "﻿﻿﻿﻿﻿<tid>".$arSection["ID"]."</tid>";
			echo "﻿﻿﻿﻿﻿<ico>".CFile::GetPath($arSection["UF_TYPE_ICON"])."</ico>";
			echo "﻿﻿﻿﻿﻿<wei>".$arSection["SORT"]."</wei>";
			$typesCount++;
			
		} else {
			$stCount++;
			echo "<st".$stCount.">";
				echo "﻿﻿﻿﻿﻿<stn>".iconv('WINDOWS-1251', 'UTF-8', $arSection["NAME"])."</stn>";
				echo "﻿﻿﻿﻿﻿<sid>".$arSection["ID"]."</sid>";
				echo "﻿﻿﻿﻿﻿<swei>".$arSection["SORT"]."</swei>";			
			echo "</st".$stCount.">";
		}
		
		$summary++;
	}
	
	if ($stCount > 0) echo "<snum>".$stCount."</snum>";
	echo "<tp><typesnum>".$typesCount."</typesnum>";

}
//-----------------------------------------------------------------------------


//-------------- получить все блюда заведения
if ($_GET['MobileRequest'] == 'getAllDishesOf'){
	
	$i=0;

	$strSql = "SELECT IBLOCK_ELEMENT_ID FROM b_iblock_element_property WHERE IBLOCK_PROPERTY_ID = 61 AND VALUE = ".htmlspecialcharsbx($_GET['PlaceID']);
	$res = $DB->Query($strSql);
	while($arElement = $res->GetNext()) {
		
		$strSql2 = "SELECT * FROM b_iblock_element WHERE ID = ".$arElement["IBLOCK_ELEMENT_ID"];
		$res2 = $DB->Query($strSql2);
		$arElement2 = $res2->GetNext();
		
		if (($arElement2["ACTIVE"] == "Y") && ($arElement2["IBLOCK_ID"] == "4")) {
			
			$dImage = CFile::ResizeImageGet($arElement2["DETAIL_PICTURE"], Array('width'=>192, 'height'=>170), BX_RESIZE_IMAGE_EXACT, true);	

			$plSql = "SELECT * FROM b_iblock_element_property WHERE IBLOCK_ELEMENT_ID = ".$arElement2['ID'];	
			$plRes = $DB->Query($plSql);
			unset($dishProps);
			
			$dishProps["prc"] = dishPrice($arElement2["ID"]);
			$dishProps["wei"] = dishWeight($arElement2["ID"]);
			
			while($arProperties = $plRes->GetNext()) {
				switch ($arProperties['IBLOCK_PROPERTY_ID']){
					case "36":
						if ($arProperties['VALUE'])	$dishProps["del"] = 1;
					break;
					case "37":
						if ($arProperties['VALUE'])	$dishProps["tkw"] = 1;
					break;
					case "38":
						if ($arProperties['VALUE'])	$dishProps["res"] = 1;
					break;
					case "63":
						$dishProps["dwei"] = iconv('WINDOWS-1251', 'UTF-8', $arProperties['VALUE']);
					break;
					case "75":
						$dishProps["wun"] = iconv('WINDOWS-1251', 'UTF-8', $arProperties['VALUE']);
					break;
				}
			}
			
			$dishName = iconv('WINDOWS-1251', 'UTF-8', $arElement2["NAME"]);
			$dishName = str_replace ("&quot;", "\"", $dishName);
			
			CModule::IncludeModule("iblock");
			$sRes = GetIBlockSectionPath(4, $arElement2["IBLOCK_SECTION_ID"]);
			$sectionInfo = $sRes->GetNext();
			//dump($sectionInfo);
			
			echo "﻿﻿﻿﻿﻿<pid>".$arElement2["ID"]."</pid>";
			
			if ($sectionInfo["ID"] == $arElement2["IBLOCK_SECTION_ID"]) 
				echo "﻿﻿﻿﻿﻿<tp>".$arElement2["IBLOCK_SECTION_ID"]."</tp>";
			else 
				echo "﻿﻿﻿﻿﻿<tp>".$sectionInfo["ID"]."</tp><st>".$arElement2["IBLOCK_SECTION_ID"]."</st>";
			echo "﻿﻿﻿﻿﻿<ttl>".$dishName."</ttl>";
			echo "<img>".$dImage["src"]."</img>";
			echo "<prc>".$dishProps["prc"]."</prc>";
			echo "<wei>".$dishProps["wei"]."</wei>";
			if ($dishProps["dwei"]) echo "<dwei>".$dishProps["dwei"]."</dwei>";
			echo "<del>".$dishProps["del"]."</del>";
			echo "<tkw>".$dishProps["tkw"]."</tkw>";
			echo "<res>".$dishProps["res"]."</res>";
			if ($arElement2["SORT"] != "500") echo "<srt>".$arElement2["SORT"]."</srt>";
			if ($dishProps["wun"]) echo "<wun>".$dishProps["wun"]."</wun>";
			echo "<dish>";	
			
			$i++;
		}
	}
	
	echo "<numofdishes>".$i."</numofdishes>";
	//echo "<imgcatalog>".$domain."/sites/default/files/styles/192_170/public/</imgcatalog>";
}
//-----------------------------------------------------------------------------


// вернуть полную картинку блюда по его ID
if ($_GET['MobileRequest'] == 'getDishImage') {
	$strSql = 	"SELECT DETAIL_PICTURE FROM b_iblock_element WHERE ID = ".htmlspecialcharsbx($_GET['pid']);	
	$res = $DB->Query($strSql);
	$arElement = $res->GetNext();
	
	/*$logoArr = CFile::ResizeImageGet($arElement["DETAIL_PICTURE"], Array('width'=>500, 'height'=>300), BX_RESIZE_IMAGE_EXACT, true);
	echo $logoArr["src"];*/
	$path = CFile::GetPath($arElement["DETAIL_PICTURE"]);
	echo "<img>".$path."</img>";
	//echo iconv('WINDOWS-1251', 'UTF-8', $path);
		
}
//---------------------------------------


//-------------- получить все столики
if ($_GET['MobileRequest'] == 'getAllTablesOf'){

	$i=0;

	$strSql = "SELECT IBLOCK_ELEMENT_ID FROM b_iblock_element_property WHERE VALUE = ".htmlspecialcharsbx($_GET['PlaceID']);
	$res = $DB->Query($strSql);
	while($arElement = $res->GetNext()) {
	
		$strSql2 = "SELECT * FROM b_iblock_element WHERE ID = ".$arElement["IBLOCK_ELEMENT_ID"];
		$res2 = $DB->Query($strSql2);
		$arElement2 = $res2->GetNext();
		
		if (($arElement2["ACTIVE"] == "Y") && ($arElement2["IBLOCK_ID"] == "10")) {
		
		
			//$tPrice = dishPrice($arElement2["ID"]);
			
			$tName = iconv('WINDOWS-1251', 'UTF-8', $arElement2["NAME"]);
			$tName = str_replace ("&quot;", "\"", $tName);
		
			echo "﻿﻿﻿﻿﻿<pid>".$arElement2["ID"]."</pid>";
			echo "<ttl>".$tName."</ttl>";
			echo "<img>".CFile::GetPath($arElement2["DETAIL_PICTURE"])."</img>";
			echo "<prc>0</prc>";
			echo "<tbl>";	
		
			$i++;
		}
	
	}
	
	echo "<numoftables>".$i."</numoftables>";
	//echo "<imgcatalog>".$domain."/sites/default/files/</imgcatalog>";
}


//Запрос на отправку СМС
if ($_GET['MobileRequest'] == 'toDevelopersMessage'){
	mail('solyanic@rambler.ru', 'Сообщение из приложения', $_GET['text']);
	echo "sended";
}
//=================================================


//Проверить статус заказа
if ($_GET['MobileRequest'] == 'checkOrder'){
	$query = "SELECT STATUS_ID FROM b_sale_order WHERE ACCOUNT_NUMBER = ".htmlspecialcharsbx($_GET['num']);
    $result = mysql_query($query);
    $status = mysql_fetch_row($result);
	
	if ($status[0] == "N") $stat = "﻿﻿checkout_complete";
	if ($status[0] == "P") $stat = "processing";
	
	/* было ﻿﻿﻿﻿﻿checkout_complete - оформлен 
	pending - обработка
	processing - принят */
	
	echo "<status>".$stat."</status>";
}
//=================================================


//Получить список акций
if ($_GET['MobileRequest'] == 'allActions'){

	$i=0;
	$strSql = 	"SELECT * FROM b_iblock_element WHERE IBLOCK_ID=8";	
	$res = $DB->Query($strSql);
	while($arElement = $res->GetNext()) {
		
		if ($arElement["ACTIVE"] == "Y") {
		
			$plSql = "SELECT * FROM b_iblock_element_property WHERE IBLOCK_ELEMENT_ID = ".$arElement['ID'];	
			$acRes = $DB->Query($plSql);
			while($arProperties = $acRes->GetNext()) {
				switch ($arProperties['IBLOCK_PROPERTY_ID']){
					case "68":
						$actionType = $arProperties['VALUE'];
					break;
					case "69":
						$actionPlace = $arProperties['VALUE'];
					break;
				}
			
			}
		
			$image = CFile::GetByID($arElement["DETAIL_PICTURE"])->Fetch();
	
			echo "<ttl>".iconv('WINDOWS-1251', 'UTF-8', $arElement["NAME"])."</ttl>";
			echo "<tp>".$actionType."</tp>";
			echo "<pl>".$actionPlace."</pl>";
			echo "<imw>".$image["WIDTH"]."</imw>";
			echo "<imh>".$image["HEIGHT"]."</imh>";
			echo "<imn>".CFile::GetPath($arElement["DETAIL_PICTURE"])."</imn>";
		
			echo "<act>";
			$i++;
			
		}
	}
	
	echo "<num>".$i."</num>";
}
//=================================================


//Получить интерьеры заведения

if ($_GET['MobileRequest'] == 'getInterriorsOf'){

	$i=0;
	
	$strSql = "SELECT * FROM b_iblock_element_property WHERE IBLOCK_PROPERTY_ID=48 AND IBLOCK_ELEMENT_ID = ".htmlspecialcharsbx($_GET['PlaceID']);
	$res = $DB->Query($strSql);
	
	while($arElement = $res->GetNext()) {
		
		echo "<i>".CFile::GetPath($arElement["VALUE"])."</i>";
		echo "</img>";
		$i++;
	}
	
	echo "<numofpics>".$i."</numofpics>";
}
//=================================================

if ($_GET['MobileRequest'] == 'registerDeviceForPush'){

	CModule::IncludeModule("iblock");
	$el = new CIBlockElement;
	$PROP = array();
	
	$rec_name = iconv('UTF-8', 'WINDOWS-1251', "Новое устройство");
	
	$recordArray = Array(
	  "MODIFIED_BY"    => 35, 
	  "IBLOCK_SECTION_ID" => 169,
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
}

if ($_GET['MobileRequest'] == 'changePushSubscribeStatus'){
	CModule::IncludeModule("iblock");
	$el = new CIBlockElement;
	
	
	$propArray = Array("ACTIVE" => $_REQUEST['status']);
	if ($_REQUEST['name']) $propArray["NAME"] = iconv('UTF-8', 'WINDOWS-1251', $_REQUEST['name']);
	if ($_REQUEST['phone']) $propArray["NAME"] .=" - ".$_REQUEST['phone'];

	if ($res = $el->Update($_REQUEST['record_id'], $propArray)) {
		echo $res;
	}
	
	// MobileRequest=changePushSubscribeStatus&status=Y&record_id=5041&name=user&phone=79186651009
}



?>