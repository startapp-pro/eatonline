$(document).ready(function($) {
	let norm1 = $('.norm1');
	let ital1 = $('.ital1');
	let norm2 = $('.norm2');
	let ital2 = $('.ital2');
	let norm3 = $('.norm3');
	let ital3 = $('.ital3');
	let norm4 = $('.norm4');
	let ital4 = $('.ital4');
	let string1 = $('.faq_string1');
	let string2 = $('.faq_string2');
	let string3 = $('.faq_string3');
	let string4 = $('.faq_string4');
	let more = $('.more_btn');
	let card1 = $('.card_one');
	let card2 = $('.card_two');
	let card3 = $('.card_three');
	let bc2 = $('.a_mobile_two');
	let bc2a = $('.a_mobile_two_active');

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
        let id  = $(this).attr('href'),
            top = $(id).offset().top;
        $('body,html').animate({scrollTop: top}, 800);
    });
});

$(window).scroll(function() {

	let st = $(this).scrollTop();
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


