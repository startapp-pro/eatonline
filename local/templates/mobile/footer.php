<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
		</div>
		<!-- End: Page Content -->
		
		<?if ($APPLICATION->GetPageProperty("show_tabs")) {?>
		<!-- Begin: Tabbar -->
		<div class="toolbar toolbar-bottom">
			<div class="toolbar-inner">
				<a href="/mob/actions.php" class="button button-tab<?
					if ($APPLICATION->GetPageProperty("current_tab") == "actions") echo " active"; 
					if (count($GLOBALS["all_actions"]) == 0) echo " disabled";?>">
					<img src="/include/img_mob/it_bill.png" width="24"/>
					<p><?=GetMessage("TAB_BILL")?></p>
				</a>
				<a href="/mob/" class="button button-tab<?if ($APPLICATION->GetPageProperty("current_tab") == "places") echo " active"?>">
					<img src="/include/img_mob/it_places.png" width="24"/>
					<p><?=GetMessage("TAB_PLACES")?></p>
				</a>
				<a href="/mob/dishes.php" class="button button-tab<?if ($APPLICATION->GetPageProperty("current_tab") == "dishes") echo " active"?>">
					<img src="/include/img_mob/it_dishes.png" width="24"/>
					<p><?=GetMessage("TAB_DISHES")?></p>
				</a>
				<?
				$favouritePlaces = json_decode($_COOKIE["favourite_places_".$GLOBALS["CURRENT_CITY"]]);
				$favouriteDishes = json_decode($_COOKIE["favourite_dishes_".$GLOBALS["CURRENT_CITY"]]);
				$favouritesCount = count($favouritePlaces) + count($favouriteDishes);
				?>
				<a href="/mob/favourites.php" id="favourites-tab" class="button button-tab<?
					if ($APPLICATION->GetPageProperty("current_tab") == "favourites") echo " active";
					if ($favouritesCount == 0) echo " disabled";?>">
					<img src="/include/img_mob/it_favourites.png" width="24"/>
					<p><?=GetMessage("TAB_FAV")?></p>
				</a>
			</div>
		</div>
		<!-- End: Tabbar -->
		<?}?>
		
		<?if ($APPLICATION->GetPageProperty("data_page") == "checkout" || $APPLICATION->GetPageProperty("data_page") == "orders") {?>
		<!-- Begin: Popup -->
		<div class="popup tablet-fullscreen popup-zones">
			<div class="toolbar navbar">
				<div class="toolbar-inner">
					<div class="left"></div>
					<div class="center"><?=GetMessage("PLACE_ZONES")?></div>
					<div class="right">
						<a href="#" class="link close-popup">
						<i class="material-icons">clear</i>
					</a>
					</div>
				</div>
			</div>
			<div class="content-block" id="map">
			</div>
		</div>
		<!-- End: Popup -->
		<?}?>
				
		<?if ($APPLICATION->GetPageProperty("address_entering")) {?>
		<!-- Begin: Popup -->
		<div class="popup tablet-fullscreen popup-zones">
			<div class="toolbar navbar">
				<div class="toolbar-inner">
					<div class="left"></div>
					<div class="center"><?=GetMessage("SET_ADDRESS")?></div>
					<div class="right">
						<a href="#" class="link close-popup">
						<i class="material-icons">clear</i>
					</a>
					</div>
				</div>
			</div>
			<div class="page-content zones">
				<!--div class="content-block-title"><?//=GetMessage("DELIVERY_ADDRESS")?></div-->
				<div class="list-block inputs-list">
					<ul>
						<li class="align-top">
							<div class="item-content">
								<div class="row">
									<div class="item-inner not-empty-state">
										<div class="item-input item-input-field not-empty-state">
											<input id="enter-address" type="text" name="street" value="">
										</div>
									</div>
								</div>
							</div>
						</li>
					</ul>
				</div>
			
				<div class="list-block geocomplete-details">
					<ul>
						<li>
							<div class="item-content delivery-price">
								<div class="item-inner">
									<div class="item-title"><?=GetMessage("DELIVERY_PRICE")?>
										<div class="delivery-zone"><?=GetMessage("DELIVERY_ZONE_UNKNOWN")?></div>
									</div>
								</div>
							</div>
						</li>
					</ul>
				</div>
				
				<div class="map-wrapper embed embed-3-2">
					<div id="zonesmap" class="map embed-content"></div>
				</div>
				
				<div class="item-content">
					<div class="item-inner">
						<a id="zone-submit" class="button button-fill button-raised">OK</a>
					</div>
				</div>
			</div>
		</div>
		<!-- End: Popup -->
		<?}?>
		
	</div>
</div>
</div>
</div>

<!-- Yandex.Metrika informer -->
<a href="https://metrika.yandex.ru/stat/?id=31773131&amp;from=informer" target="_blank" rel="nofollow" id="yametrika">
	<img src="https://informer.yandex.ru/informer/31773131/3_0_C54141FF_A52121FF_1_pageviews" style="width:88px; height:31px; border:0;" alt="€ндекс.метрика" title="€ндекс.метрика: данные за сегодн€ (просмотры, визиты и уникальные посетители)" class="ym-advanced-informer" data-cid="31773131" data-lang="ru" />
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
<?
    $session = \Bitrix\Main\Application::getInstance()->getSession();
    if ($session->has('successPayment')) :
?>
    <script type="text/javascript">
        <? if ($session->get('successPayment')) : ?>
            alert('ќплата прошла успешно!');
        <? else: ?>
            alert('ќшибка проведени€ платежа!');
        <? endif; ?>
    </script>
<? endif; ?>
<!-- Begin: Scripts -->

<?//if ($APPLICATION->GetPageProperty("data_page") != "orders") {?>
<script src="https://api-maps.yandex.ru/2.1.72/?apikey=dbeee137-f1da-4ad4-85b6-9056f9062283&lang=ru_RU&amp;coordorder=longlat" type="text/javascript"></script>
<?///}?>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/jquery/jquery-2.2.4.min.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/jquery/jquery.xdomainrequest.min.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/suggestions/jquery.suggestions.min.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/jquery/jquery.cookie.js"></script>
<!--script type="text/javascript" src="<?//=SITE_TEMPLATE_PATH?>/assets/vendor/jquery/jquery.maskedinput.js"></script-->
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/framework7/js/framework7.min.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/framework7-plugins/keypad/framework7.keypad.min.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/framework7-plugins/indexed-list/framework7.indexed-list.min.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/framework7-plugins/toast/toast.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/framework7-plugins/tour-guide/tour-guide.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/gmaps/gmaps.min.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/jquery-validation/jquery.validate.min.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/jquery-validation/additional-methods.min.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/pattern-lock/patternLock.min.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/rateyo/jquery.rateyo.min.js"></script>		
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/snazzy-maps/snazzy-maps.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/tooltipster/js/tooltipster.bundle.min.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/vivus/vivus.min.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/geocomplete/jquery.geocomplete.min.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/custom/js/bootstrap-waterfall.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/custom/js/init.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/custom/js/numbered.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/vendor/nectar/nectar.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/custom/js/components.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/custom/js/pages.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/custom/js/orders.js"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/assets/custom/js/themes.js"></script>

<script type="text/javascript">
	'use strict';

	(function() {
		myApp.init();
	})();
</script>
<!-- End: Scripts -->
</body>
</html>