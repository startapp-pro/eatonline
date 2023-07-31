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


if (!$_REQUEST["type"]) {
    $title = GetMessage("PLACES_TITLE");
} else {
    $title = $GLOBALS["CURRENT_PLACE_TYPE"]." ";
}
$title .= cityName(currentCity());
setPageTitle($title);
?>
    <div class="dishes-type places">
        <div class="dishes-type__cell">
            <h1 class="dishes-type__header"><?=$title;?></h1>
        </div>
    </div>

<!--<div class="content">
    <div class="container">-->
<!-- place-search-->
        <div class="place-search">
            <form class="place-search-form" action="">
                <ul class="clearfix">
                    <li class="place-search-form__text">
                        <input type="text" name="place_search_request" placeholder="<?=GetMessage("SEARCH_BY_PLACES")?>" />
                        <button type="submit">
                            <?drawSVG("magnifier.svg")?>
                        </button>
                    </li>
                    <li class="place-search-form__radio">
                        <input id="all" type="radio" name="place_search_param" value="all" checked="checked" />
                        <label for="all"><?=GetMessage("SEARCH_ALL")?></label>
                    </li>
                    <li class="place-search-form__radio">
                        <input id="delivery" type="radio" name="place_search_param" value="delivery" />
                        <label for="delivery"><?=GetMessage("SEARCH_DELIVERY")?></label>
                    </li>
                    <li class="place-search-form__radio">
                        <input id="takeaway" type="radio" name="place_search_param" value="takeaway" />
                        <label for="takeaway"><?=GetMessage("SEARCH_TAKEAWAY")?></label>
                    </li>
                    <li class="place-search-form__radio">
                        <input id="paycard" type="radio" name="place_search_param" value="paycard" />
                        <label for="paycard"><?=GetMessage("SEARCH_PAYMENT")?></label>
                    </li>
                </ul>
            </form>
        </div>
