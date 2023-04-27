<?php


// название свойства по ИД
function propNameByID ($id){
	$q = "SELECT VALUE FROM b_iblock_property_enum WHERE ID = ".$id;
	$r2 = mysql_query($q);
	$m2 = mysql_fetch_array($r2);	
	return $m2['VALUE'];
}


// название кухни
function kitchenNameByID ($id){
	$q = "SELECT NAME FROM b_iblock_element WHERE ID = ".$id;
	$r2 = mysql_query($q);
	$m2 = mysql_fetch_array($r2);		
	return $m2['NAME'];
}


// вернуть суммарное количество блюд конкретного заведения
function getPlaceDishesAndTablesCount($place_tid){

  $query = "SELECT IBLOCK_ELEMENT_ID FROM b_iblock_element_property WHERE VALUE = ".$place_tid;
  $q = mysql_query($query);
  $dishes = 0;
  $tables = 0;

  while ($row = mysql_fetch_array($q, MYSQL_ASSOC)) {
		$query2 = "SELECT IBLOCK_ID, ACTIVE FROM b_iblock_element WHERE ID = ".$row["IBLOCK_ELEMENT_ID"];
  		$result2 = mysql_query($query2);
  		$row2 = mysql_fetch_array($result2, MYSQL_ASSOC);
  		
		if ($row2["IBLOCK_ID"] == "4" && $row2["ACTIVE"] == "Y") $dishes++;
		if ($row2["IBLOCK_ID"] == "10" && $row2["ACTIVE"] == "Y") $tables++;
		
   }
   $counts[0] = $dishes;
   $counts[1] = $tables;
   return $counts;
}




function deliveryZonesSid($place_tid){
  $query = "SELECT VALUE FROM b_iblock_element_property WHERE IBLOCK_PROPERTY_ID = 56 AND `IBLOCK_ELEMENT_ID` = ".$place_tid;
  $result = mysql_query($query);
  $sid = mysql_fetch_row($result);  
  return $sid[0];	
}
//---------------------------------------



function getSvgSchemePath($place_tid){
  $query = "SELECT VALUE FROM b_iblock_element_property WHERE IBLOCK_PROPERTY_ID = 51 AND `IBLOCK_ELEMENT_ID` = ".$place_tid;
  $result = mysql_query($query);
  $svg_fid = mysql_fetch_row($result);
  $svg_fid[0];  
  return CFile::GetPath($svg_fid[0]);	
}


?>