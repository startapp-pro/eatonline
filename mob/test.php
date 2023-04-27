<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
$APPLICATION->SetPageProperty("maps_api", true);
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_after.php");?>

<?
$res = CIBlockElement::GetList(Array(), Array('IBLOCK_ID'=> 5, 'ID' => 30503), false, false, Array("NAME", "PROPERTY_PLACE_ZONES_JSON", "PROPERTY_PLACE_ON_MAP", "PROPERTY_PLACE_MAP_MARKER"));
if($ob = $res->GetNextElement()) {
	$placeInfo = $ob->GetFields();
	$zonesJsonLink = CFile::GetPath($placeInfo["PROPERTY_PLACE_ZONES_JSON_VALUE"]);
	$placeCoordinates = explode(",", $placeInfo["PROPERTY_PLACE_ON_MAP_VALUE"]);
	$markersMap = allSvgMarkers();
	$markerPath = $markersMap[$placeInfo["PROPERTY_PLACE_MAP_MARKER_VALUE"]];
}

?>
<div id="delivery-zones"></div>

<script>

var zonesJsonLink = "<?=$zonesJsonLink?>";


ymaps.ready(init);

function init() {
	
	
	function initMap(myCoords) {
		
		var myMap = new ymaps.Map('delivery-zones', {
			center: myCoords,
			zoom: 12,
			controls: ['geolocationControl', 'searchControl', 'zoomControl']
		});
		
		userMarker = new ymaps.Placemark(myCoords, {
			hintContent: 'hintContent',
			balloonContent: 'balloonContent'
		}, {
			iconLayout: 'default#image',
			iconImageHref: '/include/svg/user_pin.svg',
			iconImageSize: [40, 54],
			iconImageOffset: [-20, -54]
		});
		myMap.geoObjects.add(userMarker);
		
		var placeCoords = [<?=$placeCoordinates[1].",".$placeCoordinates[0]?>];
		console.log(placeCoords);
		placeMarker = new ymaps.Placemark(placeCoords, {
			hintContent: 'hintContent',
			balloonContent: 'balloonContent'
		}, {
			iconLayout: 'default#image',
			iconImageHref: '<?=$markerPath?>',
			iconImageSize: [40, 54],
			iconImageOffset: [-20, -54]
		});
		myMap.geoObjects.add(placeMarker);
		
		
		function onZonesLoad(json) {

			var deliveryZones = ymaps.geoQuery(json).addToMap(myMap);
			deliveryZones.each(function (obj) {
				obj.options.set({fillColor: obj.properties.get('fill'), strokeColor: obj.properties.get('stroke'), fillOpacity: 0.4});
				obj.properties.set('balloonContent', obj.properties.get('description'));
				//obj.properties.set('balloonContentHeader', 'Стоимость доставки: ' + obj.properties.get('price') + ' р.')
			});
			
			function highlightResult() {
				// Сохраняем координаты переданного объекта.
				var coords = [39.724436, 43.577192];
				
				//console.log(coords);
				
				// Находим полигон, в который входят переданные координаты.
				polygon = deliveryZones.searchContaining(coords).get(0);
				
				console.log(polygon);
				
				
				if (polygon) {
					// Уменьшаем прозрачность всех полигонов, кроме того, в который входят переданные координаты.
					deliveryZones.setOptions('fillOpacity', 0.4);
					polygon.options.set('fillOpacity', 0.8);
					// Перемещаем метку с подписью в переданные координаты и перекрашиваем её в цвет полигона.
					//deliveryPoint.geometry.setCoordinates(coords);
					//deliveryPoint.options.set('iconColor', polygon.options.get('fillColor'));
					// Задаем подпись для метки.
					/*if (typeof(obj.getThoroughfare) === 'function') {
						setData(obj);
					} else {
						// Если вы не хотите, чтобы при каждом перемещении метки отправлялся запрос к геокодеру,
						// закомментируйте код ниже.
						ymaps.geocode(coords, {results: 1}).then(function (res) {
							var obj = res.geoObjects.get(0);
							setData(obj);
						});
					}*/
				} else {
					// Если переданные координаты не попадают в полигон, то задаём стандартную прозрачность полигонов.
					deliveryZones.setOptions('fillOpacity', 0.4);
					// Перемещаем метку по переданным координатам.
					/*deliveryPoint.geometry.setCoordinates(coords);
					// Задаём контент балуна и метки.
					deliveryPoint.properties.set({
						iconCaption: 'Доставка транспортной компанией',
						balloonContent: 'Cвяжитесь с оператором',
						balloonContentHeader: ''
					});
					// Перекрашиваем метку в чёрный цвет.
					deliveryPoint.options.set('iconColor', 'black');*/
				}

				/*function setData(obj){
					var address = [obj.getThoroughfare(), obj.getPremiseNumber(), obj.getPremise()].join(' ');
					if (address.trim() === '') {
						address = obj.getAddressLine();
					}
					deliveryPoint.properties.set({
						iconCaption: address,
						balloonContent: address,
						balloonContentHeader: '<b>Стоимость доставки: ' + polygon.properties.get('price') + ' р.</b>'
					});
				}*/
			}
			
			highlightResult();
			
		}

		$.ajax({
			url: zonesJsonLink,
			dataType: 'json',
			success: onZonesLoad
		});
		
	}
	
	var geolocation = ymaps.geolocation;
	
	geolocation.get({
        provider: 'yandex',
        mapStateAutoApply: true
    }).then(function (result) {
		
		console.log("вычисленное через ip");
		console.log(result.geoObjects.position);
		initMap(result.geoObjects.position);
		
		
    });

    /*geolocation.get({
        provider: 'browser',
        mapStateAutoApply: true
    }).then(function (result) {
		
		console.log("полученное через браузер");
		console.log(result);
		alert(result.geoObjects.position);
	
    });*/
	
	/*ymaps.geocode('Сочи, Орджоникидзе 11', {
        results: 1
    }).then(function (res) {
		// Выбираем первый результат геокодирования.
		var firstGeoObject = res.geoObjects.get(0);
			// Координаты геообъекта.
		myCoords = firstGeoObject.geometry.getCoordinates();
		console.log(myCoords);
		
		initMap(myCoords);
	});*/
	
}

</script>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
