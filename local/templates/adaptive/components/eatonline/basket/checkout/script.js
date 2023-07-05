function placeAnOrder(data) {
    data.action = 'placeAnOrder';
    $.ajax({
        url: '/ajax/order.php',
        method: 'post',
        dataType: 'json',
        data: data,
        success: function(response) {
            if (response.order) {
                location.href = encodeURI('/status/' + response.order);
            } else {
                console.log(response);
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
        mask: '+7 (___) ___-__-__',
        numbered: '_',
        empty: '_'
    });

    //$(codeInput).mask("9");
    let SMSCodeMask = new Numbered('.sms-popup input', {
        mask: '_',
        numbered: '_'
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

    $('.js-check-code').on('click', function (e) {
        e.preventDefault();

        let code = '';
        $('.js-code').each(function(index) {
            code = code + $( this ).val();
        });

        let data = {
            action: 'checkCode',
            code: code,
        }

        $.ajax({
            url: '/ajax/order.php',
            method: 'post',
            dataType: 'json',
            data: data,
            success: function(response) {
                console.log(response);
                if (response.success == true) {
                    let data = getOrderData();
                    placeAnOrder(data)
                } else {
                    $('.wrong-code').css({"display": "block"});
                }
            }
        });
    });

    $('.js-order-submit').on('click', function (e) {
        e.preventDefault();

        let withoutCheck = !!$(this).hasClass('withoutCheck');

        // @todo сделать нормально
        let name = $('.js-customer-name'),
            phone = $('.js-customer-phone'),
            address = $('.js-customer-address');

        let data = getOrderData();

        if (!name) {
            name.focus();
        } else if (withoutCheck) {
            placeAnOrder(data)
        } else if (!phone.val()) {
            phone.focus();
        } else if (!address.val()) {
            address.focus();
        } else {
            data.action = 'getSMSCode';
            $.ajax({
                url: '/ajax/order.php',
                method: 'post',
                dataType: 'json',
                data: data,
                success: function(response) {

                    if (response.status === 'sent') {
                        $('.js-phone').html(response.phone);
                        $('.js-sms-popup').addClass('active')
                        $('.popup-overlay').show();
                        $('body').addClass('noscroll');
                    }
                }
            });
        }
    });

    $('.js-code').change(function() {
        let inputs = $(this).parent().find('.js-code');
        inputs.eq(inputs.index(this) + 1).focus();
    });
});
