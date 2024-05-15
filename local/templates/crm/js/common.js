function clk () {
	$('.hidebtn').click();
}

function onAjaxSuccess2(data) {
	$('.upd').html(data);
}

function onAjaxSuccess(data) {
	$('.addimg2').attr('src', data);
	$('.im1').remove();
}

function uploadImg() {

	let addimg = $('.addimg');

	addimg.find('.file-selectdialog-switcher').click();
	addimg.find('.file-fileUploader').click();

	let interv = setInterval(function () {
		if ($('input[name="DISH_PICTURE"]').length) {
			let img = $('input[name="DISH_PICTURE"]').val();
			$.post(
				"/ajax/get_img.php",
				{
					pic: img,
				},
				onAjaxSuccess
			);

			clearInterval(interv);
		}
	}, 100);
}

function addimg(context) {

	let upimg = $('.upimg')

	upimg.find('.file-selectdialog-switcher').click();
	upimg.find('.file-fileUploader').click();

	function onAjaxSuccess(data) {
		$('.primg').attr('src', data);
		$('.im1').remove();
	}
	const oldText = context.textContent;
	let interv = setInterval(function () {
		context.textContent = "Загрузка...";
		if ($('input[name="TEST_NAME_INPUT2"]').length) {
			let img = $('input[name="TEST_NAME_INPUT2"]').val();
			$.post(
				"/ajax/get_img.php",
				{
					pic: img,
				},
				onAjaxSuccess
			);
			clearInterval(interv);
			context.textContent = oldText;
		}
	}, 100);
}

