document.addEventListener("DOMContentLoaded", function (event) {

    function init() {
        var map = new ymaps.Map('map', {
            center: [mapCenter['LAT'], mapCenter['LON']],
            zoom: mapCenter['ZOOM'],
            controls: ['fullscreenControl', 'zoomControl']
        });

        map.behaviors.disable('scrollZoom');

        var PlaceMark;
        var coord;
        var baloons = new Array();
        function makeBallon(name, type, address, logo, link) {
            var markup = '';
            markup += '<a href="places' + link + '/" class="marker-baloon js-get-place">';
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
    }

    ymaps.ready(init);

    $('.js-get-place').on('click', function(e) {
        e.preventDefault();
        console.log('was');
    })

    // Закрыть карту
    $('.close-card').on('click', function(e) {
        e.preventDefault()

        // $(this).closest('.card-map').hide()
        // $('.on-map').removeClass('on-map--overlay')
    })

    // Открытие карты
    $('#openMap, #list').change(function() {
        if ($('#openMap').is(':checked')) {
            $('.on-map').show() // .addClass('on-map--overlay');
            $('.items-wrapper').addClass('hidden')
            // $('.card-map').show()
        } else {
            $('.on-map').hide() // .removeClass('on-map--overlay');
            $('.items-wrapper').removeClass('hidden')
            $('.card-map').hide()
        }
    });
});