<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
setPageTitle("Пользовательское соглашение");?>
<div class="text-content">
<?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/agreement.php"), false);?>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>