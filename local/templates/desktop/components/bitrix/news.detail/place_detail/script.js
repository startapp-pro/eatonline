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
        buttonDisabledClass: ''
    });

    // TABS
    // mainTabs
    var buttons = document.querySelectorAll('.detail-menu-left button');
    var content = document.querySelectorAll('.detail-menu-content');

    var subButtons = document.querySelectorAll('.detail-menu-content__top button');
    var subContent = document.querySelectorAll('.detail-menu-dishes__section');

    var reservationBtn = document.querySelector('.detail-menu__reservation');
    var reviewsBtn = document.querySelector('.detail-menu__reviews');

    var reservationCont = document.querySelector('.reservation-content');
    var reviewsCont = document.querySelector('.reviews-content');

    buttons.forEach(function(btn, i, arr) {
        btn.addEventListener('click', function() {
            btn.classList.add('active');
            content[i].classList.add('active');
            buttons.forEach(function(item, j, arr) {
                if (i !== j) {
                    item.classList.remove('active');
                }
            });
            content.forEach(function(item, j, arr) {
                if (i !== j) {
                    item.classList.remove('active');
                }
            });
            if(reservationBtn) {
                console.log('reservationBtn remove');
                reservationBtn.classList.remove('active');
                reservationCont.classList.remove('active');
            }
            reviewsBtn.classList.remove('active');
            reviewsCont.classList.remove('active');
        });
    });

    if (reservationBtn) {
        reservationBtn.addEventListener('click', function() {
            reservationBtn.classList.add('active');
            reservationCont.classList.add('active');

            reviewsBtn.classList.remove('active');
            reviewsCont.classList.remove('active');

            buttons.forEach(function(btn, i, arr) {
                btn.classList.remove('active');
            });
            content.forEach(function(item, i, arr) {
                item.classList.remove('active');
            });
        });
    }

    reviewsBtn.addEventListener('click', function() {
        reviewsBtn.classList.add('active');
        reviewsCont.classList.add('active');

        if(reservationBtn) {
            reservationBtn.classList.remove('active');
            reservationCont.classList.remove('active');
        }

        buttons.forEach(function(btn, i, arr) {
            btn.classList.remove('active');
        });
        content.forEach(function(item, i, arr) {
            item.classList.remove('active');
        });
    });

    // subTabs
    subButtons.forEach(function(btn, i, arr) {
        btn.addEventListener('click', function() {
            var childBtn = btn.parentElement.children;
            for(var j = 0; j < childBtn.length; j++) {
                childBtn[j].classList.remove('active');
            }

            var childCont = btn.parentElement.nextElementSibling.children;
            for(var j = 0; j < childCont.length; j++) {
                childCont[j].classList.remove('active');
            }

            btn.classList.add('active');
            subContent[i].classList.add('active');
        });
    });

    //reviews
    /*var vKontakteBtn = document.querySelector('.reviews-vkontakte__btn');
    var facebookBtn = document.querySelector('.reviews-facebook__btn');

    var vKontakteCont = document.querySelector('.reviews-vkontakte__cont');
    var facebookCont = document.querySelector('.reviews-facebook__cont');
    
    vKontakteBtn.addEventListener('click', function () {
        vKontakteBtn.classList.toggle('active');
        facebookBtn.classList.toggle('active');
        vKontakteCont.style.display = 'block';
        facebookCont.style.display = 'none';
    });

    facebookBtn.addEventListener('click', function () {
        facebookBtn.classList.toggle('active');
        vKontakteBtn.classList.toggle('active');
        facebookCont.style.display = 'block';
        vKontakteCont.style.display = 'none';
    });*/


    // //cookie
    // var uCookie = $.cookie('favorites');
    // var userCookieArr = uCookie.split(',');
    // var placeDetail = $('.detail-place');
    // console.log(userCookieArr);

    //cookie
    var uCookie = $.cookie('favorites');
    // console.log(uCookie);
    var placeDetail = $('.detail-place-footer__favorites');
    var placeDetailId = placeDetail[0].dataset.id;
    if (uCookie) {
        // console.log(uCookie);
        // console.log('cookie est');
        var uCookieArr = uCookie.split(',');
        $.each(uCookieArr, function (index, element) {
            if (element === placeDetailId) {
                // console.log('srabotala initialization');
                placeDetail[0].classList.add('active');
                // var btnFavor = placeDetail[0].querySelector('.detail-place-footer__favorites');
                var endOfString = placeDetail[0].innerHTML.indexOf('<');
                var svg = placeDetail[0].innerHTML.slice(endOfString);
                placeDetail[0].innerHTML = 'Из избранного' + svg; // 'iz izbrannogo'
            }
        });
    }
    // $.removeCookie('favorites');

    // addCookie
    $('.detail-place-footer__favorites').click(function () {
        var userCookie = $.cookie('favorites');
        var placeItem = $(this);
        var placeID = placeItem[0].dataset.id;

        placeItem.toggleClass('active');

        var endOfString = placeDetail[0].innerHTML.indexOf('<');
        var svg = placeDetail[0].innerHTML.slice(endOfString);

        if (!userCookie) {
            userCookie = placeID;
            placeDetail[0].innerHTML = 'Из избранного' + svg; // 'iz izbrannogo'
        } else if (userCookie.indexOf(placeID) === -1) {
            userCookie = userCookie + ',' + placeID;
            placeDetail[0].innerHTML = 'Из избранного' + svg; // 'iz izbrannogo'
        } else {
            var oldCookie = userCookie.split(',');
            for (i = 0, length = oldCookie.length; i < length; i++) {
                if (oldCookie[i] === placeID) {
                    oldCookie.splice(i, 1);
                    break;
                }
            }
            userCookie = oldCookie.join(',');
            placeDetail[0].innerHTML = 'В избранное' + svg; // 'v isbrannoe'
        }

        $.cookie('favorites', userCookie, {
            expires: 7,
            path: '/'
        });
    });



    var openDishIndex = 1;

    /*$("a.dishes-slider-item__pic").on("click", function(element){
        openDishIndex = $(this).parent().index() - 1;
    });*/


    $("a.dishes-slider-item__pic").each(function() {

        var sectionID = $(this).parent().parent().attr('id');
        var index = $(this).parent().index() - 1;

        //console.log($(this).parent().parent().attr('id'));
        //console.log($(this).parent().index() - 1);

        $(this).magnificPopup({ 
          key: sectionID, 
          items: sectionsData[sectionID],
          type: 'inline',
          //delegate: 'a.dishes-slider-item__pic',
          index: index,
          inline: {
            markup: 
                '<div class="dish-popup">' +
                    '<div class="mfp-close"></div>' + 
                    '<div class="dish-popup-top">' +
                        '<div class="mfp-image"></div>' +
                        '<div class="dish-popup-top__underline">' +
                            '<span class="mfp-weight"></span>' +
                            '<span class="mfp-detWeight"></span>' +
                        '</div>' +
                    '</div>' +
                    '<div class="dish-popup-middle">' +
                        '<span class="dish-popup-middle__name mfp-name"></span>' +
                        '<span class="dish-popup-middle__price mfp-price"></span>' +
                    '</div>' +
                    '<p class="dish-popup__desc mfp-description"></p>' +
                    //'<button class="dish-popup__btn">Р—Р°РєР°Р·Р°С‚СЊ</button>' +
                    '<span class="dish-popup__width mfp-width"></span>' +
                    '<span class="dish-popup__height mfp-height"></span>' +
                '</div>'
          },
          gallery: {
            enabled: true,
            navigateByImgClick: true
          },
          callbacks: {
            change: function() {
                var width = this.content[0].querySelector('.dish-popup__width').innerHTML;
                var height = this.content[0].querySelector('.dish-popup__height').innerHTML;
                this.content[0].querySelector('.dish-popup-top').style.minWidth = width + "px";
                this.content[0].querySelector('.dish-popup-top').style.minHeight = height + "px";
            }
          }
        });

    });


    // if (typeof tablesData !== 'undefined') {
    //     tablesData.forEach(function(v, i, ar) { 

    //         $("svg #t"+v.id).magnificPopup({ 
    //           key: "tables", 
    //           items: tablesData,
    //           type: 'inline',
    //           //delegate: 'a.dishes-slider-item__pic',
    //           index: i,
    //           inline: {
    //             markup: 
    //                 '<div class="table-popup">' +
    //                     '<div class="mfp-close"></div>' + 
    //                     '<div class="dish-popup-top">' +
    //                         '<div class="mfp-image"></div>' +
    //                     '</div>' +
    //                     '<div class="dish-popup-middle">' +
    //                         '<span class="dish-popup-middle__name mfp-name"></span>' +
    //                         '<span class="dish-popup-middle__price mfp-price"></span>' +
    //                     '</div>' +
    //                     '<button class="dish-popup__btn">Заказать</button>' +
    //                     '<dic class="dish-popup__id mfp-id"></div>' +
    //                 '</div>'
    //           },
    //           gallery: {
    //             enabled: true,
    //             navigateByImgClick: true
    //           },
    //           callbacks: {
    //             change: function() {
    //             	var tableID = this.content[0].querySelector('.dish-popup__id').innerHTML;
    //             	if (document.querySelector('.reservation-content .choise_table.active')) {
    //             		document.querySelector('.reservation-content .choise_table.active').classList.remove('active');
    //             	}
    //                 document.querySelector('.reservation-content #t'+tableID).classList.add('active');
    //             },
    //             open: function() {
    //                 var tableBtn = document.querySelector('.table-popup .dish-popup__btn');
    //                 var tableID = document.querySelector('.table-popup .dish-popup__id').innerHTML;

    //                 tableBtn.addEventListener('click', function() {
    //                     var request = new XMLHttpRequest();
    //                     request.open('POST', '/ajax/basket.php', true);
    //                     request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    //                     request.send('action=add&addId=' + tableID);
    //                     request.onreadystatechange = function () {
    //                         if (request.readyState === 4 && request.status === 200) {
    //                             console.log(request.responseText);

    //                             var refreshRequest = new XMLHttpRequest();
    //                             refreshRequest.open('POST', '/ajax/basket.php', true);
    //                             refreshRequest.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    //                             refreshRequest.send('action=refresh');
    //                             refreshRequest.onreadystatechange = function () {
    //                                 if (refreshRequest.readyState === 4 && refreshRequest.status === 200) {
    //                                     $('.main-nav-cart').replaceWith(refreshRequest.responseText);

    //                                     cancelEvent();
    //                                     lessEvent();
    //                                     moreEvent();
    //                                     terminator();
    //                                 }
    //                             }

    //                             $.magnificPopup.close();
    //                         }
    //                     }
    //                 });
    //             }
    //           }
    //         });


    //     });
    // }
    
    $(".dishes-slider-item.pulse").mouseover(function(){
        $(this).removeClass('pulse');
    });



});

