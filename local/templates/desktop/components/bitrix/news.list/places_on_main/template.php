<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$this->setFrameMode(true);
?>
<?
IncludeTemplateLangFile($_SERVER["DOCUMENT_ROOT"]."/bitrix/templates/".SITE_TEMPLATE_ID."/content.php");
?>
<!-- place-search-->
<div class="place-search">
	<form class="place-search-form" action="">
	  <ul class="clearfix">
		<li class="place-search-form__text">
		  <input type="text" name="place_search_request" placeholder="<?=GetMessage("SEARCH_BY_PLACES")?>"/>
		  <button type="submit">
			<?drawSVG("magnifier.svg")?>
		  </button>
		</li>
		<li class="place-search-form__radio">
		  <input id="all" type="radio" name="place_search_param" value="all" checked="checked"/>
		  <label for="all"><?=GetMessage("SEARCH_ALL")?></label>
		</li>
		<li class="place-search-form__radio">
		  <input id="delivery" type="radio" name="place_search_param" value="delivery"/>
		  <label for="delivery"><?=GetMessage("SEARCH_DELIVERY")?></label>
		</li>
		<li class="place-search-form__radio">
		  <input id="takeaway" type="radio" name="place_search_param" value="takeaway"/>
		  <label for="takeaway"><?=GetMessage("SEARCH_TAKEAWAY")?></label>
		</li>
		<li class="place-search-form__radio">
		  <input id="favorites" type="radio" name="place_search_param" value="favorites"/>
		  <label for="favorites"><?=GetMessage("SEARCH_FAVOURITES")?></label>
		</li>
	  </ul>
	</form>
</div>
<!-- place-search-->

<!-- place-slider-->
<div class="place-slider">
	<div class="swiper-container main-place-slider">
<?
$map = array();
$index = 0;
$markersMap = allSvgMarkers();

