<? require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
/**
 * @var $APPLICATION
 */

use Bitrix\Main\Page\Asset;

Asset::getInstance()->addString('<title>Станьте партнером EatOnline - Присоединяйтесь к нам сегодня</title>');
Asset::getInstance()->addString('<meta name="title" content="Станьте партнером EatOnline - Присоединяйтесь к нам сегодня">');
Asset::getInstance()->addString('<link rel="apple-touch-icon" href="'.SITE_TEMPLATE_PATH.'/img/favicon/apple-touch-icon.png">');
Asset::getInstance()->addString('<link rel="apple-touch-icon" sizes="72x72" href="'.SITE_TEMPLATE_PATH.'/img/favicon/apple-touch-icon-72x72.png">');
Asset::getInstance()->addString('<link rel="apple-touch-icon" sizes="114x114" href="'.SITE_TEMPLATE_PATH.'/img/favicon/apple-touch-icon-114x114.png">');
Asset::getInstance()->addString('<meta http-equiv="X-UA-Compatible" content="IE=edge"><meta name="viewport" content="width=device-width, initial-scale=1.0">');
Asset::getInstance()->addString('<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">');
$APPLICATION->SetAdditionalCSS('/about/css/animate.css');
$APPLICATION->SetAdditionalCSS('/about/css/main.css');
$APPLICATION->SetAdditionalCSS('/partner/css/animate.css');
$APPLICATION->SetAdditionalCSS('/partner/css/main_partner.css');
$APPLICATION->SetAdditionalCSS('/partner/slick/slick.css');
$APPLICATION->SetAdditionalCSS('/partner/slick/slick-theme.css');
global $USER;
?>
<div class="containers">
    <div class="contents">
        <div class="block-one">
            <div class="block-one_left">
                <p class="p1">Eatonline - это сервис заказа готовых блюд из кафе и ресторанов.</p>
                <p class="p2">Дополнительный канал продаж<br>для вашего бизнеса.</p>
                <div class="button">
                    <a onclick="yaCounter31773131.reachGoal('zayavka_partner');" href="mailto:aleksandr-direktov@yandex.ru" class="btn more_btn btn-primary">Оставить заявку</a>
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
                        <p class="small">Мы пересылаем его вам<br> через нашу систему<br> управления, либо по SMS или через бота telegram/whatspapp</p>
                    </div>
                    <div class="card_three">
                        <p class="small">Вы готовите заказ,<br> доставляете и выдаете его после оплаты</p>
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
                            <p>Нажимая на кнопку «Отправить», вы<br> соглашаетесь <a href="https://eatonline.ru/static-pages/privacy-web.php" target="_blank" class="">политикой обработки<br> персональных данных</a></p>
                        </div>
                    </form>
                </div>
                <div class="string4"></div>
            </div>
            <div class="block-four" id="block-five">
                <div class="head">
                    <p class="big">Варианты размещения с нами</p>
                </div>
                <div class="cards_three">
                    <div class="card">
                        Бесплатное размещение
                        <p class="small">Разместите ваш ресторан, кафе, пиццерию, суши-бар или любое другое заведение общественного питания бесплатно на сайте eatonline.ru и привлеките больше клиентов с нашей удобной и популярной платформой доставки еды!</p>
                    </div>
                    <div class="card">
                        Баннерное размещение
                        <p class="small">На сайте eatonline.com доступно баннерное размещение. Разместите свои рекламные баннеры на нашей платформе и привлеките внимание тысяч пользователей, которые ежедневно посещают наш сайт в поисках лучших заведений и вкусных блюд. Увеличьте видимость вашего бренда и стимулируйте рост вашего бизнеса с помощью эффективной баннерной рекламы на eatonline.com!</p>
                    </div>
                    <div class="card">
                        Поднятие и выделение кафе/ресторана
                        <p class="small">Владельцы ресторанов и кафе на сайте eatonline.ru могут воспользоваться возможностью поднятия и выделения своего заведения в списке. Это позволит вашему ресторану или кафе быть первыми в списке, увеличивая шансы привлечь больше клиентов и повысить узнаваемость бренда. Выделение и поднятие заведения делает его заметным и привлекательным для пользователей, что значительно увеличивает вероятность заказа именно в вашем кафе или ресторане на eatonline.ru!</p>
                    </div>
                </div>
                <div class="submitButton">
                    <a href="/lk/" class="registration_submit_active">Добавить ресторан бесплатно</a>
                </div>
                <div class="string4"></div>
            </div>
        </div>
    </div>
    <div class="content-mobile">
        <div class="block-wrap">
            <div class="HeadWrap">
                <p class="h1">Eatonline - это сервис заказа готовых блюд из кафе и ресторанов.</p>
                <p class="h2">Дополнительный канал продаж <br>для вашего бизнеса.</p>
            </div>
            <div class="wrapImg-ipad">
                <img class="fadeIn wow" data-wow-duration="1s" data-wow-delay="0.1s" src="img/ipad1_se.png" alt="ipad1_se">
            </div>
            <div class="buttonRequest">
                <a href="mailto:aleksandr-direktov@yandex.ru" onclick="yaCounter31773131.reachGoal('zayavka_partner');" class="btn more_btn btn-primary">Оставить заявку</a>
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
                    <p>Клиент делает заказ через сервис Eatonline</p>
                </div>
                <div class="lineTwo">
                    <img class="fadeIn wow" data-wow-duration="1.5s" data-wow-delay="0.2s" src="img/2.png" alt="2">
                    <p>Мы пересылаем его вам через <br>нашу систему управления, либо по SMS или специального бота whatsapp/telegram</p>
                </div>
                <div class="lineThree">
                    <img class="fadeIn wow" data-wow-duration="2s" data-wow-delay="0.3s" src="img/3.png" alt="3">
                    <p>Вы готовите заказ, доставляете и выдаете его после оплаты</p>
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
                        <input onclick="yaCounter31773131.reachGoal('zayavka_partner');" type="button" value="Отправить" name="registration" class="registration_submit_mobile js-submit-form" id="submit">
                    </div>
                    <div class="securityPolicy">
                        <p>Нажимая на кнопку «Отправить», вы<br> соглашаетесь <a href="https://eatonline.ru/static-pages/privacy-web.php"  target="_blank">политикой обработки<br> персональных данных.</a></p>
                    </div>
                </form>
            </div>
            <div class="string-mobile"></div>
            <div class="excell">
                <p class="h1">Варианты размещения с нами</p>
                <p class="excell-head">- Бесплатное размещение</p>
                <p class="excell-body">Разместите ваш ресторан, кафе, пиццерию, суши-бар или любое другое заведение общественного питания бесплатно на сайте eatonline.ru и привлеките больше клиентов с нашей удобной и популярной платформой доставки еды!</p>
                <p class="excell-head">- Баннерное размещение</p>
                <p class="excell-body">На сайте eatonline.com доступно баннерное размещение. Разместите свои рекламные баннеры на нашей платформе и привлеките внимание тысяч пользователей, которые ежедневно посещают наш сайт в поисках лучших заведений и вкусных блюд. Увеличьте видимость вашего бренда и стимулируйте рост вашего бизнеса с помощью эффективной баннерной рекламы на eatonline.com!</p>
                <p class="excell-head">- Поднятие и выделение кафе/ресторана</p>
                <p class="excell-body">Владельцы ресторанов и кафе на сайте eatonline.ru могут воспользоваться возможностью поднятия и выделения своего заведения в списке. Это позволит вашему ресторану или кафе быть первыми в списке, увеличивая шансы привлечь больше клиентов и повысить узнаваемость бренда. Выделение и поднятие заведения делает его заметным и привлекательным для пользователей, что значительно увеличивает вероятность заказа именно в вашем кафе или ресторане на eatonline.ru!</p>
            </div>
            <div class="buttonRequest">
                <a href="/lk/" class="btn more_btn btn-primary">Добавить ресторан бесплатно</a>
            </div>
        </div>
        <div class="string4"></div>
    </div>
    <div class="block-info">
        <select class="block-info__list">
            <option selected disabled>ООО "ИНТЕРНЕТ СЕРВИС"</option>
            <option disabled>ИНН: 0273926506</option>
            <option disabled>ОГРН: 1190280022580</option>
            <option disabled>КПП: 027301001</option>
            <option disabled>Счёт: (&#8381) 40702810214500017265</option>
            <option disabled>Банк получателя: </option>
            <option disabled>Город Москва</option>
            <option disabled>БИК 044525999</option>
            <option disabled>Корр. счёт 30101810845250000999</option>
            <option disabled>450900 Республика Башкортостан г.Уфа территория Заречное д.71</option>
            <option disabled>admin@eatonline.ru</option>
        </select>
    </div>
</div>
<script src="js/main.js"></script>
<script src="/js/wow.min.js"></script>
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
<? require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'); ?>