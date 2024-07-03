$(document).ready(function () {
/**
 * Работа с окнами в мобильной версии
 */
// Открытие окна - авторизация
    $('.js-auth-form-close').on('click', function(e) {
        e.preventDefault();
        $(eatonlineApp.menu.auth).toggleClass('active')
    })
// Открытие окна - сервис
    $('.js-service-screen-open').on('click', function(e) {
        e.preventDefault();
        $(eatonlineApp.menu.service).toggleClass('active')
    })
// Открытие окна - для партнеров
    $('.js-partner-screen-open').on('click', function(e) {
        e.preventDefault();
        $(eatonlineApp.menu.forPartner).toggleClass('active')
    })
// Открытие окна - для партнеров
    $('.js-screen-addition-place-open').on('click', function(e) {
        e.preventDefault();
        $(eatonlineApp.menu.addPlace).toggleClass('active')
    })
// Открытие окна - мои рестораны
    $('.js-mobile-screen-places-open').on('click', function(e) {
        e.preventDefault();
        $(eatonlineApp.menu.places).toggleClass('active')
    })
// Открытие окна - мои рестораны
    $('.js-mobile-screen-place-profile-open').on('click', function(e) {
        e.preventDefault();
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
                $('.js-place-screens').html(response)
                setTimeout(function () {
                    $(eatonlineApp.menu.placeProfile).toggleClass('active')
                }, 100)
            }
        })
    })
// Открытие окна "Сведения о ресторане"
    $(document).on('click', '.js-mobile-screen-place-open', function (e) {
        e.preventDefault();
        $(eatonlineApp.menu.place).toggleClass('active')
    });
// Открытие окна - мои рестораны
    $('.js-mobile-screen-place-open').on('click', function(e) {
        e.preventDefault();
        $(eatonlineApp.menu.place).toggleClass('active')
    })
// Открытие окна - мои рестораны
    $('.js-user-orders-open').on('click', function(e) {
        e.preventDefault();
        $(eatonlineApp.menu.userOrders).toggleClass('active')
    })

// Закрыть все меню
    $('.js-mobile-menu').on('click', function (e) {
        eatonlineApp.closeMenu();
        setTimeout(function(){
            $('.js-last-order').toggleClass('active')
        }, 400);

    });
// Закрытие окна - введите код
    $('.js-screen-code-check-close').on('click', function(e) {
        e.preventDefault();
        $(eatonlineApp.menu.checkCode).toggleClass('active')
    })
// Закрытие окна - для партнеров
    $('.js-partner-screen-close').on('click', function(e) {
        e.preventDefault();
        $(eatonlineApp.menu.forPartner).toggleClass('active')
    })
// Закрытие окна - для партнеров
    $('.js-service-form-close').on('click', function(e) {
        e.preventDefault();
        $(eatonlineApp.menu.service).toggleClass('active')
    })
// Закрытие окна - для партнеров
    $('.js-screen-addition-place-close').on('click', function(e) {
        e.preventDefault();
        $(eatonlineApp.menu.addPlace).toggleClass('active')
    })
// Закрытие окна - мои рестораны
    $('.js-mobile-screen-places-close').on('click', function(e) {
        e.preventDefault();
        $(eatonlineApp.menu.places).toggleClass('active')
    })
// Выбор рейтинга заведения (заказа)
    $('.js-choose-rating').on('click', function (e) {
        e.preventDefault();

        let stars = $('.js-choose-rating')
        let changedRating = $(this).data('rating')

        $.each(stars, function(name, item) {
            if (changedRating >= $(item).data('rating')) {
                $(item).addClass('active')
                $('.js-place-rating').val(changedRating)
            } else {
                $(item).removeClass('active')
            }
        });
    })
// Закрытие профиля заведения
    $(document).on('click', '.js-mobile-screen-place-profile-close', function (e) {
        e.preventDefault();
        $(eatonlineApp.menu.placeProfile).toggleClass('active')
    });
// Закрытие профиля заведения
    $(document).on('click', '.js-screen-place-close', function (e) {
        e.preventDefault();
        $(eatonlineApp.menu.place).toggleClass('active')
    });
// Открытие списка акций
    $(document).on('click', '.js-screen-promos-open', function (e) {
        e.preventDefault();
        $.ajax({
            url: '/ajax/promo.php',
            method: 'post',
            dataType: 'html',
            data: {
                action: 'getPromos'
            },
            beforeSend: function () {
                eatonlineApp.showPreloader()
            },
            success: function (response) {

                eatonlineApp.hidePreloader()
                $('.js-promo-screens').html(response)
                $(eatonlineApp.menu.promos).toggleClass('active')
            }
        })
    });
// Закрытие списка акций
    $(document).on('click', '.js-screen-promos-close', function (e) {
        e.preventDefault();
        $(eatonlineApp.menu.promos).toggleClass('active')
    });
// Октрытие деталки акции
    $(document).on('click', '.js-screen-promo-open', function (e) {
        e.preventDefault();
        $.ajax({
            url: '/ajax/promo.php',
            method: 'post',
            dataType: 'html',
            data: {
                action: 'getPromo',
                itemCode: $(this).data('code'),
            },
            beforeSend: function () {
                eatonlineApp.showPreloader()
            },
            success: function (response) {

                eatonlineApp.hidePreloader()
                $('.js-promo-detail').html(response)
                setTimeout(function () {
                    $(eatonlineApp.menu.promo).toggleClass('active')
                }, 100)
            }
        })
    });
