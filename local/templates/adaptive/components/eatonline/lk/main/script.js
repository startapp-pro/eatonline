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
            }
        }).done(function (response) {
            eatonlineApp.hidePreloader()
            $(lk.menu.place).html(response)
            lk.toggleScreen(lk.menu.placeProfile)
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

    $(document).on('click', '.js-screen-pushes-open', function(e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.pushes)
    });
    $(document).on('click', '.js-screen-pushes-close', function(e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.pushes)
    });

    // Экран "Профиль заведения"
    $('.js-send-push').on('click', function (e) {
        e.preventDefault()

        let android = $('.js-android').prop('checked')
        let ios = $('.js-ios').prop('checked')
        let debug = $('.js-debug').prop('checked')
        let title = $('.js-push-title').val()
        let message = $('.js-push-message').val()
        console

        if (!android && !ios && !debug) {
            alert('Выберите устройства, на которые отправить пуш!')
        } else if (!title && !message) {
            alert('Введите данные для отправки!')
        } else {
            $.ajax({
                url: '/ajax/push.php',
                method: 'post',
                dataType: 'json',
                data: {
                    action: 'sendPushes',
                    android: android,
                    ios: ios,
                    title: title,
                    message: message,
                    debug: debug,
                },
                beforeSend: function () {
                   // eatonlineApp.showPreloader()
                }
            }).done(function (response) {
                eatonlineApp.hidePreloader()
                if (response.status === 'success') {
                    alert('Уведомления отправлены! Успешно: ' + response.sended + ' Ошибок: ' + response.fails)
                } else {
                    console.log(response)
                    alert('Ошибка отправки!')
                }
            })
        }
    })

    // Экран "добавление заведения"
    $('.js-screen-place-add-open').on('click', function (e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.placeAdd)
    })
    $('.js-screen-place-add-close').on('click', function (e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.placeAdd)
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