<?
function isMobileDevice() {
	$iphone = strpos($_SERVER['HTTP_USER_AGENT'],"iPhone"); 
	$android = strpos($_SERVER['HTTP_USER_AGENT'],"Android"); 
	$palmpre = strpos($_SERVER['HTTP_USER_AGENT'],"webOS"); 
	$berry = strpos($_SERVER['HTTP_USER_AGENT'],"BlackBerry"); 
	$ipod = strpos($_SERVER['HTTP_USER_AGENT'],"iPod"); 
	$mobile = strpos($_SERVER['HTTP_USER_AGENT'],"Mobile"); 
	$symb = strpos($_SERVER['HTTP_USER_AGENT'],"Symbian"); 
	$operam = strpos($_SERVER['HTTP_USER_AGENT'],"Opera M"); 
	$htc = strpos($_SERVER['HTTP_USER_AGENT'],"HTC_"); 
	$fennec = strpos($_SERVER['HTTP_USER_AGENT'],"Fennec/"); 
	$winphone = strpos($_SERVER['HTTP_USER_AGENT'],"WindowsPhone"); 
	$wp7 = strpos($_SERVER['HTTP_USER_AGENT'],"WP7"); 
	$wp8 = strpos($_SERVER['HTTP_USER_AGENT'],"WP8");
	
	if ($ipad || $iphone || $android || $palmpre || $ipod || $berry || $mobile || $symb || $operam || $htc || $fennec || $winphone || $wp7 || $wp8)
		return true;
	else 	
		return false;
}

function redirectToMobilePage($desktopURL) {
	
	$mobileURL = "/mobile";
	
	if (strpos($desktopURL, "/place/") !==false) {
		$mobileURL = "/mobile/place.php?ID=".$_REQUEST["ID"];
		if ($_REQUEST["mtype"])
			$mobileURL.= "&mtype=".$_REQUEST["mtype"];
		if ($_REQUEST["stype"])
			$mobileURL.= "&stype=".$_REQUEST["stype"];
		if ($_REQUEST["dish"])
			$mobileURL.= "&dish=".$_REQUEST["dish"];
	}

	if (strpos($desktopURL, "/telephones.php") !==false) $mobileURL = "/mobile/place_phones.php";
	
	if (strpos($desktopURL, "/dtype.php") !==false) $mobileURL = "/mobile/?dtype=".$_REQUEST["type"];

	if (strpos($desktopURL, "/delivery") !==false) $mobileURL = "/mobile/?service=delivery";

	if (strpos($desktopURL, "/takeaway") !==false) $mobileURL = "/mobile/?service=takeaway";

	if (strpos($desktopURL, "/reservation") !==false) $mobileURL = "/mobile/?service=reservation";

	return $mobileURL;
}



?>