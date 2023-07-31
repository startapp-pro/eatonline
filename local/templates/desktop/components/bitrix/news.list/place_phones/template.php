<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$this->setFrameMode(true);
$cou = 0;
?>

<?$arFilter = Array(">=DATE_INSERT" => date($DB->DateFormatToPHP(CSite::GetDateFormat("SHORT")), mktime(0, 0, 0, date("n"), date("j"), date("Y"))));
$db_sales = CSaleOrder::GetList(array("DATE_INSERT" => "ASC"), $arFilter, false, false, array("ID"));
while ($ar_sales = $db_sales->Fetch()) {
   $lastID = $ar_sales["ID"];
}
$db_props = CSaleOrderPropsValue::GetOrderProps($lastID);
while ($arProps = $db_props->Fetch()) 
	if ($arProps["CODE"] == 'PLACE'){$lastPlace = $arProps['VALUE'];}?>


<?foreach($arResult["ITEMS"] as $arItem) {?>
	<?
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

	$place["name"] = $arItem["NAME"];
	$place["phone"] = $arItem["PROPERTIES"]["PLACE_ADMIN_PHONES"]["VALUE"];
	$place["del_phone"] = $arItem["PROPERTIES"]["PLACE_COURIER_PHONE"]["VALUE"];
	$place["email"] = $arItem["PROPERTIES"]["PLACE_ADMIN_EMAIL"]["VALUE"];
	$place["dop_phones"] = $arItem["PROPERTIES"]["PLACE_DOP_PHONES"]["VALUE"];
	$place["whose_del"] = $arItem["PROPERTIES"]["PLACE_WHOSE_DELIVERY"]["VALUE"];
	
	$cities[$arItem["IBLOCK_SECTION_ID"]][] = $place;
	$cities[$arItem["IBLOCK_SECTION_ID"]]["city"] = $arItem["IBLOCK_SECTION_ID"];
	$cou++;
}?>



<table class="place-phones-list">
	<tbody>
	<?foreach($cities as $city) {?>
		<tr class="city-row">
			<td><b><?=cityName($city["city"])?></b></td>
			<td><b>Телефон заведения:</b></td>
			<td><b>Чья доставка:</b></td>
			<td><b>Телефон курьера:</b></td>
			<td><b>Доп. телефоны:</b></td>
			<td><b>E-mail:</b></td>
		</tr>
		<?foreach($city as $place) {
			if (is_array($place)/* && $place["phone"]*/) {?>
			<tr class="<?if ($place["name"] == $lastPlace) echo "last";?>">
				<td><?=$place["name"]?></td>
				<td><?echo ($place["phone"]) ? "+".$place["phone"] : ""?></td>
				<td><?=$place["whose_del"]?></td>
				<td>
					<?if ($place["del_phone"]) {?>
						<?="+".$place["del_phone"]?>
						<?if ($place["del_phone"] == "79628511000") echo " - Рустам"?>
						<?if ($place["del_phone"] == "79886727997") echo " - Кенгуру"?>
						<?if ($place["del_phone"] == "79189794864") echo " - Тагир"?>
					<?}?>
				</td>
				<td><?=$place["dop_phones"]?></td>
				<td><?=$place["email"]?></td>
			</tr>
			<?}?>
		<?}?>
		<tr class="sep">
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
		</tr>
	<?}?>
	</tbody>
</table>

