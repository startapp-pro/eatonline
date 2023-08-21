jQuery(document).ready(function($) {
	var norm1 = $('.norm1');
	var ital1 = $('.ital1');
	var norm2 = $('.norm2');
	var ital2 = $('.ital2');
	var norm3 = $('.norm3');
	var ital3 = $('.ital3');
	var norm4 = $('.norm4');
	var ital4 = $('.ital4');
	var string1 = $('.faq_string1');
	var string2 = $('.faq_string2');
	var string3 = $('.faq_string3');
	var string4 = $('.faq_string4');
	var more = $('.more_btn');
	var card1 = $('.card_one');
	var card2 = $('.card_two');
	var card3 = $('.card_three');
	var bc1 = $('.a_mobile_one');
	var bc2 = $('.a_mobile_two');
	var bc3 = $('.a_mobile_three');
	var bc2a = $('.a_mobile_two_active');


	norm1.on('click', function(event) {
		event.preventDefault();
		ital1.toggleClass('ital1_active');
		norm1.toggleClass('norm1_color');
		string1.toggleClass('faq_string1_none');
		ital2.removeClass('ital2_active');
		norm2.removeClass('norm2_color');
		string2.removeClass('faq_string2_none');
		ital3.removeClass('ital3_active');
		norm3.removeClass('norm3_color');
		string3.removeClass('faq_string3_none');
		ital4.removeClass('ital4_active');
		norm4.removeClass('norm4_color');
		string4.removeClass('faq_string4_none');
	});

	norm2.on('click', function(event) {
		event.preventDefault();
		ital2.toggleClass('ital2_active');
		norm2.toggleClass('norm2_color');
		string2.toggleClass('faq_string2_none');
		ital1.removeClass('ital1_active');
		norm1.removeClass('norm1_color');
		string1.removeClass('faq_string1_none');
		ital3.removeClass('ital3_active');
		norm3.removeClass('norm3_color');
		string3.removeClass('faq_string3_none');
		ital4.removeClass('ital4_active');
		norm4.removeClass('norm4_color');
		string4.removeClass('faq_string4_none');
	});

	norm3.on('click', function(event) {
		event.preventDefault();
		ital3.toggleClass('ital3_active');
		norm3.toggleClass('norm3_color');
		string3.toggleClass('faq_string3_none');
		ital1.removeClass('ital1_active');
		norm1.removeClass('norm1_color');
		string1.removeClass('faq_string1_none');
		ital2.removeClass('ital2_active');
		norm2.removeClass('norm2_color');
		string2.removeClass('faq_string2_none');
		ital4.removeClass('ital4_active');
		norm4.removeClass('norm4_color');
		string4.removeClass('faq_string4_none');
	});

	norm4.on('click', function(event) {
		event.preventDefault();
		ital4.toggleClass('ital4_active');
		norm4.toggleClass('norm4_color');
		string4.toggleClass('faq_string4_none');
		ital1.removeClass('ital1_active');
		norm1.removeClass('norm1_color');
		string1.removeClass('faq_string1_none');
		ital2.removeClass('ital2_active');
		norm2.removeClass('norm2_color');
		string2.removeClass('faq_string2_none');
		ital3.removeClass('ital3_active');
		norm3.removeClass('norm3_color');
		string3.removeClass('faq_string3_none');
	});

	card1.on('click', function(event) {
		event.preventDefault();
		card1.toggleClass('card_one_active1');
		card2.toggleClass('card_two_active1');
		card1.removeClass('card_one_active3');
		card2.removeClass('card_two_active2');
		bc2a.toggleClass('a_mobile_two');
		bc2.removeClass('a_mobile_two_active');
	});

	card2.on('click', function(event) {
		event.preventDefault();
		card1.toggleClass('card_one_active2');
		card2.toggleClass('card_two_active1');	
		card3.toggleClass('card_three_active1');
		card3.removeClass('card_three_active2')
	});

	card3.on('click', function(event) {
		event.preventDefault();
		card1.toggleClass('card_one_active1');
		card2.toggleClass('card_two_active1');
		card3.toggleClass('card_three_active2');
		bc2.toggleClass('a_mobile_two_active');
	});

	bc2a.on('click', function(event) {
		event.preventDefault();
		card1.removeClass('card_one_active1');
		card1.removeClass('card_one_active2');
		card1.removeClass('card_one_active3');
		card2.removeClass('card_two_active2');
		card2.removeClass('card_two_active1');
		
	});
	 more.on("click", function (event) {
        event.preventDefault();
        var id  = $(this).attr('href'),
            top = $(id).offset().top;
        $('body,html').animate({scrollTop: top}, 800);
    });
});

$(window).scroll(function() {

	var st = $(this).scrollTop();
	$('.bowl').css({
		"transform" : "translateY(" + st/40 + "%" 
	});
	$('.spinach').css({
		"transform" : "translateY(" + st/20 + "%" 
	});
	$('.bowl_mobile_se').css({
		"transform" : "translateY(" + st/50 + "%" 
	});
	$('.bowl_mobile_8p').css({
		"transform" : "translateY(" + st/35 + "%" 
	});
});


