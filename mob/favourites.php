<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
setPageTitle("Избранное");
$APPLICATION->SetPageProperty("nav_title", "EATonline");
$APPLICATION->SetPageProperty("content_class", "favourites");
$APPLICATION->SetPageProperty("show_tabs", true);
$APPLICATION->SetPageProperty("current_tab", "favourites");
$APPLICATION->SetPageProperty("show_basket", true);
$APPLICATION->SetPageProperty("main_page", true);
$APPLICATION->SetPageProperty("data_page", "home");

$GLOBALS["CURRENT_CITY"] = currentCity();
$favouritePlaces = json_decode($_COOKIE["favourite_places_".$GLOBALS["CURRENT_CITY"]]);
$favouriteDishes = json_decode($_COOKIE["favourite_dishes_".$GLOBALS["CURRENT_CITY"]]);

$drawTabs = count($favouritePlaces) > 0 && count($favouriteDishes) > 0;

if ($drawTabs) {
	$tabs = Array();
	$tab1["title"] = "Заведения";
	$tab1["link"] = "tab-places";
	$tabs[] = $tab1;
	$tab2["title"] = "Блюда";
	$tab2["link"] = "tab-dishes";
	$tabs[] = $tab2;
	$APPLICATION->SetPageProperty("toolbar", $tabs);
}
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_after.php");?>

<?function drawPlacesList($places) {?>
	<div class="list-block places-list">
		<ul>
			<?foreach($places as $place) {
				
				$todayOutput = false;
				if ($place["outputs"]) {
					$todayOutput = checkOutputDays($place["outputs"]);
				}
				
				$LOGO = CFile::ResizeImageGet($place["INFO"]["PROPERTY_PLACE_LOGO_VALUE"], 
								Array('width'=>298, 'height'=>264), 
								BX_RESIZE_IMAGE_EXACT, true);
				?>

				<?if (!$place["INFO"]["PROPERTY_PLACE_COMINGSOON_VALUE"]) {?>

					<?$placeClosed = true;
					if (isPlaceOpened($place["INFO"]["PROPERTY_PLACE_OPEN_HOUR_VALUE"], 
									  $place["INFO"]["PROPERTY_PLACE_CLOSE_HOUR_VALUE"])) {
						$placeClosed = false;
					}?>	

					<li>
						<a href="/<?=$place["INFO"]["CODE"]?>" class="item-link">
							<div class="item-content<?
												if ($todayOutput) echo " output";
												if ($placeClosed && !$todayOutput) echo " closed";?>">
								<div class="item-inner">
									<div class="block-title">
										<span class="place-title"><?=trimCityName($place["INFO"]["NAME"])?></span>
										<span class="place-type"><?=implode("-", $place["types"]);?></span>
									</div>
									<div class="block-info block-minimal">
										<img src="/include/img_mob/pl_minimal.png">
										<span><?="Мин. заказ: ".round($place["INFO"]["PROPERTY_PLACE_MIN_ORDER_VALUE"])." р."?></span>
									</div>
									<div class="block-info block-time">
										<img src="/include/img_mob/pl_time.png">
										<span><?="Время доставки: ".$place["INFO"]["PROPERTY_PLACE_DELIVERY_TIME_VALUE"]?></span>
									</div>
									<!--div class="block-info block-kitchens">
										<img src="/include/img_mob/pl_kitchens.png">
										<span><?//=implode(", ", $place["kitchens"]);?></span>
									</div-->
									
									<?$payment = "Наличными";
									if ($place["INFO"]["PROPERTY_PLACE_COURIER_CARD_VALUE"]) {
										$payment .= " / картой курьеру";
									}
									if ($place["INFO"]["PROPERTY_PLACE_SBER_ONLINE_VALUE"]) {
										$payment .= " / сбербанк онлайн";
									}
									?>
									<div class="block-info block-payment">
										<img src="/include/img_mob/pl_payment.png">
										<span><?=$payment?></span>
									</div>
									
									<div class="block-info block-delivery">
										<img src="/include/img_mob/pl_delivery.png">
										<span>Стоимость доставки: 
										<?if ($place["INFO"]["PROPERTY_PLACE_DELIVERY_PRICE_VALUE"] > 0) {?>
											<?=round($place["INFO"]["PROPERTY_PLACE_DELIVERY_PRICE_VALUE"])?> р.
										<?} else { ?>
											БЕСПЛАТНО<?if ($place["INFO"]["PROPERTY_PLACE_FREE_DELIVERY_FROM_VALUE"]) 
													echo ", при заказе от ".round($place["INFO"]["PROPERTY_PLACE_FREE_DELIVERY_FROM_VALUE"])." р."?>
										<?}?></span>
									</div>
									
									<div class="block-logo" style="background-image: url('<?=$LOGO["src"]?>');"></div>
									
									<?if ($GLOBALS["all_actions"][$place["INFO"]["ID"]]["type"] == "33") {?>
									<div class="actions-marker action"></div>
									<?}?>
									
									<?if ($GLOBALS["all_actions"][$place["INFO"]["ID"]]["type"] == "34") {?>
									<div class="actions-marker sale"></div>
									<?}?>
									
									<?if ($GLOBALS["all_actions"][$place["INFO"]["ID"]]["type"] == "62") {?>
									<div class="actions-marker news"></div>
									<?}?>

								</div>
								
								<div class="block-output">Сегодня<br/>выходной</div>
								
								<?if ($placeClosed && !$todayOutput) {
									$hoursForOpen = $place["INFO"]["PROPERTY_PLACE_OPEN_HOUR_VALUE"] + 23 - date("G");
									if ($hoursForOpen > 23) $hoursForOpen-=24;
									?>
									<div class="block-closed">
										<? if ($hoursForOpen > 0) 
											echo "До открытия</br> ".$hoursForOpen."ч. ".(60 - date("i"))."мин.";
										else 
											echo "До открытия</br> ".(60 - date("i"))."мин.";
										?>
									</div>
								<?}?>
							</div>
						</a>
						<div class="block-favourite active" data-id="<?=$place["INFO"]["ID"]?>"></div>
					</li>
				<?}?>
			<?}?>
		</ul>
	</div>
	
<?}?>


