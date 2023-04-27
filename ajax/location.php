<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 

if ($_REQUEST["type"]=="set_current_city") {
	$city = htmlspecialcharsbx($_REQUEST["code"]);
	$_SESSION['CITY_CODE']=$city;
	global $APPLICATION;
	$APPLICATION->set_cookie("CITY_CODE", $city, time()+60*60*24*30*12*2, "/", $_SERVER['HTTP_HOST']);
	echo cityName($_REQUEST["id"]);
}


?>
