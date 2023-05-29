/*
window.onload = function () {
    var img = document.querySelectorAll('.detail-place-slider img');
    for (var i = 0, lenght = img.length; i < lenght; i++) {
        img[i].parentElement.style.width = img[i].width + 'px';
    }


    var mySwiper = new Swiper('.swiper-container', {

        // Navigation arrows
        nextButton: '.swiper-button-next',
        prevButton: '.swiper-button-prev',

        slidesPerView: 'auto',
        spaceBetween: 5,
        buttonDisabledClass: '' // убираем стили с disabled кнопок
    });
}
*/

document.addEventListener('DOMContentLoaded', function () {
    // sliders
    var dishesPerLine = Math.floor($(".dishes-slider .swiper-wrapper").width() / 220);

    var totalSliders = document.querySelectorAll('.swiper-container').length;
    for (var i = 0; i < totalSliders; i++) {
        var dishesSwiper = new Swiper('.dishes-swiper' + i, {
            // Optional parameters
            direction: 'horizontal',
            // loop: true,
            slidesPerView: dishesPerLine,
            pagination: '.dishes-swiper-pagination' + i,
            paginationClickable: true,
            speed: 400,
            spaceBetween: 15
        });
    }
    // console.log(totalSliders);

    // magnific
    var swiperWrapper = document.querySelectorAll('.swiper-wrapper');
    swiperWrapper.forEach(function (item, i, arr) {
        $(item).magnificPopup({
            delegate: 'a.dishes-slider-link',
            type: 'image',
            tLoading: 'loading',
            mainClass: 'mfp-img-mobile',
            gallery: {
                enabled: true,
                navigateByImgClick: true,
                preload: [0, 1]
            }
        });
    });


    //ORDER
    var orderButtons = document.querySelectorAll('.dishes-slider-item__btn');
    orderButtons.forEach(function(item) {
        item.addEventListener('click', function() {
            var place = item.parentElement.parentElement.parentElement.parentElement.parentElement.previousElementSibling;
            var placeURL = place.getAttribute('href');
            AJAXQuery('/ajax/basket.php', 'action=add&addId=' + item.dataset.dishId, function(responseRecord) {
                if (responseRecord.indexOf('other') === -1) {
                    AJAXQuery('/ajax/basket.php', 'action=refresh', function(responseHTML) {
                        window.location = placeURL;
                    });
                } else {
                    $('.open-other-place-popup').magnificPopup({
                        type: 'inline',
                        midClick: true,
                        closeOnBgClick: false,
                        showCloseBtn: false
                    }).magnificPopup('open');
                    var yesBtn = document.querySelector('.popup-yes');
                    function yesEvent() {
                        AJAXQuery('/ajax/basket.php', 'action=clear', function() {
                            AJAXQuery('/ajax/basket.php', 'action=add&addId=' + item.dataset.dishId, function(responseRecord) {
                                AJAXQuery('/ajax/basket.php', 'action=refresh', function(responseHTML) {
                                    window.location = placeURL;
                                });
                            });
                        });
                    }
                    yesBtn.addEventListener('click', yesEvent);

                    var noBtn = document.querySelector('.popup-no');
                    noBtn.addEventListener('click', function() {
                        yesBtn.removeEventListener('click', yesEvent);
                        $.magnificPopup.close();
                        $('.open-other-place-popup').off('click');
                    });
                }
            });
        });
    });

    function AJAXQuery(URL, sendString, callback) {
        var request = new XMLHttpRequest();
        request.open('POST', URL, true);
        request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        request.send(sendString);
        request.onreadystatechange = function() {
            if (request.readyState === 4 && request.status === 200) {
                if (callback) {
                    var response = request.response;
                    callback(response);
                }
            }
        }
    }

});



