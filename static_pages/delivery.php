<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
setPageTitle("Доставка и оплата");?>
<div class="text-content">
<?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/delivery.php"), false);?>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>