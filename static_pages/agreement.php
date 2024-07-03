<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
/**
 * @var $APPLICATION
 */
$APPLICATION->SetTitle('Пользовательское соглашение - EATonline.ru');
$APPLICATION->SetPageProperty("title", 'Пользовательское соглашение');
$APPLICATION->SetPageProperty("description", 'Пользовательское соглашение - EATonline.ru');?>
<div class="text-content">
<?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/agreement.php"), false);?>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>