<?

function PlacemainDishTypes($placeId){
		
	$types="";
	
	$dishTypes = CIBlockSection::GetList(Array("left_margin"=>"asc"), array('IBLOCK_ID' => 4, 'DEPTH_LEVEL' => 1), false, Array());
	
	while ($arSection = $dishTypes->Fetch()) {
		if (numberOfDishes($placeId, $arSection["ID"]) > 0) $types .= "[".$arSection["NAME"]."]";
	}
	
	return $types;
}


function GetTypeName($typeID){
	$query = "SELECT NAME FROM b_iblock_section WHERE ID = ".$typeID;
	$result = mysql_query($query);
	$name = mysql_fetch_row($result);

	return iconv('WINDOWS-1251', 'UTF-8', $name[0]);
}

function GetTypeParentID($typeID){
	$query = "SELECT IBLOCK_SECTION_ID FROM b_iblock_section WHERE ID = ".$typeID;
	$result = mysql_query($query);
	$id = mysql_fetch_row($result);
	return $id[0];
}

function getSvgSchemePath($place_tid){
  $query = "SELECT VALUE FROM b_iblock_element_property WHERE IBLOCK_PROPERTY_ID = 51 AND `IBLOCK_ELEMENT_ID` = ".$place_tid;
  $result = mysql_query($query);
  $svg_fid = mysql_fetch_row($result);
  $svg_fid[0];  
  return CFile::GetPath($svg_fid[0]);	
}
 
function GetEatByPlace($placeID){ 
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
	CModule::IncludeModule("iblock");
	
	echo "<eats>";
	
	$strSql = "SELECT IBLOCK_ELEMENT_ID FROM b_iblock_element_property WHERE IBLOCK_PROPERTY_ID = 61 AND VALUE = ".$placeID;
	$res = $DB->Query($strSql);
	while($arElement = $res->GetNext()) {
		
		$strSql2 = "SELECT * FROM b_iblock_element WHERE ID = ".$arElement["IBLOCK_ELEMENT_ID"];
		$res2 = $DB->Query($strSql2);
		$arElement2 = $res2->GetNext();
		
		if (($arElement2["ACTIVE"] == "Y") && ($arElement2["IBLOCK_ID"] == "4")) {
					
			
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
						$dishProps["dwei"] = $arProperties['VALUE'];
					break;
					case "75":
						$dishProps["units"] = $arProperties['VALUE'];
					break;
				}
			}
				
			$dName = iconv('WINDOWS-1251', 'UTF-8', $arElement2["NAME"]);
			$details = iconv('WINDOWS-1251', 'UTF-8', $arElement2["DETAIL_TEXT"]);
			$dishProps["dwei"] = iconv('WINDOWS-1251', 'UTF-8', $dishProps["dwei"]);
			$parentID = GetTypeParentID($arElement2["IBLOCK_SECTION_ID"]);
				
			echo "<eat>";
			echo "<id>".$arElement2["ID"]."</id>";
			echo "<title>".$dName."</title>";
			echo "<table>"; 
				if ($dishProps["res"]) echo "1"; else echo "0";
			echo "</table>";
			echo "<pickup>";
				if ($dishProps["tkw"]) echo "1"; else echo "0";
			echo "</pickup>";
			echo "<deliv>";
				if ($dishProps["del"]) echo "1"; else echo "0";
			echo "</deliv>";
			
			echo "<weight>".round ($dishProps["wei"])."</weight>";
			echo "<about>".$details."</about>";
			echo "<price>".$dishProps["prc"]."00</price>";
			
			if (!$parentID) 
				echo "<type>".GetTypeName($arElement2["IBLOCK_SECTION_ID"])."</type><type2> </type2>";
			else 
				echo "<type>".GetTypeName($parentID)."</type><type2>".GetTypeName($arElement2["IBLOCK_SECTION_ID"])."</type2>";
			
			if ($arElement2["SORT"] != "500") echo "<sort>".$arElement2["SORT"]."</sort>";
			if ($dishProps["units"]) echo "<units>".$dishProps["units"]."</units>";
			
			if ($dishProps["dwei"]) echo "<dwei>".$dishProps["dwei"]."</dwei>";

			echo "</eat>";
		
		}
		
	}	
	echo "</eats>";
}



