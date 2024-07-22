(function(){

    let ajaxPagerLoadingClass   = 'ajax-pager-loading',
        ajaxPagerWrapClass      = 'ajax-pager-wrap',
        ajaxPagerLinkClass      = 'ajax-pager-link',
        ajaxWrapAttribute       = 'wrapper-class',
        ajaxPagerLoadingTpl     = ['<span class="' + ajaxPagerLoadingClass + '">',
            'Загрузка…',
            '</span>'].join(''),
        busy = false,

        attachPagination = function (wrapperClass){
            let $wrapper = $('.' + wrapperClass),
                $window  = $(window);

            if($wrapper.length && $('.' + ajaxPagerWrapClass).length){
                $window.on('scroll', function() {
                    if(($window.scrollTop() + $window.height()) >
                        ($wrapper.offset().top + $wrapper.height()) && !busy) {
                        busy = true;
                        $('.' + ajaxPagerLinkClass).click();
                    }
                });
            }
        },

        ajaxPagination = function (e){
            e.preventDefault();

            busy = true;
            let wrapperClass = $('.'+ajaxPagerLinkClass).data(ajaxWrapAttribute),
                $wrapper = $('.' + wrapperClass),
                $link = $(this);

            if($wrapper.length){
                $('.' + ajaxPagerWrapClass).append(ajaxPagerLoadingTpl);
                $.get($link.attr('href'), {'AJAX_PAGE' : 'Y'}, function(data) {
                    $('.' + ajaxPagerWrapClass).remove();
                    $wrapper.append(data);
                    attachPagination(wrapperClass);
                    busy = false;
                });
            }
        };

    $(function() {
        if($('.'+ajaxPagerLinkClass).length
            && $('.'+ajaxPagerLinkClass).data(ajaxWrapAttribute).length){
            attachPagination($('.'+ajaxPagerLinkClass).data(ajaxWrapAttribute));
            $(document).on('click', '.' + ajaxPagerLinkClass, ajaxPagination);
        }
    });

})();

