<script>
//MAP
window.onload = function() {
    ymaps.ready(init);
    function init() {
        var map = new ymaps.Map("map", {
            center: [mapCenter["LAT"], mapCenter["LON"]],
            zoom: mapCenter["ZOOM"],
            controls: ['fullscreenControl', 'zoomControl', 'searchControl']
        }, {
            suppressMapOpenBlock: true
            });
		
		map.behaviors.disable('scrollZoom');

        // myMap.balloon.open(myMap.getCenter(), {
        //     contentHeader: 'Îäíàæäû',
        //     contentBody: 'Â ñòóä¸íóþ çèìíþþ ïîðó' +
        //     ' <span style="color:red; font-weight:bold">ß</span>' +
        //     ' èç ëåñó <b>âûøåë</b>',
        // });

        var PlaceMark;
        var coord;
        var baloons = new Array();  
        function makeBallon(name, type, address, logo, link) {
            var markup = '';
            markup += '<a href="' + link + '" class="marker-baloon">';
            markup += '<div class="marker-place-logo"><img src="' + logo + '"></div>';
            markup += '<div class="marker-type-name">';
            markup += '<div class="marker-place-name">' + name + '</div>';
            markup += '<div class="marker-place-type">' + type + '</div></div>';
            markup += '<div class="marker-place-address">' + address + '</div></a>';
            return markup;
        }
        for (var i = 0, length = mapOfPlaces.length; i < length; i++) {
            coord = mapOfPlaces[i].PLACE_ON_MAP.split(',');
            PlaceMark = new ymaps.Placemark([coord[0], coord[1]], {
                hintContent: mapOfPlaces[i].NAME,
                balloonContent: makeBallon(mapOfPlaces[i].NAME, mapOfPlaces[i].PLACE_TYPE, mapOfPlaces[i].PLACE_ADRESS, mapOfPlaces[i].LOGO_SRC, mapOfPlaces[i].DETAIL_PAGE_URL)
            }, {
                iconLayout: 'default#image',
                iconImageHref: mapOfPlaces[i].MARKER,
                iconImageSize: [40, 54],
                iconImageOffset: [-20, -54]
                });
            baloons[mapOfPlaces[i].ID] = PlaceMark;
            map.geoObjects.add(PlaceMark);
        }
        //console.log(baloons);
        $('.place-slider .place-slider-item').hover(function(){
            var placeID = $(this).data('id');
            window.mytimeout = setTimeout(function(){
                baloons[placeID].balloon.open();
                console.log(placeID);
            }, 1000);
        }, function(){
            clearTimeout(window.mytimeout);    
        });     

    // map.geoObjects.add(Placemark1);
    }
}
// console.log(mapOfPlaces);
</script>