function GetPlaceTypes(){
	

	echo "<placestype>";
	echo "<type><title>???????</title><id>23</id></type>";
	echo "<type><title>????-???</title><id>24</id></type>";
	echo "<type><title>????</title><id>25</id></type>";
	echo "<type><title>????</title><id>26</id></type>";
	echo "<type><title>???????</title><id>27</id></type>";
	echo "<type><title>????????</title><id>28</id></type>";
	echo "<type><title>????</title><id>29</id></type>";
	echo "<type><title>???</title><id>30</id></type>";
	echo "</placestype>";
	
	
	/*CModule::IncludeModule("iblock");
	$placeTypes = CIBlockSection::GetList(Array("left_margin"=>"asc", "depth_level"=>3), array('IBLOCK_ID' => 5), false, false);
	
	while ($arSection = $placeTypes->Fetch()) {
		echo "<type>";
		echo "<title>".$arSection["NAME"]."</title>";
		echo "<id>".$arSection["ID"]."</id>";
		echo "</type>";
	}*/

} 


function GetTypeIcon($typeName){
	
	CModule::IncludeModule("iblock");
	
	$typeName = urldecode($typeName);
	$typeName = iconv('UTF-8','CP1251', $typeName); 
	
	//echo $typeName;
		
	$dishTypes = CIBlockSection::GetList(Array("left_margin"=>"asc"), array('IBLOCK_ID' => 4, 'NAME' => $typeName), false, Array("UF_TYPE_ICON"));
	$arSection = $dishTypes->Fetch();	
	//dump($arSection);
	return CFile::GetPath($arSection["UF_TYPE_ICON"]);

}

function GetActions(){
	
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
	
	echo "<actions>";
		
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
				
				echo "<act>";
				echo "<ttl>".$arElement["NAME"]."</ttl>";
				echo "<tp>".$actionType."</tp>";
				echo "<pl>".$actionPlace."</pl>";
				echo "<imw>".$image["WIDTH"]."</imw>";
				echo "<imh>".$image["HEIGHT"]."</imh>";
				echo "<imn>".CFile::GetPath($arElement["DETAIL_PICTURE"])."</imn>";
				echo "</act>";
	
			}
		}
		
	echo "</actions>";
}

// ??????? ??????? ?????? ?? ????? ?????????? ????????
function svgFrameSizes($place_tid){
  $sizes = array(
    'height' => 760,
    'width' => 1040,
    'left' => 0,
    'top' => 0,
  );
  
  switch ($place_tid) {
	
	case "355": // mabi
		$sizes['height'] = 700;
		$sizes['width'] = 1030;
		$sizes['top'] = -10;
		break;
	
	case "356": // ??????
		$sizes['height'] = 780;
		$sizes['width'] = 990;
		$sizes['top'] = 0;
		break;
	
	case "320": // 27 ??????
		$sizes['height'] = 780;
		$sizes['width'] = 760;
		$sizes['top'] = -80;
		$sizes['left'] = 195;
		break;
		
	case "358": // ??? ????
		$sizes['height'] = 600;
		$sizes['width'] = 760;
		$sizes['top'] = 20;
		break;	
		
	case "353": // freesia
		$sizes['height'] = 710;
		$sizes['width'] = 730;
		$sizes['top'] = 0;
		$sizes['left'] = 30;
		break;	
		
	case "362": // ???-????
		$sizes['height'] = 720;
		$sizes['width'] = 810;
		$sizes['top'] = 0;
		break;		
		
	case "357": // ??????
		$sizes['height'] = 700;
		$sizes['width'] = 780;
		$sizes['top'] = 50;
		$sizes['left'] = 0;
		break;
		
	case "359": // ???
		$sizes['height'] = 720;
		$sizes['width'] = 770;
		$sizes['top'] = 0;
		break;	
	
	case "352": // ???????
		$sizes['height'] = 650;
		$sizes['width'] = 770;
		$sizes['top'] = 0;
		break;
	
	case "342": // ti amo
		$sizes['height'] = 700;
		$sizes['width'] = 1020;
		$sizes['top'] = 160;
		break;	
		
	case "319": // giani
		$sizes['height'] = 760;
		$sizes['width'] = 860;
		$sizes['top'] = -50;
		break;	
		
	case "324": // grill house
		$sizes['height'] = 760;
		$sizes['width'] = 800;
		break;	
		
	case "341": // montekki
		$sizes['height'] = 780;
		$sizes['width'] = 880;
		$sizes['top'] = 0;
		$sizes['left'] = 0;
		break;	
	
	case "349": // ???? ?????
		$sizes['height'] = 740;
		$sizes['width'] = 820;
		$sizes['top'] = -20;
		break;	
		
	case "323": // del mar
		$sizes['height'] = 760;
		$sizes['width'] = 1040;
		$sizes['top'] = 30;
		break;	
		
	case "322": // chillout
		$sizes['height'] = 720;
		$sizes['width'] = 780;
		$sizes['top'] = -20;
		break;	
	}
  
  return $sizes;	
}
//---------------------------------------


?>
