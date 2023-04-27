<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
CModule::IncludeModule("iblock");
$db_props = CIBlockElement::GetProperty(5, $_REQUEST["place"], array("sort" => "asc"), Array("CODE"=>"PLACE_ON_MAP"));
if($ar_props = $db_props->Fetch()) $coordinates = explode(",", $ar_props["VALUE"]);
$db_props = CIBlockElement::GetProperty(5, $_REQUEST["place"], array("sort" => "asc"), Array("CODE"=>"PLACE_MAP_MARKER"));

$markersMap = allSvgMarkers();
if($ar_props = $db_props->Fetch()) 
	$iconPath = $markersMap[$ar_props["VALUE"]];

$res = CIBlockElement::GetByID($_REQUEST["place"]);
if($ar_res = $res->GetNext())
$placeName = $ar_res['NAME'];

?>

<html><head>
<script type="text/javascript" src="https://api-maps.yandex.ru/2.1/?lang=ru_RU"></script>
</head><body style="margin:0;">
<div id="onmap" style="width: <?=htmlspecialcharsbx($_REQUEST["width"])?>px; height: <?=htmlspecialcharsbx($_REQUEST["height"])?>px"></div>

<script>
var placeLAT = <?=$coordinates[0]?>;
var placeLON = <?=$coordinates[1]?>;
var iconPath = '<?=$iconPath?>';
var centerLAT = placeLAT;
var centerLON = placeLON;
var zoom = 13;

<?if ($_REQUEST["my_lat"] && $_REQUEST["my_lon"]) {?>
centerLAT = (<?=htmlspecialcharsbx($_REQUEST["my_lat"])?>+placeLAT) / 2;
centerLON = (<?=htmlspecialcharsbx($_REQUEST["my_lon"])?>+placeLON) / 2;

var latDiff = (placeLAT - <?=htmlspecialcharsbx($_REQUEST["my_lat"])?>) * 111144;
var lonDiff = (placeLON - <?=htmlspecialcharsbx($_REQUEST["my_lon"])?>) * 111144;
var distance = Math.sqrt(Math.abs(latDiff*latDiff - lonDiff*lonDiff));
zoom = Math.round(13.594 - distance * 0.0000851) - 1;
console.log(zoom);
<?}?>

function init () {
	var myMap = new ymaps.Map("onmap", {
			center: [centerLAT, centerLON],
			zoom: zoom,
			controls: ['default', 'routeEditor']
	});

	var myPlacemark = new ymaps.Placemark(
		[placeLAT, 
		placeLON], 
		{
			balloonContentBody: '<?=$placeName?>',
		}, 
		{
			iconLayout: 'default#image',
			iconImageHref: 'http://'+location.hostname+iconPath,
			iconImageSize: [40, 54],
			iconImageOffset: [-20, -54]
		}
	);
	myMap.geoObjects.add(myPlacemark);
	
	<?if ($_REQUEST["my_lat"] && $_REQUEST["my_lon"]) {?>
	var iPlacemark = new ymaps.Placemark(
		[<?=htmlspecialcharsbx($_REQUEST["my_lat"])?>, 
		<?=htmlspecialcharsbx($_REQUEST["my_lon"])?>], 
		{
			balloonContentBody: '<?echo iconv('UTF-8', 'WINDOWS-1251', "Ваше местоположение");?>',
		}, 
		{
			iconLayout: 'default#image',
			iconImageHref: '/include/svg/user_pin.svg',
			iconImageSize: [40, 54],
			iconImageOffset: [-20, -54]
		}
	);
	myMap.geoObjects.add(iPlacemark);
	
	<?}?>
	setTimeout(function() { 
		myMap.setZoom(zoom);
	}, 1000);

	console.log(myMap);

	var functionNames = [];
	Object.getOwnPropertyNames(myMap).forEach(function(property) {
	  if(typeof myMap[property] === 'function') {
	    functionNames.push(property);
	  }
	});
	console.log(functionNames);
	
	//setTimeout(myMap.setZoom(14), 5000);
}
ymaps.ready(init);
</script>
</body>