let eatonlineApp = {
    sendRequest: function (data) {
        if (typeof data.dataType === undefined) data.dataType = 'json';
        $.ajax({
            url: '/ajax/cart.php',
            method: 'post',
            dataType: data.dataType,
            data: data,
            success: function(response) {
                data = JSON.parse(response);
                if (data.getView) {
                    $('.js-cart-view').html(response);
                } else {

                    if (data.quantity > 0) {
                        $("div[data-cart-id='" + data.itemID +"']").find('input').val(data.quantity);
                    } else {
                        $("div[data-cart-id='" + data.itemID +"']").remove();
                    }

                    if (data.total < 1) {

                        if (location.pathname == 'checkout') {
                            window.location.href = '/';
                        }
                    }

                    $('.js-order-total').html(data.total);
                    $("div[data-cart-id='" + data.itemID +"']").find('.js-item-total').html(data.positionTotal);
                    $('.js-cart-total').html(data.total);

                    let placeIDBox = $('.js-cart-sidebar');

                    if (placeIDBox.attr('data-min-order') > data.total) {
                        $('.js-order-link').attr('href', '#').addClass('inactive');
                        $('.js-min-order-notify').removeClass('hidden');
                        $('.js-get-code').addClass('inactive');
                        $('.js-order-submit').addClass('inactive');
                        $('.js-min-order-notify b').html($('.js-cart-sidebar').attr('data-min-order') - data.total);
                    } else {
                        $('.js-get-code').removeClass('inactive');
                        $('.js-order-submit').removeClass('inactive');
                        $('.js-min-order-notify').addClass('hidden');
                        $('.js-order-link').attr('href', '/checkout/').removeClass('inactive');
                    }

                    if (placeIDBox.attr('data-cart-place-id') !== undefined) {
                        placeIDBox.attr('data-cart-place-id', data.placeID)
                    }
                }
            }
        });
    },
    isMobile: function() {
        return /Android|webOS|iPhone|iPad|iPod|BlackBerry|BB|PlayBook|IEMobile|Windows Phone|Kindle|Silk|Opera Mini/i.test(navigator.userAgent)
    },
    // Проба обобщить запросы @todo довести до ума или убрать
    query: function (data, callback, type = 'json') {
        $.ajax({
            url: '/ajax/auth.php',
            method: 'post',
            dataType: type,
            data: data,
            beforeSend: function () {
                eatonlineApp.showPreloader()
            },
            success: function (response) {
                eatonlineApp.hidePreloader()
                console.log(callback)
                callback(response);
            }
        })
    },
    refreshComponent: function (selector, componentName, componentTemplate) {
        $.ajax({
            url: '/ajax/cart.php',
            method: 'post',
            dataType: 'html',
            data: {
                action: 'refreshComponent',
                componentName: componentName,
                componentTemplate: componentTemplate
            },
            success: function (response) {
                $('.' + selector).html(response);
            }
        })
    },
    showModal: function (modalID) {
        $('#' + modalID).addClass('active');
        $('.popup-overlay').show();
        $('body').toggleClass('noscroll');
    },
    search: function (searchText, searchBlocksSelector = '.js-item') {
        $(searchBlocksSelector).each(function () {
            let item = $(this);
            let placeTitle = item.data('name').toLowerCase();
            if (placeTitle.indexOf(searchText) !== -1) {
                item.show();
            } else {
                item.hide();
            }
        });
    },
    toggleFooter: function () {
        $('.footer').toggleClass('open')
        $('.footer__body').slideToggle()
        if ($('.footer').hasClass('open')) {
            $(this).text('Показать меньше')
        } else {
            $(this).text('Показать больше')
        }
    },
    getCityList: function () {

        $.ajax({
            url: '/ajax/city.php',
            method: 'post',
            dataType: 'html',
            data: {
                action: 'getCityList'
            },
            success: function (response) {
                $('.citySelectorPreloader').hide();
                $('#citySelector').html(response);
            }
        })
    },
    closeModal: function () {
        $('.popup-overlay').hide();
        $('.popup-window').removeClass('active');
        $('body').removeClass('noscroll');
    },
    showPreloader: function () {
        $('.js-preloader').show();
        $('body').addClass('noscroll');
    },
    hidePreloader: function () {
        $('.js-preloader').hide();
        $('body').removeClass('noscroll');
    },
    menu: {
        main:           '.js-menu',
        auth:           '.js-auth-form',
        checkCode:      '.js-screen-code-check',
        service:        '.js-screen-service',
        forPartner:     '.js-partner-screen',
        addPlace:       '.js-screen-addition-place',
        places:         '.js-screen-places',
        placeProfile:   '.js-screen-place-profile',
        place:          '.js-screen-place',
        userOrders:     '.js-user-orders',
        promos:         '.js-screen-promos',
        promo:          '.js-screen-promo',
        order:          '.js-user-order',
        review:         '.js-screen-review',
        citySelect:     '.js-screen-city-select',
        support:        '.js-screen-support',
        lk:             '.js-screen-lk',
    },
    data: {
        authPhone : ''
    },
    open: function (item) {
        $(item.selector).addClass('active')
    },
    close: function (item) {
        $(item.selector).removeClass('active')
    },
    closeMenu: function () {
        $.each(eatonlineApp.menu, function(name, item){
            $(item).removeClass('active')
        });
    },
    showInputCodeForm: function () {
        $('.js-screen-code-check').toggleClass('active')
        $('.js-auth-phone-span').html($('.js-auth-phone-input').val())
    },
    getCode: function (phone, sms) {
        return $.ajax({
            url: '/ajax/auth.php',
            method: 'post',
            dataType: 'json',
            data: {
                action: 'getSMSCode',
                phone: phone,
                sms: sms
            },
            beforeSend: function () {
                eatonlineApp.showPreloader()
            },
        }).done(function (response) {
            eatonlineApp.hidePreloader()
                return response;
            }).fail(function (xhr, ajaxOptions, thrownError) {
                alert(thrownError);
                alert('Ошибка выполнения скрипта');
            });
    },
    checkCodeAndLogin: function (phone, codeSelector) {

        let code = '';
        $(codeSelector).each(function() {
            code = code + $( this ).val();
        });

        return $.ajax({
            url: '/ajax/auth.php',
            method: 'post',
            dataType: 'json',
            data: {
                action: 'checkCode',
                code: code,
                phone: phone,
            },
            beforeSend: function () {
                eatonlineApp.showPreloader()
            }
        }).done(function (response) {
            eatonlineApp.hidePreloader()
            return response;
        }).fail(function (xhr, ajaxOptions, thrownError) {
            alert(thrownError);
            alert('Ошибка выполнения скрипта');
        });
    },
    validatePhone: function (phone) {
        const regex = /^\+\d\(?([0-9]{3})\)([0-9]{3})-([0-9]{2})-([0-9]{2})$/;
        return regex.test(phone)
    }
}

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
        pushes:         '.js-screen-pushes',
        userOrders:     '.js-user-orders',
    },
    toggleScreen: function (selector) {
        // Задержка для корректного отображения анимации
        setTimeout(function () {
            $(selector).toggleClass('active')
        }, 5)
    }
}

