<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
setPageTitle("Пользовательское соглашение");
$APPLICATION->SetPageProperty("nav_title", "Пользовательское соглашение");
$APPLICATION->SetPageProperty("data_page", "about-us");
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_after.php");?>

<div class="content-block text-content">
	<?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/agreement.php"), false);?>
</div>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>