<!-- place-search-->

        <div class="detail-place-wrapper">
            <?if($arParams["DISPLAY_TOP_PAGER"]):?>
                <?=$arResult["NAV_STRING"]?><br />
            <?endif;?>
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
                if($arItem["PROPERTIES"]["PLACE_ACQUIRING"]["VALUE"]) {
                    $properties[] = "paycard";
                }
                if ($properties) {
                    $filter = implode(' ', $properties);
                }

                $placeOutput = false;
                    if ($arItem["PROPERTIES"]["PLACE_OUTPUTS"]["VALUE"]) $placeOutput = checkOutputDays($arItem["PROPERTIES"]["PLACE_OUTPUTS"]["VALUE"]);
                ?>

                <div class="detail-place" id="<?=$this->GetEditAreaId($arItem['ID']);?>" <?if ($filter) echo 'data-filter="' . $filter . '"';?>>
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
                            <div class="place-slider-item-bottom__card">
                                <?if ($arItem["PROPERTIES"]["PLACE_ACQUIRING"]["VALUE"]) {?>
                                    <?=GetMessage("PAY_CARD");?><?drawSVG("card.svg")?>
                                <?}?>
                            </div>
                        </div>
                    </a>

                    <?if ($arItem["PROPERTIES"]["PLACE_INTERRIORS_WSIGN"]["VALUE"]) {
                        $arWaterMark = Array( 
                        array( 
                            "name" => "watermark",  
                            "position" => "bottomleft",   
                            "type" => "image",       
                            "size" => "real",  
                            "file" => $_SERVER["DOCUMENT_ROOT"]."/include/img/watermark.png", 
                            "fill" => "exact",  
                        )
                        );
                    }?>
                    
                    <div class="detail-place-right">
                        <div class="detail-place-slider">
                            <div class="swiper-container" id="place<?=$arItem["ID"]?>_swiper">
                                <div class="swiper-wrapper">
                                    <?if ($GLOBALS["all_actions"][$arItem["ID"]]) { 
                                        $actionPictureID = $GLOBALS["all_actions"][$arItem["ID"]]["pic"];
                                        $actionPicture = cropImage($actionPictureID, 640, 150, true);
                                        ?>
                                        <a href="<?=CFile::GetPath($actionPictureID);?>" class="swiper-slide">
                                            <img src="<?=$actionPicture?>">
                                        </a>
                                    <?}?>
                                    <?foreach ($arItem["PROPERTIES"]["PLACE_INTERRIORS"]["VALUE"] as $photoID) {
                                        $thumbPhoto = cropImage($photoID, 640, 150, true);
										
                                        if ($arItem["PROPERTIES"]["PLACE_INTERRIORS_WSIGN"]["VALUE"]) {
                                            $withWsign = CFile::ResizeImageGet($photoID, Array(), BX_RESIZE_IMAGE_PROPORTIONAL, true, $arWaterMark);
											$origPhoto = $withWsign["src"];
                                        } else {
                                            $origPhoto = CFile::GetPath($photoID);
                                        }?>
                                        <a href="<?=$origPhoto?>" class="swiper-slide"><img src="<?=$thumbPhoto?>" alt="" /></a>
                                    <?}?>
                                </div>
                                <div class="swiper-button-prev"></div>
                                <div class="swiper-button-next"></div>
                            </div>
                        </div>

                        <script type="text/javascript">
                            document.addEventListener("DOMContentLoaded", function(event) { 
                                $('#place<?=$arItem["ID"]?>_swiper').magnificPopup({
                                    delegate: 'a.swiper-slide',
                                    type: 'image',
                                    tLoading: 'Loading...',
                                    mainClass: 'mfp-img-mobile',
                                    gallery: {
                                        enabled: true,
                                        navigateByImgClick: true,
                                        preload: [0,1] 
                                    },
                                    zoom: {
                                        enabled: true, 
                                        duration: 300,
                                        easing: 'ease-in-out',
                                        opener: function(openerElement) {
                                            return openerElement.is('img') ? openerElement : openerElement.find('img');
                                        }
                                    }
                                }); 
                            });
                        </script>

                        <div class="detail-place-right__description">
                            <?=$arItem["DETAIL_TEXT"]?>
                        </div>

                        <div class="detail-place-bottom">
                            <div class="detail-place-bottom-right">
                                <div class="detail-place-bottom__min-order">
                                    <?=GetMessage("MIN_ORDER");?> <span><?echo round($arItem["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"])?><?=GetMessage("RUB");?></span>
                                </div>
                                <div class="detail-place-bottom__delivery">
                                    <span><?=GetMessage("DELIVERY_COST");?></span>
                                    <?printZonesInfo($arItem["PROPERTIES"]["PLACE_ZONES_INFO"]["VALUE"]["TEXT"]);?>
                                </div>
                            </div>
                        </div>
                        <div class="detail-place-footer">
                            <button class="detail-place-footer__favorites" data-id="<?=$arItem['ID'];?>"><?=GetMessage("ADD_FAVORITE");?><?drawSVG("favorite.svg")?></button>
                            <?if ($arItem["PROPERTIES"]["PLACE_ZONES_SID"]["VALUE"]) {?>
                                <a class="detail-place-footer__zone" data-sid="<?=$arItem["PROPERTIES"]["PLACE_ZONES_SID"]["VALUE"]?>" href="/ajax/zones.php?place=<?=$arItem["ID"]?>"><?=GetMessage("DELIVERY_ZONES");?><span></span></a>
                            <?}?>
                            <a class="detail-place-footer__reviews" href="<?=$arItem["DETAIL_PAGE_URL"]."?reviews"?>">
                                <?=GetMessage("REVIEWS");?>
                                <?drawSVG("reviews.svg")?>
                            </a>
                            <a href="<?echo $arItem["DETAIL_PAGE_URL"]?>" class="detail-place-footer__btn"><?=GetMessage("ORDER");?><?drawSVG("door.svg")?></a>
                        </div>

                        

                    </div>

                    <?if ($placeOutput) {?>
                        <div class="place-rotate place-rotate_day-off"><?=GetMessage("DAYOFF");?></div>
                    <?} elseif ($GLOBALS["all_actions"][$arItem["ID"]]["type"] == "33") {?>
                        <div class="place-rotate place-rotate_stock"><?=GetMessage("STOCK");?></div>
                    <?} elseif ($GLOBALS["all_actions"][$arItem["ID"]]["type"] == "34") {?>
                        <div class="place-rotate place-rotate_discount"><?=GetMessage("DISCOUNT");?></div>
                    <?}?>
                    
                </div>
            <?endforeach;?>
            <?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
                <br /><?=$arResult["NAV_STRING"]?>
            <?endif;?>
        </div>
    <!--</div>
</div>-->
