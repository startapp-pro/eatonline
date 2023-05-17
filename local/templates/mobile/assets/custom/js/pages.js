'use strict';

/*
|------------------------------------------------------------------------------
| Global actions 
|------------------------------------------------------------------------------
*/

myApp.onPageInit('*', function(page) {

	var userAgent = navigator.userAgent || navigator.vendor || window.opera;
	
	var operatingSystem = false;
	if (/android/i.test(userAgent)) {
        operatingSystem = "android";
    }
	if (/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream) {
        operatingSystem = "ios";
    }
	
	/*if (/windows phone/i.test(userAgent)) {
        operatingSystem =  "WindowsPhone";
    }*/
	
	if (operatingSystem) {
		
		if (!$.cookie('offer_app')) {
			
			var appstore = 'Доступно на <a href="https://itunes.apple.com/us/app/eatonine/id982213880" target="_blank" class="item-link external">AppStore</a>';
			var playmarket = 'Доступно на <a href="https://play.google.com/store/apps/details?id=biz.ibschool.eatonl" target="_blank" class="item-link external">Google Play</a>';
			
			myApp.addNotification({
				message: (operatingSystem == "ios") ? appstore : playmarket,
				button: {
					text: 'Хорошо',
					//color: 'white'
				}
			});
			$.cookie('offer_app', true, { expires: 14, path: '/' });
		}
		
	}

	/* Place favourites */

	$('.places-list .block-favourite').on('click', function(e){ 
		e.preventDefault();
		var placeID = $(this).data("id");
		var storedFavourites = [];
		if ($.cookie('favourite_places_' + CURRENT_CITY)) {
			storedFavourites = JSON.parse($.cookie('favourite_places_' + CURRENT_CITY));
		}

		if ($(this).hasClass("active")) {
			$('.block-favourite[data-id='+placeID+']').each(function() {
				$(this).removeClass("active");
			});
			
			
			
			var index = storedFavourites.indexOf(placeID);
			if (index > -1) {
				storedFavourites.splice(index, 1);
			}
			
		} else {
			$('.block-favourite[data-id='+placeID+']').each(function() {
				$(this).addClass("active");
			});
			
			storedFavourites.push(placeID);
		}
		$.cookie('favourite_places_' + CURRENT_CITY, JSON.stringify(storedFavourites), { expires: 365, path: '/' });
		
		if (!$("#favourites-tab").hasClass("active")) {
			
			if (storedFavourites.length > 0) {
				$("#favourites-tab").removeClass("disabled");
			} else {
				$("#favourites-tab").addClass("disabled");
			}
			
		}
		
	});
	
	
	$('.dishes-list .block-favourite').on('click', function(e){ 
		e.preventDefault();
		var dishID = $(this).data("id");
		var storedFavourites = [];
		if ($.cookie('favourite_dishes_' + CURRENT_CITY)) {
			storedFavourites = JSON.parse($.cookie('favourite_dishes_' + CURRENT_CITY));
		}
		
		
		if ($(this).hasClass("active")) {
			$(this).removeClass("active");
			
			var index = storedFavourites.indexOf(dishID);
			if (index > -1) {
				storedFavourites.splice(index, 1);
			}
			
		} else {
			$(this).addClass("active");
			
			storedFavourites.push(dishID);
		}
		
		$.cookie('favourite_dishes_' + CURRENT_CITY, JSON.stringify(storedFavourites), { expires: 365, path: '/' });
	
	});
	
	/* Show|Hide Password */
	$$('[data-action=show-hide-password]').on('click', function() {
		if ($$('input[data-toggle=show-hide-password]').attr('type') === 'password') {
			$$('input[data-toggle=show-hide-password]').attr('type', 'text');
			$$(this).attr('title', 'Hide');
			$$(this).children('i').text('visibility_off');
		}
		else {
			$$('input[data-toggle=show-hide-password]').attr('type', 'password');
			$$(this).attr('title', 'Show');
			$$(this).children('i').text('visibility');
		}
	});
});


/*
|------------------------------------------------------------------------------
| Authorization
|------------------------------------------------------------------------------
*/

