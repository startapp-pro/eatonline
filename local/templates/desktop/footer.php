<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

    </div>
    </div>
    <!-- content-->
    <!-- footer-->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-3 footer-about">
                    <?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/about.php"), false);?>
                    <?$APPLICATION->IncludeComponent(
                    	"bitrix:system.auth.form", 
                    	"indoor", 
                    	array(
                    		"REGISTER_URL" => SITE_DIR."auth/",
                    		"PROFILE_URL" => SITE_DIR.$profilePage,
                    		"SHOW_ERRORS" => "N",
                    		"COMPONENT_TEMPLATE" => "indoor",
                    		"FORGOT_PASSWORD_URL" => ""
                    	),
                    	false
                    );?>
                </div>
                <div class="col-md-3 footer-mobile">
                    <?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/mobile.php"), false);?>
                </div>
                <div class="col-md-3 footer-basic">
                    <?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/basic.php"), false);?>
                </div>
                <div class="col-md-3 footer-contacts footer-social">
                    <?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/contacts.php"), false);?>
                </div>
            </div>
        </div>
    </footer>
    </div>
    <!-- footer-->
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
    <script src="https://api-maps.yandex.ru/2.1/?apikey=dbeee137-f1da-4ad4-85b6-9056f9062283&lang=ru_RU"></script>
    <!--script src="<?//=SITE_TEMPLATE_PATH?>/js/jquery.maskedinput.js"></script-->
    <script src="<?=SITE_TEMPLATE_PATH?>/js/jquery.magnific-popup.min.js"></script>
    <script src="<?=SITE_TEMPLATE_PATH?>/js/jquery.cookie.js"></script>
    <script src="<?=SITE_TEMPLATE_PATH?>/js/numbered.js"></script>
    <script src="<?=SITE_TEMPLATE_PATH?>/js/main.js"></script>
    <?checkBanners();?>
</body>
</html>