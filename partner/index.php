<? require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
/**
 * @var $APPLICATION
 */

use Bitrix\Main\Page\Asset;

Asset::getInstance()->addString('<link rel="apple-touch-icon" href="'.SITE_TEMPLATE_PATH.'/img/favicon/apple-touch-icon.png">');
Asset::getInstance()->addString('<link rel="apple-touch-icon" sizes="72x72" href="'.SITE_TEMPLATE_PATH.'/img/favicon/apple-touch-icon-72x72.png">');
Asset::getInstance()->addString('<link rel="apple-touch-icon" sizes="114x114" href="'.SITE_TEMPLATE_PATH.'/img/favicon/apple-touch-icon-114x114.png">');
Asset::getInstance()->addString('<meta http-equiv="X-UA-Compatible" content="IE=edge"><meta name="viewport" content="width=device-width, initial-scale=1.0">');
Asset::getInstance()->addString('<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">');
$APPLICATION->SetAdditionalCSS('/css/bootstrap.min.css');
$APPLICATION->SetAdditionalCSS('/css/custom_style.css');
$APPLICATION->SetAdditionalCSS('/about/css/animate.css');
$APPLICATION->SetAdditionalCSS('/about/css/main.css');
$APPLICATION->SetAdditionalCSS('/partner/css/animate.css');
$APPLICATION->SetAdditionalCSS('/partner/css/main_partner.css');
global $USER;
?>
<div class="containers">
    <div class="contents">
        <div class="block-one">
            <div class="block-one_left">
                <p class="p1">Eatonline - первый в России сервис<br> самовывоза.</p>
                <p class="p2">Дополнительный канал продаж<br>для вашего бизнеса.</p>
                <div class="button">
                    <a href="#block-four" class="btn more_btn btn-primary">Оставить заявку</a>
                </div>
            </div>
            <div class="block-one_right">
                <img class="fadeIn wow" data-wow-duration="1s" data-wow-delay="0.1s" src="img/ipad1.png" alt="ipad1">
            </div>
        </div>
        <div class="more">
            <a class = "more_btn" href="#services"><p>Подробнее</p><p class="empty"></p></a>
        </div>
        <div class="wrappers">
            <div class="string1" id="services"></div>
            <div class="block-two">
                <div class="head">
                    <p class="big">Как работает Eatonline</p>
                    <p class="mid">Готовое решение, практически без участия<br>	 собственника</p>
                </div>
                <div class="cards_one">
                    <div class="card_one">
                        <p class="small">Клиент делает заказ через<br> сервис Eatonline</p>
                    </div>
                    <div class="card_two">
                        <p class="small">Мы пересылаем его вам<br> через нашу систему<br> управления, либо по SMS</p>
                    </div>
                    <div class="card_three">
                        <p class="small">Вы готовите заказ и<br> выдаете его после оплаты</p>
                    </div>
                </div>
                <div class="head">
                    <p class="big">Преимущества</p>
                </div>
                <div class="cards_two">
                    <div class="card_one">
                        <p class="mid"><span class="ws">Система управления<br> заказами</span></p>
                        <p class="small">Статистика по заказам и о работе<br> ресторана поможет в принятии<br> управленческих решений.</p>
                    </div>
                    <div class="card_two">
                        <p class="mid">Дополнительные<br> заказы</p>
                        <p class="small">Eatonline генерирует заказы на вынос<br> сам, без вашего участия.</p>
                    </div>
                    <div class="card_three">
                        <p class="mid">Прозрачность<br> партнерства</p>
                        <p class="small">Комиссия — 10% от суммы заказа.</p>
                    </div>
                </div>
                <div class="ball_big">
                    <img class="bounceInLeft wow" data-wow-offset="600" data-wow-duration="1s" data-wow-delay="0.3s" src="img/ball_big.png" alt="ball_big">
                </div>
                <div class="ball_small">
                    <img class="bounceInLeft wow" data-wow-offset="600" data-wow-duration="1s" data-wow-delay="0.1s" src="img/ball_small.png" alt="ball_small">
                </div>
            </div>
            <div class="string2"></div>
            <div class="block-three">
                <div class="block-three_content">
                    <div class="head">
                        <p class="big">Личный кабинет</p>
                        <p class="mid">Прием заказов, мониторинг и<br> аналитика работы. <br>С любых устройств.</p>
                    </div>
                    <div class="wrap_restoran">
                        <img class="fadeIn wow" data-wow-duration="1s" data-wow-delay="0.1s" src="img/restoran.png" alt="restoran">
                    </div>
                    <div class="wrap_analitics">
                        <img class="fadeIn wow" data-wow-duration="2s" data-wow-delay="0.2s" src="img/analitics.png" alt="analitics">
                    </div>
                    <div class="wrap_iphonex">
                        <img class="fadeIn wow" data-wow-duration="3s" data-wow-delay="0.3s" src="img/iphonex.png" alt="iphonex">
                    </div>
                </div>
                <div class="string3"></div>
            </div>
            <div class="block-four" id="block-four">
                <div class="head">
                    <p class="big">Заявка на сотрудничество</p>
                    <p class="mid">Мы свяжемся с вами после отправки.</p>
                </div>
                <div class="form_wrap">
                    <form action="/ajax/mail.php" method="post">
                        <div class="inputs_wrap">
                            <div class="col1">
                                <input required type="text" placeholder="Имя*" name="name" class="name" id="name" onkeyup='checkParams()'>
                                <input required type="text" placeholder="Номер телефона*" name="phone" id="phone" onkeyup='checkParams()'>
                                <input required type="text" placeholder="Электронная почта*" name="email" id="email" onkeyup='checkParams()'>
                            </div>
                            <div class="col2">
                                <input required type="text" placeholder="Название ресторана*" name="placeName" id="rest_name" onkeyup='checkParams()'>
                                <input required type="text" placeholder="Город*" name="city" id="city" onkeyup='checkParams()'>
                                <input required type="text" placeholder="Адрес ресторана*" name="placeAddress"
                                id="rest_adress" onkeyup='checkParams()'>
                            </div>
                            <div class="col3">
                                <input type="text" placeholder="Сайт ресторана" name="placePage">
                                <textarea placeholder="Комментарий" name="comment"></textarea>
                            </div>
                        </div>
                        <div class="submitButton">
                            <input type="button" value="Отправить" name="registration" class="registration_submit js-submit-form" id="submit">
                        </div>
                        <div class="policy">
                            <p>Нажимая на кнопку «Отправить», вы<br> соглашаетесь <a href="#" class="">политикой обработки<br> персональных данных</a></p>
                        </div>
                    </form>
                </div>
                <div class="string4"></div>
            </div>
        </div>
    </div>
    <div class="content-mobile">
        <div class="block-wrap">
            <div class="HeadWrap">
                <p class="h1">Eatonline - первый в России сервис самовывоза.</p>
                <p class="h2">Дополнительный канал продаж <br>для вашего бизнеса.</p>
            </div>
            <div class="wrapImg-ipad">
                <img class="fadeIn wow" data-wow-duration="1s" data-wow-delay="0.1s" src="img/ipad1_se.png" alt="ipad1_se">
            </div>
            <div class="buttonRequest">
                <a href="#formHeadWrap" class="btn more_btn btn-primary">Оставить заявку</a>
            </div>
            <div class="aboutCosget">
                <p>Узнать о сервисе<br>Eatonline <a href="/about/">подробнее</a></p>
            </div>
            <div class="howItWorksHeadWrap">
                <p class="h1">Как работает Eatonline</p>
                <p class="h2">Готовое решение, практически без<br> участия собственника</p>
            </div>
            <div class="howItWorks">
                <div class="lineOne">
                    <img class="fadeIn wow" data-wow-duration="1s" data-wow-delay="0.1s" src="img/1.png" alt="1">
                    <p>Клиент делает заказ через сервис Eatonline и оплачивает его онлайн</p>
                </div>
                <div class="lineTwo">
                    <img class="fadeIn wow" data-wow-duration="1.5s" data-wow-delay="0.2s" src="img/2.png" alt="2">
                    <p>Мы пересылаем его вам через <br>нашу систему управления, либо по SMS</p>
                </div>
                <div class="lineThree">
                    <img class="fadeIn wow" data-wow-duration="2s" data-wow-delay="0.3s" src="img/3.png" alt="3">
                    <p>Вы готовите заказ и выдаете его клиенту</p>
                </div>
            </div>
            <div class="excell">
                <p class="h1">Преимущества</p>
                <p class="excell-head">Система управления заказами</p>
                <p class="excell-body">Статистика по заказам и о работе ресторана поможет в принятии управленческих решений.</p>
                <p class="excell-head">Дополнительные заказы</p>
                <p class="excell-body">Eatonline генерирует заказы на вынос сам, без вашего участия.</p>
                <p class="excell-head">Прозрачность партнерства</p>
                <p class="excell-body">Комиссия — 10% от суммы заказа.</p>
            </div>
            <div class="lkHeadWrap">
                <p class="h1">Личный кабинет</p>
                <p class="h2">Прием заказов, мониторинг и аналитика работы. <br>С любых устройств.</p>
            </div>
            <div class="carouselWrap">
                <div class="carousel">
                    <div class="imgCarousel">
                        <img src="img/restoran.png" alt="restoran">
                    </div>
                    <div class="imgCarousel">
                        <img src="img/analitics.png" alt="analitics">
                    </div>
                    <div class="imgCarousel">
                        <img src="img/restoran.png" alt="restoran">
                    </div>
                </div>
            </div>
            <div class="wrapImg-iphone">
                <img data-wow-duration="1.5s" data-wow-delay="0.2s" src="img/iphonex.png" alt="iphonex">
            </div>
            <div id="formHeadWrap" class="formHeadWrap">
                <p class="h1">Заявка на сотрудничество</p>
                <p class="h2">Мы свяжемся с вами после отправки.</p>
            </div>
            <div class="formWrap">
                <form action="/ajax/mail.php" method="post">
                    <div class="inputs_wrap">
                        <input required type="text" placeholder="Имя*" name="name" class="name" id="name_mobile" onkeyup='checkParams()'>
                        <input required type="text" placeholder="Номер телефона*" name="phone" id="phone_mobile" onkeyup='checkParams()'>
                        <input required type="text" placeholder="Электронная почта*" name="email" id="email_mobile" onkeyup='checkParams()'>
                        <input required type="text" placeholder="Название ресторана*" name="placeName" id="rest_name_mobile" onkeyup='checkParams()'>
                        <input required type="text" placeholder="Город*" name="city" id="city" onkeyup='checkParams()'>
                        <input required type="text" placeholder="Адрес ресторана*" name="placeAddress" id="rest_adress_mobile" onkeyup='checkParams()'>
                        <input type="text" placeholder="Сайт ресторана" name="placePage">
                        <textarea placeholder="Комментарий" name="comment"></textarea>
                    </div>
                    <div class="submitButton">
                        <input type="button" value="Отправить" name="registration" class="registration_submit_mobile js-submit-form" id="submit">
                    </div>
                    <div class="securityPolicy">
                        <p>Нажимая на кнопку «Отправить», вы<br> соглашаетесь <a href="https://eatonline.ru/personal.php">политикой обработки<br> персональных данных.</a></p>
                    </div>
                </form>
            </div>
            <div class="string-mobile"></div>
        </div>
    </div>
</div>

<div id="support__popup" class="popup order__popup support__popup hidden"><a href="#" class="close"></a>
<div class="popup__title">Написать в поддержку «Eatonline»</div>
    <p class="popup__subtitle">Либо напишите нам на <a href="mailto:support@eatonline.com">admin@eatonline.com</a></p>
    <form action="#" method="POST" id="support-form">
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

<div id="overlay" class="hidden"></div>
<script src="js/main.js"></script>
<script src="js/wow.min.js"></script>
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
    $APPLICATION->IncludeComponent(
        'kr:review',
        '.default',
        array(

        ),
        false
    );
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php');
?>