<?
function toUTF ($string){
	$string = iconv('WINDOWS-1251', 'UTF-8', $string);
	return $string;
}
function toWIN ($string){
	$string = iconv('UTF-8', 'WINDOWS-1251', $string);
	return $string;
}

function normalizeString ($string) {
	$string = str_replace ("\\","/", $string);
	$string = str_replace ("&quot;", "\\\"", $string);
	$string = trim($string);
	return $string;
}

function dateToUnix ($dateStr) {
	$arr = explode(" ",$dateStr); 
	$arr_date=explode("-",$arr[0]); 
	$arr_time=explode(":",$arr[1]); 	
	return mktime($arr_time[0], $arr_time[1], $arr_time[2], $arr_date[1], $arr_date[2], $arr_date[0] ); 
}

function propertyNameByID ($id){
	global $DB;
	$q = "SELECT VALUE FROM b_iblock_property_enum WHERE ID = ".$id;	
	$res = $DB->Query($q);
	$row = $res->Fetch();
	return toUTF($row["VALUE"]);
}
function nameByID ($id){
	global $DB;
	$q = "SELECT NAME FROM b_iblock_element WHERE ID = ".$id;	
	$res = $DB->Query($q);
	$row = $res->Fetch();
	return toUTF($row["NAME"]);
}
/*
function cityOfPlace ($id){
	global $DB;
	$q = "SELECT IBLOCK_SECTION_ID FROM b_iblock_element WHERE ID = ".$id;	
	$res = $DB->Query($q);
	$row = $res->Fetch();
	return $row["IBLOCK_SECTION_ID"];
}*/


?>