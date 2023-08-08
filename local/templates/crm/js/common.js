function clk () {
	$('.hidebtn').click();
}

$(document).ready(function () {
// @todo вынести js-код отдельно
	setInterval(() => {
		var dates = new Date();
		$('.time_now').text(dates.getHours() + ":" + (dates.getMinutes() < 10 ? '0' : '') + dates.getMinutes());
	}, 1000 * 10);

	$(document).ready(function () {

		$('.not-work').on('change',function () {
			if ($(this).is(':checked')) {
				$(this).siblings('.inputtext').val('Не работает');
			} else {
				$(this).siblings('.inputtext').val('');
			}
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
		var elems = document.getElementsByClassName("order-data__time");
		elems = Array.prototype.slice.call(elems); // теперь elems - массив

		var dates = new Date();
		$('.time_now').text(dates.getHours() + ":" + (dates.getMinutes() < 10 ? '0' : '') + dates.getMinutes());


		if ($(".order-comment__value").text() == "") {
			$(".order-comment__value").text("—");
		}

		elems.forEach(function (elem) {
			var time = $(elem).text();
			var timeArr = time.split(':');

			if (timeArr[0] - dates.getHours() > 2) {
				$(elem).addClass("green");
				$(elem).removeClass("red");
			} else if (timeArr[0] - dates.getHours() === 1 && timeArr[1] > dates.getMinutes()) {
				$(elem).addClass("green");
				$(elem).removeClass("red");
			} else if ((timeArr[0] == dates.getHours() && timeArr[1] - dates.getMinutes() < 25) || timeArr[0] < dates.getHours()) {
				$(elem).removeClass("green");
				$(elem).addClass("red");
			} else {
				$(elem).removeClass("red");
				$(elem).removeClass("green");
			}
		});


		$('input,textarea').focus(function () {
			$(this).data('placeholder', $(this).attr('placeholder'))
			$(this).attr('placeholder', '');
		});
		$('input,textarea').blur(function () {
			$(this).attr('placeholder', $(this).data('placeholder'));
		});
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
	$('.btnDownloadAnalitics').click(function () {
		$('.btnDownloadAnalitics').click()
	});

	function upl() {

		$('.addimg').find('.file-selectdialog-switcher').click();
		$('.addimg').find('.file-fileUploader').click();

		let interv = setInterval(function () {
			if ($('input[name="TEST_NAME_INPUT"]').length) {
				let img = $('input[name="TEST_NAME_INPUT"]').val();
				$.post(
					"/ajax/get_img.php",
					{
						pic: img,

					},
					onAjaxSuccess
				);

				function onAjaxSuccess(data) {
					// Здесь мы получаем данные, отправленные сервером и выводим их на экран.
					$('.addimg2').attr('src', data);
					$('.im1').remove();
				}

				clearInterval(interv);
			}
		}, 100);
	}

	$('.js-update-dish').click(function () {

		$.post(
			"/ajax/crm/update.php",
			{
				ID: $(this).data('prid'),
			},
			onAjaxSuccess2
		);

		function onAjaxSuccess2(data) {
			$('.upd').html(data);
		}
	});

	// $('body').on('input', 'input[name="TEST_NAME_INPUT2"]', function(){
	//     console.log('start');
	//     var img = $('input[name="TEST_NAME_INPUT2"]').val();
	//     $.post("/ajax/get_img.php", { pic: img,},
	//     (data) => {
	//         // Здесь мы получаем данные, отправленные сервером и выводим их на экран.
	//         $('.primg').attr('src', data);
	//         $('.im1').remove();
	//         console.log('end');
	//     });
	// });
	// const imgUpd = document.querySelector('input[name="TEST_NAME_INPUT2"]');
	// imgUpd.addEventListener('change', () => {
	//     console.log('qwzx')
	// });
	function addimg(context) {

		$('.upimg').find('.file-selectdialog-switcher').click();
		$('.upimg').find('.file-fileUploader').click();

		function onAjaxSuccess(data) {
			$('.primg').attr('src', data);
			$('.im1').remove();
		}
		const oldText = context.textContent;
		let interv = setInterval(function () {
			context.textContent = "Загрузка...";
			if ($('input[name="TEST_NAME_INPUT2"]').length) {
				var img = $('input[name="TEST_NAME_INPUT2"]').val();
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

	(function ($) {
		$.fn.myTimer = function (callback) {
			var timer = function (seconds) {
				var hours = Math.floor(seconds / 3600);
				var minutes = Math.floor((seconds % 3600) / 60);
				var seconds = (seconds % 3600) % 60;
				if (minutes < 10) {
					minutes = '0' + minutes;
				}
				if (seconds < 10) {
					seconds = '0' + seconds;
				}
				return "(" + hours + ":" + minutes + ":" + seconds + ")";
			}

			return this.each(function () {
				var $this = $(this);
				if ($this.data('seconds') < 0) {
					return true;
				}
				var seconds = +$this.data('seconds');

				var interval = setInterval(function () {
					var str = timer(seconds++);

					if (typeof callback == "function") {
						return callback($this, str);
					}
				}, 1000);
			});
		};
	})
	(jQuery);
	$(function () {
		$('.timer').myTimer(function (el, str) {
			//console.log(str); // 01:23:02
			el.text(str)
		});
	});

	// Фокусировка на инпут при клике на иконку "редактировать"
	$('.js-focus-sender').click(function () {
		$(this).find('.js-focus-receiver').focus();
	});
	
	// Раскрыть список
	$('main').delegate('.js-more', 'click', function (e) {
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
	$('.select').on('click','.placeholder',function(){
		var parent = $(this).closest('.select');
		if ( ! parent.hasClass('is-open')){
			parent.addClass('is-open');
			$('.select.is-open').not(parent).removeClass('is-open');
		}else{
			parent.removeClass('is-open');
		}
	}).on('click','ul>li',function(){
		var parent = $(this).closest('.select');
		parent.removeClass('is-open').find('.placeholder').text( $(this).text() );
		parent.find('input[type=hidden]').attr('value', $(this).attr('data-value') );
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

		$('#' + id).find('.order_id').val(order);
		$('#' + id).addClass('active');
		$('#overlay').show();
	});

	$('#overlay').on('click',function () {
		$(this).hide();
		$('.popup').removeClass('active');
	})

	// tab
	// @todo Проверить, возможно устарело
	$('.tab-list a').on('click',function (e) {
		e.preventDefault();

		let tabId = $(this).attr('data-content');
		$('.tab-list a').removeClass('active');
		$(this).addClass('active');
		$('.tab-content').removeClass('active');
		$('#' + tabId).addClass('active');
	})

	// скрыть\показать таблицу в аналитике
	$('#analytic-switcher').on('change',function () {
		console.log(1);
		$(this).toggleClass('active');
		console.log(2);
		if($(this).hasClass('active')){
			$('.anatylic-table-container').hide();
			$('.anatylic-table-container.second-container').show();
			$('.type').val('month');
		}else{
			$('.anatylic-table-container').show();
			$('.anatylic-table-container.second-container').hide();
			$('.type').val('day');
		}
	})

	// Значение div передается в input
	$('body .edit-element').on('blur',function() {
		var parent = $(this).closest('.edit-container');
		var value = $(this).html();
		var input = $('input', parent);
		if(value!=''){
		input.val(value);
		console.log(input.val());
		}
	})

	// время работы
	$('#work-time .input-wrapper__top input').on('change', function () {
		if ($(this).is(':checked')) {
			$(this).closest('.input-wrapper').find('.input').val('Не работает');
		} else {
			$(this).closest('.input-wrapper').find('.input').val('');
		}
	})

	$('.input-wrapper').each(function () {
		if($(this).find('.input').attr('placeholder') === 'Не работает'){
			$(this).closest('.input-wrapper').find('.checkbox input').prop('checked', 'checked');
		}

		if($(this).find('.input').val() === 'Не работает'){
			$(this).closest('.input-wrapper').find('.checkbox input').prop('checked', 'checked');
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
			success: function(data) {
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

	// Календарь
	$( "#date1, #date2, #date3, #date4" ).datepicker({
		dateFormat: 'dd-mm-yy'
	});

	// Переключение табов на мобиле
	// @todo перенести в отдельный скрипт для мобильной версии
	$("main").delegate(".tab-list a", "click", function(e){
		e.preventDefault();

		let tabId = $(this).attr('data-content');
		$('.tab-list a').removeClass('active');
		$(this).addClass('active');
		$('.tab-content').removeClass('active');
		$('#' + tabId).addClass('active');

		$.cookie('tab', tabId);
	});

	// вызов попап
	$("main").delegate(".js-show-popup", "click", function(e){
		e.preventDefault();

		let id = $(this).attr('data-id');
		let order = $(this).attr('data-order-id');

		$('#' + id).find('.order-id').val(order);
		$('#' + id).addClass('active');
		$('#overlay').show();
	});

	// Отравка формы
	$('.js-submit').on('click',function (e) {
		e.preventDefault();
		$('form').submit();
	});

	// Отравка формы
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
				$('main').html(html);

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
	$("main").delegate(".js-send-action", "click", function(e){
		e.preventDefault();

		let fields = {};
		let tab = $(this).data('tab');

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

	$('.popup.active').delegate('.close', 'click',function (e) {
		$('#overlay').addClass("hidden");
		$('#overlay').removeAttr("style");
		$('.popup').removeClass("active");
	});

	// Создание маски для времени
	$.mask.definitions['H'] = "[0-2]";
	$.mask.definitions['h'] = "[0-9]";
	$.mask.definitions['M'] = "[0-5]";
	$.mask.definitions['m'] = "[0-9]";
	$('.time_work').mask("Hh:Mm Hh:Mm", {
		completed: function() {
			const currentMasks = $(this).val().split(' ');
			const rightTime = [];
			let key = 0;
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
	$('.time_work').on('input', function() {
		console.log($(this).val())
	});
});