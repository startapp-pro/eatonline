jQuery(document).ready(function($) {
	var hide = $('.btnHide')
	var uncover = $('.btnToUncover');
	var hidden = $('.hiddenListItem');
	var paragraf = $('.morePositions');
	uncover.on('click', function(event) {
		event.preventDefault();
		hidden.toggleClass('openListItem');
		hidden.removeClass('hiddenListItem');
		uncover.toggleClass('btnToUncover_hide');
		hide.toggleClass('btnHide_show');
		paragraf.toggleClass('morePositions_hide');
		$('.receivedCardHeightFull').toggleClass('receivedCardHeightEmpty');
	});
	hide.on('click', function(event) {
		event.preventDefault();
		hidden.removeClass('openListItem');
		hidden.toggleClass('hiddenListItem');
		uncover.removeClass('btnToUncover_hide');
		hide.removeClass('btnHide_show');
		paragraf.removeClass('morePositions_hide');
		$('.receivedCardHeightEmpty').removeClass('receivedCardHeightEmpty');
	});
	var hide_prepare = $('.btnHide_prepare')
	var uncover_prepare = $('.btnToUncover_prepare');
	var hidden_prepare = $('.hiddenListItem_prepare');
	var paragraf_prepare = $('.morePositions_prepare');
	uncover_prepare.on('click', function(event) {
		event.preventDefault();
		hidden_prepare.toggleClass('openListItem_prepare');
		hidden_prepare.removeClass('hiddenListItem_prepare');
		uncover_prepare.toggleClass('btnToUncover_prepare_hide');
		hide_prepare.toggleClass('btnHide_prepare_show');
		paragraf_prepare.toggleClass('morePositions_prepare_hide');
		$('.prepareCardHeightFull').toggleClass('prepareCardHeightEmpty');
	});
	hide_prepare.on('click', function(event) {
		event.preventDefault();
		hidden_prepare.removeClass('openListItem_prepare');
		hidden_prepare.toggleClass('hiddenListItem_prepare');
		uncover_prepare.removeClass('btnToUncover_prepare_hide');
		hide_prepare.removeClass('btnHide_prepare_show');
		paragraf_prepare.removeClass('morePositions_prepare_hide');
		$('.prepareCardHeightEmpty').removeClass('prepareCardHeightEmpty');
	});
	var hide_ready = $('.btnHide_ready')
	var uncover_ready = $('.btnToUncover_ready');
	var hidden_ready = $('.hiddenListItem_ready');
	var paragraf_ready = $('.morePositions_ready');
	uncover_ready.on('click', function(event) {
		event.preventDefault();
		hidden_ready.toggleClass('openListItem_ready');
		hidden_ready.removeClass('hiddenListItem_ready');
		uncover_ready.toggleClass('btnToUncover_ready_hide');
		hide_ready.toggleClass('btnHide_ready_show');
		paragraf_ready.toggleClass('morePositions_ready_hide');
		$('.readyCardHeightFull').toggleClass('readyCardHeightEmpty');
	});
	hide_ready.on('click', function(event) {
		event.preventDefault();
		hidden_ready.removeClass('openListItem_ready');
		hidden_ready.toggleClass('hiddenListItem_ready');
		uncover_ready.removeClass('btnToUncover_ready_hide');
		hide_ready.removeClass('btnHide_ready_show');
		paragraf_ready.removeClass('morePositions_ready_hide');
		$('.readyCardHeightEmpty').removeClass('readyCardHeightEmpty');
	});
	var hide_history = $('.btnHide_history')
	var uncover_history = $('.btnToUncover_history');
	var hidden_history = $('.hiddenListItem_history');
	var paragraf_history = $('.morePositions_history');
	uncover_history.on('click', function(event) {
		event.preventDefault();
		hidden_history.toggleClass('openListItem_history');
		hidden_history.removeClass('hiddenListItem_history');
		uncover_history.toggleClass('btnToUncover_history_hide');
		hide_history.toggleClass('btnHide_history_show');
		paragraf_history.toggleClass('morePositions_history_hide');
		$('.historyCardHeightFull').toggleClass('historyCardHeightEmpty');
	});
	hide_history.on('click', function(event) {
		event.preventDefault();
		hidden_history.removeClass('openListItem_history');
		hidden_history.toggleClass('hiddenListItem_history');
		uncover_history.removeClass('btnToUncover_history_hide');
		hide_history.removeClass('btnHide_history_show');
		paragraf_history.removeClass('morePositions_history_hide');	
		$('.historyCardHeightEmpty').removeClass('historyCardHeightEmpty');
	});
// redirection when resize <= 1024
  //   $(window).on('resize', function() {        
  //   	var html = document.documentElement;
  //   	var x = html.clientWidth; 
  //   if (x <= 1024) {
  //       var url = "cosget_crm_orders_manager.html";
		// $(location).attr('href',url);
  //   }
      
  //      });
// redirection when resize <= 1024
// "cosget_crm_restoran.html" begin
	$('.elementOne').on('click', function(event) {
		event.preventDefault();
		$('.saveChangeOne').css('display', 'none');
		$('#dishNameOne').attr({onkeyup: 'checkParams()'});
		$('#dishNameTwo').removeAttr('onkeyup');
		$('#dishNameThree').removeAttr('onkeyup');
		$('#dishNameFour').removeAttr('onkeyup');
		$('#dishNameFive').removeAttr('onkeyup');
		$('#dishNameSix').removeAttr('onkeyup');
		$('.elementOne').css('display', 'none');
		$('.elementTwo').css('display', 'block');
		$('.elementThree').css('display', 'block');
		$('.elementFour').css('display', 'block');
		$('.elementFive').css('display', 'block');
		$('.elementSix').css('display', 'block');
		$('.elementFormOne').css('display', 'block');
		$('.elementFormTwo').css('display', 'none');
		$('.elementFormThree').css('display', 'none');
		$('.elementFormFour').css('display', 'none');
		$('.elementFormFive').css('display', 'none');
		$('.elementFormSix').css('display', 'none');
    });
    $('.elementTwo').on('click', function(event) {
		event.preventDefault();
		$('.saveChangeTwo').css('display', 'none');
		$('#dishNameOne').removeAttr('onkeyup');
		$('#dishNameTwo').attr({onkeyup: 'checkParams()'});
		$('#dishNameThree').removeAttr('onkeyup');
		$('#dishNameFour').removeAttr('onkeyup');
		$('#dishNameFive').removeAttr('onkeyup');
		$('#dishNameSix').removeAttr('onkeyup');
		$('.elementOne').css('display', 'block');
		$('.elementTwo').css('display', 'none');
		$('.elementThree').css('display', 'block');
		$('.elementFour').css('display', 'block');
		$('.elementFive').css('display', 'block');
		$('.elementSix').css('display', 'block');
		$('.elementFormOne').css('display', 'none');
		$('.elementFormTwo').css('display', 'block');
		$('.elementFormThree').css('display', 'none');
		$('.elementFormFour').css('display', 'none');
		$('.elementFormFive').css('display', 'none');
		$('.elementFormSix').css('display', 'none');
    });
    $('.elementThree').on('click', function(event) {
		event.preventDefault();
		$('.saveChangeThree').css('display', 'none');
		$('#dishNameOne').removeAttr('onkeyup');
		$('#dishNameTwo').removeAttr('onkeyup');
		$('#dishNameThree').attr({onkeyup: 'checkParams()'});
		$('#dishNameFour').removeAttr('onkeyup');
		$('#dishNameFive').removeAttr('onkeyup');
		$('#dishNameSix').removeAttr('onkeyup');
		$('.elementOne').css('display', 'block');
		$('.elementTwo').css('display', 'block');
		$('.elementThree').css('display', 'none');
		$('.elementFour').css('display', 'block');
		$('.elementFive').css('display', 'block');
		$('.elementSix').css('display', 'block');
		$('.elementFormOne').css('display', 'none');
		$('.elementFormTwo').css('display', 'none');
		$('.elementFormThree').css('display', 'block');
		$('.elementFormFour').css('display', 'none');
		$('.elementFormFive').css('display', 'none');
		$('.elementFormSix').css('display', 'none');
    });
    $('.elementFour').on('click', function(event) {
		event.preventDefault();
		$('.saveChangeFour').css('display', 'none');
		$('#dishNameOne').removeAttr('onkeyup');
		$('#dishNameTwo').removeAttr('onkeyup');
		$('#dishNameThree').removeAttr('onkeyup');
		$('#dishNameFour').attr({onkeyup: 'checkParams()'});
		$('#dishNameFive').removeAttr('onkeyup');
		$('#dishNameSix').removeAttr('onkeyup');
		$('.elementOne').css('display', 'block');
		$('.elementTwo').css('display', 'block');
		$('.elementThree').css('display', 'block');
		$('.elementFour').css('display', 'none');
		$('.elementFive').css('display', 'block');
		$('.elementSix').css('display', 'block');
		$('.elementFormOne').css('display', 'none');
		$('.elementFormTwo').css('display', 'none');
		$('.elementFormThree').css('display', 'none');
		$('.elementFormFour').css('display', 'block');
		$('.elementFormFive').css('display', 'none');
		$('.elementFormSix').css('display', 'none');
    });
    $('.elementFive').on('click', function(event) {
		event.preventDefault();
		$('.saveChangeFive').css('display', 'none');
		$('#dishNameOne').removeAttr('onkeyup');
		$('#dishNameTwo').removeAttr('onkeyup');
		$('#dishNameThree').removeAttr('onkeyup');
		$('#dishNameFour').removeAttr('onkeyup');
		$('#dishNameFive').attr({onkeyup: 'checkParams()'});
		$('#dishNameSix').removeAttr('onkeyup');
		$('.elementOne').css('display', 'block');
		$('.elementTwo').css('display', 'block');
		$('.elementThree').css('display', 'block');
		$('.elementFour').css('display', 'block');
		$('.elementFive').css('display', 'none');
		$('.elementSix').css('display', 'block');
		$('.elementFormOne').css('display', 'none');
		$('.elementFormTwo').css('display', 'none');
		$('.elementFormThree').css('display', 'none');
		$('.elementFormFour').css('display', 'none');
		$('.elementFormFive').css('display', 'block');
		$('.elementFormSix').css('display', 'none');
    });
    $('.elementSix').on('click', function(event) {
		event.preventDefault();
		$('.saveChangeSix').css('display', 'none');
		$('#dishNameOne').removeAttr('onkeyup');
		$('#dishNameTwo').removeAttr('onkeyup');
		$('#dishNameThree').removeAttr('onkeyup');
		$('#dishNameFour').removeAttr('onkeyup');
		$('#dishNameFive').removeAttr('onkeyup');
		$('#dishNameSix').attr({onkeyup: 'checkParams()'});
		$('.elementOne').css('display', 'block');
		$('.elementTwo').css('display', 'block');
		$('.elementThree').css('display', 'block');
		$('.elementFour').css('display', 'block');
		$('.elementFive').css('display', 'block');
		$('.elementSix').css('display', 'none');
		$('.elementFormOne').css('display', 'none');
		$('.elementFormTwo').css('display', 'none');
		$('.elementFormThree').css('display', 'none');
		$('.elementFormFour').css('display', 'none');
		$('.elementFormFive').css('display', 'none');
		$('.elementFormSix').css('display', 'block');
    });
    $('.opening_hoursOpen').on('click', function(event) {
		event.preventDefault();
		$('.opening_hours').css({display: 'none'});
		$('.openHoursOpen').css({
			display: '-moz-box',
			display: '-ms-flexbox',
			display: '-webkit-flex',
			display: 'flex'
		});
	});
	$('.opening_hoursHide').on('click', function(event) {
		event.preventDefault();
		$('.opening_hours').css({display: 'block'});
		$('.openHoursOpen').css({display: 'none'});
	});

	$('.timeZoneChange').on('click', function(event) {
		event.preventDefault();
		$('.timeZoneList').css({
			display: 'block'
		});
		$('.timeZoneChange').css({
			display: 'none'
		});
		$('.timeZoneChangeRollUp').css({
			display: 'inline-block'
		});
	});
	$('.timeZoneChangeRollUp, .timeZoneListItem').on('click', function(event) {
		event.preventDefault();
		$('.timeZoneList').css({
			display: 'none'
		});
		$('.timeZoneChange').css({
			display: 'inline-block'
		});
		$('.timeZoneChangeRollUp').css({
			display: 'none'
		});
	});
// "cosget_crm_restoran.html" end
// modal settings
	// modalDataLoadingSettingWrap
	$('#cosgetSwitchSettingsLoading').click( function(event) { 
		event.preventDefault();
		$('.overlayDataLoadingSetting').fadeIn(400, 
		 	function(){ 
				$('.modalDataLoadingSettingWrap') 
					.css('display', 'block') 
					.animate({opacity: 1, top: '50%'}, 200);
		});			
	});
	$('.overlayDataLoadingSetting').click( function() {
		event.preventDefault();
		$('.modalDataLoadingSettingWrap')
			.animate({opacity: 0, top: '45%'}, 200, 
				function(){
					$(this).css('display', 'none'); 
					$('.overlayDataLoadingSetting').fadeOut(400); 
				}
			);
	});
	// modalDataLoadingSettingWrap

	// modalChangeEmployeeProfileWrap
	$('.emploee_nameLink').click( function(event) { 
		event.preventDefault();
		$('.overlayChangeEmployeeProfile').fadeIn(400, 
		 	function(){ 
				$('.modalChangeEmployeeProfileWrap') 
					.css('display', 'block') 
					.animate({opacity: 1, top: '50%'}, 200);
		});			
	});
	$('.overlayChangeEmployeeProfile, .btnCancelSetting').click( function() {
		event.preventDefault();
		$('.modalChangeEmployeeProfileWrap')
			.animate({opacity: 0, top: '45%'}, 200, 
				function(){
					$(this).css('display', 'none'); 
					$('.overlayChangeEmployeeProfile').fadeOut(400); 
				}
			);
	});
	// modalChangeEmployeeProfileWrap

	// modalAddEmployeeProfileWrap
	$('.btnAddEmploee').click( function(event) { 
		event.preventDefault();
		$('.overlayAddEmployeeProfile').fadeIn(400, 
		 	function(){ 
				$('.modalAddEmployeeProfileWrap') 
					.css('display', 'block') 
					.animate({opacity: 1, top: '50%'}, 200);
		});			
	});
	$('.overlayAddEmployeeProfile, .btnReadyAddEmployeeProfile').click( function() {
		event.preventDefault();
		$('.modalAddEmployeeProfileWrap')
			.animate({opacity: 0, top: '45%'}, 200, 
				function(){
					$(this).css('display', 'none'); 
					$('.overlayAddEmployeeProfile').fadeOut(400); 
				}
			);
	});
	// modalAddEmployeeProfileWrap
// modal settings
// modal manager
	$('.btnAccept').click( function(event) { 
		event.preventDefault(); 
		$('.overlay').fadeIn(400, 
		 	function(){ 
				$('.modalFormBody') 
					.css('display', 'block') 
					.animate({opacity: 1, top: '50%'}, 200);
		});
		$('#order').val($(this).data('order'));				
	});
	$('.btnCancelModal, .overlay').click( function() {
		event.preventDefault();
		$('.modalFormBody')
			.animate({opacity: 0, top: '45%'}, 200, 
				function(){
					$(this).css('display', 'none'); 
					$('.overlay').fadeOut(400); 
				}
			);
	});
// modal manager
// modal restoran
	$('.addNewDish').click( function(event) { 
		event.preventDefault(); 
		$('.overlayRestoran').fadeIn(400, 
		 	function(){ 
				$('.modalRestoranAddNewDishFormWrap') 
					.css('display', 'block')
					.animate({opacity: 1, top: '50%'}, 200);
		});			
	});
	$('.btnCancelRestoranModal, .overlayRestoran').click( function() {
		event.preventDefault();
		$('.modalRestoranAddNewDishFormWrap')
			.animate({opacity: 0, top: '45%'}, 200, 
				function(){
					$(this).css('display', 'none'); 
					$('.overlayRestoran').fadeOut(400); 
				}
			);
	});
	$('.productCardMobile').click( function(event) { 
		event.preventDefault(); 
		$('.overlayChangeRestoran').fadeIn(400, 
		 	function(){ 
				$('.modalRestoranChangeDishFormWrap') 
					.css('display', 'block')
					.animate({opacity: 1, top: '50%'}, 200);
		});			
	});
	$('.btnCancelRestoranChangeDishModal, .overlayChangeRestoran').click( function() {
		event.preventDefault();
		$('.modalRestoranChangeDishFormWrap')
			.animate({opacity: 0, top: '45%'}, 200, 
				function(){
					$(this).css('display', 'none'); 
					$('.overlayChangeRestoran').fadeOut(400); 
				}
			);
	});
	$('.dishCategory_change').click( function() {
		event.preventDefault();
		$('.changeCategoryWindowWrap').css({
			display: 'block'
		});		
	});
	$('.categoryName').click( function() {
		event.preventDefault();
		$('.changeCategoryWindowWrap').css({
			display: 'none'
		});		
	});
// modal restoran
// change time work cosget_crm_restoran
	$('#aroundClock').click(function() {
  	if ($(this).is(':checked')) {
    	$(".workDay").css({
    		display: 'none'
    	});
    }
	});
	$('#notWorkOnMonday').click(function() {
  	if ($(this).is(':checked')) {
    	$("#monday").attr("placeholder", "Не работает");
  	}
	});
	$('#notWorkOnTuesday').click(function() {
  	if ($(this).is(':checked')) {
    	$("#tuesday").attr("placeholder", "Не работает");
  	}
	});
	$('#notWorkOnWednesday').click(function() {
  	if ($(this).is(':checked')) {
    	$("#wednesday").attr("placeholder", "Не работает");
  	}
	});
	$('#notWorkOnThursday').click(function() {
  	if ($(this).is(':checked')) {
    	$("#thursday").attr("placeholder", "Не работает");
  	}
	});
	$('#notWorkOnFriday').click(function() {
  	if ($(this).is(':checked')) {
    	$("#friday").attr("placeholder", "Не работает");
  	}
	});
	$('#notWorkOnSaturday').click(function() {
  	if ($(this).is(':checked')) {
    	$("#saturday").attr("placeholder", "Не работает");
  	}
	});
	$('#notWorkOnSunday').click(function() {
  	if ($(this).is(':checked')) {
    	$("#sunday").attr("placeholder", "Не работает");
  	}
	});
// change time work cosget_crm_restoran
// cosget_crm_restoran
	$('.kitchenChoice_expand').click(function(event) {
		event.preventDefault();
		$(this).css({
			display: 'none'
		});
		$('.kitchenChoice_rollUp').css({
			display: 'inline-block'
		});
		$('.kitchenChoiceWrapOpen').css({
			display: '-webkit-box',
			display: '-moz-box', 
			display: '-ms-flexbox',
			display: '-webkit-flex',	 
			display: 'flex' 
		});
		$('.kitchenChoiceWrapHidden').attr({
			style: 'margin-bottom: 0px'
		});
		$('.beforeFive').css({
			display: 'inline-block'
		});
	});
	$('.kitchenChoice_rollUp').click(function(event) {
		event.preventDefault();
		$(this).css({
			display: 'none'
		});
		$('.kitchenChoice_expand').css({
			display: 'inline-block'
		});
		$('.kitchenChoiceWrapOpen').css({
			display: 'none'
		});
		$('.beforeFive').css({
			display: 'none'
		});
		$('.kitchenChoiceWrapHidden').attr({
			style: 'margin-bottom: 20px'
		});
	});
// cosget_crm_restoran
// cosgetSwitch settings.html
	$('.cosgetSwitchSettings').click(function(event){
			$(this).toggleClass('cosgetSwitchSettingsOn');
			if ($(this).hasClass('cosgetSwitchSettingsOn')) {
			$(this).trigger('on.switch');
			$(this).parent().find('.byNo').css({
				color: '#494949'
			});
			$(this).siblings('input').prop('checked',true);
			$(this).parent().find('.byYes').css({
				color: '#FF6B00'
			});	
			} else {
			$(this).trigger('off.switch');
			$(this).siblings('input').prop('checked',false);
			$(this).parent().find('.byNo').css({
				color: '#FF6B00'
			});
			$(this).parent().find('.byYes').css({
				color: '#494949'
			});	
			}
		});

	$('.byYes').click(function(event) {
		$(this).parent().find('.cosgetSwitchSettings').toggleClass('cosgetSwitchSettingsOn');
		$(this).siblings('input').prop('checked',true);
		if ($(this).parent().find('.cosgetSwitchSettings').hasClass('cosgetSwitchSettingsOn')) {
			$(this).css({
				color: '#FF6B00'
			});
			$(this).parent().find('.byNo').css({
				color: '#494949'
			});
			} else {
			$(this).css({
				color: '#494949'
			});
			$(this).parent().find('.byNo').css({
				color: '#FF6B00'
			});
			} 		
	});

	$('.byNo').click(function(event) {
	
	$(this).siblings('input').prop('checked',false);
		$(this).css({
				color: '#FF6B00'
			});
		$(this).parent().find('.byYes').css({
				color: '#494949'
			});
		$(this).parent().find('.cosgetSwitchSettingsOn').toggleClass('cosgetSwitchSettingsOn');
	});
// cosgetSwitch settings.html

// settings enter
		$('.settingsContainer').css({
			display: '-webkit-box',
			display: '-moz-box',
			display: '-ms-flexbox',
			display: '-webkit-flex',
			display: 'flex'
		});
	$('.btnSettingEnterActive').click(function(event) {
		event.preventDefault(); 
		$('.settingsEnterContainer').css({
			display: 'none'
		});
		$('.settingsContainer').css({
			display: '-webkit-box',
			display: '-moz-box',
			display: '-ms-flexbox',
			display: '-webkit-flex',
			display: 'flex'
		});
	});

	$('.btnSystemSettingExit').click(function(event) {
		event.preventDefault(); 
		$('.settingsEnterContainer').css({
			display: 'block'
		});
		$('.settingsContainer').css({
			display: 'none'
		});
	});
// settings enter
// cosgetSwitch on analitics
		$('.cosgetSwitch').click(function(){
			$(this).toggleClass('cosgetSwitchOn');
			if ($(this).hasClass('cosgetSwitchOn')) {
			$(this).trigger('on.switch');
			} else {
			$(this).trigger('off.switch');
			}
		});
		$('.cosgetSwitch').on('off.switch', function () {
			$($('.dayTable').css('display', 'table'));
			$($('.mounthTable').css('display', 'none'));
			$($('.byDay').css('color', '#FF6B00'));
			$($('.byMounth').css('color', '#494949'));
		});
		$('.cosgetSwitch').on('on.switch', function () {
			$($('.mounthTable').css('display', 'table'));
			$($('.dayTable').css('display', 'none'));
			$($('.byDay').css('color', '#494949'));
			$($('.byMounth').css('color', '#FF6B00'));
		}); 
		$('.byMounth').click(function(event) {
			$('.cosgetSwitch').toggleClass('cosgetSwitchOn');
			if ($('.cosgetSwitch').hasClass('cosgetSwitchOn')) {
			$('.cosgetSwitch').trigger('on.switch');
			} else {
			$('.cosgetSwitch').trigger('off.switch');
			}
		});
		$('.byDay').click(function(event) {
			$('.cosgetSwitch').toggleClass('cosgetSwitchOn');
			if ($('.cosgetSwitch').hasClass('cosgetSwitchOn')) {
			$('.cosgetSwitch').trigger('on.switch');
			} else {
			$('.cosgetSwitch').trigger('off.switch');
			}
		});
// cosgetSwitch on analitics

// modal analitics
	$('.btnExelExport').click( function(event) { 
		event.preventDefault(); 
		$('.overlayAnalitics').fadeIn(400, 
		 	function(){ 
				$('.modalAnaliticsWrap') 
					.css('display', 'block')
					.animate({opacity: 1, top: '50%'}, 200);
		});			
	});
	$('.btnCancelAnalitics, .overlayAnalitics').click( function() {
		$('.modalAnaliticsWrap')
			.animate({opacity: 0, top: '45%'}, 200, 
				function(){
					$(this).css('display', 'none'); 
					$('.overlayAnalitics').fadeOut(400); 
				}
			);
	});
// modal analitics
// support nav
	$('#orderLink').click(function(event) {
			event.preventDefault();
			$('#orderLink').toggleClass('supportNavigationLink_active');
			$('#restoranLink').removeClass('supportNavigationLink_active');
			$('#analiticsLink').removeClass('supportNavigationLink_active');
			$('#settingsLink').removeClass('supportNavigationLink_active');
			$('.supportArticleRestoranWrap').css('display', 'none');
			$('.supportArticleOrderWrap').css('display', 'block');
			$('.supportArticleAnaliticsWrap').css('display', 'none');
			$('.supportArticleSettingsWrap').css('display', 'none');
		});
	$('#restoranLink').click(function(event) {
			event.preventDefault();
			$('#restoranLink').toggleClass('supportNavigationLink_active');
			$('#orderLink').removeClass('supportNavigationLink_active');
			$('#analiticsLink').removeClass('supportNavigationLink_active');
			$('#settingsLink').removeClass('supportNavigationLink_active');
			$('.supportArticleRestoranWrap').css('display', 'block');
			$('.supportArticleOrderWrap').css('display', 'none');
			$('.supportArticleAnaliticsWrap').css('display', 'none');
			$('.supportArticleSettingsWrap').css('display', 'none');
		});
	$('#analiticsLink').click(function(event) {
			event.preventDefault();
			$('#restoranLink').removeClass('supportNavigationLink_active');
			$('#orderLink').removeClass('supportNavigationLink_active');
			$('#analiticsLink').toggleClass('supportNavigationLink_active');
			$('#settingsLink').removeClass('supportNavigationLink_active');
			$('.supportArticleRestoranWrap').css('display', 'none');
			$('.supportArticleOrderWrap').css('display', 'none');
			$('.supportArticleAnaliticsWrap').css('display', 'block');
			$('.supportArticleSettingsWrap').css('display', 'none');
		});
	$('#settingsLink').click(function(event) {
			event.preventDefault();
			$('#restoranLink').removeClass('supportNavigationLink_active');
			$('#orderLink').removeClass('supportNavigationLink_active');
			$('#analiticsLink').removeClass('supportNavigationLink_active');
			$('#settingsLink').toggleClass('supportNavigationLink_active');
			$('.supportArticleRestoranWrap').css('display', 'none');
			$('.supportArticleOrderWrap').css('display', 'none');
			$('.supportArticleAnaliticsWrap').css('display', 'none');
			$('.supportArticleSettingsWrap').css('display', 'block');
		});
// support nav
// mobile nav
	$('#mobileReceived').click(function(event) {
		event.preventDefault();
		$(this).toggleClass('btnHeaderMobile_active');
		$('#mobilePrepare').removeClass('btnHeaderMobile_active');
		$('#mobileReady').removeClass('btnHeaderMobile_active');
		$('.mobile-blockPrepare').attr({
			style: 'display: none !important'
		});
		$('.mobile-blockReady').attr({
			style: 'display: none !important'
		});
		$('.mobile-blockReceived').attr({
			style: 'display: block !important'
		});
	});
	$('#mobilePrepare').click(function(event) {
		event.preventDefault();
		$(this).toggleClass('btnHeaderMobile_active');
		$('#mobileReceived').removeClass('btnHeaderMobile_active');
		$('#mobileReady').removeClass('btnHeaderMobile_active');
		$('.mobile-blockReceived').attr({
			style: 'display: none !important'
		});
		$('.mobile-blockReady').attr({
			style: 'display: none !important'
		});
		$('.mobile-blockPrepare').attr({
			style: 'display: block !important'
		});
	});
	$('#mobileReady').click(function(event) {
		event.preventDefault();
		$(this).toggleClass('btnHeaderMobile_active');
		$('#mobilePrepare').removeClass('btnHeaderMobile_active');
		$('#mobileReceived').removeClass('btnHeaderMobile_active');
		$('.mobile-blockReceived').attr({
			style: 'display: none !important'
		});
		$('.mobile-blockPrepare').attr({
			style: 'display: none !important'
		});
		$('.mobile-blockReady').attr({
			style: 'display: block !important'
		});
	});
// mobile nav
});
// restoran
function checkParams() {
    if($('#dishNameOne').length != 0) {
        $('.saveChangeOne').css('display', 'block');
    	} 
    if($('#dishNameTwo').length != 0) {
        $('.saveChangeTwo').css('display', 'block');
    	}
    if($('#dishNameThree').length != 0) {
        $('.saveChangeThree').css('display', 'block');
    	}
    if($('#dishNameFour').length != 0) {
        $('.saveChangeFour').css('display', 'block');
    	}
    if($('#dishNameFive').length != 0) {
        $('.saveChangeFive').css('display', 'block');
    	}
    if($('#dishNameSix').length != 0) {
        $('.saveChangeSix').css('display', 'block');
    	}
  }	