$(document).ready(function () {

	// Календарь
	$( "#date1, #date2, #date3, #date4" ).datepicker({
		dateFormat: 'dd-mm-yy'
	});

	let mainBlock = $('main');
	let textarea = $('input,textarea');

	$('.js-open-hour').mask('99');
	$('.js-close-hour').mask('99');

	setInterval(() => {
		let dates = new Date();
		$('.time_now').text(dates.getHours() + ":" + (dates.getMinutes() < 10 ? '0' : '') + dates.getMinutes());
	}, 1000 * 10);

	$('.js-update-place').on('click',function () {

		const form = document.getElementById('updatePlace');

		let schedule = []
		// @todo Не нравится костыльная проверка "Не работает". Придумать способ получше
		$('.js-time-work').each(function () {
			schedule.push($(this).val() === 'Не работает' ? 'N' : $(this).val())
		});

		let checkboxes = {
			PLACE_CASH: !!$('.js-payment-cash').is(':checked'),
			PLACE_COURIER_CARD: !!$('.js-payment-courier').is(':checked'),
			PLACE_SBER_ONLINE: !!$('.js-payment-sber').is(':checked'),
			PLACE_ACQUIRING: !!$('.js-payment-acquiring').is(':checked'),

			PLACE_DELIVERY: !!$('.js-service-delivery').is(':checked'),
			PLACE_TAKEAWAY: !!$('.js-service-takeaway').is(':checked'),
			PLACE_RESERVATION: !!$('.js-service-reservation').is(':checked'),
		}

		$.ajax({
			method: 'POST',
			contentType: "application/x-www-form-urlencoded;charset=win-1251",
			url: '/ajax/crm/place.php',
			dataType: 'html',
			data: {
				action: 'updatePlace',
				placeID: $(this).data('place-id'),
				placeDetailText: $('.js-addition-info').val(),
				checkboxes: checkboxes,
				schedule: JSON.stringify(schedule),
				form: $('#updatePlace').serialize()
			},
			cache: false,
			success: function(data) {
				console.log(data);
			},
			error: function (data) {
				console.log(data);
			}
		});
	});

	$('.js-place-selector').on('change', function () {
		document.location.href = $(this).val();
	})

	$('.js-not-work').on('change',function () {
		if ($(this).is(':checked')) {
			$(this).closest('.js-week-day').find('.js-time-work').val('Не работает')
		} else {
			$(this).closest('.js-week-day').find('.js-time-work').val('08:00-20:00')
		}
	});

	$('.js-telegram-copy').on('click',function (e) {
		e.preventDefault()
		navigator.clipboard.writeText($('.js-telegram-link').attr('href')).then(function() {
			alert('Ссылка скопирована!')
		});
	});

	$('.js-add-dish').on('click',function () {

		let data = $('.js-add-dish-form').serializeArray();

		$.post(
			"/ajax/crm/dishesEditor.php",
			data,
			function (response) {
				$('#overlay').show();
				let popup = $('.js-popup');
				popup.addClass('active');
				popup.find('.js-popup-content').css('color', response.notice.color);
				popup.find('.js-popup-content').html(response.notice.text);
			}
		);
	});

	$('.js-custom-checkbox').on('click',function () {

		let checkbox = $(this),
			input = checkbox.find('input'),
			measureLabel = $('.measure'),
			isChecked = !input.prop('checked');

		input.prop('checked', isChecked);

		checkbox.toggleClass('checked');

		if (isChecked) {
			measureLabel.html('мл.');
		} else {
			measureLabel.html('гр.');
		}

		input.parent().toggleClass('checked', isChecked);
	});

	$("[data-content='new-order']").click();
	let elems = document.getElementsByClassName("order-data__time");
	elems = Array.prototype.slice.call(elems); // теперь elems - массив

	let dates = new Date();
	$('.time_now').text(dates.getHours() + ":" + (dates.getMinutes() < 10 ? '0' : '') + dates.getMinutes());

	elems.forEach(function (elem) {
		let time = $(elem).text();
		let timeArr = time.split(':');

		if (timeArr[0] - dates.getHours() > 2) {
			$(elem).addClass("green");
			$(elem).removeClass("red");
		} else if (timeArr[0] - dates.getHours() === 1 && timeArr[1] > dates.getMinutes()) {
			$(elem).addClass("green");
			$(elem).removeClass("red");
		} else if ((timeArr[0] === dates.getHours() && timeArr[1] - dates.getMinutes() < 25) || timeArr[0] < dates.getHours()) {
			$(elem).removeClass("green");
			$(elem).addClass("red");
		} else {
			$(elem).removeClass("red");
			$(elem).removeClass("green");
		}
	});

	textarea.focus(function () {
		$(this).data('placeholder', $(this).attr('placeholder'))
		$(this).attr('placeholder', '');
	});
	textarea.blur(function () {
		$(this).attr('placeholder', $(this).data('placeholder'));
	});

	$('.name').click(function () {
		$.post(
			"/ajax/get_user.php",
			{
				UID: $(this).data('uid'),
			},
			onAjaxSuccess
		);

		function onAjaxSuccess(data) {
			$('#edit-member').html(data);
		}
	});

	$('.js-update-dish').click(function () {

		$.post(
			"/ajax/crm/update.php",
			{
				ID: $(this).data('prid'),
			},
			onAjaxSuccess2
		);
	});

	$.fn.myTimer = function (callback) {
		let timer = function (seconds) {
			let hours = Math.floor(seconds / 3600);
			let minutes = Math.floor((seconds % 3600) / 60);
			seconds = (seconds % 3600) % 60;
			if (minutes < 10) {
				minutes = '0' + minutes;
			}
			if (seconds < 10) {
				seconds = '0' + seconds;
			}
			return "(" + hours + ":" + minutes + ":" + seconds + ")";
		}

		return this.each(function () {
			let $this = $(this);
			if ($this.data('seconds') < 0) {
				return true;
			}
			let seconds = +$this.data('seconds');

			setInterval(function () {
				let str = timer(seconds++);

				if (typeof callback == "function") {
					return callback($this, str);
				}
			}, 1000);
		});
	};
	$(function () {
		$('.timer').myTimer(function (el, str) {
			el.text(str)
		});
	});

	// Фокусировка на инпут при клике на иконку "редактировать"
	$('.js-focus-sender').click(function () {
		$(this).find('.js-focus-receiver').focus();
	});
	
	// Раскрыть список
	mainBlock.delegate('.js-more', 'click', function (e) {
		e.preventDefault();

		$(this).toggleClass('active');
		$(this).parent().find('.js-list').toggleClass('visible');
		$(this).parent().find('.more-text').toggle();

		if($(this).hasClass('active')){
			$(this).text('Свернуть');
		}else{
			$(this).text('Раскрыть');
		}
	})

	// Эмуляция Select
	$('.select').on('click', '.placeholder', function () {
		let parent = $(this).closest('.select');
		if (!parent.hasClass('is-open')) {
			parent.addClass('is-open');
			$('.select.is-open').not(parent).removeClass('is-open');
		} else {
			parent.removeClass('is-open');
		}
	}).on('click', 'ul>li', function () {
		let parent = $(this).closest('.select');
		parent.removeClass('is-open').find('.placeholder').text($(this).text());
		parent.find('input[type=hidden]').attr('value', $(this).attr('data-value'));
	});

	// Показать скрытый блок
	$('.dropdown-link a').on('click',function (e) {
		e.preventDefault();

		let elementId = $(this).attr('data-id');
		$(this).toggleClass('active');
		$('#' + elementId).toggleClass('active');
		if ($(this).hasClass('active')) {
			$(this).text('свернуть')
		} else {
			$(this).text('раскрыть')
		}
	})

	// Раскрытие в таблицу в Аналитике скрытых строк таблицы
	$('.js-more-table').on('click',function (e) {
		e.preventDefault();

		$(this).toggleClass('active');
		$('.anatylic-table').toggleClass('visible');
		if($(this).hasClass('active')){
			$(this).text('Скрыть');
		}else{
			$(this).text('Показать ещё');
		}
	})

	// для вызова попапов
	$('.js-btn').on('click',function (e) {
		e.preventDefault();
  
		let id = $(this).attr('data-id');
		let order = $(this).attr('data-order');
		let object = $('#' + id);

		object.find('.order_id').val(order);
		object.addClass('active');
		$('#overlay').show();
	});

	$('#overlay').on('click',function () {
		$(this).hide();
		$('.popup').removeClass('active');
	})

	// скрыть\показать таблицу в аналитике
	$('#analytic-switcher').on('change', function () {

		$(this).toggleClass('active');

		if ($(this).hasClass('active')) {
			$('.anatylic-table-container').hide();
			$('.anatylic-table-container.second-container').show();
			$('.type').val('month');
		} else {
			$('.anatylic-table-container').show();
			$('.anatylic-table-container.second-container').hide();
			$('.type').val('day');
		}
	})

	// Значение div передается в input
	$('body .edit-element').on('blur', function () {
		let parent = $(this).closest('.edit-container');
		let value = $(this).html();
		let input = $('input', parent);
		if (value !== '') {
			input.val(value);
			console.log(input.val());
		}
	})

	// Изменение текста в попапе
	$('.change-type').on('click',function () {
		if($(this).find('input[type="checkbox"]').is(':checked')){
			$(this).find('input[type="checkbox"]').val('10');
			$(this).addClass('active');
		}
		else{
			$(this).removeClass('active');
			$(this).find('input[type="checkbox"]').val('9');
		}

		if($(this).hasClass('active')){
			$(this).find('.type-active').text('Кухня');
			$(this).find('.type-disable').text('Касса');
		}else{
			$(this).find('.type-active').text('Касса');
			$(this).find('.type-disable').text('Кухня');
		}
	})

	// Проверка на наличие checked
	$('.switcher input[type="checkbox"]').on('change',function () {
		$.ajax({
			type: 'POST',
			url: '/ajax/crm/settings.php',
			data: {
				action: 'users_setting',
				type: $(this).data('type'),
				user: +$(this).attr('name'),
				value: +$(this).is(':checked')
			},
			cache: false,
			success: function(data) {
				console.log(data);
				if($(this).is(':checked')){
					$(this).attr('checked', 'checked');
				} else {
					$(this).removeAttr('checked');
				}
			},
			error:  function(data){
				console.log(data);
			}
		});		
	});

	//Отправка формы редактирования пользователя в crm
	$('body').delegate('.edit_user' , 'submit', (e) => {
		// e.preventDefault();
		const dataForm = {};
		[...e.target.elements].forEach((element) => {
			dataForm[element.name] = element.value; 
		});
		$.ajax({
			type: 'POST',
			url: '/ajax/crm/settings.php',
			data: dataForm,
			cache: false,
			success: function() {
				$('.edit_user .message').text('Сохранено').css('color', 'green');
				setTimeout(() => {
					$('.edit_user .message').text('');
				}, 3000);
			},
			error:  function(data){
				console.log(data);
				$('.edit_user .message').text('Ошибка').css('color', 'red');
				setTimeout(() => {
					$('.edit_user .message').text('');
				}, 3000);
			}
		});	
	});

	// Переключение табов на мобиле
	// @todo перенести в отдельный скрипт для мобильной версии
	mainBlock.delegate(".tab-list a", "click", function(e){
		e.preventDefault();

		let tabId = $(this).attr('data-content');
		$('.tab-list a').removeClass('active');
		$(this).addClass('active');
		$('.tab-content').removeClass('active');
		$('#' + tabId).addClass('active');

		$.cookie('tab', tabId);
	});

	// вызов попап
	mainBlock.delegate(".js-show-popup", "click", function(e){
		e.preventDefault();

		let id = $(this).attr('data-id');
		let order = $(this).attr('data-order-id');
		let block = $('#' + id);

		block.find('.order-id').val(order);
		block.addClass('active');
		$('#overlay').show();
	});

	// Отравка формы
	$('.js-submit').on('click',function (e) {
		e.preventDefault();
		$('form').submit();
	});

	// Отравка формы ajax
	$('.js-submit-ajax').on('click',function (e) {
		e.preventDefault();

		let form = $('#accept-form');
		let tab = $(this).attr('data-tab');

		$('#overlay').hide();
		$('.popup').removeClass('active');

		$.cookie('tab', tab);

		$.ajax({
			type: 'POST',
			url: '/ajax/crm/request.php',
			data: form.serialize(),
			cache: false,
			success: function(html) {
				mainBlock.html(html);

				// Инициализация таймера заказа после перезагрузки
				$('.timer').myTimer(function (el, str) {
					el.text(str)
				});
			},
			error:  function(data){
				console.log(data);
			}
		});
	});

	// Отправка запроса на изменение статуса
	mainBlock.delegate(".js-send-action", "click", function(e){
		e.preventDefault();

		let fields = {};

		fields.action = $(this).data('action');
		fields.order = $(this).data('order-id');
		fields.tab = $(this).data('tab');

		$.ajax({
			type: "POST",
			url: '/ajax/crm/request.php',
			data: fields,
			cache: false,
			success: function(html) {
				$("main").html(html);

				// Инициализация таймера заказа после перезагрузки
				$('.timer').myTimer(function (el, str) {
					el.text(str)
				});
			},
			error: function (data) {
				console.log(data);
			}
		});

	});

	$(".js-cities-select2").select2({
		minimumInputLength: 1,
		minimumResultsForSearch: -1
	});

	$('.popup.active').delegate('.close', 'click',function () {
		let overlay = $('#overlay');
		overlay.addClass("hidden");
		overlay.removeAttr("style");
		$('.popup').removeClass("active");
	});

	$('.js-balance-replenishment').on('click', function(e) {
		$.post("/ajax/balanceReplenishment.php", {
				placeID: $(this).data("place"),
				amount: $('.js-amount').val(),
				cratePayment: true,
				dataType: 'json'
			}, function(request) {
				let data = JSON.parse(request);
				if (data.paymentStatus === true) {
					window.location.href = data.paymentURL;
				}
				if (data.wrongAmount) {
					alert('you did not specify the amount correctly!');
				}
			}
		);
	});

	let timeWork = $('.js-time-work');

	// Создание маски для времени
	$.mask.definitions['H'] = "[0-2]";
	$.mask.definitions['h'] = "[0-9]";
	$.mask.definitions['M'] = "[0-5]";
	$.mask.definitions['m'] = "[0-9]";
	timeWork.mask("Hh:Mm-Hh:Mm", {
		completed: function() {
			const currentMasks = $(this).val().split(' ');
			const rightTime = [];
			for(let currentMask of currentMasks) {
				const time = currentMask.split(':');
				if (time[0] > 23) {
					time[0] = 23;
				}
				rightTime.push(time.join(':'));
			}
			$(this).val(rightTime.join(' '))			
		}
	});
	timeWork.on('input', function() {
		console.log($(this).val())
	});
});