myApp.onPageInit('authorise', function(page) {
	
	var numberedFromClass = new Numbered('#phone-field', {
		mask: '+7 (___) ___-__-__',
		numbered: '_',
		empty: '_',
		placeholder: false
	});
	
	var phoneErrorLabel = $('.item-content.phone .input-error');
	var loginErrorLabel = $('.item-content.login .input-error');
	var passErrorLabel = $('.item-content.pass .input-error');
	var phoneField = $('input.phone-field');
	var loginField = $('input.login-field');
	var passField = $('input.password-field');
	var clientSignInButton = $('.button.client-sign-in');
	var placeSignInButton = $('.button.place-sign-in');
	
	phoneField.on('keyup', function (e) {
		phoneErrorLabel.html("");
	});
	
	loginField.on('keyup', function (e) {
		loginErrorLabel.html("");
	});
	
	passField.on('keyup', function (e) {
		passErrorLabel.html("");
	});
	
	clientSignInButton.on('click', function(e){
		e.preventDefault();
		
		if (phoneField.val().length > 0 && !phoneField.val().includes("_")) {
			phoneErrorLabel.html("");
			clientSignInButton.attr('disabled', 'disabled');
			
			$.post("/ajax/auth.php", $("#form-login-client").serialize(), function(result){
				var json = $.parseJSON(result);
				console.log(json);
				var delay = (json.resend_delay - json.resend_current) * 1000;
				console.log(delay);
				setTimeout(function() {
					clientSignInButton.removeAttr('disabled');
				}, delay);
				
				myApp.modal({
					title: 'Авторизация',
					text: 'Пожалуйста, дождитесь СМС с проверочным кодом',
					afterText:  '<div class="input-field"><input type="text" maxlength="4" class="modal-text-input" name="checking-code" id="checking-code" placeholder="****"></div>',
					buttons: [
						{
							text: "<b id='code-submit'>Войти</b>",
							close: false,
							onClick: function(e) {
								var codeField = $("#checking-code");
								var submitButton = $("#code-submit").parent();
								submitButton.attr('disabled', 'disabled');
								if (codeField.val().length == 4) {

									$.post("../ajax/auth.php", { 
											phone: phoneField.val(),
											code: codeField.val()
										}, function(result){
											
											submitButton.removeAttr('disabled');
											var json = $.parseJSON(result); 
											if (json.error) {
												$(".modal-inner .modal-text").html("Ошибка, не верный проверочный код");
											} else {
												$.cookie('BITRIX_SM_UIDH', json.hash, { expires : 100 });
												$.cookie('BITRIX_SM_UIDL', json.login, { expires : 100 });
												$.cookie('BITRIX_SM_LOGIN', json.login, { expires : 100 });
												location.replace("/mob/client_orders.php");
											}
										}
									);
								} else {
									codeField.focus();
								}
							}
						}
					]
				});
				
			});
			
	    } else {
			phoneErrorLabel.html("Укажите телефон");
	    }
		
	});
	
	placeSignInButton.on('click', function(e){
		e.preventDefault();
		
		if (loginField.val().length > 0) {
			loginErrorLabel.html("");
			
			if (passField.val().length > 0) {
				
				$.post("/ajax/auth.php", $("#form-login-place").serialize(), function(result){
					passErrorLabel.html("");
					var json = $.parseJSON(result); 
					if (json.error) {
						passErrorLabel.html(json.error);
					} else if (json.hash) {
						$.cookie('BITRIX_SM_UIDH', json.hash, { expires : 100 });
						$.cookie('BITRIX_SM_UIDL', loginField.val(), { expires : 100 });
						$.cookie('BITRIX_SM_LOGIN', loginField.val(), { expires : 100 });
						
						if(json.role == 'admin'){
							location.replace("/mob/operator_orders.php");
						} else if (json.role == 'client') {
							location.replace("/mob");
						} else if (json.role == 'operator') {
							location.replace("/mob/operator_orders.php");
						} else if (json.role == 'place') {
							location.replace("/mob/place_orders.php");
						} else if (json.role == 'other') {
							location.replace("/mob");
						}
					}
				});
			
			} else {
				passField.focus();
			}
			
	    } else {
			loginErrorLabel.html("Укажите логин");
	    }
		
	});
	
});



/*
|------------------------------------------------------------------------------
| City actions 
|------------------------------------------------------------------------------
*/

myApp.onPageInit('cities', function(page) {
	$('.item-link.city').on('click', function(e){ 
		$.cookie("DISTRICT_CODE", null, { path: '/' });
	});
});

/*
|------------------------------------------------------------------------------
| Global places with dish type 
|------------------------------------------------------------------------------
*/

myApp.onPageInit('dtype', function(page) {
	$('#type-places .item-link').on('click', function(e){ 
		$.cookie("OPEN_TYPE", $('#type-places').data("type"), { path: '/' });
	});
});

/*
|------------------------------------------------------------------------------
| Order status
|------------------------------------------------------------------------------
*/

myApp.onPageInit('status', function(page) {
	$('#statusCheckSubmit').on('click', function(e){ 
		if ($('#inputNumber').val().length > 0 && $('#inputNumber').val().length < 6) {
			
			$.post("../ajax/status.php", $("#status-check-form").serialize(),function(result){
				
				if(result == 'N'){
					$("#status-value").html("обрабатывается").attr('class', "processed");
				} else if (result == 'P') {	
					$("#status-value").html("принят").attr('class', "accepted");
				} else if (result == 'C') {	
					$("#status-value").html("отменен").attr('class', "canceled");
				} else {
					$("#status-value").html("не найден").attr('class', "notfound");
				}
			});
			
			return false;
		} else {
			return true;
		}	
	});
});

/*
|------------------------------------------------------------------------------
| Contact us
|------------------------------------------------------------------------------
*/

myApp.onPageInit('contact-us', function(page) {
	$('#sendSubmit').on('click', function(e){ 
		if ($('#contact-field').val().length > 0 && $('#text-field').val().length > 0) {
			var formInfo = $("#wrote-us-form").serialize();
			formInfo += "&device=mobile";
			
			console.log(formInfo);
			
			$.post("../mapi_2/to_developers.php", formInfo, function(result){
				
				console.log(result);
				
				if(result.result == "sented"){
					myApp.modal({
						title: 'Спасибо',
						text: 'Ваше сообщение принято',
						buttons: [
							{
								text: '<b>На главную</b>',
								onClick: function() {
									location.replace("/mob");
								}
							}
							
						]
					});
				} else {
					myApp.modal({
						title: 'Ошибка отправки',
						text: 'Пожалуйста, попробуйте еще раз',
						buttons: [
							{
								text: '<b>Ok</b>',
								onClick: function() {}
							}
							
						]
					});
				}
			});
			return false;
		} else {
			return true;
		}
			
	});
});


/*
|------------------------------------------------------------------------------
| Place page
|------------------------------------------------------------------------------
*/

