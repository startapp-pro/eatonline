<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
$APPLICATION->SetPageProperty("maps_api", true);
$APPLICATION->SetPageProperty("data_page", "place");
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_after.php");?>

<?

dump($_SESSION['SOURCE']);
?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
