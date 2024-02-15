// Процедура оформления заказа
function placeAnOrder() {

    if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|BB|PlayBook|IEMobile|Windows Phone|Kindle|Silk|Opera Mini/i.test(navigator.userAgent)) {
        yaCounter31773131.reachGoal('Zakazmob');
    } else {
        yaCounter31773131.reachGoal('Zakaz');
    }

    $('.js-order-delay-overlay').show();
    $('.js-order-preloader').removeClass('hidden');
    $('.js-order-submit').addClass('inactive');
    $('.js-order-waiting').addClass('active');

    let data = getOrderData();
    data.action = 'placeAnOrder';
    $.ajax({
        url: '/ajax/order.php',
        method: 'post',
        dataType: 'json',
        data: data,
        success: function(response) {
            if (response.order) {
                location.href = encodeURI('/status/' + response.order + '/');
            } else {

                $('.js-order-delay-overlay').hide();
                $('.js-order-preloader').addClass('hidden');
                $('.js-order-submit').removeClass('inactive');
                $('.js-order-waiting').removeClass('active');

                let error;
                switch (response.ERROR) {
                    case '001':
                        error = 'Непредвиденная ошибка. Обратитесь в техподдержку!'
                        break
                    case '002':
                        error = 'Заведение закрыто!'
                        break
                    case '003':
                        error = 'Неправильно введен проверочный код!'
                        break
                    default:
                        error = 'Непредвиденная ошибка. Обратитесь в техподдержку!'
                }
                $('.js-place-timeout-overlay').show();
                $('.js-place-timeout-alert').addClass('active');
                $('.js-place-timeout-text').html(error);
            }
        }
    });
}

function getCode(phone) {
    
    $.ajax({
        url: '/ajax/order.php',
        method: 'post',
        dataType: 'json',
        data: {
            action: 'getSMSCode',
            phone: phone
        },
        success: function(response) {

            if (response.status === 'success') {
                $('.js-wrong-phone-alert').hide();
                $('.js-phone').html(response.phone);
                $('.js-sms-popup').addClass('active');
                $('.popup-overlay').show();
                $('.js-code:first-child').focus();
                $('body').addClass('noscroll');
            } else {
                $('.js-wrong-phone-alert').show();
                $('.js-customer-phone').focus();
            }
        }
    });
}

function getOrderData() {

    let name = $('.js-customer-name'),
        phone = $('.js-customer-phone'),
        address = $('.js-customer-address'),
        comment = $('.js-comment'),
        deliveryDay = $('input[name="day"]:checked'),
        deliveryTime = $('input[name="time"]:checked'),
        orderType = $('input[name="orderType"]:checked'),
        paymentType = $('input[name="paymentType"]'),
        persons = $('input[name="persons"]');

    return {
        name: name.val(),
        phone: phone.val(),
        address: address.val(),
        comment: comment.val(),
        deliveryDay: deliveryDay.val(),
        deliveryTime: deliveryTime.val(),
        orderType: orderType.val(),
        paymentType: paymentType.val(),
        persons: persons.val()
    };
}

// Селектор +/-
$(document).ready(function() {

    let phoneMask = new Numbered('.js-customer-phone', {
        mask: '+7(___)___-__-__',
        numbered: '_',
        empty: '_'
    });

    $('.js-min').click(function () {
        var $input = $(this).parent().find('input');
        var count = parseInt($input.val()) - 1;
        count = count < 1 ? 1 : count;
        $input.val(count);
        $input.change();
        return false;
    });

    $('.js-max').click(function () {
        var $input = $(this).parent().find('input');
        $input.val(parseInt($input.val()) + 1);
        $input.change();
        return false;
    });

    $('.js-check-order-code').on('click', function (e) {
        e.preventDefault();

        let code = '';
        $('.js-code').each(function(index) {
            code = code + $( this ).val();
        });

        let data = {
            action: 'checkCode',
            code: code,
            phone: $('.js-customer-phone').val(),
        }

        $.ajax({
            url: '/ajax/order.php',
            method: 'post',
            dataType: 'json',
            data: data,
            success: function(response) {
                if (response.status == 'success') {
                    $('.js-sms-popup').removeClass('active');
                    placeAnOrder()
                } else {
                    $('.js-code').each(function() {
                        $(this).val('');
                    });
                    $('.wrong-code').css({"display": "block"});;
                    $('.js-code:first-child').val('').focus();
                }
            }
        });
    });

    // валидация полей и запрос SMS кода
    $('.js-get-code').on('click', function (e) {
        e.preventDefault();
        if ($(this).hasClass('inactive')) return;

        // @todo сделать нормально
        let name = $('.js-customer-name'),
            phone = $('.js-customer-phone'),
            address = $('.js-customer-address');

        if (!name.val()) {
            name.focus();
        } else if (!phone.val() || !eatonlineApp.validatePhone(phone.val())) {
            phone.focus();
        } else if (!address.val()) {
            address.focus();
        } else {
            getCode(phone.val());
        }
    });

    $('.js-order-submit').on('click', function (e) {
        e.preventDefault();

        if ($(this).hasClass('inactive')) return ;

        // @todo сделать нормально
        let name = $('.js-customer-name'),
            phone = $('.js-customer-phone'),
            address = $('.js-customer-address');

        if (!name.val()) {
            name.focus();
        } else if (!phone.val() || !eatonlineApp.validatePhone(phone.val())) {
            phone.focus();
        } else if (!address.val()) {
            address.focus();
        } else {
            placeAnOrder();
        }
    });

    $('.js-change-phone').on('click', function(e) {
        e.preventDefault();
        $('.popup-overlay').hide();
        $('.popup-window').removeClass('active');
        $('body').removeClass('noscroll');
        $('.js-customer-phone').val('').focus();
    });

    $('.js-repeat-code').on('click', function(e) {
        e.preventDefault();
        getCode($('.js-customer-phone').val());
    });

    $('.js-place-timeout-overlay').on('click', function (e) {
        e.preventDefault();
        $(this).hide();
        $('.js-place-timeout-alert').removeClass('active');
    });
});
