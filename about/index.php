<? require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
/**
 * @var $APPLICATION
 */

use Bitrix\Main\Page\Asset;

Asset::getInstance()->addString('<link rel="shortcut icon" href="'.SITE_TEMPLATE_PATH.'/img/favicon/favicon.ico" type="image/x-icon">');
Asset::getInstance()->addString('<link rel="apple-touch-icon" href="'.SITE_TEMPLATE_PATH.'/img/favicon/apple-touch-icon.png">');
Asset::getInstance()->addString('<link rel="apple-touch-icon" sizes="72x72" href="'.SITE_TEMPLATE_PATH.'/img/favicon/apple-touch-icon-72x72.png">');
Asset::getInstance()->addString('<link rel="apple-touch-icon" sizes="114x114" href="'.SITE_TEMPLATE_PATH.'/img/favicon/apple-touch-icon-114x114.png">');
Asset::getInstance()->addString('<meta http-equiv="X-UA-Compatible" content="IE=edge"><meta name="viewport" content="width=device-width, initial-scale=1.0">');
Asset::getInstance()->addString('<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">');
$APPLICATION->SetAdditionalCSS('/css/bootstrap.min.css');
$APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/custom_style.css');
$APPLICATION->SetAdditionalCSS('/about/css/animate.css');
$APPLICATION->SetAdditionalCSS('/about/css/main.css');
global $USER;
?>
    <div class="containers">
        <div class="contents">
            <div class="block-one">
                <div class="block-one_left">
                    <p class="p1">Eatonline - каталог сотен ресторанов<br> в вашем смартфоне.</p>
                    <p class="p2">Заказывайте еду в приложении<br><span class="ws"> и забирайте ее по пути, минуя очереди.</span></p>
                    <p class="p2_mobile">Заказывайте еду в приложении<br><span class="ws"> и забирайте ее по пути, минуя<br> очереди.</span></p>
                    <div class="block-one_left_mobile_se">
                        <img class="fadeIn wow" data-wow-duration="1s" data-wow-delay="0.1s" src="img/iphone_one_mobile_se.png" alt="iphone_one_mobile_se">
                    </div>
                    <div class="block-one_left_mobile_8p">
                        <img class="fadeIn wow" data-wow-duration="1s" data-wow-delay="0.1s" src="img/iphone_one_mobile_8p.png" alt="iphone_one_mobile_8p">
                    </div>
                    <a class="app_store" href="https://itunes.apple.com/us/app/eatonine/id982213880"><img src="img/app_store.png" alt="app_store"></a>
                    <p class="lh"><a class="p3" href="https://eatonline.ru/">Открыть без приложения</a></p>
                    <p class="lh_mobile">Сервис доступен на iOS<br>и<a class="p3" href="/"> на компьютере</a></p>
                </div>
                <div class="block-one_right">
                    <img class="fadeIn wow" data-wow-duration="1s" data-wow-delay="0.1s" src="img/iphone_one.png" alt="iphone_one">
                </div>
            </div>
            <div class="more">
                <a class = "more_btn" href="#services"><p>Подробнее</p><p class="empty"></p></a>
            </div>
            <div class="wrappers">
                <div id="services" class="string1"></div>
                <div class="block-two">
                    <div class="block-two_3steps">
                        <p class="head">Заказ в 3 шага</p>
                        <p class="mid">Быстрее и проще, чем приготовить самому или<br> ждать в ресторане</p>
                        <p class="mid_mobile">Быстрее и проще, чем приготовить<br> самому или ждать в ресторане</p>
                    </div>
                    <div class="block">
                        <div class="block_cards">
                            <div class="card_one">
                                <i class="fas fa-map-marked-alt"></i>
                                <a class="a_mobile_one" href="">Листайте</a>
                                <p class="head">Выберите ресторан</p>
                                <p class="body">Мы подберем места<br> неподалеку от вас.<br> Покажем сколько до них<br> идти, стоимость<br> минимального заказа<br> и время приготовления.</p>
                            </div>
                            <div class="card_two">
                                <i class="fas fa-utensils"></i>
                                <a class="a_mobile_two" href="">Листайте</a>
                                <p class="head">Ознакомьтесь<br> с меню</p>
                                <p class="body">Выберите лучший<br> ресторан и добавьте<br> любимые блюда в корзину.</p>
                            </div>
                            <div class="card_three">
                                <i class="fas fa-business-time"></i>
                                <a class="a_mobile_three" href="">Листайте</a>
                                <p class="head">Заберите заказ</p>
                                <p class="body">Оплатите заказ банковской картой и заберите ваши блюда, как только они будут готовы.</p>
                            </div>
                        </div>
                    </div>
                    <div class="bowl">
                        <img class="bounceInRight wow" data-wow-offset="300" data-wow-duration="1s" data-wow-delay="0.1s" src="img/Bowl.png" alt="bowl">
                    </div>
                    <div class="bowl_mobile_se">
                        <img class="fadeIn wow" data-wow-duration="1s" data-wow-delay="0.1s" src="img/bowl_mobile_se.png" alt="bowl_mobile_se">
                    </div>
                    <div class="bowl_mobile_8p">
                        <img class="fadeIn wow" data-wow-duration="1s" data-wow-delay="0.1s" src="img/bowl_mobile_8p.png" alt="bowl_mobile_8p">
                    </div>
                    <div class="spinach">
                        <img class="bounceInLeft wow" data-wow-offset="600" data-wow-duration="1.5s" data-wow-delay="0.1s" src="img/Spinach.png" alt="spinach">
                    </div>
                </div>
                <div class="string2"></div>
                <div class="block-three">
                    <div class="block-three_why">
                        <p class="head">Почему Eatonline</p>
                        <p class="mid">Сервис для тех, кто живет в темпе города</p>
                    </div>
                    <div class="block-three_content">
                        <div class="block-three_content_left">
                            <p class="bold">Открывай новое</p>
                            <p class="norm">Вы сами выбираете, где поесть. Захватить с собой<br> перекус во время прогулки, обед на работу или<br> ужин по пути домой — Eatonline найдет тысячи<br> вариантов по любому поводу и на любой вкус.</p>
                            <p class="bold">Без проблем</p>
                            <p class="norm">Мы ценим наших пользователей. Ваши данные<br> хранятся в зашифрованном виде, а если будут<br> проблемы с заказом — мы быстро разберемся.</p>
                            <div class="img-wrap">
                                <img class="fadeIn wow" src="img/iphone_two.png" alt="iphone_two">
                            </div>
                        </div>
                        <div class="block-three_content_right">
                            <p class="bold_quest">Часто задаваемые вопросы</p>
                            <div class="wrap1">
                                <p class="norm1"> Чем самовывоз лучше обычного<br> заказа на месте?</p>
                                <p class="ital1">Заказ еды на самовывоз экономит<br> время — найти желаемый ресторан<br>  проще через приложение, не надо<br> ожидать готовности заказа в самом<br> ресторане, а любой прошлый заказ<br> можно быстро повторить, что<br> избавляет от рутинного выбора.</p>
                                <div class="faq_string1"></div>
                            </div>
                            <div class="wrap2">
                                <p class="norm2">Переплачиваю ли я за заказ через<br> ваш сервис?</p>
                                <p class="ital2">Нет! Вы платите за блюдо столько,<br> сколько оно стоит в ресторане.<br> Без переплат.</p>
                                <div class="faq_string2"></div>
                            </div>
                            <div class="wrap3">
                                <p class="norm3">Через какое время я получу заказ?</p>
                                <p class="ital3">В приложении указано минимальное<br> время приготовления. Обычно его<br> хватает, чтобы приготовить средний<br>заказ. Если заказ большой — с вами<br> свяжется ресторан и согласует время.</p>
                                <div class="faq_string3"></div>
                            </div>
                            <div class="wrap4">
                                <p class="norm4">Я владелец ресторана. Какие у вас<br> условия?</p>
                                <p class="ital4">Комиссия — 10% от суммы заказа.<br> Подробнее <a href="https://eatonline.ru/partner/">здесь.</a></p>
                                <div class="faq_string4"></div>
                            </div>
                            <div class="button">
                                <a class = "comp" href="https://eatonline.ru/">Открыть без приложения</a>
                                <a href="https://itunes.apple.com/us/app/eatonine/id982213880" class="btn btn-primary">Попробовать приложение</a>
                            </div>
                        </div>
                        <div class="block-three_content_mobile">
                            <p class="bold">Открывай новое</p>
                            <p class="norm">Вы сами выбираете, где поесть. Захватить с собой перекус во время прогулки, обед на работу или ужин по пути домой — Eatonline найдет тысячи вариантов по любому поводу и на любой вкус.</p>
                            <p class="bold">Без проблем</p>
                            <p class="norm">Мы ценим наших пользователей. Ваши данные хранятся в зашифрованном виде, а если будут проблемы с заказом — мы быстро разберемся.</p>
                            <div class="button_mobile">
                                <a class = "comp" href="https://eatonline.ru/">Открыть без приложения</a>
                                <a href="https://itunes.apple.com/us/app/eatonine/id982213880" class="btn btn-primary">Попробовать приложение</a>
                            </div>
                            <div class="faq">
                                <p class="bold_quest">Часто задаваемые вопросы</p>
                                <div class="wrap1">
                                    <p class="norm1"> Чем самовывоз лучше обычного<br> заказа на месте?</p>
                                    <p class="ital1">Заказ еды на самовывоз экономит<br> время — найти желаемый ресторан<br>  проще через приложение, не надо<br> ожидать готовности заказа в самом<br> ресторане, а любой прошлый заказ<br> можно быстро повторить, что<br> избавляет от рутинного выбора.</p>
                                    <div class="faq_string1"></div>
                                </div>
                                <div class="wrap2">
                                    <p class="norm2">Переплачиваю ли я за заказ через<br> ваш сервис?</p>
                                    <p class="ital2">Нет! Вы платите за блюдо столько,<br> сколько оно стоит в ресторане.<br> Без переплат.</p>
                                    <div class="faq_string2"></div>
                                </div>
                                <div class="wrap3">
                                    <p class="norm3">Через какое время я получу заказ?</p>
                                    <p class="ital3">В приложении указано минимальное<br> время приготовления. Обычно его<br> хватает, чтобы приготовить средний<br>заказ. Если заказ большой — с вами<br> свяжется ресторан и согласует время.</p>
                                    <div class="faq_string3"></div>
                                </div>
                                <div class="wrap4">
                                    <p class="norm4">Я владелец ресторана. Какие у вас<br> условия?</p>
                                    <p class="ital4">Комиссия — 10% от суммы заказа.<br> Подробнее <a href="">здесь.</a></p>
                                    <div class="faq_string4"></div>
                            </div>
                            <div class="img-wrap_se">
                                <img class="fadeIn wow" data-wow-duration="1s" data-wow-delay="0.1s" src="img/iphone_two_mobile_se.png" alt="iphone_two_mobile_se">
                            </div>
                            <div class="img-wrap_8p">
                                <img class="fadeIn wow" data-wow-duration="1s" data-wow-delay="0.1s" src="img/iphone_two_mobile_8p.png" alt="iphone_two_mobile_8p">
                            </div>
                            <div class="string_mobile"></div>
                        </div>
                    </div>
                </div>
                <div class="string3"></div>
            </div>
        </div>
    </div>
