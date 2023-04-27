<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
setPageTitle("Êýøáýê îò EATonline");?>
<div class="text-content">
<?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/cashback.php"), false);?>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>