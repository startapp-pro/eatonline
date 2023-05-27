// CHECKOUT_BASKET
document.addEventListener("DOMContentLoaded", function () {

    // cancel
    deleteEventCheckout();
    function deleteEventCheckout() {
        var cancelButton = document.querySelectorAll('.order .main-nav-cart-order__cancel');
        cancelButton.forEach(function (item, i, arr) {
            item.addEventListener('click', function () {
                var record = item.parentElement.dataset.record;
                var request = new XMLHttpRequest();
                request.open('POST', '/ajax/basket.php', true);
                request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                request.send('action=delete&recId=' + record);
                request.onreadystatechange = function () {
                    if (request.readyState === 4 && request.status === 200) {
                        var refreshRequest = new XMLHttpRequest();
                        refreshRequest.open('POST', '/ajax/basket.php', true);
                        refreshRequest.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                        refreshRequest.send('action=checkout_refresh');
                        refreshRequest.onreadystatechange = function () {
                            if (refreshRequest.readyState === 4 && refreshRequest.status === 200) {
                                $('.order-items').replaceWith(refreshRequest.responseText);
                                deleteEventCheckout();
                                lessEventCheckout();
                                moreEventCheckout();
                                terminateCheckout();
                                testItems();
                            }
                        }
                    }
                }
            });
        });
    }

    // less
    lessEventCheckout();
    function lessEventCheckout() {
        var lessButton = document.querySelectorAll('.order .main-nav-cart-order__less');

        lessButton.forEach(function (item, i, arr) {
            item.addEventListener('click', function () {
                var record = item.parentElement.dataset.record;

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
                            refreshRequest.send('action=checkout_refresh');
                            refreshRequest.onreadystatechange = function () {
                                if (refreshRequest.readyState === 4 && refreshRequest.status === 200) {
                                    $('.order-items').replaceWith(refreshRequest.responseText);
                                    if (refreshRequest.responseText.indexOf('data-record') === -1) {
                                        history.back();
                                    } else {
                                        deleteEventCheckout();
                                        lessEventCheckout();
                                        moreEventCheckout();
                                        terminateCheckout();
                                        testItems();
                                    }
                                }
                            }
                        }
                    }
                } else {
                    var request = new XMLHttpRequest();
                    request.open('POST', '/ajax/basket.php', true);
                    request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                    request.send('action=update&recId=' + record + '&count=' + --initQuantity);
                    request.onreadystatechange = function () {
                        if (request.readyState === 4 && request.status === 200) {
                            var refreshRequest = new XMLHttpRequest();
                            refreshRequest.open('POST', '/ajax/basket.php', true);
                            refreshRequest.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                            refreshRequest.send('action=checkout_refresh');
                            refreshRequest.onreadystatechange = function () {
                                if (refreshRequest.readyState === 4 && refreshRequest.status === 200) {
                                    $('.order-items').replaceWith(refreshRequest.responseText);
                                    deleteEventCheckout();
                                    lessEventCheckout();
                                    moreEventCheckout();
                                    terminateCheckout();
                                    testItems();
                                }
                            }
                        }
                    }
                }

            });
        });
    }

    // more
    moreEventCheckout();
    function moreEventCheckout() {
        var moreButton = document.querySelectorAll('.order .main-nav-cart-order__more');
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
                        refreshRequest.send('action=checkout_refresh');
                        refreshRequest.onreadystatechange = function () {
                            if (refreshRequest.readyState === 4 && refreshRequest.status === 200) {
                                $('.order-items').replaceWith(refreshRequest.responseText);
                                deleteEventCheckout();
                                lessEventCheckout();
                                moreEventCheckout();
                                terminateCheckout();
                                testItems();
                            }
                        }
                    }
                }
            });
        });
    }

    // terminateCheckout
    terminateCheckout();
    function terminateCheckout() {
        var terminator = document.querySelector('.order-total .main-nav-cart-order__cancel');
        console.log(terminator);
        terminator.addEventListener('click', function () {
            console.log('click');
            var request = new XMLHttpRequest();
            request.open('POST', '/ajax/basket.php', true);
            request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            request.send('action=clear');
            request.onreadystatechange = function () {
                if (request.readyState === 4 && request.status === 200) {
                    console.log('terminateCheckout ajax 200');
                    var refreshRequest = new XMLHttpRequest();
                    refreshRequest.open('POST', '/ajax/basket.php', true);
                    refreshRequest.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                    refreshRequest.send('action=checkout_refresh');
                    refreshRequest.onreadystatechange = function () {
                        if (refreshRequest.readyState === 4 && refreshRequest.status === 200) {
                            $('.order-items').replaceWith(refreshRequest.responseText);
                            history.back();
                        }
                    }
                }
            }
        });
    }

    function test(item, type) {
        var price = 0;
        if (item.lastElementChild.tagName === 'B') {
            item.removeChild(item.lastChild);
        }
        var b = document.createElement('b');
        if(!item.classList.contains(type)) {
            item.classList.add('disabled');
            if(type === 'delivery') {
                b.innerHTML = 'не доставляется';
            } else {
                b.innerHTML = 'не подается';
            }
            item.appendChild(b);
        } else {
            item.classList.remove('disabled');
            b.classList.display = 'none';
            // console.log(item.lastElementChild.innerHTML);
            price = parseFloat(item.lastElementChild.innerHTML);
            // console.log(price);
            return price;
        }
    }

    testItems();
    function testItems() {
        var typeRadio = document.querySelectorAll('.order-credential__type input');
        var orderItems = document.querySelectorAll('.main-nav-cart-order li[data-record]');
        var addressInput = document.querySelector('.order-credential__address input');
        var orderZone = document.querySelector('.order-zone');
        var orderTotal = document.querySelector('.order-total div span:nth-child(2)');
        var tst = '';

        if (orderZone) {
            $("a.order-place__zones").magnificPopup({ 
              items: {
                src: '<div class="zones-popup">' +
                    '<script type="text/javascript" src="//api-maps.yandex.ru/services/constructor/1.0/js/?sid=' + $("a.order-place__zones").data("sid")+'"></script>'+
                    '</div>',
                type: 'inline'
              }
            });
        }

        if (typeRadio[0].checked) {
            tst = 'delivery';
        } else if(typeRadio[1].checked) {
            tst = 'takeaway';
        } else if(typeRadio[2].checked) {
            tst = 'reservation';
        }

        var total = 0;
        orderItems.forEach(function(item) {
            response = test(item, tst);
            if(response) {
                total += response;
            }
        });
        orderTotal.innerHTML = total + 'р.';

        typeRadio.forEach(function(item) {
            item.addEventListener('change', function() {
                var total = 0, response;
                if(typeRadio[0].checked) {
                    orderItems.forEach(function(item) {
                        response = test(item, 'delivery');
                        if(response) {
                            total += response;
                        }
                        orderTotal.innerHTML = total + 'р.';

                        addressInput.disabled = false;
                        orderZone.style.display = 'block';
                    });
                } else if(typeRadio[1].checked) {
                    orderItems.forEach(function(item) {
                        response = test(item, 'takeaway');
                        if(response) {
                            total += response;
                        }
                        orderTotal.innerHTML = total + 'р.';

                        addressInput.disabled = true;
                        orderZone.style.display = 'none';
                    });
                } else if(typeRadio[2].checked) {
                    orderItems.forEach(function(item) {
                        response = test(item, 'reservation');
                        if(response) {
                            total += response;
                        }
                        orderTotal.innerHTML = total + 'р.';

                        addressInput.disabled = true;
                        orderZone.style.display = 'none';
                    });
                }
            });
        });
    }


	

    // order
    var nameInput = document.querySelector('.order-credential__name input');
    var phoneInput = document.querySelector('.order-credential__phone input');
    var orderButton = document.querySelector('.order-button');
    var smsPopup = document.querySelector('.sms-popup');
    var typeRadio = document.querySelectorAll('.order-credential__type input');
    var addressInput = document.querySelector('.order-credential__address input');
	var paymentRadio = document.querySelectorAll('.order-credential__payment input');
	var agreementCheck = document.querySelector('.order-credential__agree input');
		
	agreementCheck.addEventListener( 'change', function() {
		if(this.checked) {
			orderButton.classList.remove('disabled');
            orderButton.disabled = false;
		} else {
			orderButton.classList.add('disabled');
            orderButton.disabled = true;
		}
	});
	
    //$(".order-credential__phone input").mask("+7 (999) 999-99-99");
	var numberedFromClass = new Numbered('.order-credential__phone input', {
		mask: '+7 (___) ___-__-__',
		numbered: '_',
		empty: '_',
		placeholder: false
	});
	
	//$(".order-credential__time input").mask("99:99");
	var timeFromClass = new Numbered('.order-credential__time input', {
		mask: '__:__',
		numbered: '_',
		empty: '_',
		placeholder: false
	});

    orderButton.addEventListener('click', function(e) {
        e.preventDefault();
        if (!nameInput.value) {
            nameInput.focus();
        } else if (orderButton.classList.contains('no-check')) {
            console.log('no-check');
			
			var payment = 0;
            paymentRadio.forEach(function(item, i, arr) {
                if (item.checked === true) {
                    payment = item.value;
                }
            });
			
            var checkedType;
            typeRadio.forEach(function(item, i, arr) {
                if (item.checked === true) {
                    checkedType = item.value;
                }
            });
            var strReq;
            if (checkedType == 0) {
                strReq = 'req=check_code&phone=' + phoneInput.value + '&code=' +
                        '&name=' + nameInput.value + '&address=' + addressInput.value + '&time=' +
                        timeInput.value + '&type=' + checkedType + '&comments=' + comments.value + '&payment=' + payment;
            } else {
                strReq = 'req=check_code&phone=' + phoneInput.value + '&code=' +
                        '&name=' + nameInput.value + '&time=' + timeInput.value + '&type=' +
                        checkedType + '&comments=' + comments.value + '&payment=' + payment;
            }
            var request = new XMLHttpRequest();
            request.open('POST', '/ajax/checkout.php', true);
            request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            request.send(strReq);
            request.onreadystatechange = function () {
                if (request.readyState === 4 && request.status === 200) {
                    var response = request.responseText;
					
					var json = $.parseJSON(response); 
					/*if (json.error) {
						$(".modal-inner .modal-text").html("Ошибка, не верный проверочный код");
					} else {
						$.cookie('BITRIX_SM_UIDH', json.hash, { expires : 100 });
						$.cookie('BITRIX_SM_UIDL', json.login, { expires : 100 });
						$.cookie('BITRIX_SM_LOGIN', json.login, { expires : 100 });
						location.replace("/mob");
					}*/
					//console.log(json);
					
					var url = encodeURI('/status/' + json.order);
					//console.log(url);
                    location.href = url;
                }
            }
        } else if (!phoneInput.value) {
            phoneInput.focus();
        } else if (!addressInput.value) {
            addressInput.focus();
        } else {
            var request = new XMLHttpRequest();
            request.open('POST', '/ajax/checkout.php', true);
            request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            request.send('req=sent_code&phone=' + phoneInput.value);
            request.onreadystatechange = function () {
                if (request.readyState === 4 && request.status === 200) {
                    var response = request.responseText;
                    if (response === 'sented') {
                        smsPopup.classList.remove('wrong-code');
                        $.magnificPopup.open({
                            items: {
                                src: '#other-place-popup',
                                type: 'inline'
                            }
                        });
                    }
                }
            }
        }
    });

    // code
    var codeInput = document.querySelector('.sms-popup input');
    var smsButton = document.querySelector('.sms-popup .popup-yes');
    var timeInput = document.querySelector('.order-credential__time input');
    var comments = document.querySelector('.order-credential__text textarea');

    smsButton.addEventListener('click', function() {
        smsButton.classList.toggle('status-test__loading');

		var payment = 0;
		paymentRadio.forEach(function(item, i, arr) {
			if (item.checked === true) {
				payment = item.value;
			}
		});
		
        var checkedType;
        typeRadio.forEach(function(item, i, arr) {
            if (item.checked === true) {
                checkedType = item.value;
            }
        });
        var strReq;
        if (checkedType == 0) {
            strReq = 'req=check_code&phone=' + phoneInput.value + '&code=' + codeInput.value +
                    '&name=' + nameInput.value + '&address=' + addressInput.value + '&time=' +
                    timeInput.value + '&type=' + checkedType + '&comments=' + comments.value + '&payment=' + payment;
        } else {
            strReq = 'req=check_code&phone=' + phoneInput.value + '&code=' + codeInput.value +
                    '&name=' + nameInput.value + '&time=' + timeInput.value + '&type=' +
                    checkedType + '&comments=' + comments.value + '&payment=' + payment;
        }
        console.log(strReq);


        // credentials cookies
        $.cookie('name', nameInput.value, { expires: 7, path: '/' });
        $.cookie('phone', phoneInput.value, { expires: 7, path: '/' });
        if (checkedType == 0) {
            $.cookie('address', addressInput.value, { expires: 7, path: '/' });
        }
        console.log('cookki-name');
        console.log($.cookie('name'));
        console.log('cookki-phone');
        console.log($.cookie('phone'));
        console.log('cookki-address');
        console.log($.cookie('address'));


        var request = new XMLHttpRequest();
        request.open('POST', '/ajax/checkout.php', true);
        request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        request.send(strReq);
        request.onreadystatechange = function () {
            if (request.readyState === 4 && request.status === 200) {
                var response = request.responseText;
				
				var json = $.parseJSON(response); 
				/*if (json.error) {
					$(".modal-inner .modal-text").html("Ошибка, не верный проверочный код");
				} else {
					$.cookie('BITRIX_SM_UIDH', json.hash, { expires : 100 });
					$.cookie('BITRIX_SM_UIDL', json.login, { expires : 100 });
					$.cookie('BITRIX_SM_LOGIN', json.login, { expires : 100 });
					location.replace("/mob");
				}*/

                //console.log(json);

                if (response === 'wrong') {
                    smsPopup.classList.add('wrong-code');
                } else {
                    // $.magnificPopup.close();
					var url = encodeURI('/status/' + json.order);
					//console.log(url);
                    location.href = url;
                }

                smsButton.classList.toggle('status-test__loading');
            }
        }
    });

    //$(codeInput).mask("9999");
	var codeFromClass = new Numbered('.sms-popup input', {
		mask: '____',
		numbered: '_',
		empty: '_',
		placeholder: false
	});
	
});

