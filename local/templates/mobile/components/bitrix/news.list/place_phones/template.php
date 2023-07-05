<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$this->setFrameMode(true);
$count = 0;

CModule::IncludeModule('sale');
$arFilter = Array(">=DATE_INSERT" => date($DB->DateFormatToPHP(CSite::GetDateFormat("SHORT")), mktime(0, 0, 0, date("n"), date("j"), date("Y"))));
$db_sales = CSaleOrder::GetList(array("DATE_INSERT" => "ASC"), $arFilter, false, false, array("ID"));
while ($ar_sales = $db_sales->Fetch()) {
   $lastID = $ar_sales["ID"];
}
$db_props = CSaleOrderPropsValue::GetOrderProps($lastID);
while ($arProps = $db_props->Fetch()) 
if ($arProps["CODE"] == 'PLACE'){
	$lastPlace = $arProps['VALUE'];
}

?>

<?foreach($arResult["ITEMS"] as $arItem) {?>
	<?
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

	$place["name"] = $arItem["NAME"];
	$place["logo"] = cropImage($arItem["PROPERTIES"]["PLACE_LOGO"]["VALUE"], 60, 60) ;
	$place["phone"] = $arItem["PROPERTIES"]["PLACE_ADMIN_PHONES"]["VALUE"];
	$place["dop_phones"] = $arItem["PROPERTIES"]["PLACE_DOP_PHONES"]["VALUE"];
	$place["del_phone"] = $arItem["PROPERTIES"]["PLACE_COURIER_PHONE"]["VALUE"];
	$place["email"] = $arItem["PROPERTIES"]["PLACE_COURIER_PHONE"]["VALUE"];
	

	$cities[$arItem["IBLOCK_SECTION_ID"]][] = $place;
	$cities[$arItem["IBLOCK_SECTION_ID"]]["city"] = $arItem["IBLOCK_SECTION_ID"];
	$count++;
}?>

<div class="list-block indexed-list-block">
	<?foreach($cities as $city) {?>
	<div class="list-group">
		<ul>
			<li class="list-group-title"><?=cityName($city["city"])?></li>
			<?foreach($city as $place) {
				if (is_array($place)/* && $place["phone"]*/) {?>
				<li class="item-link<?if ($place["name"] == $lastPlace) echo " last";?>">
					<div class="item-content">
						<div class="item-media">
							<img src="<?=$place["logo"]?>" width="30">
						</div>
						<div class="item-inner">
							<div class="item-title"><?=$place["name"]?></div>
							<?if ($place["phone"]) {?>
							<a class="item-phone external" href="tel:<?="+".$place["phone"]?>"><?="+".$place["phone"]?></a>
							<?} else {?>
							<div class="item-phone external"><?=$place["dop_phones"]?></div>
							<?}?>
						</div>
					</div>
				</li>
				<?}?>
			<?}?>
		</ul>
	</div>
	<?}?>
</div>