myApp.onPageInit('place', function(page) {
	
	if ($('#placeClosedAlert').length) {
		myApp.alert($('#placeClosedAlert').html(), 'Закрыто');
	}
	
	$('.navbar .location-icon i').tooltipster({
		theme: 'tooltipster-borderless',
		delay: 500,
		timer: 4000
	}).tooltipster('content', 'Узнать стоимость доставки');
	
	function showAddressSelector() {
		
		myApp.popup($(".popup-zones"));
		
		$('#zone-submit').on('click', function(e){ 
			myApp.closeModal($(".popup-zones"));
		});
		
		var addressInput = $("#enter-address");
		var deliveryPrice = $(".item-content.delivery-price");
		var zoneLabel = $(".delivery-price .delivery-zone");
		var tabMenu = $("#tab-menu");
		var placeCoords = tabMenu.data("place_coords").split(",");
		var currentCity = tabMenu.data("city");
		var userMarker;
		var deliveryZones;
		var buf = placeCoords[0];
		placeCoords[0] = placeCoords[1];
		placeCoords[1] = buf;
		var addresses = new Array();
		var dadataToken = "3b71f6d406803975ef442fadd0caf8a4fba6b1f7";
		var serviceUrl = "https://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/address";
		var cityKladr = '2300000000000';
		var suggestions;
		
		function focusAddressField() {
			addressInput.focus();
			var tmpStr = addressInput.val();
			addressInput.val('');			
			addressInput.val(tmpStr + ((tmpStr.length > 0) ? ' ' : ''));
		}
		
		function currentCityKladr(callback) {
			var request = {
				"query": currentCity,
				"count": 1,
				"geoLocation": true,
				"bounds": "city-settlement"
			};
			
			var params = {
				type: "POST",
				contentType: "application/json",
				headers: {
					"Authorization": "Token " + dadataToken
				},
				data: JSON.stringify(request)
			}
			var result = $.ajax(serviceUrl, params);
			result.done(function(response) {
				
				callback(response.suggestions[0].data.city_kladr_id);
				
			}).fail(function(jqXHR, textStatus, errorThrown) {
				console.log(textStatus);
				console.log(errorThrown);
				callback('2300000000000');
			});
			
		}
		
		function init() {
				
			var myMap = new ymaps.Map('zonesmap', {
				center: placeCoords,
				zoom: 14,
				controls: ['zoomControl', 'fullscreenControl']
			});
						
			var placeMarker = new ymaps.Placemark(placeCoords, {
				balloonContent: tabMenu.data("name")
			}, {
				iconLayout: 'default#image',
				iconImageHref: tabMenu.data("marker"),
				iconImageSize: [40, 54],
				iconImageOffset: [-20, -54]
			});
			myMap.geoObjects.add(placeMarker);
			
			function showZonePrice(coords) {

				var polygon = deliveryZones.searchContaining(coords).get(0);	
				
				if (polygon) {
					zoneLabel.html(polygon.properties._data.description);
					$.cookie('checkout_zone', polygon.properties._data.description, { expires: 365, path: '/' });
				} else {
					zoneLabel.html("Зона не определена");
					$.cookie('checkout_zone', null, { path: '/' });
				}

			}
			
			function showMyMarker(myCoords) {
				
				if (userMarker) {
					myMap.geoObjects.remove(userMarker);
				}
				
				userMarker = new ymaps.Placemark(myCoords, {
					balloonContent: 'Вы'
				}, {
					iconLayout: 'default#image',
					iconImageHref: '/include/svg/user_pin.svg',
					iconImageSize: [40, 54],
					iconImageOffset: [-20, -54]
				});
				myMap.geoObjects.add(userMarker);
				
				myMap.panTo(myCoords, {flying: 1});
				showZonePrice(myCoords);
				
			}

			var singleValueDropdownAutocomplete = myApp.autocomplete({
				dropdownPlaceholderText: "Улица, дом",
				input: '#enter-address',
				openIn: 'dropdown',
				source: function(autocomplete, query, render) {
					render(addresses);
				}, onChange: function(autocomplete, value) {
					
					var currentSuggestion;
					for (var index = 0; index < suggestions.length; ++index) {
						if (value == suggestions[index].value) {
							currentSuggestion = suggestions[index];
						}
					}
					
					if (currentSuggestion.data.house) {
						
						$.cookie('checkout_address_text', value, { expires: 365, path: '/' });
						$.cookie('checkout_street', currentSuggestion.data.street, { expires: 365, path: '/' });
						$.cookie('checkout_house', currentSuggestion.data.house, { expires: 365, path: '/' });

						
						if (currentSuggestion.data.geo_lat) {
							var coords = new Array();
							coords[1] = parseFloat(currentSuggestion.data.geo_lat);
							coords[0] = parseFloat(currentSuggestion.data.geo_lon);
							
							$.cookie('my_coords', coords, { expires: 365, path: '/' });
							
							showMyMarker(coords);
							
						} else {
							ymaps.geocode(currentSuggestion.data.city + ' ' + value, {
								results: 1
							}).then(function (res) {
								
								var firstGeoObject = res.geoObjects.get(0);
								coords = firstGeoObject.geometry.getCoordinates();
								
								var coordinates = (coords) ? coords : firstGeoObject.geometry._coordinates;
								$.cookie('my_coords', coordinates, { expires: 365, path: '/' });
								
								showMyMarker(coordinates);
							});
							
						}
						
						
					} else {
						focusAddressField();
						$.cookie('checkout_address_text', null, { path: '/' });
						$.cookie('my_coords', null, { path: '/' });
					}
					
				}
			});
			
			$('#enter-address').on('keyup', function (e) {
				
				var request = searchAdress(e.target.value);
				request.done(function(response) {
					addresses = new Array();
					
					//console.log(response.suggestions);
					suggestions = response.suggestions;
					
					for (var index = 0; index < response.suggestions.length; ++index) {
						addresses.push(response.suggestions[index].value);
					}
					singleValueDropdownAutocomplete.close();
					singleValueDropdownAutocomplete.open();
				}).fail(function(jqXHR, textStatus, errorThrown) {
					console.log(textStatus);
					console.log(errorThrown);
				});
			});
			
			function searchAdress(query) {
				
				//console.log("searchAdress: " + cityKladr);
				
				var request = {
					"query": query,
					"count": 5,
					"restrict_value": true,
					"geoLocation": true,
					"locations": {
					  "kladr_id": cityKladr
					}
				};
				
				var params = {
					type: "POST",
					contentType: "application/json",
					headers: {
						"Authorization": "Token " + dadataToken
					},
					data: JSON.stringify(request)
				}
				return $.ajax(serviceUrl, params);
			}

			
			function onZonesLoad(json) {
								
				currentCityKladr(function(result) {	
					cityKladr = result;
					
					if (!$.cookie('checkout_address_text') && !$.cookie('my_coords')) { 
						focusAddressField();
					} else {
						addressInput.val($.cookie('checkout_address_text'));

						var coordsArr = $.cookie('my_coords').split(",");
						coordsArr[0] = parseFloat(coordsArr[0]);
						coordsArr[1] = parseFloat(coordsArr[1]);

						showMyMarker(coordsArr);
					}
				});
				

				deliveryZones = ymaps.geoQuery(json).addToMap(myMap);
				deliveryZones.each(function (obj) {
					
					if (obj.properties.get('description')) {
						obj.options.set({fillColor: obj.properties.get('fill'), strokeColor: obj.properties.get('stroke'), fillOpacity: 0.4});
						obj.properties.set('balloonContent', obj.properties.get('description'));
						obj.properties.set('balloonContentHeader', 'Стоимость доставки:');
					} else {
						obj.options.set({opacity: 0});
					}
					
				});

			}

			$.ajax({
				url: tabMenu.data("zones_link"),
				dataType: 'json',
				success: onZonesLoad
			});
				
		}

		ymaps.ready(init);
	}

	
	$$(".navbar .location-icon").on('click', function(e){
		showAddressSelector();
		//$('.navbar .location-icon').tooltipster('open');
	});

	
	if ($('.accordion-item.scroll-to-me').length) {
		$('.page-content').animate({
			scrollTop: parseInt($(".accordion-item.scroll-to-me").offset().top - 200)
		}, 500, function() {
			$('.accordion-item.scroll-to-me').removeClass("scroll-to-me");
		});
	}
	
	/*$$('.toolbar-inner .tab-link').on('click', function(e){ 
		e.preventDefault();
		if ($(this).attr("href") == "#tab-zones" && !$("#tab-zones").hasClass("loaded")) {

			var sid = $("#tab-zones").data("sid");

			$("#tab-zones .map").html("<script type='text/javascript' charset='utf-8' src='//api-maps.yandex.ru/services/constructor/1.0/js/?sid="+sid+"&width=100%&height=100%'></script>");
			$("#tab-zones").addClass("loaded");
			
		}	
	});*/
	
	$$(".toolbar-inner.service-switcher .tab-link").on('click', function(e){
		e.preventDefault();
		if (!$(this).hasClass("active")) {
			$(".toolbar-inner.service-switcher .tab-link.active").removeClass("active");
			$(this).addClass("active");
			$("#place-menu").attr('class', $(this).data("service"));
			
			if ($(this).data("service") == "reservation") {
				$(".choose-table-item").slideDown("fast");
			} else {
				if ($(".choose-table-item").length) {
					$(".choose-table-item").slideUp("fast");
				}
			}
			
			var placeID = $(".toolbar-inner.service-switcher").data("place");
			$.cookie('place' + placeID + '_service', $(this).data("service"), { expires: 365, path: '/' });
		}
	});
	
	
	
	function updateCount(callback) {
	    
		var basketIcon = $$(".basket-icon");
		var basketCount = $$(".basket-icon .count");
	
		$.post("../ajax/basket.php", { 
				action: "count"
			}, function(result){
				
				var count = Number(result);
				if (count == 0) {
					basketIcon.addClass("empty");
					basketIcon.attr("href", "");
					$.cookie('show_zones_hint', null, { path: '/' });
				} else {
					basketIcon.removeClass("empty");
					basketIcon.attr("href", "/mob/basket.php");
				}
				basketCount.html(count);
				
				basketCount.removeClass("updated");
				setTimeout(function() { 
					basketCount.addClass("updated");
				}, 10);
				
				callback();
			}
		);
	}


	function addDishToBasket(dishID, callback) {
		
		$.post("../ajax/basket.php", { 
				action: "add", 
				addId: dishID 
			}, function(result){
				callback(result);
			}
		);
		
	}
	
	$$(".dish-info .button.enabled .add").on('click', function(e){
		e.preventDefault();
		
		if (!$.cookie('show_zones_hint')) {
			$('.navbar .location-icon i').tooltipster('open');
			$.cookie('show_zones_hint', true, { expires: 1, path: '/' });
		}
		
		var button = $(this).parent();
		button.removeClass("enabled");
		
		addDishToBasket(button.data("id"), function(result) {
						
			if (result.indexOf('other') === -1) { // if same place
					
				updateCount(function() {
					
					button.addClass("enabled");
					button.addClass("in-basket");
					button.data("record", result);
					button.children(".quantity").children(".quantity-val").html("1");
					
				});
				
			} else {
				
				myApp.modal({
					title: 'Очистить корзину?',
					text: 'Ранее добавленные блюда из другого заведения будут удалены',
					buttons: [
						{
							text: 'Нет',
							onClick: function() {
								
							}
						},{
							text: '<b>Да</b>',
							onClick: function() {
								
								$.post("../ajax/basket.php", { 
										action: "clear"
									}, function(result){
										if (result == "success") {
											
											$('.navbar .location-icon i').tooltipster('open');
											
											addDishToBasket(button.data("id"), function(result) {
												
												updateCount(function() {
					
													button.addClass("enabled");
													button.addClass("in-basket");
													button.data("record", result);
													button.children(".quantity").children(".quantity-val").html("1");
													
												});
												
											});
										}
									}
								);
								
							}
						}
						
					]
				});
				
			}
			
		});
		
	});
	
	$$(".dish-info .button.enabled .minus").on('click', function(e){
		e.preventDefault();
		var button = $(this).parent();
		button.removeClass("enabled");
		
		var newCount = Number(button.children(".quantity").children(".quantity-val").html()) - 1;
		
		$.post("../ajax/basket.php", { 
				action: "update", 
				recId: button.data("record"),
				count: newCount
			}, function(result){
				
				updateCount(function() {
				
					button.addClass("enabled");
					if (result == "success") {
						button.children(".quantity").children(".quantity-val").html(newCount);
						if (newCount == 0) {
							button.removeClass("in-basket");
							button.data("record", "");
						}
					}
					
				});
			}
		);
		
		
	});
	
	$$(".dish-info .button.enabled .plus").on('click', function(e){
		e.preventDefault();
		var button = $(this).parent();
		button.removeClass("enabled");
		
		var newCount = Number(button.children(".quantity").children(".quantity-val").html()) + 1;
		
		$.post("../ajax/basket.php", { 
				action: "update", 
				recId: button.data("record"),
				count: newCount
			}, function(result){
				
				updateCount(function() {
				
					button.addClass("enabled");
					if (result == "success") {
						button.children(".quantity").children(".quantity-val").html(newCount);
					}
					
				});
			}
		);
		
	});
	
	
	$$(".choise_table").on('click', function(e){
	
		var tableID = $(this).attr("id").substr(1);
		
		$(".choise_table.selected").removeClass("selected");
		$(this).addClass("selected");
	
		$.post("../ajax/table_info.php", { 
				table: tableID
			}, function(result){				
				var table = JSON.parse(result);

				myApp.modal({
					title: table.title,
					text: table.price + 'р.',
					afterText:  '<div class="table-image">' +
									'<img src="' + table.image + '"/>' +
								'</div>',
					buttons: [
						{
							text: 'Закрыть',
							onClick: function() {
								$(".choise_table.selected").removeClass("selected");
							}
						},{
							text: '<b>Забронировать</b>',
							onClick: function() {
								
								$.post("../ajax/basket.php", { 
										action: "add", 
										addId: tableID 
									}, function(result){
										
										if (result.indexOf('other') === -1) { // if same place
											updateCount(function() {});
										} else {
											
											myApp.modal({
												title: 'Очистить корзину?',
												text: 'Ранее добавленные блюда из другого заведения будут удалены',
												buttons: [
													{
														text: 'Нет',
														onClick: function() {
															
														}
													},{
														text: '<b>Да</b>',
														onClick: function() {
															
															$.post("../ajax/basket.php", { 
																	action: "clear"
																}, function(result){
																	if (result == "success") {
																		
																		$.post("../ajax/basket.php", { 
																				action: "add", 
																				addId: tableID 
																			}, function(result){
																				updateCount(function() {});

																			}
																		);
																	}
																}
															);
															
														}
													}
													
												]
											});
											
										}
										
										
									}
								);
								
							}
						}
						
					]
				});
				
			}
		);
	
	});
	
	$$('.place-info .actions-marker').on('click', function(e) {
		e.preventDefault();
		var photos = [
			{
				url: $(this).data("image")
				//caption: 'Photo caption'
			}
		];

		var myPhotoBrowserDarkPopup = myApp.photoBrowser({
			photos: photos,
			theme: 'dark',
			ofText: 'из',
			type: 'popup'
		});
		myPhotoBrowserDarkPopup.open();
	});
	
	$$('#place-menu .dish-back').on('click', function(e) {
		e.preventDefault();
		
		var photos = [];
		var initial = 0;
		var currentTitle = $(this).siblings(".dish-info").children(".title").html();
		
		var count = 0;
		var list = $(this).parent(".dish-block").parent("ul");
		list.children(".dish-block").each(function(){
			
			var title = $(this).children(".dish-info").children(".title").html();
			var description = $(this).children(".dish-info").data("description");
			
			var photo = {
				url: $(this).children(".dish-back").attr("href"),
				caption: '<div class="dish-title">' + title + '</div><div class="dish-description">' + description + '</div>'
			};
			photos.push(photo);
			
			if (title == currentTitle) {
				initial = count;
			}
			count++;
		});

		var myPhotoBrowserDarkPopup = myApp.photoBrowser({
			photos: photos,
			initialSlide: initial,
			theme: 'dark',
			ofText: 'из',
			type: 'popup'
		});
		myPhotoBrowserDarkPopup.open();
	});
	
});


