document.addEventListener("DOMContentLoaded", function (event) {

    
    function sortItems(itemsPerSlide, items, itemWidth) {
        var wrapper = document.createElement('div');
        wrapper.className = 'swiper-wrapper';
        var slide = document.createElement('div');
        slide.className = 'swiper-slide';
        for (var i = 0, length = items.length; i < length; i++) {
            items[i].style.width = itemWidth + 'px';
            slide.appendChild(items[i]);
            if ((i + 1) % itemsPerSlide == 0) {
                wrapper.appendChild(slide);
                slide = document.createElement('div');
                slide.className = 'swiper-slide';
            }
            if (!((i + 1) % itemsPerSlide == 0) && i == length - 1) {
                wrapper.appendChild(slide);
            }
        }
        return wrapper;
    }

    // Init
    var itemPerSlide = Math.floor($('.main-place-slider').width() / 280);
    var itemWidth = ($('.main-place-slider').width() - (itemPerSlide * 15 - 1)) / itemPerSlide;
    var items = document.querySelectorAll('.place-slider-item__cover');

    // First loaded slider
    var allSortedItems = sortItems(itemPerSlide, items, itemWidth);
    var mainPlaceSlider = document.querySelector('.main-place-slider');
    mainPlaceSlider.insertBefore(allSortedItems, mainPlaceSlider.firstChild);

    // SLIDER
    // var placeSwiper = new Swiper('.main-place-slider', {
    //     pagination: '.swiper-pagination',
    //     direction: 'vertical',
    //     slidesPerView: 1,
    //     paginationClickable: true,
    //     speed: 400,
    //     spaceBetween: 30,
    //     mousewheelControl: true,
    //     paginationBulletRender: function (swiper, index, className) {
    //         return '<span class="' + className + ' place-slider__bullet"></span>';
    //     }
    // });



    // SEARCH
    var searchButton = document.querySelector('.place-search-form__text button');
    var searchInput = document.querySelector('.place-search-form__text input');
    
    searchButton.addEventListener('click', function (event) {
        event.preventDefault();
        var searchedItems = [];
        items.forEach(function (item, i, arr) {
            var placeTitle = item.firstElementChild.firstElementChild.firstElementChild.innerHTML.toLowerCase();
            // console.log(placeTitle);
            if (placeTitle.indexOf(searchInput.value.toLowerCase()) !== -1) {
                searchedItems.push(item);
            }
        });
        allSearchedItems = sortItems(itemPerSlide, searchedItems, itemWidth);
        placeSwiper.removeAllSlides();
        var anotherChild = [];
        while (allSearchedItems.firstChild) {
            anotherChild.push(allSearchedItems.removeChild(allSearchedItems.firstChild));
        }
        placeSwiper.appendSlide(anotherChild);

    });


    //FILTER
    var radio = document.querySelectorAll('.place-search-form__radio input');

    for (var i = 0, length = radio.length; i < length; i++) {
        if (i === 0) {
            continue;
        } else if (i === length - 1) {
            if (!$.cookie('favorites')) {
                radio[i].disabled = true;
                radio[i].nextElementSibling.style.opacity = '0.5';
            }
            break;
        } else {
            var haveValue = false;
            for (var j = 0, itemsLength = items.length; j < itemsLength; j++) {
                if (items[j].dataset.filter.indexOf(radio[i].value) !== -1) {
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


    for (var i = 0, length = radio.length; i < length; i++) {
        radio[i].onchange = function () {
            var filteredItems = [];
            if (this.value === 'all') {
                filteredItems = items;
            } else if (this.value === 'favorites') {
                items.forEach(function (item, i, arr) {
                    if ($.cookie('favorites').indexOf(item.lastElementChild.dataset.id) !== -1) {
                        filteredItems.push(item);
                    }
                });
            } else {
                for (var j = 0, length = items.length; j < length; j++) {
                    if (items[j].dataset.filter.indexOf(this.value) != -1) {

                        filteredItems.push(items[j]);
                    }
                }
            }

            var allFilteredItems = sortItems(itemPerSlide, filteredItems, itemWidth);
            placeSwiper.removeAllSlides();
            var someChild = [];
            while (allFilteredItems.firstChild) {
                someChild.push(allFilteredItems.removeChild(allFilteredItems.firstChild));
            }
            placeSwiper.appendSlide(someChild);
        }
    }



    //cookie
    var uCookie = $.cookie('favorites');
    var favoritesItem = [];
    if (uCookie) {
        var uCookieArr = uCookie.split(',');
        $.each($('.place-slider-item__favorite'), function (index, element) {
            for (var i = 0, length = uCookieArr.length; i < length; i++) {
                if (uCookieArr[i] === element.dataset.id) {
                    element.classList.add('active');
                }
            }
        });
    }


    // addCookie
    var stars = document.querySelectorAll('.place-slider-item__favorite');
    stars.forEach(function (star) {
        star.addEventListener('click', function () {
            // })
            // $('.place-slider-item__favorite').click(function () {
            //console.log("add/remove cookie");
            var userCookie = $.cookie('favorites');
            var placeItem = $(this);
            var placeID = placeItem[0].dataset.id;

            placeItem.toggleClass('active');

            if (!userCookie) {
                userCookie = placeID;
            } else if (userCookie.indexOf(placeID) === -1) {
                userCookie = userCookie + ',' + placeID;
            } else {
                var oldCookie = userCookie.split(',');
                for (i = 0, length = oldCookie.length; i < length; i++) {
                    if (oldCookie[i] === placeID) {
                        oldCookie.splice(i, 1);
                        break;
                    }
                }
                userCookie = oldCookie.join(',');
            }

            $.cookie('favorites', userCookie, {
                expires: 7,
                path: '/'
            });
            var favoritesButton = radio[radio.length - 1];
            //console.log(favoritesButton);
            if (!$.cookie('favorites')) {
                favoritesButton.disabled = true;
                favoritesButton.nextElementSibling.style.opacity = '0.5';
            } else {
                favoritesButton.disabled = false;
                favoritesButton.nextElementSibling.style.opacity = '';
            }
        });
    });

});