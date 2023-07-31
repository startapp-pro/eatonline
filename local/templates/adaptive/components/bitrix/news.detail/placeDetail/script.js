document.addEventListener("DOMContentLoaded", function () {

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

        if ($('.js-cart-sidebar').data('cart-place-id')) {
            if ($('.js-cart-sidebar').data('cart-place-id') !== $('.js-place-card').data('place-id')) {
                $additionModal.find('.js-other-place-alert').removeClass('hidden');
                $additionModal.find('.js-other-place').val(1);
            } else {
                $additionModal.find('.js-other-place-alert').addClass('hidden');
                $additionModal.find('.js-other-place').val(0);
            }
        }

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

        $.ajax({
            url: '/ajax/cart.php',
            method: 'post',
            dataType: 'html',
            data: {
                itemID: $(this).data('id'),
                quantity: $countInput.val(),
                newPlace: $additionModal.find('.js-other-place').val(),
                getView: true,
                action: 'addNewItem'
            },
            success: function(cartView){
                $('.js-cart-view').html(cartView);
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
    })
});

