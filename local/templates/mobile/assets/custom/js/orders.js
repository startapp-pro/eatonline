
/*
|------------------------------------------------------------------------------
| Operator orders page
|------------------------------------------------------------------------------
*/

myApp.onPageInit('orders', function(page) {
	
	function loadOrders(page, loaded) {
		$.post("../ajax/orders.php", { 
				page: page
			}, function(result){
				loaded(result);
			}
		);
	}
	
	function copyToClipboard(text) {
		var copytext = document.createElement('input')
		copytext.value = text
		document.body.appendChild(copytext)
		copytext.select()
		document.execCommand('copy')
		document.body.removeChild(copytext)
	}
	
	function iosCopyToClipboard(valueForClipboard) {
		const textArea = document.createElement('textarea');
		textArea.value = valueForClipboard;
		textArea.style.position = 'absolute';
		textArea.style.left = '-9999px'; // to make it invisible and out of the reach
		textArea.setAttribute('readonly', ''); // without it, the native keyboard will pop up (so we show it is only for reading)
		document.body.appendChild(textArea);
		
		const range = document.createRange();
		range.selectNodeContents(textArea);

		const selection = window.getSelection();
		selection.removeAllRanges(); // remove previously selected ranges
		selection.addRange(range);
		textArea.setSelectionRange(0, valueForClipboard.length); // this line makes the selection in iOS
		
		try {
			return document.execCommand('copy'); // if copy is successful, function returns true
		} catch (e) {
			return false; // return false to show that copy unsuccessful
		} finally {
			document.body.removeChild(textArea); // delete textarea from DOM
		}
	}
	
	function setActions() {
		
		$(".check-status").change(function() {
			var button = $(this).siblings(".item-after").children(".button");
			if(this.checked) {
				button.removeAttr('disabled');
			} else {
				button.attr('disabled', 'disabled');
			}
		});
	
		$('.button.performed').on('click', function(e) {
			$.post("../ajax/update_status.php", { 
					order: $(this).data("order"), 
					status: "F"
				}, function(result){
					//console.log(result);
					if (result == "fail") {
						
					} else {
						location.reload();
					}
				}
			);
		});
		
		$('.button.cancel').on('click', function(e) {
			$.post("../ajax/update_status.php", { 
					order: $(this).data("order"), 
					status: "C"
				}, function(result){
					//console.log(result);
					if (result == "fail") {
						
					} else {
						location.reload();
					}
				}
			);
		});
		
		$('.item-content.address').on('click', function(e) {	
			var address = $$(this).children('.item-inner').children('.item-after.address').html();
			console.log(address);
			copyToClipboard(address);
			iosCopyToClipboard(address);
			var toast = myApp.toast('Адрес скопирован');
			toast.show();
		});

		$('.js-balance-replenishment').on('click', function(e) {
			$.post("../ajax/balanceReplenishment.php", {
					placeID: $(this).data("place"),
					amount: $('.js-amount').val(),
					cratePayment: true,
					dataType: 'json'
				}, function(request) {
					let data = JSON.parse(request);
					if (data.paymentStatus == true) {
						window.location.href = data.paymentURL;
					}
					if (data.wrongAmount) {
						alert('you did not specify the amount correctly!');
					}
				}
			);
		});
			
		$$('.button.open-popup').on('click', function(e){ 
			e.preventDefault();
				var sid = $(this).data("sid");
				$("#map").html("<script type='text/javascript' charset='utf-8' async src='https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor"+sid+"&amp;width=100%&amp;height=100%&amp;lang=ru_RU&amp;scroll=true&amp;apikey=dbeee137-f1da-4ad4-85b6-9056f9062283'></script>");
		});
	}
	
	
	var currentPage = 1;
	var loading = false;
	var ptrContent = $$('.orders.pull-to-refresh-content');
	
	function attachInfiniteScroll() {
		$$('.orders .infinite-scroll-preloader').show();
		myApp.attachInfiniteScroll($$('.orders.infinite-scroll'));
	}
	
	function refreshOrders() {
		currentPage = 1;
		loadOrders(currentPage, function (ordersHtml) {
			$$('ul#ordersList').html(ordersHtml);
			myApp.pullToRefreshDone();
			currentPage += 1;
			if (ordersHtml.includes("the-end")) {
				myApp.detachInfiniteScroll($$('.orders.infinite-scroll'));
				$$('.orders .infinite-scroll-preloader').hide();
				return;
			} else {
				attachInfiniteScroll();
			}
			setActions();
		})
		
	}

	function checkComission() {

	}
	
	refreshOrders();
	
	ptrContent.on('ptr:refresh', function(e) {
		refreshOrders();
	});
	
	$$('.orders.infinite-scroll').on('infinite', function() {
		if (loading) return;
		loading = true;
		loadOrders(currentPage, function (ordersHtml) {
			
			loading = false;
			$$('ul#ordersList').append(ordersHtml);
			currentPage += 1;
			if (ordersHtml.includes("the-end")) {
				myApp.detachInfiniteScroll($$('.orders.infinite-scroll'));
				$$('.orders .infinite-scroll-preloader').hide();
				return;
			}
			setActions();
		})
	});
	checkComission();
	setActions();
});
