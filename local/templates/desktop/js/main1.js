

$( document ).ready(function() {
  $('.detail-place-footer__zone').magnificPopup({
    type: 'ajax'
  });
});

var dishSwiper = new Swiper('.main-dish-slider', {
  pagination: '.dish-slider-pagination',
  direction: 'horizontal',
  slidesPerView: 7,
  paginationClickable: true,
  speed: 400,
  spaceBetween: 15,
  mousewheelControl: true,
  breakpoints: {
    320: {
      slidesPerView: 1,
      spaceBetween: 10
    },
    480: {
      slidesPerView: 1,
      spaceBetween: 20
    },
    640: {
      slidesPerView: 2,
      spaceBetween: 30
    },
    768: {
      slidesPerView: 2,
      spaceBetween: 15
    },
    992: {
      slidesPerView: 4,
      spaceBetween: 15
    },
    1200: {
      slidesPerView: 5,
      spaceBetween: 15
    },
    1400: {
      slidesPerView: 6,
      spaceBetween: 15
    }
  },
  paginationBulletRender: function (swiper, index, className) {
    return '<span class="' + className + ' dish-slider__bullet"></span>';
  }
});





$(document).ready(function () {
    // var uCookie = $.cookie('favorites');
    // var userCookieArr = uCookie.split(',');

    // $.each($('.place-slider-item'), function (index, element) {
    //     for (var i = 0, length = userCookieArr.length; i < length; i++) {
    //         if (userCookieArr[i] === element.id) {
    //             element.classList.add('make-favor');
                
    //         }
    //     }
    // });

    // $('.place-slider-item__favorite').click(function () {
    //     var placeItem = $(this).prev();
    //     var placeID = placeItem[0].id;

    //     placeItem.toggleClass('make-favor');

    //     if (!userCookie) {
    //         userCookie = placeID;
    //         console.log('kuki bili pusti' + userCookie);
    //     } else if (userCookie.indexOf(placeID) === -1) {
    //         userCookie = userCookie + ',' + placeID;
    //         console.log('kuki bili no takogo id nebilo' + userCookie);
    //     } else {
    //         var oldCookie = userCookie.split(',');
    //         for (i = 0, length = oldCookie.length; i < length; i++) {
    //             if (oldCookie[i] === placeID) {
    //                 oldCookie.splice(i, 1);
    //                 break;
    //             }
    //         }
    //         userCookie = oldCookie.join(',');
    //         console.log('udalili id' + userCookie);
    //     }

    //     $.cookie('favorites', userCookie, {
    //         expires: 7,
    //         path: '/'
    //     });
    // });
});

