$( document ).ready(function() {

	if ($("#place-alert-popup").length) {
		$.magnificPopup.open({
			items: {
				src: '#place-alert-popup',
				type: 'inline'
			}
		});
		console.log("place-alert-popup");
	}

    // var nameInput = document.querySelector('.order-credential__name input');
    // var phoneInput = document.querySelector('.order-credential__phone input');
    // var orderButton = document.querySelector('.order-button');

    // function check() {
    //     if(nameInput.value && phoneInput.value) {
    //         orderButton.classList.remove('disabled');
    //         orderButton.disabled = false;
    //     } else {
    //         orderButton.classList.add('disabled');
    //         orderButton.disabled = true;
    //     }
    // }
    // nameInput.addEventListener('input', check);
    // $(".order-credential__phone input").mask("+7 (999) 999-99-99", {completed: check});

    
	

    $("a.detail-place-footer__zone").each(function() {
		
		//console.log($(this).data("sid"));
		
        $(this).magnificPopup({ 
          items: {
            src: '<div class="zones-popup">' +
				'<script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor'+$(this).data("sid")+'&amp;lang=ru_RU&amp;scroll=true&amp;apikey=dbeee137-f1da-4ad4-85b6-9056f9062283"></script>'+
			
			
                //'<script type="text/javascript" charset="utf-8" async src="//api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor'+$(this).data("sid")+'"></script>'+
                '</div>',
            type: 'inline'
          }
        });
    });
	
	$('.main-nav-submenu__city a').on('click', function(e){ 
		$.cookie("DISTRICT_CODE", null, { path: '/', expires: -1 });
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



document.addEventListener("DOMContentLoaded", function () {
    //BASKET
    //dishButtons
    var dishBtn = document.querySelectorAll('.detail-menu-dishes .dishes-slider-item__btn.active');
    var amountText = 'шт.';
    if(dishBtn) {
        dishBtn.forEach(function(item) {
//startButton
            item.firstElementChild.addEventListener('click', function() {
                AJAXQuery('/ajax/basket.php', 'action=add&addId=' + item.dataset.dishId, function(responseRecord) {
                    if (responseRecord.indexOf('other') === -1) {
                        item.setAttribute('data-record', responseRecord);
                        AJAXQuery('/ajax/basket.php', 'action=refresh', function(responseHTML) {
                            $('.main-nav-cart').replaceWith(responseHTML);

                            cancelEvent();
                            lessEvent();
                            moreEvent();
                            terminator();

                            item.lastElementChild.firstElementChild.nextElementSibling.innerHTML = 1 + ' ' + amountText;
                            item.firstElementChild.style.display = 'none';
                            item.lastElementChild.style.display = 'block';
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
                                    item.setAttribute('data-record', responseRecord);
                                    AJAXQuery('/ajax/basket.php', 'action=refresh', function(responseHTML) {
                                        $('.main-nav-cart').replaceWith(responseHTML);

                                        cancelEvent();
                                        lessEvent();
                                        moreEvent();
                                        terminator();

                                        item.lastElementChild.firstElementChild.nextElementSibling.innerHTML = 1 + ' ' + amountText;
                                        item.firstElementChild.style.display = 'none';
                                        item.lastElementChild.style.display = 'block';

                                        $.magnificPopup.close();
                                        $('.open-other-place-popup').off('click');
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
//lessButton
            item.lastElementChild.firstElementChild.addEventListener('click', function() {
                var quantity = item.lastElementChild.firstElementChild.nextElementSibling.innerHTML.match(/\d+/);
                quantity = parseInt(quantity[0]);
                if (quantity > 1) {
                    quantity--;
                    var action = 'action=update&recId=' + item.dataset.record + '&count=' + quantity;
                    AJAXQuery('/ajax/basket.php', action, function() {
                        AJAXQuery('/ajax/basket.php', 'action=refresh', function(responseHTML) {
                            $('.main-nav-cart').replaceWith(responseHTML);

                            cancelEvent();
                            lessEvent();
                            moreEvent();
                            terminator();

                            item.lastElementChild.firstElementChild.nextElementSibling.innerHTML = quantity + ' ' + amountText;
                        });
                    });
                } else {
                    AJAXQuery('/ajax/basket.php', 'action=delete&recId=' + item.dataset.record, function() {
                        AJAXQuery('/ajax/basket.php', 'action=refresh', function(responseHTML) {
                            $('.main-nav-cart').replaceWith(responseHTML);

                            cancelEvent();
                            lessEvent();
                            moreEvent();
                            terminator();

                            item.lastElementChild.firstElementChild.nextElementSibling.innerHTML = amountText;
                            item.lastElementChild.style.display = 'none';
                            item.firstElementChild.style.display = 'block';
                        });
                    });
                }
            });
//moreButton
            item.lastElementChild.lastElementChild.addEventListener('click', function() {
                var quantity = item.lastElementChild.firstElementChild.nextElementSibling.innerHTML.match(/\d+/);
                quantity = parseInt(quantity[0]);
                quantity++;
                var action = 'action=update&recId=' + item.dataset.record + '&count=' + quantity;
                AJAXQuery('/ajax/basket.php', action, function() {
                    AJAXQuery('/ajax/basket.php', 'action=refresh', function(responseHTML) {
                        $('.main-nav-cart').replaceWith(responseHTML);

                        cancelEvent();
                        lessEvent();
                        moreEvent();
                        terminator();

                        item.lastElementChild.firstElementChild.nextElementSibling.innerHTML = quantity + ' ' + amountText;
                    });
                });
            });
        });
    }


    //topButtons
    function cancelEvent() {
        var cancelBtn = document.querySelectorAll('.main-nav-submenu li[data-record] .main-nav-cart-order__cancel');
        cancelBtn.forEach(function(item) {
            item.addEventListener('click', function() {
                var record = item.parentElement.dataset.record;
                AJAXQuery('/ajax/basket.php', 'action=delete&recId=' + record, function() {
                    AJAXQuery('/ajax/basket.php', 'action=refresh', function(responseHTML) {
                        $('.main-nav-cart').replaceWith(responseHTML);

                        cancelEvent();
                        lessEvent();
                        moreEvent();
                        terminator();

                        dishBtn.forEach(function(item) {
                            if(item.dataset.record === record) {
                                item.lastElementChild.firstElementChild.nextElementSibling.innerHTML = amountText;
                                item.lastElementChild.style.display = 'none';
                                item.firstElementChild.style.display = 'block';
                            }
                        });

                        var basket = document.querySelector('.main-nav-cart');
                        if(!basket.classList.contains('empty')) {
                            var subMenu = basket.querySelector('.main-nav-submenu');
                            subMenu.style.display = 'block';
                            subMenu.addEventListener('mouseleave', function () {
                                this.style.display = '';
                            });
                        }
                    });
                });
            });
        });
    }
    function lessEvent() {
        var lessBtn = document.querySelectorAll('.main-nav-submenu .main-nav-cart-order__less');
        lessBtn.forEach(function(item) {
            item.addEventListener('click', function() {
                var record = item.parentElement.dataset.record;
                var quantity = item.nextElementSibling.innerHTML.match(/\d+/);
                quantity = parseInt(quantity[0]);
                if (quantity > 1) {
                    quantity--;
                    var action = 'action=update&recId=' + record + '&count=' + quantity;
                    AJAXQuery('/ajax/basket.php', action, function() {
                        AJAXQuery('/ajax/basket.php', 'action=refresh', function(responseHTML) {
                            $('.main-nav-cart').replaceWith(responseHTML);

                            cancelEvent();
                            lessEvent();
                            moreEvent();
                            terminator();

                            dishBtn.forEach(function(item) {
                                if(item.dataset.record === record) {
                                    item.lastElementChild.firstElementChild.nextElementSibling.innerHTML = quantity + ' ' + amountText;
                                }
                            });

                            var subMenu = document.querySelector('.main-nav-cart .main-nav-submenu');
                            subMenu.style.display = 'block';
                            subMenu.addEventListener('mouseleave', function () {
                                this.style.display = '';
                            });
                        });
                    });
                } else {
                    AJAXQuery('/ajax/basket.php', 'action=delete&recId=' + record, function() {
                        AJAXQuery('/ajax/basket.php', 'action=refresh', function(responseHTML) {
                            $('.main-nav-cart').replaceWith(responseHTML);

                            cancelEvent();
                            lessEvent();
                            moreEvent();
                            terminator();

                            dishBtn.forEach(function(item) {
                                if(item.dataset.record === record) {
                                    item.lastElementChild.firstElementChild.nextElementSibling.innerHTML = amountText;
                                    item.lastElementChild.style.display = 'none';
                                    item.firstElementChild.style.display = 'block';
                                }
                            });

                            var basket = document.querySelector('.main-nav-cart');
                            if(!basket.classList.contains('empty')) {
                                var subMenu = basket.querySelector('.main-nav-submenu');
                                subMenu.style.display = 'block';
                                subMenu.addEventListener('mouseleave', function () {
                                    this.style.display = '';
                                });
                            }
                        });
                    });
                }
            });
        });
    }
    function moreEvent() {
        var moreBtn = document.querySelectorAll('.main-nav-submenu .main-nav-cart-order__more');
        moreBtn.forEach(function(item) {
            item.addEventListener('click', function() {
                var record = item.parentElement.dataset.record;
                var quantity = item.previousElementSibling.innerHTML.match(/\d+/);
                quantity = parseInt(quantity[0]);
                quantity++;
                var action = 'action=update&recId=' + record + '&count=' + quantity;
                AJAXQuery('/ajax/basket.php', action, function() {
                    AJAXQuery('/ajax/basket.php', 'action=refresh', function(responseHTML) {
                        $('.main-nav-cart').replaceWith(responseHTML);

                        cancelEvent();
                        lessEvent();
                        moreEvent();
                        terminator();

                        dishBtn.forEach(function(item) {
                            if(item.dataset.record === record) {
                                item.lastElementChild.firstElementChild.nextElementSibling.innerHTML = quantity + ' ' + amountText;
                            }
                        });

                        var subMenu = document.querySelector('.main-nav-cart .main-nav-submenu');
                        subMenu.style.display = 'block';
                        subMenu.addEventListener('mouseleave', function () {
                            this.style.display = '';
                        });
                    });
                });
            });
        });
    }
    function terminator() {
        var terminatorBtn = document.querySelector('.main-nav-cart-order__total .main-nav-cart-order__cancel');
        terminatorBtn.addEventListener('click', function() {
            var dishes = document.querySelectorAll('.main-nav-cart-order li[data-record]');
            dishes.forEach(function(dish) {
                dishBtn.forEach(function(item) {
                    if(dish.dataset.record === item.dataset.record) {
                        item.lastElementChild.firstElementChild.nextElementSibling.innerHTML = amountText;
                        item.lastElementChild.style.display = 'none';
                        item.firstElementChild.style.display = 'block';
                    }
                });
            });

            AJAXQuery('/ajax/basket.php', 'action=clear', function() {
                AJAXQuery('/ajax/basket.php', 'action=refresh', function(responseHTML) {
                    $('.main-nav-cart').replaceWith(responseHTML);
                });
            });
        });
    }

    cancelEvent();
    lessEvent();
    moreEvent();
    terminator();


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


    // TABLE
    if (typeof tablesData !== 'undefined') {
        tablesData.forEach(function(v, i, ar) { 

            $("svg #t"+v.id).magnificPopup({ 
              key: "tables", 
              items: tablesData,
              type: 'inline',
              //delegate: 'a.dishes-slider-item__pic',
              index: i,
              inline: {
                markup: 
                    '<div class="table-popup">' +
                        '<div class="mfp-close"></div>' + 
                        '<div class="dish-popup-top">' +
                            '<div class="mfp-image"></div>' +
                        '</div>' +
                        '<div class="dish-popup-middle">' +
                            '<span class="dish-popup-middle__name mfp-name"></span>' +
                            '<span class="dish-popup-middle__price mfp-price"></span>' +
                        '</div>' +
                        '<button class="dish-popup__btn">Заказать</button>' +
                        '<dic class="dish-popup__id mfp-id"></div>' +
                    '</div>'
              },
              gallery: {
                enabled: true,
                navigateByImgClick: true
              },
              callbacks: {
                change: function() {
                	var tableID = this.content[0].querySelector('.dish-popup__id').innerHTML;
                	if (document.querySelector('.reservation-content .choise_table.active')) {
                		document.querySelector('.reservation-content .choise_table.active').classList.remove('active');
                	}
                    document.querySelector('.reservation-content #t'+tableID).classList.add('active');
                },
                open: function() {
                    var tableBtn = document.querySelector('.table-popup .dish-popup__btn');
                    var tableID = document.querySelector('.table-popup .dish-popup__id').innerHTML;

                    tableBtn.addEventListener('click', function() {
                        AJAXQuery('/ajax/basket.php', 'action=add&addId=' + tableID, function(responseRecord) {
                            // var tableSVG = document.querySelector('.choise_table');
                            if (responseRecord.indexOf('other') === -1) {
                                console.log(responseRecord);

                                // item.setAttribute('data-record', responseRecord);
                                AJAXQuery('/ajax/basket.php', 'action=refresh', function(responseHTML) {
                                    $('.main-nav-cart').replaceWith(responseHTML);

                                    cancelEvent();
                                    lessEvent();
                                    moreEvent();
                                    terminator();
                                });

                                $.magnificPopup.close();
                                // tableSVG.classList.remove('active');
                            } else {
                                $.magnificPopup.close();
                                // tableSVG.classList.remove('active');

                                $('.open-other-place-popup').magnificPopup({
                                    type: 'inline',
                                    midClick: true,
                                    closeOnBgClick: false,
                                    showCloseBtn: false
                                }).magnificPopup('open');

                                var yesBtn = document.querySelector('.popup-yes');
                                function yesEvent() {
                                    AJAXQuery('/ajax/basket.php', 'action=clear', function() {
                                        AJAXQuery('/ajax/basket.php', 'action=add&addId=' + tableID, function(responseRecord) {
                                            // item.setAttribute('data-record', responseRecord);
                                            AJAXQuery('/ajax/basket.php', 'action=refresh', function(responseHTML) {
                                                $('.main-nav-cart').replaceWith(responseHTML);

                                                cancelEvent();
                                                lessEvent();
                                                moreEvent();
                                                terminator();

                                                $.magnificPopup.close();
                                                $('.open-other-place-popup').off('click');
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
                },
                close: function() {
                    var tableSVG = document.querySelector('.choise_table');
                    tableSVG.classList.remove('active');
                }
              }
            });
        });
    }
});

