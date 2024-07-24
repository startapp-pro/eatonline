function init(mapCenter, mapOfPlaces) {
    let map = new ymaps.Map('map', {
        center: [mapCenter['LAT'], mapCenter['LON']],
        zoom: mapCenter['ZOOM'],
        controls: ['fullscreenControl', 'zoomControl']
    });

    map.behaviors.disable('scrollZoom');

    let PlaceMark;
    let coord;
    let baloons = new Array();
    function makeBallon(name, type, address, logo, link) {
        let markup = '';
        markup += '<a href="place' + link + '/" class="marker-baloon js-get-place">';
        markup += '<div class="marker-place-logo"><img src="' + logo + '"></div>';
        markup += '<div class="marker-type-name">';
        markup += '<div class="marker-place-name">' + name + '</div>';
        markup += '<div class="marker-place-type">' + type + '</div></div>';
        markup += '<div class="marker-place-address">' + address + '</div></a>';
        return markup;
    }

    for (let i = 0, length = mapOfPlaces.length; i < length; i++) {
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

document.addEventListener("DOMContentLoaded", function (event) {

    function sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    async function d() {
        console.log('d start');
        await sleep(2000);
        console.log('d end');
    }

    // Переключатель карты
    $('#openMap, #list').change(function() {
        if ($('#openMap').is(':checked')) {
            // Если карты ещё не загружены -
            d();
            if (typeof ymaps !== "object") {
                $.getScript('https://api-maps.yandex.ru/2.1/?apikey=dbeee137-f1da-4ad4-85b6-9056f9062283&lang=ru_RU').done(function () {
                    $.ajax({
                        url: '/ajax/getMap.php',
                        method: 'post',
                        dataType: 'json',
                        data: {},
                        beforeSend: function () {
                            eatonlineApp.showPreloader()
                        },
                    }).done(function (response) {
                        eatonlineApp.hidePreloader()
                        ymaps.ready(init(response.mapCenter, response.mapData));
                    })
                })
            }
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