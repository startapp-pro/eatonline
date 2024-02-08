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
    $('.js-screen-places-open').on('click', function(e) {
        e.preventDefault();
        $(eatonlineApp.menu.places).toggleClass('active')
    })
// Открытие окна - мои рестораны
    $('.js-screen-place-profile-open').on('click', function(e) {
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
    $(document).on('click', '.js-screen-place-open', function (e) {
        e.preventDefault();
        $(eatonlineApp.menu.place).toggleClass('active')
    });
// Открытие окна - мои рестораны
    $('.js-screen-place-open').on('click', function(e) {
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
    $('.js-screen-places-close').on('click', function(e) {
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
    $(document).on('click', '.js-screen-place-profile-close', function (e) {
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
// Открытие экрана техподдержки
    $(document).on('click', '.js-screen-support-open', function (e) {
        e.preventDefault();
        $(eatonlineApp.menu.support).toggleClass('active')
    });
// Закрытие экрана техподдержки
    $(document).on('click', '.js-screen-support-close', function (e) {
        e.preventDefault();
        $(eatonlineApp.menu.support).toggleClass('active')
    });

    function ValidMail() {
        var re = '/^[\w-\.]+@[\w-]+\.[a-z]{2,4}$/i';
        var myMail = document.getElementById('email').value;
        var valid = re.test(myMail);
        if (valid) output = 'Адрес эл. почты введен правильно!';
        else output = 'Адрес электронной почты введен неправильно!';
        document.getElementById('message').innerHTML = output;
        return valid;
    }

    $('.js-support-phone-input').on('input', function (e) {
        e.preventDefault();
        let re = /^[\d\+][\d\(\)\ -]{4,14}\d$/;
        let phone = $(this).val()
        let valid = re.test(phone);
        if (valid) {
            $(this).parent().removeClass('_invalid')
            $('.js-send-support-message').removeClass('_disabled')
        } else {
            $(this).parent().addClass('_invalid')
            $('.js-send-support-message').addClass('_disabled')
        }
    });

    $('.js-send-support-message').on('click', function (e) {
        e.preventDefault();

        let phoneBlock = $('.js-support-phone-input');
        let textBlock = $('.js-review-text');

        if (phoneBlock.hasClass('_invalid')) {
            alert('Телефон указан не верно!')
        } else if (textBlock.val() === '' || textBlock.val() > 5) {
            alert('Не заполнен текст отзыва!')
        } else {
            $.ajax({
                url: '/ajax/request.php',
                method: 'post',
                dataType: 'html',
                data: {
                    action: 'sendFeedback',
                    phone: phoneBlock.val(),
                    text: textBlock.val(),
                },
                beforeSend: function () {
                    eatonlineApp.showPreloader()
                },
                success: function (response) {

                    $('.js-city-select-screen').html(response)
                    eatonlineApp.hidePreloader()
                    setTimeout(function () {
                        alert('Ваше обращение отправлено!')
                        $(eatonlineApp.menu.support).toggleClass('active')
                    }, 100)
                }
            })
        }
    });
});