/*
|------------------------------------------------------------------------------
| Basket page
|------------------------------------------------------------------------------
*/

myApp.onPageInit('basket', function(page) {

	var minPrice = parseInt($(".min-price-val").html());
	
	function checkForEmpty() {
		if ($(".basket-list .dish-block").length == 0) {
			location.replace($(".navbar-inner a.back").attr("href"));
		}
	}
	
	function updateSum(callback) {
		var orderPrice = $(".order-price");
		$.post("../ajax/basket.php", { 
				action: "summary"
			}, function(result){
				orderPrice.html(result + " р.");
				
				if (parseInt(result) < minPrice) {
					$(".toolbar.checkout .button").attr('disabled', 'disabled');
				} else {
					$(".toolbar.checkout .button").removeAttr('disabled');
				}

				callback();
			}
		);
	}
	
	$$(".dish-info .button.enabled .minus").on('click', function(e){
		
		e.preventDefault();
		var button = $(this).parent();
		var dishInfo = $(this).parent().parent();
		
		button.removeClass("enabled");
		
		var newCount = Number(button.children(".quantity").children(".quantity-val").html()) - 1;
		
		if (newCount > 0) {
			$.post("../ajax/basket.php", { 
					action: "update", 
					recId: dishInfo.data("record"),
					count: newCount
				}, function(result){
					updateSum(function() {
						button.addClass("enabled");
						if (result == "success") {
							button.children(".quantity").children(".quantity-val").html(newCount);
							dishInfo.children(".weight").children(".weight-val").html(newCount * dishInfo.data("weight"));
							dishInfo.children(".price").children(".price-val").html(newCount * dishInfo.data("price"));
							if (newCount == 1) {
								button.children(".minus").addClass("disabled");
							}
						}	
					});
				}
			);
		} else {
			button.addClass("enabled");
		}
	});
	
	$$(".dish-info .button.enabled .plus").on('click', function(e){
		
		e.preventDefault();
		var button = $(this).parent();
		var dishInfo = $(this).parent().parent();
		
		button.removeClass("enabled");
		
		var newCount = Number(button.children(".quantity").children(".quantity-val").html()) + 1;
		
		if (newCount > 0) {
			$.post("../ajax/basket.php", { 
					action: "update", 
					recId: dishInfo.data("record"),
					count: newCount
				}, function(result){
					updateSum(function() {
						button.addClass("enabled");
						if (result == "success") {
							button.children(".quantity").children(".quantity-val").html(newCount);
							dishInfo.children(".weight").children(".weight-val").html(newCount * dishInfo.data("weight"));
							dishInfo.children(".price").children(".price-val").html(newCount * dishInfo.data("price"));
							if (newCount > 1) {
								button.children(".minus").removeClass("disabled");
							}
						}	
					});
				}
			);
		} else {
			button.addClass("enabled");
		}
	});

	$$(".dish-info .delete-button").on('click', function(e){
		e.preventDefault();
		var dishInfo = $(this).parent();
		
		$.post("../ajax/basket.php", { 
				action: "delete", 
				recId: dishInfo.data("record")
			}, function(result){
				updateSum(function() {

					if (result == "success") {
						dishInfo.parent().slideUp("fast", function() {
							$(this).remove();
							checkForEmpty();
					    });
					}
					
				});
			}
		);
		
	});
	
	
	$$(".basket-icon.clear").on('click', function(e){
		e.preventDefault();

		myApp.modal({
			title: 'Очистить корзину?',
			buttons: [
				{
					text: 'Нет',
					onClick: function() {}
				},{
					text: '<b>Да</b>',
					close: false,
					onClick: function() {
						$.post("../ajax/basket.php", { 
								action: "clear"
							}, function(result){
								if (result == "success") {
									$.cookie('show_zones_hint', null, { path: '/' });
									location.replace("/mob/");
								}
							}
						);
					}
				}
				
			]
		});
	});
	
});