$(document).ready(function() {

    new Numbered('.js-auth-phone-input', {
        mask: '+7(___)___-__-__',
        numbered: '_',
        empty: '_'
    });

    new Numbered('.js-support-phone-input', {
        mask: '+7(___)___-__-__',
        numbered: '_',
        empty: '_'
    });

    new Numbered('.js-phone-input', {
        mask: '+7(___)___-__-__',
        numbered: '_',
        empty: '_'
    });

    $(document).on('focus', 'input', function () {
        $(this).removeClass('_invalid')
    })

    $('body').delegate('.close-popup, .popup-overlay, .close-popup-btn', 'click',function (e) {
        e.preventDefault();
        eatonlineApp.closeModal();
    });

// Валидация телефона
    $('.js-support-phone-input').on('input', function (e) {
        e.preventDefault();
        if (eatonlineApp.validatePhone($(this).val())) {
            $(this).parent().removeClass('_invalid')
            $('.js-send-support-message').removeClass('_disabled')
        } else {
            $(this).parent().addClass('_invalid')
            $('.js-send-support-message').addClass('_disabled')
        }
    });

// Отправка сообщения в поддержку
    $('.js-send-support-message').on('click', function (e) {
        e.preventDefault();

        let phoneBlock = $('.js-support-phone-input');
        let textBlock = $('.js-support-text');

        if (phoneBlock.val() === '') {
            alert('Телефон не указан!')
        } else if (phoneBlock.parent().hasClass('_invalid')) {
            alert('Телефон указан не верно!')
        } else if (textBlock.val() === '' || textBlock.val() > 5) {
            alert('Не заполнен текст отзыва!')
        } else {
            $.ajax({
                url: '/ajax/request.php',
                method: 'post',
                dataType: 'json',
                data: {
                    action: 'sendToSupport',
                    phone: phoneBlock.val(),
                    text: textBlock.val(),
                },
                beforeSend: function () {
                    eatonlineApp.showPreloader()
                },
                success: function (response) {

                    eatonlineApp.hidePreloader()
                    if (response.status === 'success') {
                        if (eatonlineApp.isMobile()) {
                            alert('Ваше обращение отправлено!')
                            setTimeout(function () {
                                $(eatonlineApp.menu.support).toggleClass('active')
                            }, 100)
                        } else {
                            eatonlineApp.showModal('support-modal')
                        }
                    } else {
                        if (response.error === 'wrongContact') {
                            $('.js-support-contact').parent().addClass('_wrong')
                        }
                        if (response.error === 'wrongText') {
                            $('.js-support-text').parent().addClass('_wrong')
                        }
                    }
                }
            })
        }
    });

    $(document).on('click', '.js-get-auth-code', function (e) {

        e.preventDefault();
        let phoneBlock = $(this).parent().find('.js-auth-phone-input')
        eatonlineApp.data.authPhone = phoneBlock.val();

        if (!eatonlineApp.data.authPhone || !eatonlineApp.validatePhone(eatonlineApp.data.authPhone)) {
            phoneBlock.addClass('_invalid')
        } else {
            eatonlineApp.getCode(eatonlineApp.data.authPhone, false).done(function (response) {
                if (response.status === 'success') {
                    eatonlineApp.closeModal('auth')
                    $('.js-auth-phone').html(response.phone);
                    $('.js-auth-code:first').focus() // Почему-то не устанавливается, исправить
                    eatonlineApp.showModal('interCode')
                }
            })
        }
    })

    $(document).on('click', '.js-repeat-auth-code', function (e) {
        e.preventDefault();
        eatonlineApp.getCode($('.js-auth-phone-input').val(), true).done(function () {
            $('.js-repeat-code-span').show()
        })
    })

    $('.js-change-phone-desktop').on('click', function (e) {
        e.preventDefault();
        eatonlineApp.closeModal('interCode')
        $('.js-auth-phone-input').val('')
        eatonlineApp.showModal('auth')
    })

    $('.js-check-auth-code-desktop').on('click', function (e) {
        e.preventDefault();
        let button = $('.js-check-auth-code-desktop')
        button.text('Авторизация...')
        button.attr('disabled', 'disabled')
        eatonlineApp.checkCodeAndLogin(eatonlineApp.data.authPhone,'.js-auth-code').done(function (response) {
            if (response.result === 'already' || response.result === 'created') {
                eatonlineApp.closeModal('interCode')
                window.location.reload()
            } else {
                button.removeAttr('disabled')
                button.text('Вход')
                $('.js-auth-code').addClass('_invalid')
                $('.js-wrong-code').show()
            }
        })
    })

    $(document).on('click', '.js-repeat-order', function (e) {
        e.preventDefault();
        let orderNumber = $(this).data('order-number')
        if (orderNumber !== undefined) {
            $.ajax({
                url: '/ajax/order.php',
                method: 'post',
                dataType: 'json',
                data: {
                    action: 'repeatOrder',
                    orderNumber: orderNumber,
                },
                beforeSend: function () {
                    eatonlineApp.showPreloader()
                },
                success: function (response) {
                    if (response.success === 'Y') {
                        window.location.replace(response.link)
                    } else {
                        eatonlineApp.hidePreloader()
                        alert(response.error)
                    }
                }
            })
        } else {
            alert('Заказ не найден!')
        }
    })

    // Авторизация
    $('.js-enter').on('click', function(e) {
        e.preventDefault();
        $.ajax({
            url: '/ajax/auth.php',
            method: 'post',
            dataType: 'json',
            data: {
                login: $('.js-login').val(),
                password: $('.js-password').val(),
            },
            beforeSend: function () {
                eatonlineApp.showPreloader()
            },
            success: function () {
                window.location.replace('/')
            }
        })
    })

    // Завершение сеанса
    $('.js-logout').on('click', function(e) {
        e.preventDefault();
        $.ajax({
            url: '/ajax/auth.php',
            method: 'post',
            dataType: 'json',
            data: {
                action: 'logout',
            },
            beforeSend: function () {
                eatonlineApp.showPreloader()
            },
            success: function () {
                window.location.replace('/')
            }
        })
    })

    $('.js-login-form-open').on('click', function (e) {
        e.preventDefault();
        eatonlineApp.showModal('auth');
        if (!eatonlineApp.isMobile.any()) {
            eatonlineApp.toggleFooter();
        }
    });

    $('.js-show-input-code-form').on('click', function (e) {
        e.preventDefault();

        let phoneBlock = $(this).parent().find('.js-auth-phone-input')
        eatonlineApp.data.authPhone = phoneBlock.val()

        if (!eatonlineApp.data.authPhone || !eatonlineApp.validatePhone(eatonlineApp.data.authPhone)) {
            phoneBlock.focus();
        } else {
            $.ajax({
                url: '/ajax/auth.php',
                method: 'post',
                dataType: 'json',
                data: {
                    action: 'getSMSCode',
                    phone: eatonlineApp.data.authPhone
                },
                beforeSend: function () {
                    eatonlineApp.showPreloader()
                },
                success: function (response) {

                    eatonlineApp.hidePreloader()
                    console.log(response)

                    if (response.status === 'success') {
                        $('.js-wrong-phone-alert').hide();
                        eatonlineApp.showInputCodeForm();
                    } else {
                        phoneBlock.focus();
                        $('.js-wrong-phone-alert').show();
                    }
                }
            })
        }
    })

    $('.js-field-validate').on('focus', function (e) {
        $(this).parent().removeClass('_invalid')
    })

    $('.js-save-new-place').on('click', function (e) {
        e.preventDefault();
        let invalidFieldsCounter = 0;

        $('.js-field-validate').each(function(index, item) {
            if (!$(item).val()) {
                $(item).parent().addClass('_invalid')
                invalidFieldsCounter++;
            }
        });

        if (invalidFieldsCounter > 0) {
            alert('Пожалйста, заполните все обязательные поля!');
        } else {
            $.ajax({
                url: '/ajax/place.php',
                method: 'post',
                dataType: 'json',
                data: {
                    action: 'createPlace',
                    fields: $('.js-screen-addition-place').serialize()
                },
                beforeSend: function () {
                    eatonlineApp.showPreloader()
                }
            }).done(function (response) {
                if (response.placeID !== undefined) {
                    lk.toggleScreen(lk.menu.placeAdd)
                    $.ajax({
                        url: '/ajax/place.php',
                        method: 'post',
                        dataType: 'html',
                        data: {
                            action: 'getPlaceData',
                            placeID: response.placeID
                        }
                    }).done(function (response) {
                        $(lk.menu.place).html(response)
                        lk.toggleScreen(lk.menu.placeProfile)
                        eatonlineApp.hidePreloader()
                    })
                } else if (response.error === '001') {
                    alert('Город не найден в базе')
                } else if (response.error === '002') {
                    alert('Произошла ошибка создания заведения')
                } else {
                    alert('Произошла неизвестная ошибка! Пожалуйста, обратитесь в техподдержку.')
                }
            })
        }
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

    $(document).on('focus', '._wrong', function() {
        $(this).removeClass('_wrong')
    })

    // Проверка кода формы авторизации
    $('.js-check-auth-code').on('click', function (e) {
        e.preventDefault();

        let code = '';
        let result;
        $('.js-screen-code-check').find('.js-code').each(function(index) {
            code = code + $(this).val();
        });

        let data = {
            action: 'checkCode',
            code: code,
            phone: $('.js-auth-phone-input').val(),
        }

        $.ajax({
            url: '/ajax/auth.php',
            method: 'post',
            dataType: 'json',
            data: data,
            success: function(response) {
                if (response.result === 'already' || response.result === 'created') {
                    window.location.reload();
                } else {
                    $('.right-menu__code').addClass('_wrong')
                }
            }
        });
    });

    $('.js-code,.js-auth-code').on('keyup', function() {
        $('.right-menu__code').removeClass('_wrong')
        let curTabIndex = parseInt($(this).attr('tabindex'));
        let nextTabIndex = curTabIndex + 1;
        $('[tabindex=' + nextTabIndex + ']').focus();
        // $(this).next('.js-code').val('').focus();
    });

    $('.js-code,.js-auth-code').on('focus', function () {
        $(this).val('')
    })

    // Открытие формы авторизации на мобилке
    $('.js-right-screen-close').on('click', function(e) {
        e.preventDefault();
        $('.js-right-screen').toggleClass('active')
    })

    // Открытие меню выбора города
    $('.js-show-city-selector').on('click', function (e) {
        e.preventDefault()
        eatonlineApp.showModal('citySelector')
        eatonlineApp.getCityList()
    })

    $('.menu-link').on('click', function (e) {
        $(this).find('.hamburger').toggleClass('is-active')
        $('.left-menu').toggleClass('active')
    })

    // show footer
    $('.footer__bottom__right .link').on('click', function(e) {
        e.preventDefault()
        eatonlineApp.toggleFooter()
    })

    // CitySelect
    $('.js-city-select').on('click', function (e) {
        e.preventDefault();
        $.ajax({
            url: '/ajax/city.php',
            method: 'post',
            dataType: 'json',
            data: {
                action: 'changeCity',
                cityCode: $(this).data('city-code'),
                districtFlag: $(this).data('district-flag')
            },
            success: function (response) {
                if (typeof response.successfully !== undefined) {
                    location.reload();
                } else {
                    alert('City change has been failed!');
                }
            }
        });
    })

    // Delivery selector
    $('#takeaway, #delivery').change(function () {
        if ($('#takeaway').is(':checked')) {
            $('.input-wrapper.address').hide();
        } else {
            $('.input-wrapper.address').show();
        }
    });
    $('.delivery-time-row').hide();
    $('#time-delivery, #express-delivery').change(function () {
        if ($('#time-delivery').is(':checked')) {
            $('.delivery-time-row').show();
        } else {
            $('.delivery-time-row').hide();
        }
    });

    // Time list
    $('.time-select').on('click', function (e) {
        e.preventDefault();
        $(this).toggleClass('active').next().slideToggle();
        $('.time-select').not(this).removeClass('active').next().slideUp();
    })

    $('.js-close-time-list').on('click', function (e) {
        e.preventDefault();
        $('.time-select').click();
        $('.time-select').html($('input[name="time"]:checked').val());
    });

    // Работа с выбором времени доставки
    $('.js-disabled-today').hide();

    $('#today').on('click', function () {
        $('.js-disabled-today').hide();
    });

    $('#tomorrow').on('click', function () {
        $('.js-disabled-today').show();
    });

    // Dropdown
    $('.select').on('click', '.placeholder', function () {
        let parent = $(this).closest('.select');
        if (!parent.hasClass('is-open')) {
            parent.addClass('is-open');
            $('.select.is-open').not(parent).removeClass('is-open');
        } else {
            parent.removeClass('is-open');
        }
    }).on('click', 'ul>li', function () {
        let parent = $(this).closest('.select');
        parent.removeClass('is-open').find('.placeholder').text($(this).text());
        parent.find('input[type=hidden]').attr('value', $(this).data('payment'));
    });

    // Close select on click
    $(document).on('click', function(e) {
        if ( $(e.target).closest('.select').length ) {
            return;
        }
        $('.select').removeClass('is-open');
    });

    $(document).scroll(function (e){
        if ( $(e.target).closest('.select').length ) {
            return;
        }
        $('.select').removeClass('is-open');
    });

    $('.scrollto a').on('click', function() {
        let href = $(this).attr('href');

        $('html, body').animate({
            scrollTop: $(href).offset().top
        }, {
            duration: 370,
            easing: "linear"
        });

        return false;
    });

    // submenu
    $('.dropdown__title').on('click', function(e){
        e.preventDefault()
        const parent = $(this).closest('.dropdown')

        $('.dropdown').not(parent).removeClass('open');
        if(parent.hasClass('open')) {
            parent.removeClass('open')
        } else {
            parent.addClass('open')
        }
    })

    // slider
    $('.product-slider').slick({
        slidesToShow: 4,
        infinite: false,
        prevArrow: '<span class="prev-arrow"><svg width="15" height="8" viewBox="0 0 15 8" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.646447 3.64645C0.451184 3.84171 0.451184 4.15829 0.646447 4.35355L3.82843 7.53553C4.02369 7.7308 4.34027 7.7308 4.53553 7.53553C4.7308 7.34027 4.7308 7.02369 4.53553 6.82843L1.70711 4L4.53553 1.17157C4.7308 0.976311 4.7308 0.659728 4.53553 0.464466C4.34027 0.269204 4.02369 0.269204 3.82843 0.464466L0.646447 3.64645ZM1 4.5H15V3.5H1V4.5Z" fill="currentColor"/></svg></span>',
        nextArrow: '<span class="next-arrow"><svg width="15" height="8" viewBox="0 0 15 8" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.3536 3.64645C14.5488 3.84171 14.5488 4.15829 14.3536 4.35355L11.1716 7.53553C10.9763 7.7308 10.6597 7.7308 10.4645 7.53553C10.2692 7.34027 10.2692 7.02369 10.4645 6.82843L13.2929 4L10.4645 1.17157C10.2692 0.976311 10.2692 0.659728 10.4645 0.464466C10.6597 0.269204 10.9763 0.269204 11.1716 0.464466L14.3536 3.64645ZM14 4.5H0V3.5H14V4.5Z" fill="currentColor"/></svg></span>',
        responsive: [
            {
                breakpoint: 1200,
                settings: {
                    slidesToShow: 3,
                }
            },
            {
                breakpoint: 769,
                settings: {
                    slidesToShow: 2,
                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 1,
                    variableWidth: true,
                    swipeToSlide: true,
                    arrows: false
                }
            }
        ]
    });

    $('.product-slider').show();

    //   info tip
    $('.info-block').on('click', function() {
        $(this).toggleClass('show')
        $('#overlay').toggle()
    })

    // search on mobile
    $('.search-btn').on('click', function() {
        $('.header').toggleClass('show-search')
    })

    // Marketplaces buttons behavior
    if ($('.js-app-window').length) {
        $('.js-app-window').on('click', function (event) {
            if (!$(event.target).closest('.app-store-link').length && !$(event.target).closest('.google-play-link').length) {
                window.location.href = $(this).attr('data-link');
            }
        });
    }

    if ($('.app-store-link').length) {
        $('.app-store-link').on('click', function (event) {
            event.stopPropagation();
        });
    }

    if ($('.google-play-link').length) {
        $('.google-play-link').on('click', function (event) {
            event.stopPropagation();
        });
    }

    // Hide search form on click outside
    $(document).on('click', function(event) {
        if (!$(event.target).closest('.dish-search-form, .search-btn').length) {
            $('.header').removeClass('show-search');
        }
    });

    // Behavior of block left-menu depending on the visibility of block app-window
    function checkAppWindowVisibility() {
        if ($('.app-window').hasClass('visible')) {
            $('.left-menu').css('top', '100px');
        } else {
            $('.left-menu').css('top', '');
        }
    }

    checkAppWindowVisibility();

    const observer = new MutationObserver(function(mutationsList) {
        for (let mutation of mutationsList) {
            if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                checkAppWindowVisibility();
            }
        }
    });

    observer.observe(document.querySelector('.app-window'), {
        attributes: true
    });

    // Accordeon
    $('.acc__head').on('click', function () {
        $(this).closest('.acc-item').toggleClass('active');
        $(this).toggleClass('active').next().slideToggle();
        $('.acc__head').not(this).removeClass('active').next().slideUp();
        $('.acc__head').not(this).closest('acc-item').removeClass('active');
    });

    let $cartView = $('.js-cart-view');

    $(document).on('click', '.js-clear-cart', function (e) {
        e.preventDefault();
        $.ajax({
            url: '/ajax/cart.php',
            method: 'post',
            dataType: 'html',
            data: {
                action: 'clearCart'
            },
            success: function (cartView) {
                // $cartView.html(cartView); // @todo Не отрабатывает. Настроить нормально подгрузку корзины
                location.reload();
            }
        });
    });

    $(document).on('click', '.js-addNewItem', function () {
        let cartItem = $(this).closest('.js-cart-item');
        let itemID = cartItem.data('cart-id');
        eatonlineApp.sendRequest({
            itemID: itemID,
            quantity: 1,
            action: 'addNewItem',
            getView: true,
            dataType: 'html'
        });
    });

    $(document).on('click', '.js-deleteItem', function () {
        let cartItem = $(this).closest('.js-cart-item');
        let itemID = cartItem.data('cart-id');
        eatonlineApp.sendRequest({
            itemID: itemID,
            action: 'deleteItem',
            getView: true,
            dataType: 'html'
        });
    });

    $(document).on('click', '.js-add', function () {
        let cartItem = $(this).closest('.js-cart-item');
        let itemID = cartItem.data('cart-id');
        eatonlineApp.sendRequest({
            itemID: itemID,
            quantity: 1,
            action: 'addItem'
        });
    });

    $(document).on('click', '.js-del', function () {
        let cartItem = $(this).closest('.js-cart-item');
        let itemID = cartItem.data('cart-id');
        eatonlineApp.sendRequest({
            itemID: itemID,
            action: 'deleteItem'
        });
    });

    $(document).on('click', '.js-plus', function () {
        let cartItem = $(this).closest('.js-cart-item');
        let itemID = cartItem.data('id');
        let price = cartItem.data('price');
        //Cart.addToCart(itemID, price, 1);
    });

    $(document).on('click', '.js-minus', function () {
        let cartItem = $(this).closest('.js-cart-item');
        let itemID = cartItem.data('id');
        //Cart.reduceItemQuantity(itemID);
    });

    $(document).on('input', '.js-search-text', function () {
        eatonlineApp.search($(this).val().toLowerCase())
    });

    $(document).on('input', '.js-search-city', function () {
        eatonlineApp.search($(this).val().toLowerCase(), '.js-city-link')
    });

    $('.js-search-button').on('click', function (e) {
        e.preventDefault();
        let searchText = $('.js-search-text').val().toLowerCase();
        eatonlineApp.search(searchText);
    });

    // Приобщить к модалке в деталке заведения!
    $('.close-popup, .popup-overlay, .close-popup-btn, .js-close-popup').on('click', function (e) {
        e.preventDefault();
        $('.popup-overlay').hide();
        $('.popup-window').removeClass('active');
        $('body').removeClass('noscroll');
    });

    $('.js-contact').on('click', function (e) {
        e.preventDefault();
        eatonlineApp.showModal('contactForm');
    })
    $('.js-send-contact').on('click', function (e) {
        e.preventDefault();

        let form = $(this).parents('form:first');
        $.ajax({
            url: '/ajax/mail.php',
            method: 'post',
            dataType: 'json',
            data: form.serializeArray(),
            success: function (response) {
                if (typeof response.success !== undefined) {
                    eatonlineApp.closeModal();
                    alert('Заявка успешно отправлена!');
                } else {
                    alert('Ошибка отправки, пожалуйста, обратитесь в техподдержку!');
                }
            }
        });
    });

    $('.js-app-window').on('click', function (e) {
        e.preventDefault();
        if (!$(this).hasClass('js-close-app-window')) {
            document.location = $(this).data('link')
        }
    })

    $('.js-close-app-window').on('click', function () {
        $.cookie('app-window-closed', 'Y')
        $('.js-app-window').removeClass('visible')
        setTimeout(function () {
            $('.js-app-window').remove()
        }, 100)
        return false;
    })

    // Переключение попапа корзины на мобилке
    $(document).on('click', '.js-top-cart', function(e) {
        e.preventDefault();
        if (!$(this).hasClass('header-cart--not-empty')) {
            if ($(this).hasClass('js-non-auth')) {
                $('.js-login-form-open').click();
            } else {
                $('.js-lets-buy-popup').toggleClass('active');
                $('.popup-overlay').show();
                $('body').addClass('noscroll');
            }
            return;
        }
        $('.js-cart-popup').toggleClass('active');
        $('.popup-overlay').show();
        $('body').addClass('noscroll');
    });

    $('.js-change-comment').on('click', function (e) {
        e.preventDefault();
        let textField = $('.js-comment-text');
        $.ajax({
            url: '/ajax/status.php',
            method: 'post',
            dataType: 'json',
            data: {
                orderNumber: textField.attr('data-order-number'),
                newComment: textField.val()
            },
            success: function(response) {
                if (response.SUCCESS) {
                    alert('Комментарий успешно обновлен!')
                } else {
                    if (response.ERROR === '001') {
                        alert('Неверный номер заказа!')
                    } else if (response.ERROR === '002') {
                        alert('Ошибка доступа.')
                    } else if (response.ERROR === '003') {
                        alert('Комментарий слишком длинный!')
                    } else {
                        alert('Неизвестаня ошибка')
                    }
                }
            }
        });
    });

    $(document).on('click', '.accordeon .accordeon-title', function () {
        //скрываем все кроме того, что должны открыть
        $('.accordeon .accordeon-body').not($(this).next()).slideUp();
        // открываем или скрываем блок под заголовком, по которому кликнули
        $(this).next().slideToggle();
        $(this).toggleClass('active');
        $('.accordeon .accordeon-title').not($(this)).removeClass('active');
    });


    $(document).on('click', '.js-screen-support-open', function(e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.support)
    });
    $(document).on('click', '.js-screen-support-close', function(e) {
        e.preventDefault()
        lk.toggleScreen(lk.menu.support)
    });
});