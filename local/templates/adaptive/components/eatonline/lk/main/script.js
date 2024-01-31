let lk = {
    init: function () {

    },
    menu: {
        main:           '.js-screen-main',
        places:         '.js-screen-places',
        place:          '.js-screen-place',
        placeAdd:       '.js-screen-place-add',
        userOrders:     '.js-user-orders',
    },
    toggleScreen: function (selector) {
        $(selector).toggleClass('active')
    }
}

$(document).ready(function () {

    lk.init()

    // Экран "Личный кабинет"
    $('.js-screen-main-open').on('click', function (e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.places)
        lk.toggleScreen(lk.menu.main)
    })
    $('.js-screen-main-close').on('click', function (e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.main)
        lk.toggleScreen(lk.menu.places)
    })

    // Экран "Мои рестораны"
    $('.js-screen-places-open').on('click', function (e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.main)
        lk.toggleScreen(lk.menu.places)
    })
    $('.js-screen-places-close').on('click', function (e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.places)
        lk.toggleScreen(lk.menu.main)
    })

    // Экран "Профиль заведения"
    $('.js-screen-place-open').on('click', function (e) {
        e.preventDefault()
        $.ajax({
            url: '/ajax/place.php',
            method: 'post',
            dataType: 'html',
            data: {
                action: 'getPlaceData',
                placeID: $(this).data('place-id')
            },
            beforeSend: function () {
                eatonlineApp.showPreloader()
            },
            success: function (response) {

                eatonlineApp.hidePreloader()
                $(lk.menu.place).html(response)
                lk.toggleScreen(lk.menu.places)
                lk.toggleScreen(lk.menu.place)
            }
        })
    })
    $(document).on('click', '.js-screen-place-close', function(e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.place)
        lk.toggleScreen(lk.menu.places)
    });

    // Экран "добавление заведения"
    $('.js-screen-place-add-open').on('click', function (e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.placeAdd)
        lk.toggleScreen(lk.menu.places)
    })
    $('.js-screen-place-add-close').on('click', function (e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.places)
        lk.toggleScreen(lk.menu.placeAdd)
    })
});