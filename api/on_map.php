<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
CModule::IncludeModule("iblock");

$result = CIBlockElement::GetList(Array(), Array("IBLOCK_ID"=>5, "SECTION_ID"=>$_REQUEST["location"]), false, false, Array());
$places = Array();
$summaryX = 0.0;
$summaryY = 0.0;
while($ar_result = $result->GetNext()){
	$place = Array();
	$placeProperties = getPlaceProperties($ar_result["ID"]);
	if (($ar_result["ACTIVE"] == "Y") && ($placeProperties["soon"] != "32")) {
		$place["id"] = (int)$ar_result["ID"];
		$place["name"] = utf(trimCityName($ar_result["NAME"]));
		$place["ophour"] = $placeProperties["open_hour"];
		$place["clhour"] = $placeProperties["close_hour"];
		$place["logo"] = $placeProperties["logo"];
		$place["xpos"] = $placeProperties["xpos"];
		$place["ypos"] = $placeProperties["ypos"];
		$place["output"] = $placeProperties["output_day"];
		$places[] = $place;
		$summaryX += $place["xpos"];
		$summaryY += $place["ypos"];
	}
}
$placesJson = json_encode($places);
if (count($places) > 0) {
	$centerX = $summaryX / count($places);
	$centerY = $summaryY / count($places);
}
?>
<html><head>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<script type="text/javascript" src="https://api-maps.yandex.ru/2.1.72/?apikey=dbeee137-f1da-4ad4-85b6-9056f9062283&lang=ru_RU&amp;coordorder=longlat"></script>
<script type="text/javascript" src="../bitrix/templates/mobile/assets/vendor/jquery/jquery-2.2.4.min.js"></script>
<style>
.ymaps-2-1-79-ground-pane,
.ymaps-2-1-80-ground-pane,
.ymaps-2-1-81-ground-pane,
.ymaps-2-1-82-ground-pane,
.ymaps-2-1-83-ground-pane,
.ymaps-2-1-84-ground-pane,
.ymaps-2-1-85-ground-pane,
.ymaps-2-1-86-ground-pane,
.ymaps-2-1-87-ground-pane,
.ymaps-2-1-88-ground-pane {
	filter: grayscale(100%);
}


.logo_layout {
	background-color: #fff;
    background-size: cover;
    background-position: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border-width: 3px;
    border-color: #fff;
    border-style: solid;
    box-shadow: 0px 0px 5px 0px rgba(0, 0, 0, 0.05);
}
.container_layout {
	font-family: Helvetica;
	font-size: 10px;
	width: max-content;
    background-color: #fff;
	position: absolute;
    top: 0;
    left: 49px;
    padding: 7px 10px 10px 10px;
    border-radius: 12px;
    box-shadow: 0px 0px 15px 0px rgba(0, 0, 0, 0.05);
}
.title_layout {
	font-size: 12px;
    line-height: 15px;
    font-weight: 700;
    color: #21201F;
}
.rating_layout {
    color: #21201F;
    opacity: 0.5;
    font-weight: 700;
    margin-right: 4px;
}
.state_layout {
	color: #6DC33A;
}
.state_layout.closed {
	color: #F24C4C
}
</style>
</head><body style="margin:0;">
<div id="zonesmap" style="width: <?=htmlspecialcharsbx($_REQUEST["width"])?>px; height: <?=htmlspecialcharsbx($_REQUEST["height"])?>px"></div>
<script>
var placeLAT = '<?=$centerY?>';
var placeLON = '<?=$centerX?>';
var userCoords;
var zoom = 15;
var placesJson = '<?=$placesJson?>';
var myPlacemark;
var deliveryZones;
var myMap;

<?if ($_REQUEST["my_lat"] && $_REQUEST["my_lon"]) {?>
userCoords = [<?=htmlspecialcharsbx($_REQUEST["my_lon"])?>, <?=htmlspecialcharsbx($_REQUEST["my_lat"])?>];
<?}?>

function detectLocation(address) {
	ymaps.geocode(address, {
		results: 1
	}).then(function (res) {
		var firstGeoObject = res.geoObjects.get(0);
		coords = firstGeoObject.geometry.getCoordinates();
		var coordinates = (coords) ? coords : firstGeoObject.geometry._coordinates;
		//showMyMarker(coordinates);
	});
}

function init () {

	myMap = new ymaps.Map('zonesmap', {
		center: [placeLON, placeLAT],
		zoom: zoom,
		controls: ['zoomControl']
	});
	
	setTimeout(function() { 
		myMap.setZoom(zoom);
	}, 1000);

	var functionNames = [];
	Object.getOwnPropertyNames(myMap).forEach(function(property) {
	  if(typeof myMap[property] === 'function') {
	    functionNames.push(property);
	  }
	});
	
	function onPlacesLoad(json) {	
		var places = JSON.parse(json);
		places.forEach((place) => {
			console.log(place);
			const currentHour = new Date().getHours();
			var openHour = place.ophour;
			var closeHour = place.clhour;
			var closed = false;
			var stateClass = "";
			var workText = '<?=win("Открыто")?>';
			console.log(currentHour);
			console.log(openHour);
			console.log(closeHour);

			if (openHour < closeHour) { 
				if ((openHour <= currentHour) && (closeHour > currentHour)) {
					closed = false;
				} else {
					closed = true;
				}
			} else if (openHour > closeHour) { 
				if ((openHour <= currentHour) || (closeHour > currentHour)) {
					closed = false;
				} else {
					closed = true;
				}
			}
			if (closed) {
				workText = '<?=win("Откроется в")?> '+openHour+':00';
				stateClass = " closed";
        	}

			var squareLayout = ymaps.templateLayoutFactory.createClass('<div class="placemark_layout_container">'
			+'<div class="logo_layout" style="background-image: url('+place.logo+');"></div>'
			+'<div class="container_layout">'
			+'<div class="title_layout">'+place.name+'</div>'
			+'<div class="properties_layout"><img></img><span class="rating_layout">4.8</span><span class="state_layout'+stateClass+'">'+workText+'</span></div>'
			+'</div>'
			+'</div>');

			var squarePlacemark = new ymaps.Placemark(
				[place.xpos, place.ypos], 
				{}, 
				{
					iconLayout: squareLayout,
					iconShape: {
						type: 'Rectangle',
						coordinates: [
							[-23, -23], [211, 46]
						]
					}
				}
			);
			squarePlacemark.events.add(['click'], function (e) {
				alert(place.id);
			});
			myMap.geoObjects.add(squarePlacemark);
		});

		/*
		if (userCoords) {
			showMyMarker(userCoords);
		}*/
	}
	
	onPlacesLoad(placesJson);
}

ymaps.ready(init);
</script>
</body>