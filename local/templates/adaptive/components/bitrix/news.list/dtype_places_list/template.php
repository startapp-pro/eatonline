<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>
<?
IncludeTemplateLangFile($_SERVER["DOCUMENT_ROOT"]."/bitrix/templates/".SITE_TEMPLATE_ID."/content.php");
?>

<?
$res = CIBlockSection::GetByID($GLOBALS["DTYPE_ID"]);
if($ar_res = $res->GetNext()) {

    $ipropValues = new \Bitrix\Iblock\InheritedProperty\SectionValues($ar_res["IBLOCK_ID"], $ar_res["ID"]);
    $seo = $ipropValues->getValues();

    if ($seo["SECTION_META_TITLE"]) {
        $title = $seo["SECTION_META_TITLE"]." ".cityName(currentCity());
    } else {
        $title = $ar_res["NAME"]." ".cityName(currentCity());
    }
    setPageTitle($title);

    $image = cropImage($ar_res["PICTURE"], 150, 150);
	
	
	$description = checkTextForCityBelonging(trim($ar_res["DESCRIPTION"]));
	
	$APPLICATION->SetPageProperty("description", strip_tags($description));
	
	?>
    <div class="dishes-type">
        <?if ($ar_res["PICTURE"]) {?>
            <div class="dishes-type__img">
                <img src="<?=$image?>" alt="<?=$ar_res["NAME"]?>">
            </div>
        <?}?>
        <div class="dishes-type__cell">
            <h1 class="dishes-type__header"><?=$title?></h1>
            <p class="dishes-type__body"><?=$description?> </p>
        </div>
    </div>
<?}?>

