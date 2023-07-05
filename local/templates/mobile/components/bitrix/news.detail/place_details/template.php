<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$this->setFrameMode(true);
//$GLOBALS["page_title"] = implode("-", $arResult["PROPERTIES"]["PLACE_TYPE"]["VALUE"])." ".$arResult["NAME"]." | ".cityName($arResult["IBLOCK_SECTION_ID"])." | тел: 8 800 200-911-3 | EatOnline.ru";

if ($arResult["IPROPERTY_VALUES"]["ELEMENT_META_TITLE"]) {
    $title = $arResult["IPROPERTY_VALUES"]["ELEMENT_META_TITLE"];
} else {
    $title = implode("-", $arResult["PROPERTIES"]["PLACE_TYPE"]["VALUE"])." ".trimCityName($arResult["NAME"]);
}
$res = CIBlockSection::GetByID(currentCity());
if($ar_res = $res->GetNext()) {
    $cityName = $ar_res["NAME"];
}
$title .= ", ".$cityName;
setPageTitle($title);
?>

<?$LOGO = CFile::ResizeImageGet($arResult["PROPERTIES"]["PLACE_LOGO"]["VALUE"], 
						Array('width'=>240, 'height'=>210), 
						BX_RESIZE_IMAGE_EXACT, true);
						
$GLOBALS["zones_sid"] = $arResult["PROPERTIES"]["PLACE_ZONES_SID"]["VALUE"];
$GLOBALS["place_interriors"] = $arResult["PROPERTIES"]["PLACE_INTERRIORS"]["VALUE"];
$GLOBALS["place_scheme"] = $arResult["PROPERTIES"]["PLACE_SCHEME"]["VALUE"];


foreach($arResult["PROPERTIES"]["PLACE_KITCHENS"]["VALUE"] as $kitchenID) {
	$kitchens .= getKitchenName($kitchenID).", ";
}
$kitchens = substr($kitchens,0,-2);

$servicesNum = 0;
$activeService = false;

if ($arResult["PROPERTIES"]["PLACE_TAKEAWAY"]["VALUE"]) {
	$servicesNum++; $activeService = "takeaway";
} 
if ($arResult["PROPERTIES"]["PLACE_DELIVERY"]["VALUE"]) {
	$servicesNum++; $activeService = "delivery";
} 

$storedService = $_COOKIE["place".$arResult["ID"]."_service"];
if ($storedService) {
	$activeService = $storedService;
	
	if ($activeService == "takeaway" && !$arResult["PROPERTIES"]["PLACE_TAKEAWAY"]["VALUE"]) {
		$activeService = "delivery";
	} 
	if ($activeService == "delivery" && !$arResult["PROPERTIES"]["PLACE_DELIVERY"]["VALUE"]) {
		if ($arResult["PROPERTIES"]["PLACE_TAKEAWAY"]["VALUE"])
			$activeService = "takeaway";
		else
			$activeService = "reservation";	
	} 
} else {
	setcookie("place".$arResult["ID"]."_service", $activeService, time()+(60*60*24*30), '/');
}
	
if (!isPlaceOpened($arResult["PROPERTIES"]["PLACE_OPEN_HOUR"]["VALUE"], $arResult["PROPERTIES"]["PLACE_CLOSE_HOUR"]["VALUE"])) {
	$GLOBALS["placeClosed"] = true;
	$GLOBALS["placeClosedAlert"] = "Cейчас заказ не возможен, заказы принимаются с <b>".round($arResult["PROPERTIES"]["PLACE_OPEN_HOUR"]["VALUE"]).":00</b>"." до "."<b>".round($arResult["PROPERTIES"]["PLACE_CLOSE_HOUR"]["VALUE"]).":00</b>";
}

if ($arResult["PROPERTIES"]["PLACE_OUTPUTS"]["VALUE"]) { 
	if (checkOutputDays($arResult["PROPERTIES"]["PLACE_OUTPUTS"]["VALUE"])) {
		$GLOBALS["placeClosed"] = true;
		$GLOBALS["placeClosedAlert"] = "Cейчас заказ не возможен, в заведении <b>выходной день</b>";
	}
}

if ($arResult["PROPERTIES"]["PLACE_COMINGSOON"]["VALUE"]) {
	$GLOBALS["placeClosed"] = true;
	$GLOBALS["placeClosedAlert"] = "Cейчас заказ не возможен, страница заведения <b>редактируется</b>";
}
	
