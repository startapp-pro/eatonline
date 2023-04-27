<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-Type: text/html; charset=utf-8');
global $DB;
$q = "SELECT VALUE FROM b_iblock_element_property WHERE IBLOCK_PROPERTY_ID = 56 AND `IBLOCK_ELEMENT_ID` = ".htmlspecialcharsbx($_REQUEST['place']);	
$res = $DB->Query($q);
$row = $res->Fetch();
?>
<html>
<head>
<style>.ymaps-2-1-47-ground-pane {filter: grayscale(1);}</style>
</head>
<body style='margin:0'>

<script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor<?=$row["VALUE"]?>&amp;width=1000&amp;height=700&amp;lang=ru_RU&amp;scroll=true&amp;apikey=dbeee137-f1da-4ad4-85b6-9056f9062283"></script>

</script>
</body></html>