<div class="dishes-list">
    <?$sliderCounter = 0;?>
    <?
    $subtypes = Array();
    $rsSect = CIBlockSection::GetList(Array("SORT"=>"RAND"), Array("SECTION_ID" => $GLOBALS["DTYPE_ID"]), false, Array("ID"), false);
    while ($arSect = $rsSect->GetNext()) {
        $subtypes[] = $arSect["ID"];
    }

    $placesCount = 0;

    foreach($arResult["ITEMS"] as $arItem):?>
        <?
        $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
        
        $placeOutput = false;
        if ($arItem["PROPERTIES"]["PLACE_OUTPUTS"]["VALUE"]) $placeOutput = checkOutputDays($arItem["PROPERTIES"]["PLACE_OUTPUTS"]["VALUE"]);
        ?>

        <?$dishesRes = CIBlockElement::GetList(Array("SORT"=>"RAND"), 
                                            Array('IBLOCK_ID' => 4, 'SECTION_ID' => $GLOBALS["DTYPE_ID"], 'PROPERTY_DISH_PLACE' => $arItem['ID'], 'ACTIVE' => 'Y'), 
                                            false, 
                                            Array('nTopCount' => 10), 
                                            Array("ID", "NAME", "DETAIL_PICTURE", "CATALOG_PRICE_1", "CATALOG_GROUP_1", "PROPERTY_DISH_DET_WEIGHT", "PROPERTY_DISH_BY_UNITS"));
        
        $dishes = Array();

        while($ar = $dishesRes->GetNext()) {
            $dish["ID"] = $ar["ID"];
            $dish["NAME"] = $ar["NAME"];
            $dish["DETAIL_PICTURE"] = $ar["DETAIL_PICTURE"];
            $dish["PRICE"] = $ar["CATALOG_PRICE_1"];
            $dish["WEIGTH"] = $ar["CATALOG_WEIGHT"];
            $dish["OTHER_UNITS"] = $ar["PROPERTY_DISH_BY_UNITS_VALUE"];
            $dish["DET_WEIGHT"] = $ar["PROPERTY_DISH_DET_WEIGHT_VALUE"];
            $dishes[] = $dish;
        }

        if (count($dishes) == 0) {
            foreach ($subtypes as $subtypeID) {

                if (count($dishes) >= 10) {
                    break;
                }

                $dishesRes = CIBlockElement::GetList(Array("SORT"=>"RAND"), 
                                            Array('IBLOCK_ID' => 4, 'SECTION_ID' => $subtypeID, 'PROPERTY_DISH_PLACE' => $arItem['ID'], 'ACTIVE' => 'Y'), 
                                            false, 
                                            Array('nTopCount' => 10), 
                                            Array("ID", "NAME", "DETAIL_TEXT", "DETAIL_PICTURE", "CATALOG_PRICE_1", "CATALOG_GROUP_1", "PROPERTY_DISH_DET_WEIGHT", "PROPERTY_DISH_BY_UNITS"));

                while($ar = $dishesRes->GetNext()) {
                    $dish["ID"] = $ar["ID"];
                    $dish["NAME"] = $ar["NAME"];
                    $dish["DETAIL_PICTURE"] = $ar["DETAIL_PICTURE"];
                    $dish["PRICE"] = $ar["CATALOG_PRICE_1"];
                    $dish["WEIGTH"] = $ar["CATALOG_WEIGHT"];
                    $dish["OTHER_UNITS"] = $ar["PROPERTY_DISH_BY_UNITS_VALUE"];
                    $dish["DET_WEIGHT"] = $ar["PROPERTY_DISH_DET_WEIGHT_VALUE"];
                    $dish["DESCRIPTION"] = $ar["DETAIL_TEXT"];
                    $dishes[] = $dish;
                }
            } 
        }

        if (count($dishes) > 0) {
            $placesCount ++;
            ?>
            <div class="detail-place" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                <a href="<?=$arItem["DETAIL_PAGE_URL"]?>" class="detail-place-left">
                    <div class="place-slider-item-top">
                        <span class="place-slider-item-top__title"><?=trimCityName($arItem["NAME"])?></span>
                        <span class="place-slider-item-top__type"><?=implode("-", $arItem["PROPERTIES"]["PLACE_TYPE"]["VALUE"]);?></span>
                    </div>
                    <div class="place-slider-item-middle">
                        <?
                        $logo = cropImage($arItem["PROPERTIES"]["PLACE_LOGO"]["VALUE"], 240, 240);
                        ?>
                        <img src="<?=$logo?>" alt="<?=$arItem["PROPERTIES"]["PLACE_TYPE"]["VALUE"][0]." ".trimCityName($arItem["NAME"])?>">
                    </div>
                    <!---->
                    <div class="detail-place-bottom">
                        <div class="place-slider-item-bottom">
                            <div class="place-slider-item-bottom__time">
                                <?echo $arItem["PROPERTIES"]["PLACE_WORK_TIME_TEXT"]["VALUE"]?>
                                <?drawSVG("watch.svg")?>
                            </div>
                            <div class="place-slider-item-bottom__address">
                                <?echo $arItem["PROPERTIES"]["PLACE_ADRESS"]["VALUE"]?>
                                <?drawSVG("address.svg")?>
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
                                }?>
                                <div class="place-slider-item-bottom__delivery">
                                    <?=GetMessage("DELIVERY")." ".$delivery;?>
                                    <?drawSVG("delivery.svg")?>
                                </div>
                            <?}?>
                            <?if ($arItem["PROPERTIES"]["PLACE_ACQUIRING"]["VALUE"]) {?>
                                <?drawSVG("card.svg")?>
                            <?}?>
                        </div>
                    </div>
                    <!---->
                </a>
                <div class="detail-place-right">
                    <div class="dishes-slider">
                        <div class="swiper-container dishes-swiper<?=$sliderCounter?>">
                            <div class="swiper-wrapper">
                                <?foreach($dishes as $dish):?>
                                    <div class="swiper-slide dishes-slider-item">
                                        <a class="dishes-slider-item__pic dishes-slider-link" href="<?=CFile::GetPath($dish["DETAIL_PICTURE"]);?>" title="<?=str_replace("\n", " ", strip_tags($dish["DESCRIPTION"]))?>">
                                            <?$pic = cropImage($dish["DETAIL_PICTURE"], 220, 180);?>
                                            <div class="dishes-slider-item__image" style="background-image: url('<?=$pic?>');"></div>
                                            <div class="dishes-slider-item__pane">
                                                <?$units = ($dish["OTHER_UNITS"]) ? $dish["OTHER_UNITS"] : GetMessage("GR");?>
                                                <span class="dishes-slider-item__weight"><?=$dish['WEIGTH']." ".$units?></span>
                                                <span class="dishes-slider-item__amount"><?=$dish["DET_WEIGHT"]?></span>
                                            </div>
                                        </a>
                                        <p><?=$dish['NAME']?></p>
                                        <span><?=mb_substr($dish['PRICE'], 0, strlen($dish['PRICE']) - 3)?> <?=GetMessage("RUB_R");?></span>
                                        <a data-dish-id="<?=$dish["ID"]?>" class="dishes-slider-item__btn"><?=GetMessage("ORDER");?></a>
                                    </div>
                                <?endforeach;?>
                            </div>
                        </div>
                        <div class="pagination-wrapper">
                            <div class="swiper-pagination dishes-swiper-pagination<?=$sliderCounter++?>"></div>
                        </div>
                    </div>

                    <!--<pre>-->
                        <?//var_dump($dishes);die();?>
                    <!--</pre>-->

                </div>
                
                <?if ($placeOutput) {?>
                    <div class="place-rotate place-rotate_day-off"><?=GetMessage("DAYOFF");?></div>
                <?} elseif ($GLOBALS["all_actions"][$arItem["ID"]]["type"] == "33") {?>
                    <div class="place-rotate place-rotate_stock"><?=GetMessage("STOCK");?></div>
                <?} elseif ($GLOBALS["all_actions"][$arItem["ID"]]["type"] == "34") {?>
                    <div class="place-rotate place-rotate_discount"><?=GetMessage("DISCOUNT");?></div>
                <?}?>
            </div>
            <?if ($placesCount >= 10) {
                break;
            }?>
        <?}?>
    <?endforeach;?>
    <?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
        <br /><?=$arResult["NAV_STRING"]?>
    <?endif;?>
</div>

<a href="#other-place-popup" class="open-other-place-popup" style="color: #000;"></a>

<div style="display: none;">
    <div id="other-place-popup">
    <p><?=GetMessage("POPUP_OTHER_PLACE")?></p>
    <button class="popup-yes"><?=GetMessage("POPUP_YES")?></button>
    <button class="popup-no"><?=GetMessage("POPUP_NO")?></button>
    </div>
</div>