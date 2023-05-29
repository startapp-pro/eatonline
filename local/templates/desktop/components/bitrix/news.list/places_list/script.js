document.addEventListener("DOMContentLoaded", function (event) {
    // var img = document.querySelectorAll('.detail-place-slider img');
    // for (var i = 0, lenght = img.length; i < lenght; i++) {
    //     img[i].parentElement.style.width = img[i].width + 'px';
    // }

    var mySwiper = new Swiper('.swiper-container', {
        // Navigation arrows
        nextButton: '.swiper-button-next',
        prevButton: '.swiper-button-prev',

        slidesPerView: 'auto',
        spaceBetween: 5,
        buttonDisabledClass: '' // убираем стили с disabled кнопок
    });


    //cookie
    var uCookie = $.cookie('favorites');

    if (uCookie) {
        var uCookieArr = uCookie.split(',');
        $.each($('.detail-place-footer__favorites'), function (index, element) {
            for (var i = 0, length = uCookieArr.length; i < length; i++) {
                if (uCookieArr[i] === element.dataset.id) {
                    element.classList.add('active');
                    var endOfString = element.innerHTML.indexOf('<');
                    var svg = element.innerHTML.slice(endOfString);
                    element.innerHTML = 'Из избранного' + svg;
                }
            }
        });
    }

    // addCookie
    $('.detail-place-footer__favorites').click(function () {
        var userCookie = $.cookie('favorites');
        var placeItem = $(this);
        var placeID = placeItem[0].dataset.id;

        placeItem.toggleClass('active');

        var endOfString = this.innerHTML.indexOf('<');
        var svg = this.innerHTML.slice(endOfString);

        if (!userCookie) {
            userCookie = placeID;
            this.innerHTML = 'Из избранного' + svg;
        } else if (userCookie.indexOf(placeID) === -1) {
            userCookie = userCookie + ',' + placeID;
            this.innerHTML = 'Из избранного' + svg;
        } else {
            var oldCookie = userCookie.split(',');
            for (i = 0, length = oldCookie.length; i < length; i++) {
                if (oldCookie[i] === placeID) {
                    oldCookie.splice(i, 1);
                    break;
                }
            }
            userCookie = oldCookie.join(',');
            this.innerHTML = 'В избранное' + svg;
        }

        $.cookie('favorites', userCookie, {
            expires: 7,
            path: '/'
        });
    });



    // SEARCH
    var searchButton = document.querySelector('.place-search-form__text button');
    var searchInput = document.querySelector('.place-search-form__text input');

    searchButton.addEventListener('click', function (event) {
        event.preventDefault();
        var searchedItems = [];
        detailPlace.forEach(function (item, i, arr) {
            var placeTitle = item.firstElementChild.firstElementChild.firstElementChild.innerHTML.toLowerCase();
            console.log(placeTitle);
            if (placeTitle.indexOf(searchInput.value.toLowerCase()) !== -1) {
                searchedItems.push(item);
            }
        });
        // allSearchedItems = sortItems(itemPerSlide, searchedItems, itemWidth);
        // placeSwiper.removeAllSlides();
        // var anotherChild = [];
        // while (allSearchedItems.firstChild) {
        //     anotherChild.push(allSearchedItems.removeChild(allSearchedItems.firstChild));
        // }
        // placeSwiper.appendSlide(anotherChild);

        while (detailPlaceWrapper.firstChild) {
            detailPlaceWrapper.removeChild(detailPlaceWrapper.firstChild);
        }

        for (var k = 0; k < searchedItems.length; k++) {
            detailPlaceWrapper.appendChild(searchedItems[k]);
        }

    });



    // FILTER
    var radio = document.querySelectorAll('.place-search-form__radio input');
    var detailPlace = document.querySelectorAll('.detail-place');
    var detailPlaceWrapper = document.querySelector('.detail-place-wrapper');

    // затемнение
    for (var i = 0, length = radio.length; i < length; i++) {
        if (i === 0) {
            continue;
        }
        // else if (i === length - 1) {
        //     if (!$.cookie('favorites')) {
        //         radio[i].disabled = true;
        //         radio[i].nextElementSibling.style.opacity = '0.5';
        //     }
        //     break;
        // }
        else {
            var haveValue = false;
            for (var j = 0, itemsLength = detailPlace.length; j < itemsLength; j++) {
                if (detailPlace[j].dataset.filter.indexOf(radio[i].value) !== -1) {
                    haveValue = true;
                    break;
                }
            }
            if (!haveValue) {
                radio[i].disabled = true;
                radio[i].nextElementSibling.style.opacity = '0.5';
            }
        }
    }

    // фильтрация
    for (var i = 0, length = radio.length; i < length; i++) {
        radio[i].onchange = function () {
            var filteredItems = [];
            if (this.value === 'all') {
                filteredItems = detailPlace;
                console.log(filteredItems);
            }
            // else if (this.value === 'favorites') {
            //     items.forEach(function (item, i, arr) {
            //         if ($.cookie('favorites').indexOf(item.lastElementChild.dataset.id) !== -1) {
            //             filteredItems.push(item);
            //         }
            //     });
            // }
            else {
                for (var j = 0, detailLength = detailPlace.length; j < detailLength; j++) {
                    if (detailPlace[j].dataset.filter.indexOf(this.value) != -1) {

                        filteredItems.push(detailPlace[j]);
                    }
                }
            }

            
            while (detailPlaceWrapper.firstChild){
                detailPlaceWrapper.removeChild(detailPlaceWrapper.firstChild);
            }

            for (var k = 0; k < filteredItems.length; k++) {
                detailPlaceWrapper.appendChild(filteredItems[k]);
            }
        }
    }
});