<div id="support__popup" class="popup order__popup support__popup hidden"><a href="#" class="close"></a>
    <div class="popup__title">Написать в поддержку «Eatonline»</div>
		<p class="popup__subtitle">Либо напишите нам на <a href="mailto:support@eatonline.ru">admin@eatonline.ru</a></p>
		<form action="" method="POST" id="support-form">
			<div class="popup-wrap-input">
				<div class="popup-input-container flex flex--center flex--between">
					<div class="input_container">
						<div class="div_check">
							<span class="check" id="name_support_check"></span>
						</div>
						<input type="text" class="input" name="name_support" id="name_support" placeholder="Имя" required>
					</div>
					<div class="input_container">
						<div class="div_check">
							<span class="check" id="email_support_check"></span>
						</div>
						<input type="email" class="input" name="email_support" id="email_support" placeholder="Email" required>
					</div>

				</div>
			</div>
			<div class="popup-wrap-input">
				<div class="popup-input-container">
					<textarea class="popup__input" name="text_support" placeholder="Обращение" id="text_support" required></textarea>
				</div>
			</div>
			<div id="result_form"></div>
			<div class="popup-btns flex flex--center flex--around">
					<div class="g-recaptcha" data-size="compact" data-sitekey="6LdraaQUAAAAAGP9JsfbbbQT7W_2cEQtYElvZ5Hf"></div>
				<input type="button" class="btn btn-send-code" id="btn_support"  value="Отправить" disabled>
			</div>
		</form>
</div>
<script src="/about/js/main.js"></script>
<script src="/about/js/wow.min.js"></script>
<script>
    new WOW().init();
    $(function() {
        $(window).scroll(function() {
            if($(this).scrollTop() != 0) {
                $('#backtotop').fadeIn();
            } else {
                $('#backtotop').fadeOut();
            }
        });
        $('body').delegate('.js-support-popup', 'click',function (e) {
            e.preventDefault();
            $('#overlay').removeClass("hidden");
            $('.support__popup').removeClass("hidden");
        });

        $('.support__popup').delegate('.close', 'click',function (e) {
            $('#overlay').addClass("hidden");
            $('.support__popup').addClass("hidden");
        });
    });
</script>
<?php
    $APPLICATION->IncludeComponent(
        'kr:auth',
        '.default',
        array(
        ),
        false
    );
?>
<!-- /Авторизация -->

<!-- REVIEW -->
<?php
    $APPLICATION->IncludeComponent(
        'kr:review',
        '.default',
        array(

        ),
        false
    );

require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'); ?>