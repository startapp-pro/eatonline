<? require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
/**
 * @var $USER
 * @var $APPLICATION
 */

use Bitrix\Main\Page\Asset;

$APPLICATION->setPageProperty('title', '<meta name="title">Станьте партнером EatOnline - Присоединяйтесь к нам сегодня</meta>');
Asset::getInstance()->addString('<meta name="title">Станьте партнером EatOnline - Присоединяйтесь к нам сегодня</meta>');
Asset::getInstance()->addString('<link rel="apple-touch-icon" href="'.SITE_TEMPLATE_PATH.'/img/favicon/apple-touch-icon.png">');
Asset::getInstance()->addString('<link rel="apple-touch-icon" sizes="72x72" href="'.SITE_TEMPLATE_PATH.'/img/favicon/apple-touch-icon-72x72.png">');
Asset::getInstance()->addString('<link rel="apple-touch-icon" sizes="114x114" href="'.SITE_TEMPLATE_PATH.'/img/favicon/apple-touch-icon-114x114.png">');
Asset::getInstance()->addString('<meta http-equiv="X-UA-Compatible" content="IE=edge"><meta name="viewport" content="width=device-width, initial-scale=1.0">');
Asset::getInstance()->addString('<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">');
$APPLICATION->SetAdditionalCSS('/about/css/animate.css');
$APPLICATION->SetAdditionalCSS('/about/css/main.css');
?>
    <div class="containers">
        <div class="contents">
            <div class="block-one">
                <div class="block-one_left">
                    <p class="p1">Сотни ресторанов с доставкой<br> в вашем смартфоне.</p>
                    <p class="p2">Заказывайте еду в приложении или на сайте</p>
                    <p class="p2_mobile">Заказывайте еду на сайте<br><span class="ws"> или в приложении</span></p>
                    <div class="block-one_left_mobile_se">
                        <img class="fadeIn wow" data-wow-duration="1s" data-wow-delay="0.1s" src="img/phone1.png" alt="phone1">
                    </div>
                    <div class="block-one_left_mobile_8p">
                        <img class="fadeIn wow" data-wow-duration="1s" data-wow-delay="0.1s" src="img/phone1.png" alt="phone1">
                    </div>
                    <a class="app_store" href="https://itunes.apple.com/us/app/eatonine/id982213880"><img src="/local/templates/adaptive/img/appStore.svg" alt="app_store"></a>
                    <a class="app_store" href="https://play.google.com/store/apps/details?id=biz.ibschool.eatonl"><img src="/local/templates/adaptive/img/googleMarket.svg" alt="google_play"></a>
                    <p class="lh"><a class="p3" href="https://eatonline.ru/">Открыть без приложения</a></p>
                    <p class="lh_mobile">Сервис доступен на iOS<br>и<a class="p3" href="/"> на компьютере</a></p>
                </div>
                <div class="block-one_right">
                    <img class="fadeIn wow" data-wow-duration="1s" data-wow-delay="0.1s" src="img/phone1.png" alt="phone1">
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
                                <p class="body"> Выберите лучший<br> ресторан и добавьте<br> любимые блюда в корзину.</p>
                            </div>
                            <div class="card_two">
                                <i class="fas fa-utensils"></i>
                                <a class="a_mobile_two" href="">Листайте</a>
                                <p class="head">Оформите заказ</p>
                                <p class="body">Получите подтверждение онлайн или по телефону.</p>
                            </div>
                            <div class="card_three">
                                <i class="fas fa-business-time"></i>
                                <a class="a_mobile_three" href="">Листайте</a>
                                <p class="head">Получите еду</p>
                                <p class="body">Дождитесь доставку или заберите ваши блюда на самовывоз, как только они будут готовы.</p>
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
                    <div class="block-three_content flex">
                        <div class="block-three_content_left">
                            <p class="bold">Открывай новое</p>
                            <p class="norm">Вы сами выбираете, где поесть. Захватить с собой<br> перекус во время прогулки, обед на работу или<br> ужин по пути домой — Eatonline найдет тысячи<br> вариантов по любому поводу и на любой вкус.</p>
                            <p class="bold">Без проблем</p>
                            <p class="norm">Мы ценим наших пользователей. Ваши данные<br> хранятся в зашифрованном виде, а если будут<br> проблемы с заказом — мы быстро разберемся.</p>
                            <div class="img-wrap">
                                <img class="fadeIn wow" src="img/phone2.png" alt="phone2">
                            </div>
                        </div>
                        <div class="block-three_content_right">
                            <p class="bold_quest">Часто задаваемые вопросы</p>
                            <div class="wrap1">
                                <p class="norm1"> Какие способы оплаты доступны при заказе доставки еды?</p>
                                <p class="ital1">Способы оплаты при заказе доставки еды могут различаться в зависимости от ресторана или службы доставки. Обычно доступны следующие способы оплаты: оплата наличными курьеру при получении заказа, оплата банковской картой онлайн при оформлении заказа или курьеру с использованием платежного терминала-кассы.</p>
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
                                    <p class="norm1"> Какие способы оплаты доступны при заказе доставки еды?</p>
                                    <p class="ital1">Способы оплаты при заказе доставки еды могут различаться в зависимости от ресторана или службы доставки. Обычно доступны следующие способы оплаты: оплата наличными курьеру при получении заказа, оплата банковской картой онлайн при оформлении заказа или курьеру с использованием платежного терминала-кассы.</p>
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
                                <img class="fadeIn wow" data-wow-duration="1s" data-wow-delay="0.1s" src="img/phone2.png" alt="phone2">
                            </div>
                            <div class="img-wrap_8p">
                                <img class="fadeIn wow" data-wow-duration="1s" data-wow-delay="0.1s" src="img/phone2.png" alt="phone2">
                            </div>
                            <div class="string_mobile"></div>
                        </div>
                    </div>
                </div>
                <div class="string3"></div>
            </div>
        </div>
    </div>
<script src="/js/cosget.js"></script>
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