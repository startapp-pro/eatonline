function checkParams() {
    var name = $('#name').val();
    var email = $('#email').val();
    var phone = $('#phone').val();
    var rest_name = $('#rest_name').val();
    var rest_adress = $('#rest_adress').val();
    var city = $('#city').val();
    var button = $('.registration_submit');
    var name_mobile = $('#name_mobile').val();
    var email_mobile = $('#email_mobile').val();
    var phone_mobile = $('#phone_mobile').val();
    var rest_name_mobile = $('#rest_name_mobile').val();
    var rest_adress_mobile = $('#rest_adress_mobile').val();
    var city_mobile = $('#city_mobile').val();
    var button_mobile = $('.registration_submit_mobile');
    if(name.length != 0 && email.length != 0 && phone.length != 0 && rest_name.length != 0 && rest_adress.length != 0 && city.length != 0) {
        button.toggleClass('registration_submit_active');
        button.removeClass('registration_submit');
    } else {
        button.removeClass('registration_submit_active');
    }

    if(name_mobile.length != 0 && email_mobile.length != 0 && phone_mobile.length != 0 && rest_name_mobile.length != 0 && rest_adress_mobile.length != 0 && city_mobile.length != 0) {
        button_mobile.toggleClass('registration_submit_active_mobile');
        button_mobile.removeClass('registration_submit_mobile');
    } else {
        button.removeClass('registration_submit_active_mobile');
    }
}

$(document).ready(function () {

    $('.carousel').slick({
        dots: true,
        infinite: true,
        speed: 300,
        slidesToShow: 1,
        fade: true,
        cssEase: 'linear'
    });

    let more = $('.more_btn')

    more.on("click", function (event) {
        event.preventDefault();
        var id = $(this).attr('href'),
            top = $(id).offset().top;
        $('body,html').animate({scrollTop: top}, 800);
    });

    $('.js-submit-form').on('click', function (e) {
        e.preventDefault();

        let form = $(this).parents('form:first');
        $.ajax({
            url: '/ajax/mail.php',
            method: 'post',
            dataType: 'json',
            data: form.serializeArray(),
            success: function (response) {
                if (typeof response.successfully !== undefined) {
                    alert('Запрос успешно отправлен!');
                } else {
                    alert('City change has been failed!');
                }
            }
        });
    });
});

$(window).scroll(function() {

	var st = $(this).scrollTop();

	$('.ball_big').css({
		"transform" : "translateY(" + st/20 + "%" 
	});
	$('.ball_small').css({
		"transform" : "translateY(" + st/20 + "%" 
	});
});

