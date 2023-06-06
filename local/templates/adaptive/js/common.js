$(document).ready(function() {
    // submenu
    $('.dropdown__title').on('click', function(e){
        e.preventDefault()
        const parent = $(this).closest('.dropdown')

        $('.dropdown').not(parent).removeClass('open');
        if(parent.hasClass('open')) {
            parent.removeClass('open')
        } else {
            parent.addClass('open')
        }
    })

    // slider
    $('.product-slider').slick({
        slidesToShow: 4,
        infinite: false,
        prevArrow: '<span class="prev-arrow"><svg width="15" height="8" viewBox="0 0 15 8" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.646447 3.64645C0.451184 3.84171 0.451184 4.15829 0.646447 4.35355L3.82843 7.53553C4.02369 7.7308 4.34027 7.7308 4.53553 7.53553C4.7308 7.34027 4.7308 7.02369 4.53553 6.82843L1.70711 4L4.53553 1.17157C4.7308 0.976311 4.7308 0.659728 4.53553 0.464466C4.34027 0.269204 4.02369 0.269204 3.82843 0.464466L0.646447 3.64645ZM1 4.5H15V3.5H1V4.5Z" fill="currentColor"/></svg></span>',
        nextArrow: '<span class="next-arrow"><svg width="15" height="8" viewBox="0 0 15 8" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.3536 3.64645C14.5488 3.84171 14.5488 4.15829 14.3536 4.35355L11.1716 7.53553C10.9763 7.7308 10.6597 7.7308 10.4645 7.53553C10.2692 7.34027 10.2692 7.02369 10.4645 6.82843L13.2929 4L10.4645 1.17157C10.2692 0.976311 10.2692 0.659728 10.4645 0.464466C10.6597 0.269204 10.9763 0.269204 11.1716 0.464466L14.3536 3.64645ZM14 4.5H0V3.5H14V4.5Z" fill="currentColor"/></svg></span>',
        responsive: [
            {
                breakpoint: 1200,
                settings: {
                    slidesToShow: 3,
                }
            },
            {
                breakpoint: 769,
                settings: {
                    slidesToShow: 2,
                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 1,
                    variableWidth: true,
                    swipeToSlide: true,
                    arrows: false
                }
            }
        ]
    })

    // show footer 
    $('.footer__bottom__right .link').on('click', function(e) {
        e.preventDefault()

        $('.footer').toggleClass('open')
        $('.footer__body').slideToggle()
        if ($('.footer').hasClass('open')) {
            $(this).text('Показать меньше')
        } else {
            $(this).text('Показать больше')
        }
    })

    // close card on map
    $('.close-card').on('click', function(e) {
        e.preventDefault()

        $(this).closest('.card-map').hide()
        $('.on-map').removeClass('on-map--overlay')
    })
    // show on map Просто демонстрация работы
    $('#map, #list').change(function() {
        if ($('#map').is(':checked')) {
          $('.on-map').show().addClass('on-map--overlay');
          $('.items-wrapper').addClass('hidden')
          $('.card-map').show()
        } else {
          $('.on-map').hide().removeClass('on-map--overlay');;
          $('.items-wrapper').removeClass('hidden')
          $('.card-map').hide()
        }
      });

    //   info tip
    $('.info-block').on('click', function() {
        $(this).toggleClass('show')
        $('#overlay').toggle()
    })

    // search on mobile
    $('.search-btn').on('click', function() {
        $('.header').toggleClass('show-search')
    })
})