// Закрытие деталки акции
    $(document).on('click', '.js-screen-promo-close', function (e) {
        e.preventDefault();
        $(eatonlineApp.menu.promo).toggleClass('active')
    });
// Открытие списка заказов
    $(document).on('click', '.js-screen-orders-open', function (e) {
        e.preventDefault();
        $.ajax({
            url: '/ajax/order.php',
            method: 'post',
            dataType: 'html',
            data: {
                action: 'getUserOrders'
            },
            beforeSend: function () {
                eatonlineApp.showPreloader()
            },
            success: function (response) {

                eatonlineApp.hidePreloader()
                $('.js-user-orders-screen').html(response)
                setTimeout(function () {
                    $(eatonlineApp.menu.userOrders).toggleClass('active')
                }, 100)
            }
        })
    });
// Закрытие списка акций
    $(document).on('click', '.js-user-orders-close', function (e) {
        e.preventDefault();
        $(eatonlineApp.menu.userOrders).toggleClass('active')
    });
// Открытие деталки заказа
    $(document).on('click', '.js-screen-order-open', function (e) {
        e.preventDefault();
        $.ajax({
            url: '/ajax/order.php',
            method: 'post',
            dataType: 'html',
            data: {
                action: 'getUserOrder',
                orderNumber: $(this).data('order-number')
            },
            beforeSend: function () {
                eatonlineApp.showPreloader()
            },
            success: function (response) {

                eatonlineApp.hidePreloader()
                $('.js-user-order-screen').html(response)
                setTimeout(function () {
                    $(eatonlineApp.menu.order).toggleClass('active')
                }, 100)
            }
        })
    });
// Закрытие экрана заказа
    $(document).on('click', '.js-user-order-close', function (e) {
        e.preventDefault();
        $(eatonlineApp.menu.order).toggleClass('active')
    });
// Открыие формы отзыва
    $(document).on('click', '.js-screen-review-open', function (e) {
        e.preventDefault();
        $('.js-order-place').html($(this).data('place-name'))
        $('.js-order-number').html($(this).data('order-number'))
        $('.js-order-date').html($(this).data('order-date'))
        $(eatonlineApp.menu.review).toggleClass('active')
    });
// Закрытие формы отзыва
    $(document).on('click', '.js-screen-review-close', function (e) {
        e.preventDefault();
        $(eatonlineApp.menu.review).toggleClass('active')
    });
// Открытие формы выбора города
    $(document).on('click', '.js-screen-city-select-open', function (e) {
        e.preventDefault();
        $.ajax({
            url: '/ajax/city.php',
            method: 'post',
            dataType: 'html',
            data: {
                action: 'getCityList'
            },
            beforeSend: function () {
                eatonlineApp.showPreloader()
            },
            success: function (response) {

                $('.js-city-select-screen').html(response)
                eatonlineApp.hidePreloader()
                setTimeout(function () {
                    $(eatonlineApp.menu.citySelect).toggleClass('active')
                }, 100)
            }
        })
    });
// Закрытие выбора города
    $(document).on('click', '.js-screen-city-select-close', function (e) {
        e.preventDefault();
        $(eatonlineApp.menu.citySelect).toggleClass('active')
    });

    $('.js-phone-input').on('input', function (e) {
        e.preventDefault();
        let re = /^[\d\+][\d\(\)\ -]{4,14}\d$/;
        let phone = $(this).val()
        let valid = re.test(phone);
        if (valid) {
            $(this).parent().removeClass('_invalid')
        } else {
            $(this).parent().addClass('_invalid')
        }
    });

    $('.js-email-input').on('input', function (e) {
        e.preventDefault();
        let re = '/^[\w-\.]+@[\w-]+\.[a-z]{2,4}$/i';
        let email = $(this).val()
        let valid = re.test(email);
        if (valid) {
            $(this).parent().removeClass('_invalid')
        } else {
            $(this).parent().addClass('_invalid')
        }
    });

// Обнолвление пользователя
    $('.js-update-user').on('click', function (e) {
        e.preventDefault();

        let userName  = $('.js-user-name').val();
        let phoneBlock = $('.js-phone-input');
        let userEmail = $('.js-user-email');

        if (phoneBlock.hasClass('_invalid')) {
            alert('Телефон указан не верно!')
        } else if (userEmail.hasClass('_invalid')) {
            alert('Email указан неверно!')
        } else if (userName === '') {
            alert('Не указано имя пользователя!')
        } else {
            $.ajax({
                url: '/ajax/request.php',
                method: 'post',
                dataType: 'json',
                data: {
                    action: 'updateUserFields',
                    name: userName,
                    phone: phoneBlock.val(),
                    email: userEmail.val(),
                },
                beforeSend: function () {
                    eatonlineApp.showPreloader()
                },
                success: function (response) {

                    eatonlineApp.hidePreloader()

                    if (response.success === 'Y') {
                        alert('Поля успешно обновлены')
                    } else if (response.error === '001') {
                        alert('Неправильно указан телефон')
                    } else if (response.error === '002') {
                        alert('Неправильно указан email')
                    } else if (response.error === '003') {
                        alert('Не заполнено имя')
                    }
                }
            })
        }
    });
// Открыть экран "Личный кабинед"
    $(document).on('click', '.js-screen-lk-open', function(e) {
        e.preventDefault();
        $(eatonlineApp.menu.lk).toggleClass('active')
    })
// Закрыть экран "Личный кабинед"
    $(document).on('click', '.js-screen-lk-close', function(e) {
        e.preventDefault();
        $(eatonlineApp.menu.lk).toggleClass('active')
    })
});