<?php

$GLOBALS["domain"] = 'http://gjtaxi.ru';

// подключение ядра битрикса
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 

// или подключение к базе
include ("settings.php");

$dbh = mysql_connect($host, $user, $pswd) or die("Не могу соединиться с MySQL.");
mysql_select_db($database) or die("Не могу подключиться к базе.");
mysql_query ("set character_set_results='utf8'");


/* ---------- Вариант с битриксовыми запросами ------------
$strSql = "SELECT ID, NAME, PERSONAL_MOBILE, PERSONAL_PHOTO FROM b_user WHERE ACTIVE = 'Y'";
$res = $DB->Query($strSql);
while($arElement = $res->GetNext()) {
	echo $arElement["NAME"];
}
*/

$query = "SELECT NAME FROM b_user WHERE ACTIVE = 'Y'";
$q = mysql_query($query);
$i = 0;
$elCount = count(mysql_fetch_array($q, MYSQL_ASSOC));


while ($row = mysql_fetch_array($q, MYSQL_ASSOC)) {
	echo $row["NAME"];
}

?>