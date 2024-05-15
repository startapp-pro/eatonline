$(document).ready(function($) {

    if ($.cookie('cookie-accepted') !== 'Y') {
        $('.js-cookie-alert').addClass('cookie-alert--visible')
    }

    $('.js-cookie-accept').on('click', function (e) {
        e.preventDefault();
        $.cookie('cookie-accepted', 'Y')
        $('.cookie-alert').removeClass('cookie-alert--visible')
    })

    new Numbered('.js-phone-input', {
        mask: '+7(___)___-__-__',
        numbered: '_',
        empty: '_'
    });

    $(document).on('click', '.js-show-form', function (e) {
        e.preventDefault();
        $('.js-side-form').addClass('_opened')
    })

    $(document).on('click', '.js-side-form-close', function (e) {
        e.preventDefault();
        $('.js-side-form').removeClass('_opened')
    })

    $(document).on('click', '.js-side-form', function (e) {
        e.preventDefault();
        if (e.target === this) {
            $('.js-side-form').removeClass('_opened')
            $('.js-budget-selector').removeClass('_opened')
        }
    })

    $('.js-budget-selector').click(function (e) {
        e.preventDefault();
        $(this).toggleClass('_opened')
    })

    $('.js-agreement').click(function (e) {
        e.preventDefault();
        let checkBox = $('.js-agreement-control');
        if (checkBox.prop('checked')) {
            $('.js-form-submit').prop('disabled', 'disabled')
        } else {
            $('.js-form-submit').prop('disabled', '')
        }
        checkBox.prop("checked", !checkBox.prop('checked'));
    })

    $(document).on('click', '.js-budget-option', function (e) {
        e.preventDefault();
        $('#budget-selector').val($(this).text())
        $('.js-budget-value').text($(this).text())
        $('.js-budget-selector').removeClass('_opened')
        $('.js-budget-option').removeClass('_checked')
        $(this).addClass('_checked')
    })

    $('.js-form-submit').click(function (e) {
        e.preventDefault();
        $.ajax({
            url: 'getConsultation.php',
            method: 'post',
            dataType: 'json',
            data: {
                fields: $('.js-form').serialize(),
            },
            beforeSend: function () {
            }
        }).done(function (response) {
            alert('Заявка успешно отправлена!');
        }).fail(function (xhr, ajaxOptions, thrownError) {
            console.log(thrownError);
            alert('Произошла ошибка оформления заявки!');
        });
    })

})