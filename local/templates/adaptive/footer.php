<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
    </main>
    <!-- content-->
    <? if (empty($_COOKIE['app-window-closed'])): ?>
    <div class="app-window<? if (CEnvironment::isDesktop()) echo ' visible' ?> js-app-window">
        <div class="app-window__container">
            <span class="close-popup app-window-close js-close-app-window"></span>
            <div class="app-window__content flex align-center justify-around">
                <div class="fpsmart__content">
                    <div class="app-window__title">Скачай мобильное приложение!</div>
                    <div class="app-window__text">Получай промокоды, скидки <br>и акции раньше других!</div>
                </div>
                <p class="store-links">
                    <a rel="nofollow" href="https://itunes.apple.com/us/app/eatonine/id982213880">
                        <img src="<?= SITE_TEMPLATE_PATH ?>/img/appStore.svg" alt="" loading="lazy">
                    </a>
                    <a rel="nofollow" href="https://play.google.com/store/apps/details?id=is.ru.eatonline">
                        <img src="<?= SITE_TEMPLATE_PATH ?>/img/googleMarket.svg" alt="" loading="lazy">
                    </a>
                </p>
            </div>
        </div>
    </div>
    <? endif; ?>
    <div class="popup-window js-lets-buy-popup">
        <span class="close-popup"></span>
        <div class="popup__content">
            <span class="h2">Корзина пуста</span><br>
            <p>Выберите ресторан и блюда для заказа!</p><br>
            <div class="addition-product-row flex align-center justify-center">
                <div class="addition-product flex">
                    <a rel="nofollow" href="#" class="btn js-close-popup">ОК</a>
                </div>
            </div>
        </div>
    </div>
    <footer class="footer">
        <div class="footer__body">
            <div class="container">
                <div class="footer__main flex">
                    <div class="footer__main__item">
                        <div class="h3 font-700">Контакты</div>
                        <p>
                            Эл. почта:<br> <a rel="nofollow" href="mailto:admin@eatonline.ru">admin@eatonline.ru</a>
                        </p>
                    </div>
                    <div class="footer__main__item">
                        <div class="h3 font-700">Открыть франшизу</div>
                        <p>
                            <a rel="nofollow" href="mailto:admin@eatonline.ru">Оставить заявку</a>
                        </p>
                        <p>
                            <a rel="nofollow" href="<?= CEnvironment::getParam('fullFiteLink') ?>/lk/">Добавить ресторан бесплатно</a>
                        </p>
                    </div>
                    <div class="footer__main__item">
                        <div class="h3 font-700">Основное</div>
                        <p>
                            <a rel="author" href="<?= CEnvironment::getParam('fullSiteLink') ?>/about/">О нас</a>
                        </p>
                        <p>
                            <a rel="nofollow" href="<?= CEnvironment::getParam('fullSiteLink') ?>/status/">Что с моим заказом?</a>
                        </p>
                        <p>
                            <a rel="canonical" href="<?= CEnvironment::getParam('fullSiteLink') ?>/partner/">Информация для партнеров</a>
                        </p>
                    </div>
                    <div class="footer__main__item">
                        <div class="h3 font-700">Eatonline в приложении</div>
                        <p class="store-links">
                            <a rel="nofollow" href="https://itunes.apple.com/us/app/eatonine/id982213880">
                                <img src="<?= SITE_TEMPLATE_PATH ?>/img/appStore.svg" alt="" loading="lazy">
                            </a>
                            <a rel="nofollow" href="https://play.google.com/store/apps/details?id=is.ru.eatonline">
                                <img src="<?= SITE_TEMPLATE_PATH ?>/img/googleMarket.svg" alt="" loading="lazy">
                            </a>
                        </p>
                    </div>
                </div>
                <? if ($USER->isAuthorized()): ?>
                    <div class="footer__main__bottom">
                        <b><a rel="nofollow" href="<?= sprintf('%s/lk/', CEnvironment::getParam('fullSiteLink')) ?>">Личный кабинет</a></b><br><br>
                        <a rel="nofollow" class="js-logout" href="#">выход</a>
                    </div>
                <? else: ?>
                    <div class="footer__main__bottom">
                        <a rel="nofollow" class="js-login-form-open" href="#">Войти</a>
                    </div>
                <? endif; ?>
            </div>
        </div>
        <div class="footer__bottom">
            <div class="container flex align-center justify-between">
                <div class="footer__bottom__left">
                    ©2012-<?= date("Y") ?>, eatonline.ru<br> <a href="/static-pages/privacy-web.php" target="_blank">• Политика конфиденциальности</a> <a
                            rel="nofollow"
                            href="http://eatonline.ru/agreement" target="_blank">• Условия использования</a> <a
                            rel="nofollow" href="/static_pages/offer.html" target="_blank">• Публичная
                        оферта</a>
                </div>
                <div class="footer__bottom__right">
                    <a rel="nofollow" href="#" class="link">Показать больше</a>
                </div>
            </div>
        </div>
    </footer>
    <div id="overlay" class="hidden"></div>
    <div id="citySelector" class="popup-window">
        <div class="order-preloader js-order-preloader"></div>
    </div>
    <div class="popup-overlay js-overlay js-place-timeout-overlay js-order-delay-overlay"></div>
    <div class="mobile-preloader js-preloader"></div>
    <div class="js-top-cart-view">
    <? CCart::getInstance()->getView('popup'); ?>
    </div>
    </div>
    <!-- Yandex.Metrika informer -->
	<a href="https://metrika.yandex.ru/stat/?id=31773131&amp;from=informer" target="_blank" rel="nofollow" id="yametrika">
		<img src="https://informer.yandex.ru/informer/31773131/3_0_C54141FF_A52121FF_1_pageviews" style="width:88px; height:31px; border:0;" alt="яндекс.метрика" title="яндекс.метрика: данные за сегодня (просмотры, визиты и уникальные посетители)" class="ym-advanced-informer" data-cid="31773131" data-lang="ru" />
	</a>
	<!-- /Yandex.Metrika informer -->
	<!-- Yandex.Metrika counter -->
	<script type="text/javascript">
		(function(d, w, c) {
			(w[c] = w[c] || []).push(function() {
				try {
					w.yaCounter31773131 = new Ya.Metrika({
						id: 31773131,
						clickmap: true,
						trackLinks: true,
						accurateTrackBounce: true,
						webvisor: true
					});
				} catch (e) {}
			});
			var n = d.getElementsByTagName("script")[0],
				s = d.createElement("script"),
				f = function() {
					n.parentNode.insertBefore(s, n);
				};
			s.type = "text/javascript";
			s.async = true;
			s.src = "https://mc.yandex.ru/metrika/watch.js";
			if (w.opera == "[object Opera]") {
				d.addEventListener("DOMContentLoaded", f, false);
			} else {
				f();
			}
		})(document, window, "yandex_metrika_callbacks");
	</script> <noscript><div><img src="https://mc.yandex.ru/watch/31773131" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
	<!-- /Yandex.Metrika counter -->
    <script src="<?=SITE_TEMPLATE_PATH?>/js/jquery.magnific-popup.min.js"></script>
    <script src="<?=SITE_TEMPLATE_PATH?>/js/jquery.cookie.js"></script>
    <script src="<?=SITE_TEMPLATE_PATH?>/js/numbered.js"></script>
    <script src="<?=SITE_TEMPLATE_PATH?>/js/lazysizes.min.js" async></script>
    <?checkBanners();?>
    <? $APPLICATION->IncludeFile(SITE_TEMPLATE_PATH . '/img/svg-map.svg'); ?>
    <? $APPLICATION->includeComponent(
        'bitrix:system.auth.form',
        'modal',
        [
            // 'BACKURL' => $arResult['BACKURL'],
            // 'AUTH_FORGOT_PASSWORD_URL' => $arResult['AUTH_FORGOT_PASSWORD_URL'],
        ]
    ); ?>
</body>
</html>