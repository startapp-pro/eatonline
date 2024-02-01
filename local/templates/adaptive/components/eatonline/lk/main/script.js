let lk = {
    init: function () {

    },
    menu: {
        main:           '.js-screen-main',
        support:        '.js-screen-support',
        places:         '.js-screen-places',
        place:          '.js-screen-place',
        placeProfile:   '.js-screen-place-profile',
        placeFields:    '.js-screen-place-fields',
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
        lk.toggleScreen(lk.menu.main)
    })
    $('.js-screen-main-close').on('click', function (e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.main)
    })

    $(document).on('click', '.js-screen-support-open', function(e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.support)
    });
    $(document).on('click', '.js-screen-support-close', function(e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.support)
    });

    // Экран "Мои рестораны"
    $('.js-screen-places-open').on('click', function (e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.places)
    })
    $('.js-screen-places-close').on('click', function (e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.places)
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
                lk.toggleScreen(lk.menu.placeProfile)
            }
        })
    })
    $(document).on('click', '.js-screen-place-close', function(e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.place)
    });

    $(document).on('click', '.js-screen-place-profile-open', function(e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.placeProfile)
    });
    $(document).on('click', '.js-screen-place-profile-close', function(e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.placeProfile)
    });

    $(document).on('click', '.js-screen-place-fields-open', function(e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.placeFields)
    });
    $(document).on('click', '.js-screen-place-fields-close', function(e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.placeFields)
    });

    // Экран "добавление заведения"
    $('.js-screen-place-add-open').on('click', function (e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.placeAdd)
    })
    $('.js-screen-place-add-close').on('click', function (e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.placeAdd)
    })

    $(document).on('click', '.js-update-place', function(e) {
        e.preventDefault();
        $.ajax({
            url: '/ajax/place.php',
            method: 'post',
            dataType: 'json',
            data: {
                action: 'updatePlace',
                fields: $('.js-update-place-form').serialize()
            },
            beforeSend: function () {
                eatonlineApp.showPreloader()
            },
            success: function (response) {

                eatonlineApp.hidePreloader()
                console.log(response)
            }
        })
    })

    $(document).on('click', '.js-delete-place-popup-open', function(e) {
        e.preventDefault();
        eatonlineApp.showModal('delete-place');
    })
    $(document).on('click', '.js-delete-place-popup-close', function(e) {
        e.preventDefault();
        eatonlineApp.closeModal('delete-place');
    })

    $(document).on('click', '.js-delete-place', function(e) {
        e.preventDefault();
        $.ajax({
            url: '/ajax/place.php',
            method: 'post',
            dataType: 'json',
            data: {
                action: 'deletePlace',
                placeCode: $('.js-place-code').val()
            },
            beforeSend: function () {
                eatonlineApp.closeModal('delete-place')
                eatonlineApp.showPreloader()
            },
            success: function (response) {

                eatonlineApp.hidePreloader()
                if (response.status === 'success') {
                    lk.toggleScreen(lk.menu.placeProfile)
                    lk.toggleScreen(lk.menu.placeFields)
                    location.reload()
                } else {
                    eatonlineApp.showModal('failed')
                }
            }
        })
    })
});