<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
setPageTitle("О нас");
$APPLICATION->SetPageProperty("nav_title", "EATonline - единая служба заказа и доставки еды");
$APPLICATION->SetPageProperty("background_image", true);
$APPLICATION->SetPageProperty("hide_navbar", true);
$APPLICATION->SetPageProperty("data_page", "about-us");
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_after.php");

setcookie("offer_app", true, time()+3600 * 24 * 31);
?>

<div class="content-block">
	<img class="logo" src="/include/img_mob/logo.png">
	<div class="text-center tagline">Единая служба заказа и доставки еды<br/> в кафе и ресторанах</div>
</div>

<div class="content-block">
	<p>
		<a href="https://itunes.apple.com/us/app/eatonine/id982213880" class="button button-big button-block button-fill button-social button-apple item-link external">
			<i class="fa fa-fw fa-lg fa-apple"></i>
			<span>Загрузить с AppStore</span>
		</a>
	</p>
	<p>
		<a href="https://play.google.com/store/apps/details?id=biz.ibschool.eatonl" class="button button-big button-block button-fill button-social button-android item-link external">
			<i class="fa fa-fw fa-lg fa-android"></i>
			<span>Загрузить с Google Play
			</span>
		</a>
	</p>
	<p>
		<a href="http://eatonline.ru/" class="button button-big button-block button-fill button-social item-link external">
			<i class="fa fa-fw fa-lg fa-mobile"></i>
			<span>Мобильная версия</span>
		</a>
	</p>
</div>

<div class="content-block text-center">
	<?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/about_mob.php"), false);?>
</div>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>