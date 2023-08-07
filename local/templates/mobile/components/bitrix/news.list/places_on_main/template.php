<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$this->setFrameMode(true);
?>

<?function drawPlacesList($places, $service) {
	$favouritePlaces = json_decode($_COOKIE["favourite_places_".$GLOBALS["CURRENT_CITY"]]);?>
	<div class="list-block places-list">
		<ul>
			<?
			$placesCount = 0;
			foreach($places as $arItem):
			$todayOutput = false;
			if ($arItem["PROPERTIES"]["PLACE_OUTPUTS"]["VALUE"]) 
				$todayOutput = checkOutputDays($arItem["PROPERTIES"]["PLACE_OUTPUTS"]["VALUE"]);

			/*$showPlace = true;
			if ($_REQUEST["type"]) {
				$showPlace = false;
				if (numberOfDishes($arItem["ID"], $_REQUEST["type"]) > 0) $showPlace = true;
			}*/
			
			if (isPlacePremium($arItem["PROPERTIES"]["PREMIUM_FROM"]["VALUE"], $arItem["PROPERTIES"]["PREMIUM_FOR"]["VALUE"])) {
				//echo "premium";
			}
			
			$LOGO = CFile::ResizeImageGet($arItem["PROPERTIES"]["PLACE_LOGO"]["VALUE"], 
							Array('width'=>298, 'height'=>264), 
							BX_RESIZE_IMAGE_EXACT, true);
			?>

			<?if (!$arItem["PROPERTIES"]["PLACE_COMINGSOON"]["VALUE"]) {?>

				<?$placeClosed = true;
				if (isPlaceOpened($arItem["PROPERTIES"]["PLACE_OPEN_HOUR"]["VALUE"], 
								  $arItem["PROPERTIES"]["PLACE_CLOSE_HOUR"]["VALUE"])) {
					$placeClosed = false;
				}
				
				$placesCount++;
				?>	

				<li>
					<a href="/mob/<?=$arItem["CODE"]?>/" class="item-link">
						<div class="item-content<?
												if ($todayOutput) echo " output";
												if ($placeClosed && !$todayOutput) echo " closed";?>">
							<div class="item-inner">
								<div class="block-title">
									<span class="place-title"><?=trimCityName($arItem["NAME"])?></span>
									<span class="place-type"><?=implode("-", $arItem["PROPERTIES"]["PLACE_TYPE"]["VALUE"]);?></span>
								</div>
								<div class="block-info block-minimal">
									<img src="/include/img_mob/pl_minimal.png">
									<span><?="Мин. заказ: ".round($arItem["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"])." р."?></span>
								</div>
								<div class="block-info block-time">
									<img src="/include/img_mob/pl_time.png">
									<span><?="Время доставки: ".$arItem["PROPERTIES"]["PLACE_DELIVERY_TIME"]["VALUE"]?></span>
								</div>
								<!--div class="block-info block-kitchens">
									<img src="/include/img_mob/pl_kitchens.png">
									<span>
									<?//$kitch = $arItem["DISPLAY_PROPERTIES"]["PLACE_KITCHENS"]["DISPLAY_VALUE"];?>
									<?/*if (is_array($kitch)) {
										$str = implode(", ", $kitch);
									} else {
										$str = $kitch;
									}?>
									<?echo strip_tags($str);*/?>
									</span>
								</div-->
								
								<?$payment = "Наличными";
								if ($arItem["PROPERTIES"]["PLACE_COURIER_CARD"]["VALUE"]) {
									$payment .= " / картой курьеру";
								}
								if ($arItem["PROPERTIES"]["PLACE_SBER_ONLINE"]["VALUE"]) {
									$payment .= " / сбербанк онлайн";
								}
								?>
								<div class="block-info block-payment">
									<img src="/include/img_mob/pl_payment.png">
									<span><?=$payment?></span>
								</div>
								
								<!--div class="block-info block-address">
									<img src="/include/img_mob/pl_address.png">
									<span><?//=$arItem["PROPERTIES"]["PLACE_ADRESS"]["VALUE"]?></span>
								</div-->
								
								<div class="block-info block-delivery">
									<img src="/include/img_mob/pl_delivery.png">
									<span>Стоимость доставки: 
									<?if ($arItem["PROPERTIES"]["PLACE_DELIVERY_PRICE"]["VALUE"] > 0) {?>
										от <?=round($arItem["PROPERTIES"]["PLACE_DELIVERY_PRICE"]["VALUE"])?> р.
									<?} else { ?>
										БЕСПЛАТНО<?if ($arItem["PROPERTIES"]["PLACE_FREE_DELIVERY_FROM"]["VALUE"]) 
												echo ", при заказе от ".round($arItem["PROPERTIES"]["PLACE_FREE_DELIVERY_FROM"]["VALUE"])." р."?>
									<?}?></span>
								</div>

								<div class="block-logo" style="background-image: url('<?=$LOGO["src"]?>');"></div>

								<?if ($GLOBALS["all_actions"][$arItem["ID"]]["type"] == "33") {?>
								<div class="actions-marker action"></div>
								<?}?>
								
								<?if ($GLOBALS["all_actions"][$arItem["ID"]]["type"] == "34") {?>
								<div class="actions-marker sale"></div>
								<?}?>
								
								<?if ($GLOBALS["all_actions"][$arItem["ID"]]["type"] == "62") {?>
								<div class="actions-marker news"></div>
								<?}?>

							</div>
							<div class="block-output">Сегодня<br/>выходной</div>
							
							<?if ($placeClosed && !$todayOutput) {
								$hoursForOpen = $arItem["PROPERTIES"]["PLACE_OPEN_HOUR"]["VALUE"] + 23 - date("G");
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
					<div class="block-favourite<?if (in_array(intval($arItem["ID"]), $favouritePlaces)) echo " active";?>" data-id="<?=$arItem["ID"]?>"></div>
				</li>
			<?}?>
			<?endforeach;?>
			
		</ul>
	</div>
	<?if ($placesCount == 0) {?>
		<div class="content-block ">
			<div class="alert alert-reminder">
				<div class="alert-media">
					<i class="fa fa-fw fa-lg fa-times"></i>
				</div>
				<div class="alert-text">Ничего не найдено</div>
			</div>
		</div>
	<?}?>
<?}?>

<?drawPlacesList($arResult["ITEMS"], "delivery");?>