<?function drawDishesList($dishes) {?>
	<div class="list-block dishes-list">
		<ul>
			<?foreach($dishes as $dish) {?>
				<li>
					<?$IMAGE = CFile::ResizeImageGet($dish["DETAIL_PICTURE"], 
								Array('width'=>146, 'height'=>130), 
								BX_RESIZE_IMAGE_EXACT, true);
								
					$weightUnits = GetMessage("GRAM");
					if ($dish["PROPERTY_DISH_BY_UNITS_VALUE"]) {
						$weightUnits = $dish["PROPERTY_DISH_BY_UNITS_VALUE"];
					}
					?>
					<a href="/<?=$dish["PROPERTY_DISH_PLACE_CODE"]?>" class="item-link">
						<div class="item-content">
							<div class="item-inner">
								<div class="block-logo">
									<img src="<?=$IMAGE["src"]?>">
								</div>
								<div class="block-info">
									<div class="block-title"><?=$dish["NAME"]?></div>
									<div class="block-place"><?=trimCityName($dish["PROPERTY_DISH_PLACE_NAME"])?></div>
									<div class="block-weight"><?=$dish["CATALOG_WEIGHT"]." ".$weightUnits?></div>
									<div class="block-price"><?=substr($dish["CATALOG_PRICE_1"], 0, -3);?> р.</div>
								</div>
							</div>
						</div>
					</a>
					<div class="block-favourite active" data-id="<?=$dish["ID"]?>"></div>
				</li>
			<?}?>
		</ul>
	</div>
<?}?>


<?if ($drawTabs) {?>
<div class="tabs">
	<div id="tab-places" class="tab active">
<?}?>
	<?if (count($favouritePlaces) > 0) {
		$places = array();
		$arrFilter = array(
			'IBLOCK_ID' => 5,
			'ID' => $favouritePlaces,
			'ACTIVE' => 'Y',
		);
		$arrProperties = array(
			"ID",
			"CODE",
			"NAME",
			"PROPERTY_PLACE_LOGO",
			"PROPERTY_PLACE_TYPE",
			"PROPERTY_PLACE_WORK_TIME_TEXT",
			"PROPERTY_PLACE_KITCHENS",
			"PROPERTY_PLACE_DELIVERY_PRICE",
			"PROPERTY_PLACE_FREE_DELIVERY_FROM",
			"PROPERTY_PLACE_COMINGSOON",
			"PROPERTY_PLACE_OPEN_HOUR",
			"PROPERTY_PLACE_CLOSE_HOUR",
			"PROPERTY_PLACE_OUTPUTS",
			"PROPERTY_PLACE_COURIER_CARD",
			"PROPERTY_PLACE_SBER_ONLINE",
			"PROPERTY_PLACE_DELIVERY_TIME",
			"PROPERTY_PLACE_MIN_ORDER"
		);
		
		$placeItems = CIBlockElement::GetList(Array("SORT"=>"rand"), $arrFilter, false, false, $arrProperties);
		while($ob = $placeItems->GetNextElement()) {
			$place = $ob->GetFields();
			
			if (!in_array($place["PROPERTY_PLACE_TYPE_VALUE"], $places[$place["ID"]]["types"])) {
				$places[$place["ID"]]["types"][] = $place["PROPERTY_PLACE_TYPE_VALUE"];
			}
			$kitchenName = iblockNameByID($place["PROPERTY_PLACE_KITCHENS_VALUE"]);
			if (!in_array($kitchenName, $places[$place["ID"]]["kitchens"])) {
				$places[$place["ID"]]["kitchens"][] = $kitchenName;
			}
			
			if (!in_array($place["PROPERTY_PLACE_OUTPUTS_VALUE"], $places[$place["ID"]]["outputs"])) {
				$places[$place["ID"]]["outputs"][] = $place["PROPERTY_PLACE_OUTPUTS_VALUE"];
			}
			
			$places[$place["ID"]]["INFO"] = $place;
		}

		drawPlacesList($places);
	}?>
<?if ($drawTabs) {?>
	</div>
	<div id="tab-dishes" class="tab">
<?}?>
	<?if (count($favouriteDishes) > 0) {
		
		$dishes = array();
		$arrFilter = array(
			'IBLOCK_ID' => 4,
			'ID' => $favouriteDishes,
			'ACTIVE' => 'Y',
		);
		
		$arrProperties = array(
			"ID",
			"NAME",
			"DETAIL_PICTURE",
			"PROPERTY_DISH_PLACE.NAME",
			"PROPERTY_DISH_PLACE.CODE",
			"PROPERTY_DISH_BY_UNITS",
			"CATALOG_GROUP_1",
		);
		
		$dishItems = CIBlockElement::GetList(Array("SORT"=>"rand"), $arrFilter, false, false, $arrProperties);
		while($ob = $dishItems->GetNextElement()) {
			$dishes[] = $ob->GetFields();
		}
		drawDishesList($dishes);
	}?>
<?if ($drawTabs) {?>
	</div>
</div>
<?}?>



<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>