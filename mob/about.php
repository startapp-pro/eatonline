<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
setPageTitle("О нас");
$APPLICATION->SetPageProperty("nav_title", "О нас");
$APPLICATION->SetPageProperty("background_image", true);
$APPLICATION->SetPageProperty("data_page", "about-us");
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_after.php");?>

<div class="content-block">
	<img class="logo" src="/include/img_mob/logo.png">
	<div class="text-center tagline">Единая служба заказа и доставки еды <br/>в кафе и ресторанах</div>
</div>

<div class="content-block text-center">
	<p>Мы в социальных сетях:</p>
	<a href="http://vk.com/eatonline" target="_blank" class="external tooltipstered">
		<span class="fa-2x fa-stack tooltipstered">
			<span class="fa fa-circle fa-stack-2x color-vk"></span>
			<span class="fa fa-vk fa-stack-1x fa-inverse"></span>
		</span>
	</a>
	<a href="http://instagram.com/eatonline.ru" target="_blank" class="external tooltipstered">
		<span class="fa-2x fa-stack tooltipstered">
			<span class="fa fa-circle fa-stack-2x color-instagram"></span>
			<span class="fa fa-instagram fa-stack-1x fa-inverse"></span>
		</span>
	</a>
	<a href="https://www.facebook.com/eatonline.ru" target="_blank" class="external tooltipstered">
		<span class="fa-2x fa-stack tooltipstered">
			<span class="fa fa-circle fa-stack-2x color-facebook"></span>
			<span class="fa fa-facebook fa-stack-1x fa-inverse"></span>
		</span>
	</a>
</div>

<div class="content-block">
	<?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/about_page.php"), false);?>
</div>
<br/>
<div class="content-block text-center">
	<?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/about_mob.php"), false);?>
</div>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>