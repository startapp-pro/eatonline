<?

function dishPrice($id){
	global $DB;
	$q = "SELECT PRICE FROM b_catalog_price WHERE PRODUCT_ID = ".$id;
	$res = $DB->Query($q);
	$row = $res->Fetch();	
	return substr($row["PRICE"],0,-3);
}

function dishWeight($id){
	global $DB;
	$q = "SELECT WEIGHT FROM b_catalog_product WHERE ID = ".$id;
	$res = $DB->Query($q);
	$row = $res->Fetch();	
	return $row["WEIGHT"];
}

?>