// TOP_BASKET
document.addEventListener("DOMContentLoaded", function () {
    // cancel
    deleteEvent();
    function deleteEvent() {
        var cancelButton = document.querySelectorAll('li[data-record] .main-nav-cart-order__cancel');
        cancelButton.forEach(function (item, i, arr) {
            item.addEventListener('click', function () {
                var record = item.parentElement.dataset.record;
                console.log(record);
                var request = new XMLHttpRequest();
                request.open('POST', '/ajax/basket.php', true);
                request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                request.send('action=delete&recId=' + record);
                request.onreadystatechange = function () {
                    if (request.readyState === 4 && request.status === 200) {
                        var refreshRequest = new XMLHttpRequest();
                        refreshRequest.open('POST', '/ajax/basket.php', true);
                        refreshRequest.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                        refreshRequest.send('action=refresh');
                        refreshRequest.onreadystatechange = function () {
                            if (refreshRequest.readyState === 4 && refreshRequest.status === 200) {
                                $('.main-nav-cart').replaceWith(refreshRequest.responseText);
                                var subMenu = document.querySelector('.main-nav-cart .main-nav-submenu');
                                subMenu.style.display = 'block';
                                subMenu.addEventListener('mouseleave', function () {
                                    this.style.display = '';
                                });
                                deleteEvent();
                                lessEvent();
                                moreEvent();
                                terminate();
                            }
                        }
                    }
                }
            });
        });
    }

    // less
    lessEvent();
    function lessEvent() {
        var lessButton = document.querySelectorAll('.main-nav-cart-order__less');

        lessButton.forEach(function (item, i, arr) {
            item.addEventListener('click', function () {
                var record = item.parentElement.dataset.record;
                console.log(record);

                var initQuantity = parseInt(item.nextElementSibling.innerHTML.slice(2));
                console.log(initQuantity);

                if (initQuantity === 1) {
                    console.log('delete');
                    var request = new XMLHttpRequest();
                    request.open('POST', '/ajax/basket.php', true);
                    request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                    request.send('action=delete&recId=' + record);
                    request.onreadystatechange = function () {
                        if (request.readyState === 4 && request.status === 200) {
                            var refreshRequest = new XMLHttpRequest();
                            refreshRequest.open('POST', '/ajax/basket.php', true);
                            refreshRequest.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                            refreshRequest.send('action=refresh');
                            refreshRequest.onreadystatechange = function () {
                                if (refreshRequest.readyState === 4 && refreshRequest.status === 200) {
                                    $('.main-nav-cart').replaceWith(refreshRequest.responseText);
                                    var subMenu = document.querySelector('.main-nav-cart .main-nav-submenu');
                                    subMenu.style.display = 'block';
                                    subMenu.addEventListener('mouseleave', function () {
                                        this.style.display = '';
                                    });
                                    deleteEvent();
                                    lessEvent();
                                    moreEvent();
                                    terminate();
                                }
                            }
                        }
                    }
                } else {
                    // item.nextElementSibling.innerHTML = 'x ' + --initQuantity;
                    var request = new XMLHttpRequest();
                    request.open('POST', '/ajax/basket.php', true);
                    request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                    request.send('action=update&recId=' + record + '&count=' + --initQuantity);
                    request.onreadystatechange = function () {
                        if (request.readyState === 4 && request.status === 200) {
                            var refreshRequest = new XMLHttpRequest();
                            refreshRequest.open('POST', '/ajax/basket.php', true);
                            refreshRequest.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                            refreshRequest.send('action=refresh');
                            refreshRequest.onreadystatechange = function () {
                                if (refreshRequest.readyState === 4 && refreshRequest.status === 200) {
                                    $('.main-nav-cart').replaceWith(refreshRequest.responseText);
                                    var subMenu = document.querySelector('.main-nav-cart .main-nav-submenu');
                                    subMenu.style.display = 'block';
                                    subMenu.addEventListener('mouseleave', function () {
                                        this.style.display = '';
                                    });
                                    deleteEvent();
                                    lessEvent();
                                    moreEvent();
                                    terminate();
                                }
                            }
                        }
                    }
                }

            });
        });
    }

    // more
    moreEvent();
    function moreEvent() {
        var moreButton = document.querySelectorAll('.main-nav-cart-order__more');
        moreButton.forEach(function (item, i, arr) {
            item.addEventListener('click', function () {
                var record = item.parentElement.dataset.record;
                var initQuantity = parseInt(item.previousElementSibling.innerHTML.slice(2));
                console.log(initQuantity);

                var request = new XMLHttpRequest();
                request.open('POST', '/ajax/basket.php', true);
                request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                request.send('action=update&recId=' + record + '&count=' + ++initQuantity);
                request.onreadystatechange = function () {
                    if (request.readyState === 4 && request.status === 200) {
                        var refreshRequest = new XMLHttpRequest();
                        refreshRequest.open('POST', '/ajax/basket.php', true);
                        refreshRequest.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                        refreshRequest.send('action=refresh');
                        refreshRequest.onreadystatechange = function () {
                            if (refreshRequest.readyState === 4 && refreshRequest.status === 200) {
                                $('.main-nav-cart').replaceWith(refreshRequest.responseText);
                                var subMenu = document.querySelector('.main-nav-cart .main-nav-submenu');
                                subMenu.style.display = 'block';
                                subMenu.addEventListener('mouseleave', function () {
                                    this.style.display = '';
                                });
                                deleteEvent();
                                lessEvent();
                                moreEvent();
                                terminate();
                            }
                        }
                    }
                }
            });
        });
    }

    // terminate
    terminate();
    function terminate() {
        var terminator = document.querySelector('.main-nav-cart-order__total .main-nav-cart-order__cancel');
        console.log(terminator);
        terminator.addEventListener('click', function () {
            console.log('click');
            var request = new XMLHttpRequest();
            request.open('POST', '/ajax/basket.php', true);
            request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            request.send('action=clear');
            request.onreadystatechange = function () {
                if (request.readyState === 4 && request.status === 200) {
                    console.log('terminate ajax 200');
                    var refreshRequest = new XMLHttpRequest();
                    refreshRequest.open('POST', '/ajax/basket.php', true);
                    refreshRequest.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                    refreshRequest.send('action=refresh');
                    refreshRequest.onreadystatechange = function () {
                        if (refreshRequest.readyState === 4 && refreshRequest.status === 200) {
                            $('.main-nav-cart').replaceWith(refreshRequest.responseText);
                            var subMenu = document.querySelector('.main-nav-cart .main-nav-submenu');
                            subMenu.style.display = 'block';
                            subMenu.addEventListener('mouseleave', function () {
                                this.style.display = '';
                            });
                            // deleteEvent();
                            // lessEvent();
                            // moreEvent();
                            // terminate();
                        }
                    }
                }
            }
        });
    }
});

