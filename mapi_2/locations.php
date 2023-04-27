<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
include ("functions/global.php");
CModule::IncludeModule("iblock");

/*
if ($_REQUEST["areas_of"]) {
	$res = CIBlockSection::GetByID(17);
	if($ar_res = $res->GetNext()) {
		
		$areas = explode('<br />', str_replace("\n", "", toUTF($ar_res["DESCRIPTION"])));
		//dump($areas);
		
		echo "{\"areas\":";
		echo json_encode($areas, JSON_UNESCAPED_UNICODE);
		die("}");
	}
}*/

function json_encode_($string) {
  $arrayUtf = array('\u0410', '\u0430', '\u0411', '\u0431', '\u0412', '\u0432', '\u0413', '\u0433', '\u0414', '\u0434', '\u0415', '\u0435', '\u0401', '\u0451', '\u0416', '\u0436', '\u0417', '\u0437', '\u0418', '\u0438', '\u0419', '\u0439', '\u041a', '\u043a', '\u041b', '\u043b', '\u041c', '\u043c', '\u041d', '\u043d', '\u041e', '\u043e', '\u041f', '\u043f', '\u0420', '\u0440', '\u0421', '\u0441', '\u0422', '\u0442', '\u0423', '\u0443', '\u0424', '\u0444', '\u0425', '\u0445', '\u0426', '\u0446', '\u0427', '\u0447', '\u0428', '\u0448', '\u0429', '\u0449', '\u042a', '\u044a', '\u042b', '\u044b', '\u042c', '\u044c', '\u042d', '\u044d', '\u042e', '\u044e', '\u042f', '\u044f');
  $arrayCyr = array('А', 'а', 'Б', 'б', 'В', 'в', 'Г', 'г', 'Д', 'д', 'Е', 'е', 'Ё', 'ё', 'Ж', 'ж', 'З', 'з', 'И', 'и', 'Й', 'й', 'К', 'к', 'Л', 'л', 'М', 'м', 'Н', 'н', 'О', 'о', 'П', 'п', 'Р', 'р', 'С', 'с', 'Т', 'т', 'У', 'у', 'Ф', 'ф', 'Х', 'х', 'Ц', 'ц', 'Ч', 'ч', 'Ш', 'ш',  'Щ', 'щ', 'Ъ', 'ъ', 'Ы', 'ы', 'Ь', 'ь', 'Э', 'э', 'Ю', 'ю', 'Я', 'я');
  return str_replace($arrayUtf,$arrayCyr,json_encode($string));
}


$rs = CIBlockSection::GetList(
   array('SECTION'=>'ASC'),
   array('IBLOCK_ID'=>5),
   false,
   Array("UF_#ваше свойство#"),
   false
);
$locCount = 0;	

echo "[";
while($ar_result = $rs->GetNext()) {
	
	if (numberOfPlacesInCityWithoutSoon($ar_result["ID"]) > 0) {
		
		$areas = explode('<br />', str_replace("\n", "", toUTF($ar_result["DESCRIPTION"])));
		$parent = $ar_result["IBLOCK_SECTION_ID"] ? $ar_result["IBLOCK_SECTION_ID"] : 0;
		
	
		if ($locCount > 0) echo ",";
		echo "{";
			echo "\"id\": ".$ar_result["ID"].", ";
			echo "\"name\": \"".toUTF($ar_result["NAME"])."\", ";
			//if ($ar_result["IBLOCK_SECTION_ID"]) 
				echo "\"par\": ".$parent.", ";
			echo "\"sort\": ".$ar_result["SORT"].", ";
			echo "\"areas\": \"".implode("|", $areas)."\"";
		echo "}";
		
		$locCount++;	
	}	
}
echo "]";
?>