/*
|------------------------------------------------------------------------------
| Actions page
|------------------------------------------------------------------------------
*/

myApp.onPageInit('actions', function(page) {
	
});



/*
|------------------------------------------------------------------------------
| Checkout page
|------------------------------------------------------------------------------
*/

myApp.onPageInit('checkout', function(page) {
	
	var userMarker;
	var deliveryZones;
	var service = $('#order-submit').data("service");
	var checkoutBlock = $(".checkout-block");
	var deliveryPrice = $(".item-content.delivery-price");
	var dadataToken = "3b71f6d406803975ef442fadd0caf8a4fba6b1f7";
	var serviceUrl = "https://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/address";
	var cityKladr = '2300000000000';
	var currentCity = checkoutBlock.data("city");
	var currentCityID = checkoutBlock.data("city-id");
	var areas = checkoutBlock.data("areas");
		
	var addresses = new Array();
	var suggestions;
	
	var streetField = $("#street-field");
	var houseField = $("#house-field");
	
	$("#agreement-checkbox").change(function(){
		if($(this).is(':checked')) {
			$('.item-content.checkout-button').removeClass("disabled");
		} else {
			$('.item-content.checkout-button').addClass("disabled");
		}
	});
		
	if ($("#zonesmap").length) {
		
		var placeCoords = checkoutBlock.data("place_coords").split(",");
		var buf = placeCoords[0];
		placeCoords[0] = placeCoords[1];
		placeCoords[1] = buf;
		
		ymaps.ready(init);
	}
	
	//$("#phone-field").mask("+7 (999) 999-99-99");
	var numberedFromClass = new Numbered('#phone-field', {
		mask: '+7 (___) ___-__-__',
		numbered: '_',
		empty: '_',
		placeholder: false
	});
	
	function currentCityKladr(callback) {
		var request = {
			"query": currentCity,
			"count": 1,
			"geoLocation": true,
			"bounds": "city-settlement"
		};
		
		var params = {
			type: "POST",
			contentType: "application/json",
			headers: {
				"Authorization": "Token " + dadataToken
			},
			data: JSON.stringify(request)
		}
		var result = $.ajax(serviceUrl, params);
		result.done(function(response) {
			
			callback(response.suggestions[0].data.city_kladr_id);
			
		}).fail(function(jqXHR, textStatus, errorThrown) {
			console.log(textStatus);
			console.log(errorThrown);
			callback('2300000000000');
		});
		
	}
	
	
	if (service == "delivery") {
		currentCityKladr(function(result) {
			cityKladr = result;
			if ((streetField.val().length == 0)) {
				streetField.focus();
			}
		});
	}
	
	function init() {
			
		var myMap = new ymaps.Map('zonesmap', {
			center: placeCoords,
			zoom: 14,
			controls: ['zoomControl', 'fullscreenControl']
		});
					
		var placeMarker = new ymaps.Placemark(placeCoords, {
			balloonContent: checkoutBlock.data("name")
		}, {
			iconLayout: 'default#image',
			iconImageHref: checkoutBlock.data("marker"),
			iconImageSize: [40, 54],
			iconImageOffset: [-20, -54]
		});
		myMap.geoObjects.add(placeMarker);
		
		function onZonesLoad(json) {
							
			deliveryZones = ymaps.geoQuery(json).addToMap(myMap);
			deliveryZones.each(function (obj) {
				
				if (obj.properties.get('description')) {
					obj.options.set({fillColor: obj.properties.get('fill'), strokeColor: obj.properties.get('stroke'), fillOpacity: 0.4});
					obj.properties.set('balloonContent', obj.properties.get('description'));
					obj.properties.set('balloonContentHeader', 'Стоимость доставки:');
				} else {
					obj.options.set({opacity: 0});
				}
				
			});

		}

		$.ajax({
			url: checkoutBlock.data("zones_link"),
			dataType: 'json',
			success: onZonesLoad
		});
			
	}
	
	
	var streetDropdownAutocomplete = myApp.autocomplete({
		dropdownPlaceholderText: "Улица",
		input: '#street-field',
		openIn: 'dropdown',
		source: function(autocomplete, query, render) {
			render(addresses);
		}, onChange: function(autocomplete, value) {
			
			var currentSuggestion;
			for (var index = 0; index < suggestions.length; ++index) {
				if (value == suggestions[index].value) {
					currentSuggestion = suggestions[index];
				}
			}

			if (currentSuggestion.data.house) {
				//console.log(currentSuggestion);
				houseField.val(currentSuggestion.data.house);
			}
			streetField.val(currentSuggestion.data.street); 
		}
	});
	
	streetField.on('keyup', function (e) {
		var request = searchStreet(e.target.value);
		request.done(function(response) {
			addresses = new Array();
			
			//console.log(response.suggestions);
			suggestions = response.suggestions;
			
			for (var index = 0; index < response.suggestions.length; ++index) {
				addresses.push(response.suggestions[index].value);
			}
			streetDropdownAutocomplete.close();
			streetDropdownAutocomplete.open();
		}).fail(function(jqXHR, textStatus, errorThrown) {
			console.log(textStatus);
			console.log(errorThrown);
		});
	});
	
	function searchStreet(query) {
		var request = {
			"query": query,
			"count": 5,
			"restrict_value": true,
			"geoLocation": true,
			"locations": {
			  "kladr_id": cityKladr
			}
		};
		
		var params = {
			type: "POST",
			contentType: "application/json",
			headers: {
				"Authorization": "Token " + dadataToken
			},
			data: JSON.stringify(request)
		}
		return $.ajax(serviceUrl, params);
	}

	$$('#city-picker').on('click', function(e) {
		var pickerSingleValue = myApp.picker({
			input: '#city-picker',	
			toolbarCloseText: 'Выбрать',
			cols: [
				{
          textAlign: 'center',
          values: areas
				}
			]
		});
		pickerSingleValue.open();
	});
	
	$$('#persons-picker').on('click', function(e) {
		var pickerSingleValue = myApp.picker({
			input: '#persons-picker',	
			toolbarCloseText: 'Выбрать',
			cols: [
				{
					values: (function() {
								var arr = [];
					for (var i = 1; i <= 10; i++) {
									arr.push(i);
								}
					return arr;
				  })(),
				}
			]
		});
		pickerSingleValue.open();
	});
	
	$$('#change-picker').on('click', function(e) {
		var pickerSingleValue = myApp.picker({
			input: '#change-picker',	
			toolbarCloseText: 'Выбрать',
			cols: [
				{
          textAlign: 'center',
          values: ['не требуется', 'с 500р.', 'с 1000р.', 'с 5000р.']
				}
			]
		});
		pickerSingleValue.open();
	});

	$$('#time-picker').on('click', function(e) {
		var today = new Date();

		var pickerDateTime = myApp.picker({
			input: '#time-picker',
			toolbarCloseText: 'Выбрать',
			rotateEffect: true,

			value: [today.getHours(), (today.getMinutes() < 10 ? '0' + today.getMinutes() : today.getMinutes())],

			onChange: function(picker, values, displayValues) {
				var daysInMonth = new Date(picker.value[2], picker.value[0]*1 + 1, 0).getDate();
        if (values[1] > daysInMonth) {
					picker.cols[1].setValue(daysInMonth);
				}
			},

			formatValue: function(p, values, displayValues) {
				return displayValues[0] + ':' + values[1];
			},

			cols: [
        /* Hours */
        {
					values: (function() {
						var arr = [];
            for (var i = 0; i <= 23; i++) {
							arr.push(i);
						}
            return arr;
          })(),
        },
        /* Divider */
        {
					divider: true,
          content: ':'
        },
        /* Minutes */
        {
					values: (function() {
						var arr = [];
            for (var i = 0; i <= 59; i++) {
							arr.push(i < 10 ? '0' + i : i);
						}
            return arr;
          })(),
        }
			]
		});
		pickerDateTime.open();
	});
	
	
	$$('.order-info .button.open-popup').on('click', function(e){ 
		e.preventDefault();
			console.log(sid);
			var sid = $(this).data("sid");
			$("#map").html("<script type='text/javascript' charset='utf-8' async src='https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor"+sid+"&amp;&width=100%&height=100%&amp;lang=ru_RU&amp;scroll=true&amp;apikey=dbeee137-f1da-4ad4-85b6-9056f9062283'></script>");
	});
	
	
	$('#order-submit').on('click', function(e){ 
	
		var nameField = $("#name-field");
		var phoneField = $("#phone-field");
		var areaField = $("#city-picker");
		var entranceField = $("#entrance-field");
		var floorField = $("#floor-field");
		var roomField = $("#room-field");
		var intercomField = $("#intercom-field");
		
		var timeField = $("#time-picker");
		var personsField = $("#persons-picker");
		var changeField = $("#change-picker");
		var commentsField = $("#comments-field");
		
		$.cookie('checkout_name', nameField.val(), { expires: 365, path: '/' });
		$.cookie('checkout_phone', phoneField.val(), { expires: 365, path: '/' });
		
		if (nameField.val())
			$.cookie('checkout_area_' + currentCityID, areaField.val(), { expires: 365, path: '/' });
		
		if (streetField.val())
			$.cookie('checkout_street_' + currentCityID, streetField.val(), { expires: 365, path: '/' });
	
		if (houseField.val())
			$.cookie('checkout_house_' + currentCityID, houseField.val(), { expires: 365, path: '/' });
		
		if (entranceField.val())
			$.cookie('checkout_entrance_' + currentCityID, entranceField.val(), { expires: 365, path: '/' });
		
		if (floorField.val())
			$.cookie('checkout_floor_' + currentCityID, floorField.val(), { expires: 365, path: '/' });
		
		if (roomField.val())
			$.cookie('checkout_room_' + currentCityID, roomField.val(), { expires: 365, path: '/' });
		
		if (intercomField.val())
			$.cookie('checkout_intercom_' + currentCityID, intercomField.val(), { expires: 365, path: '/' });
		
		var serviceEnum = 0;
		if (service == "takeaway") {
			serviceEnum = 1;
		}
		if (service == "reservation") {
			serviceEnum = 2;
		}
		//console.log(serviceEnum);
	
		var address = "";
		if (serviceEnum == 0) {
			if (areaField.val().length > 0) {
				address += areaField.val() + ", ";
			}
			if (streetField.val().length > 0) {
				address += "ул." + streetField.val() + ", ";
			}
			if (houseField.val().length > 0) {
				address += "д." + houseField.val() + ", ";
			}
			if (entranceField.val().length > 0) {
				address += "под." + entranceField.val() + ", ";
			}
			if (floorField.val().length > 0) {
				address += "эт." + floorField.val() + ", ";
			}
			if (roomField.val().length > 0) {
				address += "кв." + roomField.val() + ", ";
			}
			if (intercomField.val().length > 0) {
				address += "домофон:" + intercomField.val() + ", ";
			}
			if (address.length > 0) {
				address = address.substring(0, address.length - 2);
			}
		}
		
		
		var changeVal = "";
		if (service == "delivery") {
			if (changeField.val().length > 0 && changeField.val() != "не требуется") {
				changeVal = changeField.val();
			}
		}

		var paymentType = 0;
		/*if ($("#courier_payment").attr('checked')) {
			paymentType = 1;
		}
		if ($("#sber_payment").attr('checked')) {
			paymentType = 2;
		}*/
		paymentType = $("#checkout-form input[type='radio']:checked").val();

		if (nameField.val().length > 0 && phoneField.val().length > 0) {

			if ($('#order-submit').hasClass("no-check")) {
				$('#order-submit').attr('disabled', 'disabled');
				$.post("../ajax/checkout.php", { 
						req: "check_code", 
						phone: phoneField.val(),
						code: "",
						name: nameField.val(),
						address: address,
						time: timeField.val(),
						payment: paymentType,
						type: serviceEnum,
						persons: personsField.val(),
						change: changeVal,
						platform: "mobile",
						comments: commentsField.val(),
					}, function(result){
						
						if (result == "wrong") {
							$('#order-submit').removeAttr('disabled');
							$(".modal-inner .modal-text").html("Ошибка, не верный проверочный код");
						} else if (result == "error") {
							$('#order-submit').removeAttr('disabled');
							$(".modal-inner .modal-text").html("Неизвестная ошибка, попробуйте позднее");
						} else {																			
							location.replace("/mob/client_orders.php");
						}
						
					}
				);
				
			} else {
			
				$.post("../ajax/checkout.php", { 
						req: "sent_code", 
						phone: phoneField.val() 
					}, function(result){
						
						myApp.modal({
							title: 'Подтверждение заказа',
							text: 'Пожалуйста, дождитесь СМС с проверочным кодом',
							afterText:  '<div class="input-field"><input type="text" maxlength="4" class="modal-text-input" name="checking-code" id="checking-code" placeholder="****"></div>',
							buttons: [
								{
									text: 'Повторить',
									close: false,
									onClick: function(e) {
										
										$.post("../ajax/checkout.php", { 
												req: "sent_code", 
												phone: phoneField.val() 
											}, function(result){}
										);

									}
								},{
									text: "<b id='code-submit' onclick=\"yaCounter31773131.reachGoal('Zakazmob'); return true;\">Проверить</b>",
									close: false,
									onClick: function(e) {
									
										var codeField = $("#checking-code");
										var submitButton = $("#code-submit").parent();

										submitButton.attr('disabled', 'disabled');
										
										if (codeField.val().length == 4) {
											
											$.post("../ajax/checkout.php", { 
													req: "check_code", 
													phone: phoneField.val(),
													code: codeField.val(),
													name: nameField.val(),
													address: address,
													time: timeField.val(),
													payment: paymentType,
													type: serviceEnum,
													persons: personsField.val(),
													change: changeVal,
													platform: "mobile",
													comments: commentsField.val(),
												}, function(result){
													
													//console.log(result);
													
													if (result == "wrong") {
														$(".modal-inner .modal-text").html("Ошибка, не верный проверочный код");
														submitButton.removeAttr('disabled');
													} else if (result == "error") {
														$(".modal-inner .modal-text").html("Неизвестная ошибка, попробуйте позднее");
														submitButton.removeAttr('disabled');
													} else {
														var json = $.parseJSON(result); 
														$.cookie('BITRIX_SM_UIDH', json.hash, { expires : 100 });
														$.cookie('BITRIX_SM_UIDL', json.login, { expires : 100 });
														$.cookie('BITRIX_SM_LOGIN', json.login, { expires : 100 });
														location.replace("/mob/client_orders.php");
													}
													
												}
											);
											
										} else {
											codeField.focus();
										}

									}
								}
								
							]
						});
						
					}
				);
			}
			return false;
		} else {
			
			if (nameField.val().length == 0) {
				nameField.focus();
			} else if (phoneField.val().length == 0) {
				phoneField.focus();
			}
			
			return true;
		}	
	});
	
});

/*
|------------------------------------------------------------------------------
| Phones page
|------------------------------------------------------------------------------
*/

myApp.onPageInit('phones', function(page) {
	
	$('.page-content').animate({
        scrollTop: parseInt($(".item-link.last").offset().top - 200)
    }, 500);
});