?>
	
<div class="place-info" style="background-image: url('<?=CFile::GetPath($arResult["PROPERTIES"]["PLACE_MOBILE_BACK"]["VALUE"])?>');">
	<div class="logo">
		<img src="<?=$LOGO["src"]?>">
		<?if ($GLOBALS["all_actions"][$_REQUEST["ID"]]) {
			$actionImage = CFile::ResizeImageGet($GLOBALS["all_actions"][$_REQUEST["ID"]]["pic"], 
						Array('width'=>800, 'height'=>800), 
						BX_RESIZE_IMAGE_PROPORTIONAL_ALT  , true);
			
			switch ($GLOBALS["all_actions"][$_REQUEST["ID"]]["type"]){
				case "33":
					$actionType = "action";
					break;
				case "34":
					$actionType = "sale";
					break;
				case "62":
					$actionType = "news";
					break;
			}?>
			<a data-image="<?=$actionImage["src"]?>" class="actions-marker <?=$actionType?>"></a>
		<?}?>
	</div>
	<div class="info">
		<div class="content">
			<div class="block-info left">
				<img src="/include/img_mob/plp_time.png">
				<span><?=$arResult["PROPERTIES"]["PLACE_WORK_TIME_TEXT"]["VALUE"]?></span>
			</div>
			<div class="block-info left">
				<img src="/include/img_mob/plp_kitchens.png">
				<span><?=$kitchens?></span>
			</div>
			<div class="block-info left">
				<img src="/include/img_mob/plp_address.png">
				<span><?=$arResult["PROPERTIES"]["PLACE_ADRESS"]["VALUE"]?></span>
			</div>
			<div class="separator"></div>
			
			<div class="block-info right">
				<span>Время доставки: <?=$arResult["PROPERTIES"]["PLACE_DELIVERY_TIME"]["VALUE"]?></span>
				<img src="/include/img_mob/plp_time.png">
			</div>
			
			<div class="block-info right">
				<?if ($arResult["PROPERTIES"]["PLACE_DELIVERY_PRICE"]["VALUE"] > 0) {
					$delPrice = "от ".round($arResult["PROPERTIES"]["PLACE_DELIVERY_PRICE"]["VALUE"])." р.";
				} else {
					$delPrice = "БЕСПЛАТНО";
					if ($arResult["PROPERTIES"]["PLACE_FREE_DELIVERY_FROM"]["VALUE"] > 0) $delPrice.= ", <br/>при заказе от ".round($arResult["PROPERTIES"]["PLACE_FREE_DELIVERY_FROM"]["VALUE"])." р.";
				}?>
				<span>Стоимость доставки: <?=$delPrice?></span>
				<img src="/include/img_mob/plp_delivery.png">
			</div>
			<div class="block-info right">
				<span>Мин. заказ: от <?=round($arResult["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"])?> р.</span>
				<img src="/include/img_mob/plp_minimal.png">
			</div>
			<div class="block-info right">
				<?
				$payment = "Наличными";
				if ($arResult["PROPERTIES"]["PLACE_COURIER_CARD"]["VALUE"]) {
					$payment .= " / картой курьеру";
				}
				if ($arResult["PROPERTIES"]["PLACE_SBER_ONLINE"]["VALUE"]) {
					$payment .= " / сбербанк онлайн";
				}
				?>
				<span><?=$payment?></span>
				<img src="/include/img_mob/plp_payment.png">
			</div>
		</div>
	</div>
	
	<div class="toolbar-inner service-switcher num-<?=$servicesNum?>" data-place="<?=$arResult["ID"]?>">
		<?if ($arResult["PROPERTIES"]["PLACE_DELIVERY"]["VALUE"]){?>
			<div class="tab-link <?if ($activeService == "delivery") echo " active"?>" data-service="delivery"><?=GetMessage("SERVICE_DELIVERY")?></div>
		<?}?>
		<?if ($arResult["PROPERTIES"]["PLACE_TAKEAWAY"]["VALUE"]){?>
			<div class="tab-link <?if ($activeService == "takeaway") echo " active"?>" data-service="takeaway"><?=GetMessage("SERVICE_TAKEAWAY")?></div>
		<?}?>
	</div>
	
</div>

<?
$GLOBALS["activeService"] = $activeService;
$GLOBALS["footNote"] = $arResult["PROPERTIES"]["PLACE_FOOTNOTE"]["VALUE"];
?>
