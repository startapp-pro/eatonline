document.addEventListener("DOMContentLoaded", function () {

    const anchors = document.querySelectorAll('a[href*="#"]')
    for (let anchor of anchors) {
        anchor.addEventListener('click', function (e) {
            e.preventDefault()

            const blockID = anchor.getAttribute('href').substr(1)

            document.getElementById(blockID).scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            })
        })
    }

    let $additionModal = $('#addition-product'),
        $countInput = $additionModal.find('.js-items-quantity'),
        $priceObject = $('.js-product-price');

    function closeModal() {
        $countInput.val(1); // количество нужно поменять на базовое
        $('.popup-overlay').hide();
        $('.popup-window').removeClass('active');
        $('body').removeClass('noscroll');
    }

    $('.show-more').on('click', function(e) {
        e.preventDefault()
        $(this).toggleClass('active');
        $(this).closest('.has-hidden-text').toggleClass('show-text');
        if ($(this).hasClass('active')) {
            $(this).text('Скрыть')
        } else {
            $(this).text('Читать дальше')
        }
    });

    // Popup
    $('.js-product-preselection').on('click', function (e) {
        e.preventDefault();

        let card = $(this).closest('.js-card'),
            id = card.data('id'),
            name =  card.find('.js-name').text(),
            price = parseFloat(card.find('.js-price').data('price')),
            text = card.find('.js-description').val();

        $additionModal.find('.js-item-id').data('id', id);
        $additionModal.find('.js-name').text(name);
        $additionModal.find('.js-product-price').text(price);
        $additionModal.find('.js-product-price').data('price', price);
        $additionModal.find('.js-description').text(text);

        let btn = $(this).data('modal');
        $('#' + btn).addClass('active');
        $('.popup-overlay').show();
        $('body').toggleClass('noscroll');
    })

    $('.js-add-to-cart').on('click', function (e) {
        e.preventDefault();
        yaCounter31773131.reachGoal('addfood');

        $.ajax({
            url: '/ajax/cart.php',
            method: 'post',
            dataType: 'html',
            data: {
                itemID: $(this).data('id'),
                quantity: $countInput.val(),
                getView: true,
                action: 'addNewItem'
            },
            success: function(cartView) {

                $('.js-cart-view').html(cartView);

                // @todo ликвидировать повторные запросы
                refreshComponent('js-top-cart-view', 'eatonline:basket', 'popup');
                refreshComponent('js-cart-small', 'bitrix:sale.basket.basket.small', 'top_basket');
                refreshComponent('js-bottom-order-panel', 'eatonline:basket', 'mobile')
                closeModal();
            }
        });
    });

    // Селектор +/-
    $('.js-minus').click(function () {
        let count = parseFloat($countInput.val());
        let price = parseFloat($priceObject.data('price'));

        count = count < 2 ? 1 : count - 1;
        price *= count;

        $countInput.val(count);
        $countInput.change();
        $priceObject.text(price);
        return false;
    });

    $('.js-plus').click(function () {
        let $input = $(this).parent().find('input');
        let count = parseFloat($input.val());
        let price = parseFloat($priceObject.data('price'));

        count = count + 1;
        price = count * price;

        $countInput.val(count);
        $countInput.change();
        $priceObject.text(price);
        return false;
    });

    $('.close-popup, .popup-overlay, .close-popup-btn').on('click', function (e) {
        e.preventDefault();
        closeModal();
    });

    // Показываем скрытые блоки
    $('.hidden-block').hide();
    $(".show-hidden-block").on('click', function(e) {
        e.preventDefault();
        $(this).toggleClass('active');
        $(this).closest('.have-hidden-block').find('.hidden-block').slideToggle();

        if ($(this).hasClass('active')) {
            $(this).text('Скрыть')
        } else {
            $(this).text('Показать все')
        }
    });
    if ($(window).width() <= '480'){
        $('.mobile-hidden-block').hide();
        $(".show-hidden-block").on('click', function(e) {
            e.preventDefault();
            $(this).closest('.have-hidden-block').find('.mobile-hidden-block').slideToggle();
        });
    }

    // Popup
    $('.js-feedback-open').on('click', function (e) {
        e.preventDefault();
        let btn = $(this).data('modal');
        let feedbackItem = $(this).closest('.js-feedback-item');

        $('.js-feedback-points').html(feedbackItem.find('.testimonial-grade').html());
        $('.js-feedback-author').html(feedbackItem.find('.testimonial-author').html());
        $('.js-feedback-date').html(feedbackItem.find('.testimonial-date').html());
        $('.js-feedback-text').html(feedbackItem.find('.testimonial-text').data('text'));

        $('#' + btn).addClass('active');
        $('.js-overlay').show();
        $('body').toggleClass('noscroll');
    })
    $('.close-popup, .popup-overlay, .close-popup-btn').on('click', function (e) {
        e.preventDefault();
        $('.popup-overlay').hide();
        $('.popup-window').removeClass('active');
        $('body').removeClass('noscroll');
    })

    $('.js-close-modal').on('click', function(e) {
        e.preventDefault();
        $(this).closest('.js-modal').removeClass('active');
        document.cookie = "modalClosed=Y";
    });
});

