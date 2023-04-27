<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
setPageTitle("О нас");?>
<div class="text-content">
<?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/about_page.php"), false);?>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>