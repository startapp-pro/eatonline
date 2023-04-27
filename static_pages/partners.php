<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
setPageTitle("Информация для партнеров");?>
<div class="text-content">
<?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/for_partners.php"), false);?>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>