<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$orderProperties = currentBasketProperties();
if (!$orderProperties["place"]) {
	header("Location: /"); 
	exit();
}
$placeName = trimCityName(getPlaceName($orderProperties["place"]));

setPageTitle("Корзина");
$APPLICATION->SetPageProperty("nav_title", $placeName." - корзина");
$APPLICATION->SetPageProperty("data_page", "basket");
$APPLICATION->SetPageProperty("show_clear_basket", true);

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_after.php");?>

<?$APPLICATION->IncludeComponent(
	"bitrix:sale.basket.basket.small",
	"basket",
	Array(
		"PATH_TO_BASKET" => "/personal/cart/",
		"PATH_TO_ORDER" => "/personal/order/"
	)
);?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>