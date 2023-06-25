
function sendRequest(data) {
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
                    $('#' + data.itemIndex).find('input').val(data.quantity);
                } else {
                    $('#' + data.itemIndex).remove();
                }
                if (data.total < 1) {
                    window.location.href = '/';
                }
                $('.js-order-total').html(data.total);
                $('#' + data.itemIndex).find('.js-item-total').html(data.positionTotal);
                $('.js-cart-total').html(data.total);

                // Если товар был удален - нужно обновить индексы
                $('.js-cart-item').each(function (index, element) {
                    $(element).attr('id', index);
                });
            }
        }
    });
}

function search(searchText) {
    $('.js-item').each(function () {
        let item = $(this);
        let placeTitle = item.data('name').toLowerCase();
        if (placeTitle.indexOf(searchText) !== -1) {
            item.css('display', 'block');
        } else {
            item.css('display', 'none');
        }
    });
}

$(document).ready(function() {

    let phoneMask = new Numbered('.js-customer-phone', {
        mask: '+7 (___) ___-__-__',
        numbered: '_',
        empty: '_'
    });

    //$(codeInput).mask("9999");
    let SMSCodeMask = new Numbered('.sms-popup input', {
        mask: '____',
        numbered: '_',
        empty: '_',
        placeholder: false
    });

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
        console.log($(this).data('payment'));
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
    })

    // show footer 
    $('.footer__bottom__right .link').on('click', function(e) {
        e.preventDefault()

        $('.footer').toggleClass('open')
        $('.footer__body').slideToggle()
        if ($('.footer').hasClass('open')) {
            $(this).text('Показать меньше')
        } else {
            $(this).text('Показать больше')
        }
    })

    // close card on map
    $('.close-card').on('click', function(e) {
        e.preventDefault()

        $(this).closest('.card-map').hide()
        $('.on-map').removeClass('on-map--overlay')
    })
    // show on map Просто демонстрация работы
    $('#map, #list').change(function() {
        if ($('#map').is(':checked')) {
          $('.on-map').show().addClass('on-map--overlay');
          $('.items-wrapper').addClass('hidden')
          $('.card-map').show()
        } else {
          $('.on-map').hide().removeClass('on-map--overlay');;
          $('.items-wrapper').removeClass('hidden')
          $('.card-map').hide()
        }
      });

    //   info tip
    $('.info-block').on('click', function() {
        $(this).toggleClass('show')
        $('#overlay').toggle()
    })

    // search on mobile
    $('.search-btn').on('click', function() {
        $('.header').toggleClass('show-search')
    })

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
        let itemID = cartItem.attr('id');
        sendRequest({
            itemID: itemID,
            quantity: 1,
            action: 'addNewItem',
            getView: true,
            dataType: 'html'
        });
    });

    $(document).on('click', '.js-deleteItem', function () {
        let cartItem = $(this).closest('.js-cart-item');
        let itemIndex = cartItem.attr('id');
        sendRequest({
            itemIndex: itemIndex,
            action: 'deleteItem',
            getView: true,
            dataType: 'html'
        });
    });

    $(document).on('click', '.js-add', function () {
        let cartItem = $(this).closest('.js-cart-item');
        let itemIndex = cartItem.attr('id');
        sendRequest({
            itemIndex: itemIndex,
            quantity: 1,
            action: 'addItem'
        });
    });

    $(document).on('click', '.js-del', function () {
        let cartItem = $(this).closest('.js-cart-item');
        let itemIndex = cartItem.attr('id');
        sendRequest({
            itemIndex: itemIndex,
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

    $('.js-search-text').bind('input', function() {
        search($(this).val().toLowerCase())
    });

    $('.js-search-button').on('click', function (e) {
        e.preventDefault();
        let searchText = $('.js-search-text').val().toLowerCase();
        search(searchText);
    });

    $('.js-order-submit').on('click', function (e) {
        e.preventDefault();

        let withoutCheck = !!$(this).hasClass('withoutCheck');

        let name = $('.js-customer-name'),
            phone = $('.js-customer-phone'),
            address = $('.js-customer-address'),
            comment = $('.js-comment'),
            deliveryDay = $('input[name="day"]:checked'),
            deliveryTime = $('input[name="time"]:checked'),
            orderType = $('input[name="orderType"]:checked'),
            paymentType = $('input[name="paymentType"]'),
            persons = $('input[name="persons"]');

        let data = {
            name: name.val(),
            phone: phone.val(),
            address: address.val(),
            comment: comment.val(),
            deliveryDay: deliveryDay.val(),
            deliveryTime: deliveryTime.val(),
            orderType: orderType.val(),
            paymentType: paymentType.val(),
            persons: persons.val(),
            withoutCheck: withoutCheck,
        }

        if (!name.val()) {
            name.focus();
        } else if (withoutCheck) {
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
                        $('.js-sms-popup').removeClass('wrong-code');
                        $.magnificPopup.open({
                            items: {
                                src: '#other-place-popup',
                                type: 'inline'
                            }
                        });
                    }
                }
            });
        }
    });
})