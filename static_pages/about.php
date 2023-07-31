<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
/**
 * @var $APPLICATION
 */
$APPLICATION->SetTitle('О нас - EATonline.ru');
$APPLICATION->SetPageProperty("title", 'О нас');
$APPLICATION->SetPageProperty("description", 'О нас - EATonline.ru');?>
<div class="text-content">
<?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/about_page.php"), false);?>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>