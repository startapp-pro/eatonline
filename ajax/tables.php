<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
CModule::IncludeModule("sale");
CModule::IncludeModule("catalog");

$strSql = "SELECT * FROM b_iblock_element WHERE ID = ".htmlspecialcharsbx($_REQUEST["table"]);
$res = $DB->Query($strSql);
$arElement = $res->GetNext();

if (($arElement["ACTIVE"] == "Y") && ($arElement["IBLOCK_ID"] == "10")) {
$tName = $arElement["NAME"];
$tImage = CFile::GetPath($arElement["DETAIL_PICTURE"]);

$priceArr = CPrice::GetBasePrice($_REQUEST["table"]);
$tPrice = floor($priceArr["PRICE"]);

}
?>

<div class="table-popover">
	<h2><?=$tName?></h2>
	<h2 class="price"><?=$tPrice?> руб.</h2>
	<img src="<?=$tImage?>">
	<a class="catalog-item-buy table" 
		<?if ($_REQUEST["mob"]) echo "data-id=\"".htmlspecialcharsbx($_REQUEST["table"])."\"";?> 
		rel="nofollow" 
		<?if (!$_REQUEST["mob"]) echo "onclick=\"addBasketItem(event, ".htmlspecialcharsbx($_REQUEST["table"]).")\"";?>>Забронировать</a>
</div>





