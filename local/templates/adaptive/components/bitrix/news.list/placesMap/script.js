document.addEventListener("DOMContentLoaded", function (event) {

    $('.js-get-place').on('click', function(e) {
        e.preventDefault();
        $.getScript("http://jact.atdmt.com/jaction/JavaScriptTest")
        console.log('was');
    })

    // Закрыть карту
    $('.close-card').on('click', function(e) {
        e.preventDefault()

        // $(this).closest('.card-map').hide()
        // $('.on-map').removeClass('on-map--overlay')
    })

    // Открытие карты
    $('#openMap, #list').change(function() {
        if ($('#openMap').is(':checked')) {
            if (typeof ymaps == "object") {
                console.log(ymaps)
            }
            $('.on-map').show() // .addClass('on-map--overlay');
            $('.items-wrapper').addClass('hidden')
            // $('.card-map').show()
        } else {
            $('.on-map').hide() // .removeClass('on-map--overlay');
            $('.items-wrapper').removeClass('hidden')
            $('.card-map').hide()
        }
    });
});