// restoran

// analitics & history
function checkParamsHistoryFirst() {
	var firstDay = $('#firstReportDay').val();
    if(firstDay.length === 1) {
    	$('.firstDay').toggleClass('firstDay_active');
        $('.firstDayHistory').toggleClass('firstDayHistory_active');
    	}
  }
function checkParamsHistoryLast() {
    var lastDay = $('#lastReportDay').val();
    if(lastDay.length === 1) {
        $('.lastDay').toggleClass('lastDay_active');
        $('.lastDayHistory').toggleClass('lastDayHistory_active');
    	}
  }
function checkParamsHistoryFirstMobile() {
	var firstDay = $('#firstReportDayMobile').val();
    if(firstDay.length === 1) {
    	$('.firstDay').toggleClass('firstDay_active');
        $('.firstDayHistory').toggleClass('firstDayHistory_active');
    	}
  }
function checkParamsHistoryLastMobile() {
    var lastDay = $('#lastReportDayMobile').val();
    if(lastDay.length === 1) {
        $('.lastDay').toggleClass('lastDay_active');
        $('.lastDayHistory').toggleClass('lastDayHistory_active');
    	}
  }
// analitics & history	
// settings_enter
function checkParamsSettings() {
	var email = $('#managerEnter_email').val();
	var phone = $('#managerEnter_phone').val();
	var name = $('#managerEnter_name').val();
	var surname = $('#managerEnter_surname').val();
	if(email.length != 0 && phone.length != 0 && name.length != 0 && surname.length != 0) {
        $('.btnSettingEnter').css({
        	display: 'none'
        });
        $('.btnSettingEnterActive').css({
        	display: 'inline-block'
        });
	    }
}
// settings_enter
// crm enter
function checkParamsCRM() {
	var emailEnterCRM = $('#userEnter_email').val();
	var passwordEnterCRM = $('#userEnter_password').val();
	if(emailEnterCRM.length != 0 && passwordEnterCRM.length != 0) {
        $('.btnCrmEnter').css({
        	display: 'none'
        });
        $('.btnCrmEnterActive').css({
        	display: 'inline-block'
        });
	    }
}
// crm enter
// support email
function checkParamsSupportEmail() {
    var emailOnSupport = $('#emailOnSupport').val();
    if(emailOnSupport.length === 1) {
        $('.emailOnSupportOk').toggleClass('emailOnSupportOk_active');
    	}
  }
// support email