?>
	<?foreach($arResult["ITEMS"] as $arItem):?>
		<?
		$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
		$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

		$properties = array();
		$filter = '';
		if($arItem["PROPERTIES"]["PLACE_DELIVERY"]["VALUE"]) {
		    $properties[] = "delivery";
		}
		if($arItem["PROPERTIES"]["PLACE_TAKEAWAY"]["VALUE"]) {
		    $properties[] = "takeaway";
		}
		if($arItem["PROPERTIES"]["PLACE_RESERVATION"]["VALUE"]) {
		    $properties[] = "reservation";
		}
		if($arItem["PROPERTIES"]["PLACE_ACQUIRING"]["VALUE"]) {
		    $properties[] = "paycard";
		}
		if ($properties) {
		    $filter = implode(' ', $properties);
		}

		$placeOutput = false;
		if ($arItem["PROPERTIES"]["PLACE_OUTPUTS"]["VALUE"]) $placeOutput = checkOutputDays($arItem["PROPERTIES"]["PLACE_OUTPUTS"]["VALUE"]);
		$placeSoon = ($arItem["PROPERTIES"]["PLACE_COMINGSOON"]["VALUE"]) ? true : false;
		$placeClosed = (isPlaceOpened($arItem["PROPERTIES"]["PLACE_OPEN_HOUR"]["VALUE"], $arItem["PROPERTIES"]["PLACE_CLOSE_HOUR"]["VALUE"])) ? false : true;
		?>
        <div class="place-slider-item__cover" <?if ($filter) echo 'data-filter="' . $filter . '"';?>>
            <a class="place-slider-item" <?if (!$placeSoon && !$placeOutput) echo "href=\"".$arItem["DETAIL_PAGE_URL"]."\"";?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>" data-id="<?=$arItem["ID"]?>">
                <div class="place-slider-item-top">
                    <span class="place-slider-item-top__title"><?=trimCityName($arItem["NAME"])?></span>
                    <span class="place-slider-item-top__type"><?=implode("-", $arItem["PROPERTIES"]["PLACE_TYPE"]["VALUE"]);?></span>
                </div>
                <div class="place-slider-item-middle">
                    <?$logo = cropImage($arItem["PROPERTIES"]["PLACE_LOGO"]["VALUE"], 298, 264);?>
                    <img <?if ($placeSoon || $placeOutput || $placeClosed) echo "class=\"place-logo_gray\"";?>  src="<?=$logo?>" alt="<?=$arItem["PROPERTIES"]["PLACE_TYPE"]["VALUE"][0]." ".trimCityName($arItem["NAME"])?>">
                </div>
                <div class="place-slider-item-bottom">
                    <div class="place-slider-item-bottom__minimal">
                        <?echo GetMessage("MIN_ORDER")." ".round($arItem["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"])." &#x20bd;"?>
                        <?drawSVG("minimal.svg")?>
                    </div>
					<div class="place-slider-item-bottom__time<?if ($placeClosed) echo " closed"?>">
						<span class="place-slider-time">
							<?if ($placeClosed) {?>
							<?echo $arItem["PROPERTIES"]["PLACE_WORK_TIME_TEXT"]["VALUE"]?>
							<?} else {?>
							<?echo GetMessage("PLACE_DELIVERY_TIME").$arItem["PROPERTIES"]["PLACE_DELIVERY_TIME"]["VALUE"]?>
							<?}?>
						</span>
                        <?drawSVG("watch.svg")?>
                    </div>
					
					<?$payment = GetMessage("PAYMENT_CACHE");
					if ($arItem["PROPERTIES"]["PLACE_COURIER_CARD"]["VALUE"]) {
						$payment .= " / ".GetMessage("PAYMENT_COURIER");
					}
					if ($arItem["PROPERTIES"]["PLACE_SBER_ONLINE"]["VALUE"]) {
						$payment .= " / ".GetMessage("PAYMENT_SBER");
					}?>
					<div class="place-slider-item-bottom__payment">
						<?=GetMessage("PAYMENT")." ".$payment;?>
						<?drawSVG("payment.svg")?>
					</div>
					
                    <?if ($arItem["PROPERTIES"]["PLACE_DELIVERY"]["VALUE"]) {
                    	$delivery = GetMessage("IS_FREE");
                    	if ($arItem["PROPERTIES"]["PLACE_DELIVERY_PRICE"]["VALUE"] > 0) {
                    		$delivery = GetMessage("FROM")." ".round($arItem["PROPERTIES"]["PLACE_DELIVERY_PRICE"]["VALUE"]).GetMessage("RUB");
                    	} else {
                    		if ($arItem["PROPERTIES"]["PLACE_FREE_DELIVERY_FROM"]["VALUE"] > 0) {
                    			$delivery .= GetMessage("FREE_FROM")." ".round($arItem["PROPERTIES"]["PLACE_FREE_DELIVERY_FROM"]["VALUE"]).GetMessage("RUB");
                    		}
                    	}
	                    ?>
	                    <div class="place-slider-item-bottom__delivery">
	                        <?=GetMessage("DELIVERY")." ".$delivery;?>
	                        <?drawSVG("delivery.svg")?>
	                    </div>
                    <?}?>
					
                    <?if ($arItem["PROPERTIES"]["PLACE_ACQUIRING"]["VALUE"]) {?>
                        <?drawSVG("card.svg")?>
                    <?}?>
                </div>
                <?if ($placeSoon) {?>
					<div class="place-rotate place-rotate_soon"><?=GetMessage("SOON");?></div>
				<?} elseif ($placeOutput) {?>
					<div class="place-rotate place-rotate_day-off"><?=GetMessage("DAYOFF");?></div>
				<?} elseif ($GLOBALS["all_actions"][$arItem["ID"]]["type"] == "33") {?>
					<div class="place-rotate place-rotate_stock"><?=GetMessage("STOCK");?></div>
				<?} elseif ($GLOBALS["all_actions"][$arItem["ID"]]["type"] == "34") {?>
					<div class="place-rotate place-rotate_discount"><?=GetMessage("DISCOUNT");?></div>
				<?}?>
            </a>
            <button class="place-slider-item__favorite" data-id="<?=$arItem['ID'];?>"><?drawSVG("favorite.svg")?></button>
        </div>
        
<?
$map[$index]["ID"] = $arItem["ID"];
$map[$index]["NAME"] = trimCityName($arItem["NAME"]);
$map[$index]["MARKER"] = $markersMap[$arItem["PROPERTIES"]["PLACE_MAP_MARKER"]["VALUE"]];
$map[$index]["PLACE_TYPE"] = $arItem["PROPERTIES"]["PLACE_TYPE"]["VALUE"][0];
$map[$index]["PLACE_ADRESS"] = $arItem["PROPERTIES"]["PLACE_ADRESS"]["VALUE"];
$map[$index]["PLACE_ON_MAP"] = $arItem["PROPERTIES"]["PLACE_ON_MAP"]["VALUE"][0];
$map[$index]["DETAIL_PAGE_URL"] = $arItem["DETAIL_PAGE_URL"];
$map[$index]["LOGO_SRC"] = $logo;
$index++;
?>

	<?endforeach;?>
	<div class="swiper-pagination"></div>
	</div>
</div>


<?
$citiesInfo = citiesInfo();
$cityInfo = $citiesInfo[currentCity()];
$js_map = \Bitrix\Main\Web\Json::encode($map);
$js_map_center = \Bitrix\Main\Web\Json::encode($cityInfo);
echo "<script>var mapCenter = $js_map_center; var mapOfPlaces = $js_map;</script>";
?>
<?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR."include/map.php"), false);?>

<!-- place-slider-->