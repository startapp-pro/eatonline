<?

$fields_info = GetFieldsInfo();

//Получить инфу по полям
function GetFieldsInfo(){
	$q = "SELECT * FROM b_iblock_property";
	$r = mysql_query($q);
	
	$fields_info = array();
	while ($m = mysql_fetch_array($r)){ 
		
		$fields_info[$m['ID']] = $m['CODE'];	
	}
	return $fields_info;
}

//получить логотип заведения (Не оптимизировано)
function GetLogoSrcByPlaceId($placeID){
	$m = GetPlacesList();
				
	foreach ($m as $place){
		if ($place ['id'] == $placeID) {
			$fid = $place['PLACE_LOGO'];				
		}
	}
	header('Content-Type: image/png');
	//ob_start();
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
	//ob_end_clean ();	
	
	$LOGO = CFile::ResizeImageGet($fid,
	Array('width'=>298, 'height'=>264),
	BX_RESIZE_IMAGE_EXACT, true);
	
	return $LOGO['src'];
}


/*function GetEatsTypeByPlace($placeID){
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");		
	$q = "SELECT IBLOCK_ELEMENT_ID FROM b_iblock_element WHERE VALUE = ".$placeID ." GRO"	
	
}*/

function PlacemainDishTypes2($placeID){
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");		
	//$q = "SELECT IBLOCK_ELEMENT_ID,   FROM b_iblock_element WHERE VALUE = ".$placeID ." GRO";
	$tab1 = 'b_iblock_section_element';
	$tab2 = 'b_iblock_element_property';
	$tab3 = 'b_iblock_section';
	
	$q = "SELECT $tab1.IBLOCK_SECTION_ID FROM $tab1,$tab2 WHERE $tab2.IBLOCK_PROPERTY_ID = 61 AND $tab1.IBLOCK_ELEMENT_ID = $tab2.IBLOCK_ELEMENT_ID AND $tab2.VALUE = $placeID GROUP BY $tab1.IBLOCK_SECTION_ID";
	//echo $q.'<br><br>';
	$ret =array();
	$r = mysql_query($q);
	while ($m = mysql_fetch_array($r)){
		//print_r($m);
		$typeID = $m['IBLOCK_SECTION_ID'];
		$query = "SELECT IBLOCK_SECTION_ID FROM b_iblock_section WHERE ID = ".$typeID;
		$result = mysql_query($query);
		$id = mysql_fetch_row($result);
		$par = $id[0];
		
		if ($par == null)	$par = $m['IBLOCK_SECTION_ID'];
		$typeID = $par;
		$query = "SELECT NAME FROM b_iblock_section WHERE ID = ".$typeID;
		$result = mysql_query($query);
		$name = mysql_fetch_row($result);

		//$typeID = iconv('WINDOWS-1251', 'UTF-8', $name[0]);
		$typeID = $name[0];
		$ret [$typeID] = $typeID;
	}
	
	
	
	return '['.implode('][', $ret).']';
}


//Получить список заведений
function GetPlacesList(){
	GLOBAL $fields_info;
	
	//echo "Што?";
	
	//echo PlacemainDishTypes($_GET['PlaceID']);		
	
	$q = "SELECT * FROM b_iblock_element WHERE IBLOCK_ID=5 AND IBLOCK_SECTION_ID=17";
	$res = mysql_query($q);	
	$rets = array();
	while ($m=mysql_fetch_array($res)){
		$ret = array();
		$ret['id'] = $m['ID'];
		$ret['title'] = $m['NAME'];		
		$ret['description'] = $m['DETAIL_TEXT'];
		
		if ($m['ACTIVE'] == "Y") {
		
			$q="SELECT * FROM b_iblock_element_property WHERE IBLOCK_ELEMENT_ID = ".$m['ID']." ORDER BY id DESC";
			//echo $q;
			$r = mysql_query($q); 
			while ($mm = mysql_fetch_array($r)){
				switch ($fields_info[$mm['IBLOCK_PROPERTY_ID']]){
					case "PLACE_TYPE":
						$q = "SELECT * FROM b_iblock_property_enum WHERE ID = ".$mm['VALUE'];
						$r2 = mysql_query($q);
						$m2 = mysql_fetch_array($r2);	
						
						//dump($m2);
						//print($m2);
						$ret[$fields_info[$mm['IBLOCK_PROPERTY_ID']]][] = $m2['VALUE'];
						break;
					case "PLACE_KITCHENS":
						$q = "SELECT * FROM b_iblock_element WHERE ID = ".$mm['VALUE'];
						$r2 = mysql_query($q);
						$m2 = mysql_fetch_array($r2);
						if ($ret[$fields_info[$mm['IBLOCK_PROPERTY_ID']]]!='') $ret[$fields_info[$mm['IBLOCK_PROPERTY_ID']]] .= ', ';
						$ret[$fields_info[$mm['IBLOCK_PROPERTY_ID']]] .= $m2['NAME'];
						break;
					default:
						$ret[$fields_info[$mm['IBLOCK_PROPERTY_ID']]] = $mm['VALUE'];
						break;
				}			
			}
			
			if ($ret['PLACE_DELIVERY'] == 20)
			$ret['PLACE_DELIVERY'] = 1; else
			$ret['PLACE_DELIVERY'] = 0;
		
			if ($ret['PLACE_TAKEAWAY'] == 21)
			$ret['PLACE_TAKEAWAY'] = 1; else
			$ret['PLACE_TAKEAWAY'] = 0;
		
			if ($ret['PLACE_RESERVATION'] == 22)
			$ret['PLACE_RESERVATION'] = 1; else
			$ret['PLACE_RESERVATION'] = 0;
			
					
			$ret['PLACE_ON_MAP'] = explode(',', $ret['PLACE_ON_MAP']);
			
			//echo " ! ";
			$ret['PLACE_EAT_TYPES'] = PlacemainDishTypes2($ret['id']);
			
			//print_r($ret);
			$rets[] = $ret;
			
		}	
	}
	//print_r($ret);
	return $rets;
}

?>