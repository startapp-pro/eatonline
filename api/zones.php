<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
CModule::IncludeModule("iblock");

$res = CIBlockElement::GetList(Array(), Array('IBLOCK_ID'=> 5, 'ID' => $_REQUEST["place"]), false, false, Array("NAME", "PROPERTY_PLACE_ADRESS", "PROPERTY_PLACE_ZONES_JSON", "PROPERTY_PLACE_ON_MAP", "PROPERTY_PLACE_MAP_MARKER"));
if($ob = $res->GetNextElement()) {
	$placeInfo = $ob->GetFields();
	$placeName = $placeInfo["NAME"];
	$placeAddress = $placeInfo["PROPERTY_PLACE_ADRESS_VALUE"];
	$zonesJsonLink = CFile::GetPath($placeInfo["PROPERTY_PLACE_ZONES_JSON_VALUE"]);
	$zonesJson = win(CMain::GetFileContent($_SERVER["DOCUMENT_ROOT"].$zonesJsonLink));
	$coordinates = explode(",", $placeInfo["PROPERTY_PLACE_ON_MAP_VALUE"]);
	$markersMap = allSvgMarkers();
	$iconPath = $markersMap[$placeInfo["PROPERTY_PLACE_MAP_MARKER_VALUE"]];
}

?>
<html><head>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<script type="text/javascript" src="https://api-maps.yandex.ru/2.1.72/?apikey=dbeee137-f1da-4ad4-85b6-9056f9062283&lang=ru_RU&amp;coordorder=longlat"></script>
<script type="text/javascript" src="../bitrix/templates/mobile/assets/vendor/jquery/jquery-2.2.4.min.js"></script>
</head><body style="margin:0;">
<div id="zonesmap" style="width: <?=htmlspecialcharsbx($_REQUEST["width"])?>px; height: <?=htmlspecialcharsbx($_REQUEST["height"])?>px"></div>

<script>
var placeLAT = <?=$coordinates[0]?>;
var placeLON = <?=$coordinates[1]?>;
var userCoords;
var iconPath = '<?=$iconPath?>';
var zoom = 13;
var zonesLink = "../<?=$zonesJsonLink?>";
var zonesJson = '<?=$zonesJson?>';
var myPlacemark;
var deliveryZones;
var myMap;

<?if ($_REQUEST["my_lat"] && $_REQUEST["my_lon"]) {?>
userCoords = [<?=htmlspecialcharsbx($_REQUEST["my_lon"])?>, <?=htmlspecialcharsbx($_REQUEST["my_lat"])?>];
<?}?>

function showZonePrice(coords) {
	var polygon = deliveryZones.searchContaining(coords).get(0);	
	if (polygon) {
		alert(polygon.properties._data.description);
	} else {
		alert("");
	}
}

function showMyMarker(myCoords) {
	if (myPlacemark) {
		myMap.geoObjects.remove(myPlacemark);
	}
	myPlacemark = new ymaps.Placemark(myCoords, 
		{}, 
		{
			iconLayout: 'default#image',
			iconImageHref: '/include/svg/user_pin.svg',
			iconImageSize: [40, 54],
			iconImageOffset: [-20, -54]
		}
	);
	myMap.geoObjects.add(myPlacemark);
	myMap.panTo(myCoords, {flying: 1});
	showZonePrice(myCoords);
}

function showMyMarkerFromAndroid(myCoords) {
	if (myPlacemark) {
		myMap.geoObjects.remove(myPlacemark);
	}
	myPlacemark = new ymaps.Placemark(myCoords, 
		{}, 
		{
			iconLayout: 'default#image',
			iconImageHref: '/include/svg/user_pin.svg',
			iconImageSize: [40, 54],
			iconImageOffset: [-20, -54]
		}
	);
	myMap.geoObjects.add(myPlacemark);
	myMap.panTo(myCoords, {flying: 1});
	var polygon = deliveryZones.searchContaining(myCoords).get(0);
	return polygon.properties._data.description;	
}

function detectLocation(address) {
	ymaps.geocode(address, {
		results: 1
	}).then(function (res) {
		var firstGeoObject = res.geoObjects.get(0);
		coords = firstGeoObject.geometry.getCoordinates();
		var coordinates = (coords) ? coords : firstGeoObject.geometry._coordinates;
		showMyMarker(coordinates);
	});
}

function detectLocationFromAndroid(address) {
	ymaps.geocode(address, {
		results: 1
	}).then(function (res) {
		var firstGeoObject = res.geoObjects.get(0);
		coords = firstGeoObject.geometry.getCoordinates();
		var coordinates = (coords) ? coords : firstGeoObject.geometry._coordinates;
		var polygon = deliveryZones.searchContaining(coordinates).get(0);
		return polygon.properties._data.description;	
	});
}

function init () {

	myMap = new ymaps.Map('zonesmap', {
		center: [placeLON, placeLAT],
		zoom: zoom,
		controls: ['zoomControl'/*, 'fullscreenControl'*/]
	});

	var placePlacemark = new ymaps.Placemark(
		[placeLON, placeLAT], 
		{
			balloonContentHeader: '<?=trimCityName($placeName)?>',
			balloonContentBody: '<?=trimCityName($placeAddress)?>',
		}, 
		{
			iconLayout: 'default#image',
			iconImageHref: 'https://'+location.hostname+iconPath,
			iconImageSize: [40, 54],
			iconImageOffset: [-20, -54]
		}
	);
	myMap.geoObjects.add(placePlacemark);
	
	setTimeout(function() { 
		myMap.setZoom(zoom);
	}, 1000);

	var functionNames = [];
	Object.getOwnPropertyNames(myMap).forEach(function(property) {
	  if(typeof myMap[property] === 'function') {
	    functionNames.push(property);
	  }
	});
	
	function onZonesLoad(json) {	
		deliveryZones = ymaps.geoQuery(json).addToMap(myMap);
		deliveryZones.each(function (obj) {
			if (obj.properties.get('description')) {
				obj.options.set({fillColor: obj.properties.get('fill'), strokeColor: obj.properties.get('stroke'), fillOpacity: 0.4});
				obj.properties.set('balloonContent', obj.properties.get('description'));
				obj.properties.set('balloonContentHeader', '<?=win("Стоимость доставки:")?>');
			} else {
				obj.options.set({opacity: 0});
			}
		});
		if (userCoords) {
			showMyMarker(userCoords);
		}
	}

	
	/*
	$.ajax({
		url: zonesLink,
		dataType: 'json',
		success: onZonesLoad
	});*/
	onZonesLoad(zonesJson);
}

ymaps.ready(init);
</script>
</body>