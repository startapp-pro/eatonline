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

$APPLICATION->SetPageProperty("description", strip_tags($arResult["DETAIL_TEXT"]));
?>

<?
$this->AddEditAction($arResult['ID'], $arResult['EDIT_LINK'], CIBlock::GetArrayByID($arResult["IBLOCK_ID"], "ELEMENT_EDIT"));
$this->AddDeleteAction($arResult['ID'], $arResult['DELETE_LINK'], CIBlock::GetArrayByID($arResult["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

?>


<div class="detail-place" id="<?=$this->GetEditAreaId($arResult['ID']);?>">
    <div class="detail-place-left">
        <div class="place-slider-item-top">
            <span class="place-slider-item-top__title"><?=trimCityName($arResult["NAME"])?></span>
            <span class="place-slider-item-top__type"><?=implode("-", $arResult["PROPERTIES"]["PLACE_TYPE"]["VALUE"])?></span>
        </div>
        <div class="place-slider-item-middle">
            <?$logo = cropImage($arResult["PROPERTIES"]["PLACE_LOGO"]["VALUE"], 240, 240);?>
            <img src="<?=$logo?>" alt="<?=$arResult["PROPERTIES"]["PLACE_TYPE"]["VALUE"][0]." ".trimCityName($arResult["NAME"])?>">
        </div>

        <div class="place-slider-item-bottom">
            <div class="place-slider-item-bottom__time">
                <?echo $arResult["PROPERTIES"]["PLACE_WORK_TIME_TEXT"]["VALUE"]?>
                <?drawSVG("watch.svg")?>
            </div>
            <div class="place-slider-item-bottom__address">
                <?echo $arResult["PROPERTIES"]["PLACE_ADRESS"]["VALUE"]?>
                <?drawSVG("address.svg")?>
            </div>
			
			<?$payment = GetMessage("PAYMENT_CACHE");
			if ($arResult["PROPERTIES"]["PLACE_COURIER_CARD"]["VALUE"]) {
				$payment .= " / ".GetMessage("PAYMENT_COURIER");
			}
			if ($arResult["PROPERTIES"]["PLACE_SBER_ONLINE"]["VALUE"]) {
				$payment .= " / ".GetMessage("PAYMENT_SBER");
			}?>
			<div class="place-slider-item-bottom__payment">
				<?=GetMessage("PAYMENT")." ".$payment;?>
				<?drawSVG("payment.svg")?>
			</div>
			
            <?if ($arResult["PROPERTIES"]["PLACE_DELIVERY"]["VALUE"]) {
                $delivery = GetMessage("IS_FREE");
                if ($arResult["PROPERTIES"]["PLACE_DELIVERY_PRICE"]["VALUE"] > 0) {
                    $delivery = GetMessage("FROM")." ".round($arResult["PROPERTIES"]["PLACE_DELIVERY_PRICE"]["VALUE"]).GetMessage("RUB");
                } else {
                    if ($arResult["PROPERTIES"]["PLACE_FREE_DELIVERY_FROM"]["VALUE"] > 0) {
                        $delivery .= GetMessage("FREE_FROM")." ".round($arResult["PROPERTIES"]["PLACE_FREE_DELIVERY_FROM"]["VALUE"]).GetMessage("RUB");
                    }
                }
                ?>
                <div class="place-slider-item-bottom__delivery">
                    <?=GetMessage("DELIVERY")." ".$delivery;?>
                    <?drawSVG("delivery.svg")?>
                </div>
            <?}?>
            <?if (false/*$arResult["PROPERTIES"]["PLACE_ACQUIRING"]["VALUE"]*/) {?>
                <?drawSVG("card.svg")?>
            <?}?>
        </div>

    </div>

	<?if ($arResult["PROPERTIES"]["PLACE_INTERRIORS_WSIGN"]["VALUE"]) {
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
            <div class="swiper-container" id="place<?=$arResult["ID"]?>_swiper">
                <div class="swiper-wrapper">
                    <?if ($GLOBALS["all_actions"][$arResult["ID"]]) { 
                        $actionPictureID = $GLOBALS["all_actions"][$arResult["ID"]]["pic"];
                        $actionPicture = cropImage($actionPictureID, 640, 150, true);
                        ?>
                        <a href="<?=CFile::GetPath($actionPictureID);?>" class="swiper-slide">
                            <img src="<?=$actionPicture?>">
                        </a>
                    <?}?>
                    <?foreach ($arResult["PROPERTIES"]["PLACE_INTERRIORS"]["VALUE"] as $photoID) {
                        $thumbPhoto = cropImage($photoID, 640, 150, true);
						if ($arResult["PROPERTIES"]["PLACE_INTERRIORS_WSIGN"]["VALUE"]) {
							$withWsign = CFile::ResizeImageGet($photoID, Array(), BX_RESIZE_IMAGE_PROPORTIONAL, true, $arWaterMark);
							$origPhoto = $withWsign["src"];
						} else {
							$origPhoto = CFile::GetPath($photoID);
						}?>
                        <a href="<?=$origPhoto;?>" class="swiper-slide"><img src="<?=$thumbPhoto?>" alt="" /></a>
                    <?}?>
                </div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </div>

        <script type="text/javascript">
            document.addEventListener("DOMContentLoaded", function(event) { 
                $('#place<?=$arResult["ID"]?>_swiper').magnificPopup({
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
            <?=$arResult["DETAIL_TEXT"]?>
        </div>
        <div class="detail-place-bottom">
            <div class="detail-place-bottom-right">
                <div class="detail-place-bottom__min-order">
                    <?=GetMessage("MIN_ORDER")." ".GetMessage("FROM");?> <span><?echo round($arResult["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"])?><?=GetMessage("RUB");?></span>
                </div>
                <div class="detail-place-bottom__delivery">
                    <span><?=GetMessage("DELIVERY_COST");?></span>
                    <?printZonesInfo($arResult["PROPERTIES"]["PLACE_ZONES_INFO"]["VALUE"]["TEXT"]);?>
                </div>
            </div>
        </div>

        <div class="detail-place-footer">
            <button class="detail-place-footer__favorites" data-id="<?=$arResult["ID"];?>"><?=GetMessage("ADD_FAVORITE");?><?drawSVG("favorite.svg")?></button>
            <?if ($arResult["PROPERTIES"]["PLACE_ZONES_SID"]["VALUE"]) {?>
                <a class="detail-place-footer__zone" data-sid="<?=$arResult["PROPERTIES"]["PLACE_ZONES_SID"]["VALUE"]?>" href="/ajax/zones.php?place=<?=$arResult["ID"]?>"><?=GetMessage("DELIVERY_ZONES");?><span></span></a>
            <?}?>
        </div>
    </div>
</div>
<?$MENU_STRUCT = placeMenuArray($arResult["ID"]);?>

<!--<pre>-->
<?
$currentBasket = currentBasketWithRecords();

//dump(currentBasketWithRecords());
?>
<!--</pre>-->


<?function jsonEncodeTables($tables) {
    $data = "[";
    foreach ($tables as $table) {
        $price = mb_substr($table['PRICE'], 0, strlen($table['PRICE']) - 3)." ".GetMessage("RUB");
        $jsonString = "{ id:\"".$table["ID"]."\", name:\"".$table["NAME"]."\", price:\"".$price."\", image_img:\"".$table["IMAGE"]."\"}, ";
        $data .= $jsonString;
    }
    $data .= "]";
    ?>
    <script type="text/javascript">
        tablesData = <?=$data?>;
    </script>
<?}?>

<?function jsonEncodeDishes($dishes, $sectionID) {
    $data = "[";
    foreach ($dishes as $dish) {
        
        $price = mb_substr($dish['PRICE'], 0, strlen($dish['PRICE']) - 3)." ".GetMessage("RUB");
        $units = ($dish["UNITS"]) ? $dish["UNITS"] : GetMessage("GR");
        $weight = $dish["WEIGTH"]." ".$units;
        $image = CFile::ResizeImageGet($dish["DETAIL_PICTURE"],  Array('width' => 1000, 'height' => 800), BX_RESIZE_IMAGE_PROPORTIONAL, true);
        $description =  str_replace("\n", " ", strip_tags($dish["DESCRIPTION"]));
        $jsonString = "{ id:\"".$dish["ID"]."\", name:\"".$dish["NAME"]."\", price:\"".$price."\", weight:\"".$weight."\", detWeight:\"".$dish["DET_WEIGHT"]."\", description:\"".$description."\", image_img:\"".CFile::GetPath($dish["DETAIL_PICTURE"])."\", width:\"".intval($image["width"])."\", height:\"".intval($image["height"])."\"}, ";
        $data .= $jsonString;
    }
    $data .= "]";
    //dump($data);
    ?>
    <script type="text/javascript">
    	sectionsData['<?="section_".$sectionID?>'] = <?=$data?>;
    </script>
<?}?>

<?function printDish($dish, $currentBasket, $active) {?>
    <div class="dishes-slider-item<?if ($dish["ID"] == $_REQUEST["dish"]) echo " pulse";?>" id="<?=$GLOBALS["edit_ids"][$dish['ID']]?>">
        <a href="<?=CFile::GetPath($dish["DETAIL_PICTURE"])?>" class="dishes-slider-item__pic" title="<?=str_replace("\n", " ", strip_tags($dish["DESCRIPTION"]))?>">
            <?$dishPic = cropImage($dish["DETAIL_PICTURE"], 220, 180);?>
            <div class="dishes-slider-item__image" style="background-image: url('<?=$dishPic?>');"></div>
            <div class="dishes-slider-item__pane">
                <?$units = ($dish["UNITS"]) ? $dish["UNITS"] : GetMessage("GR");?>
                <span class="dishes-slider-item__weight"><?=$dish["WEIGTH"]." ".$units?></span>
                <span class="dishes-slider-item__amount"><?=$dish["DET_WEIGHT"]?></span>
            </div>
        </a>
		<div class="dishes-slider-item__name_description">
			<p class="dishes-slider-item__name"><?=$dish["NAME"]?></p>
			<p class="dishes-slider-item__description"><?=str_replace("\n", " ", strip_tags($dish["DESCRIPTION"]))?></p>
		</div>
        <span><?=mb_substr($dish['PRICE'], 0, strlen($dish['PRICE']) - 3)?> <?=GetMessage("RUB_R");?></span>
        <a href="#other-place-popup" class="open-other-place-popup" style="color: #000;">
            <?
            $flag = false;
            foreach($currentBasket as $dishId => $record) {
                if($dishId == $dish["ID"]) {
                    $flag = true;
                    $amount = $record["QUANTITY"];
                    $recordID = $record["RECORD_ID"];
                }
            }
            ?>
            <button class="dishes-slider-item__btn<?echo ($active) ? " active" : "";?>" data-dish-id="<?=$dish["ID"]?>" data-record="<?=$recordID?>">
                <span class="dishes-slider-btn__start" <?if($flag) echo 'style="display: none;"'?>>
                    <?=GetMessage("ORDER");?>
                </span>
                <span class="dishes-slider-btn__order" <?if($flag) echo 'style="display: block;"'?>>
                    <span class="dishes-slider-btn__less"></span>
                    <span class="dishes-slider-btn__amount"><?if($flag) echo $amount?> <?=GetMessage("AMOUNT");?></span>
                    <span class="dishes-slider-btn__more"></span>
                </span>
            </button>
        </a>
        
    </div>
<?}?>

<div class="detail-menu">
    <div class="detail-menu-tabs">
        <div class="detail-menu-left">
        <?//$isFirstButton = true;
        $firstType = current($MENU_STRUCT);
        $activeTypeID = $firstType["ID"];
        $showReviews = ($_REQUEST["reviews"] === "");

        if ($arResult["PROPERTIES"]["PLACE_MFIRST_PAGE"]["VALUE"]) {
            if ($MENU_STRUCT[$arResult["PROPERTIES"]["PLACE_MFIRST_PAGE"]["VALUE"]]) {
                $activeTypeID = $arResult["PROPERTIES"]["PLACE_MFIRST_PAGE"]["VALUE"];
            } else {
                $activeTypeID = getParentSection($arResult["PROPERTIES"]["PLACE_MFIRST_PAGE"]["VALUE"]);
                $activeSubtypeID = $arResult["PROPERTIES"]["PLACE_MFIRST_PAGE"]["VALUE"];
            }
        }

        if ($_REQUEST["type"]) {
            $parentType = getParentSection($_REQUEST["type"]);
            if ($parentType) {
                $activeTypeID = $parentType;
                $activeSubtypeID = $_REQUEST["type"];
            } else {
                $activeTypeID = $_REQUEST["type"];
                $activeSubtypeID = false;
            }
        }

        if ($_REQUEST["dish"]) {
            if(CModule::IncludeModule("iblock")){
                $res = CIBlockElement::GetByID($_REQUEST["dish"]);
                if($arRes = $res->Fetch()) {
                    $typeID = $arRes["IBLOCK_SECTION_ID"];
                    $parentType = getParentSection($typeID);
                    if ($parentType) {
                        $activeTypeID = $parentType;
                        $activeSubtypeID = $_REQUEST["type"];
                    } else {
                        $activeTypeID = $_REQUEST["type"];
                        $activeSubtypeID = false;
                    }
                }
            }
        }

        if ($showReviews) {
            $activeTypeID = false;
            $activeSubtypeID = false;
        }

        ?>
        <?foreach($MENU_STRUCT as $menuTypeButton):?>
            <button<?if($menuTypeButton["ID"] == $activeTypeID) {echo ' class="active"';}?>>
                <?=$menuTypeButton["NAME"];?>
                <?$menuTypeIcon = cropImage($menuTypeButton["ICON"], 60, 60, true);?>
                <img src="<?=$menuTypeIcon?>" alt="">
            </button>
        <?endforeach;?>
        </div>

        <div class="detail-menu-right">
            <?if ($arResult["PROPERTIES"]["PLACE_SCHEME"]["VALUE"]) {?>
            <button class="detail-menu__reservation">
                <?=GetMessage("RESERVATION");?>
                <?drawSVG("reservation.svg")?>
            </button>
            <?}?>
            <button class="detail-menu__reviews<?if ($showReviews) echo " active";?>">
                <?=GetMessage("REVIEWS");?>
                <?drawSVG("reviews.svg")?>
                <span></span>
            </button>
        </div>
    </div>
    <script type="text/javascript">
    	var sectionsData = {};
    </script>
    <div class="detail-menu-bottom">
        <?$todayOutput = false;
        if ($arResult["PROPERTIES"]["PLACE_OUTPUTS"]["VALUE"]) {
            $todayOutput = checkOutputDays($arResult["PROPERTIES"]["PLACE_OUTPUTS"]["VALUE"]);
        }
        $placeClosed = !isPlaceOpened($arResult["PROPERTIES"]["PLACE_OPEN_HOUR"]["VALUE"], $arResult["PROPERTIES"]["PLACE_CLOSE_HOUR"]["VALUE"]);
        $placeSoon = ($arResult["PROPERTIES"]["PLACE_COMINGSOON"]["VALUE"]) ? true : false;
        $dishesActive = (!$todayOutput && !$placeClosed && !$placeSoon);
        ?>
        <?$i = 0;?>
        <?foreach($MENU_STRUCT as $menuTypeContent):?>
            <div class="detail-menu-content<?if ($menuTypeContent["ID"] == $activeTypeID) echo " active";?>">
                <?
				$alert = "";
				if ($todayOutput) {
                    $alert = GetMessage("ORDER_IMPOSSIBLE").GetMessage("ORDER_OUTPUT");
                } elseif ($placeClosed) {
                    $alert = GetMessage("ORDER_IMPOSSIBLE").GetMessage("TIME_FROM")."<b>".round($arResult["PROPERTIES"]["PLACE_OPEN_HOUR"]["VALUE"]).":00</b>".GetMessage("TIME_FOR")."<b>".round($arResult["PROPERTIES"]["PLACE_CLOSE_HOUR"]["VALUE"]).":00</b>";
                } elseif ($placeSoon) {
                    $alert = GetMessage("ORDER_IMPOSSIBLE").GetMessage("PLACE_SOON");
                }?>
				
				<?if ($alert != "") {?>
				<div class="detail-menu-message"><?=$alert?></div>
				<?}?>
				
                <?if($menuTypeContent["SUBTYPES"]):?>
                    <div class="detail-menu-content__top">
                        <?
                        if ($menuTypeContent["ID"] == $activeTypeID && $activeSubtypeID) {
                            $isFirstSubButton = false;
                            $isFirstSection = false;
                        } else {
                            $isFirstSubButton = true;
                            $isFirstSection = true;
                        }
                        ?>
                        <?foreach($menuTypeContent["SUBTYPES"] as $menuSubtype):?>
                            <button<?if($menuSubtype["ID"] == $activeSubtypeID || $isFirstSubButton) {echo ' class="active"'; $isFirstSubButton = false;}?>><?=$menuSubtype["NAME"]?></button>
                        <?endforeach;?>
                    </div>
                    <div class="detail-menu-dishes">
                        <?foreach($menuTypeContent["SUBTYPES"] as $menuSubContent):?>
                            <div class="detail-menu-dishes__section<?if($menuSubContent["ID"] == $activeSubtypeID || $isFirstSection) {echo ' active'; $isFirstSection = false;}?>" id="section_<?=$menuSubContent["ID"]?>">
                                <?
                                jsonEncodeDishes($menuSubContent["DISHES"], $menuSubContent["ID"]);
                                ?>
                                <?foreach($menuSubContent["DISHES"] as $menuDish):
                                    printDish($menuDish, $currentBasket, $dishesActive);
                                endforeach;?>
                            </div>
                        <?endforeach;?>
                    </div>
                <?else:?>
                    <div class="detail-menu-dishes" id="section_<?=$menuTypeContent["ID"]?>">
                        <?
                        jsonEncodeDishes($menuTypeContent["DISHES"], $menuTypeContent["ID"]);
                        ?>
                        <?foreach($menuTypeContent["DISHES"] as $menuDish):
                            printDish($menuDish, $currentBasket, $dishesActive);
                        endforeach;?>
                    </div>
                <?endif?>
            </div>
            <?$i++;?>
        <?endforeach;?>
        <?if ($arResult["PROPERTIES"]["PLACE_SCHEME"]["VALUE"]) {
            jsonEncodeTables(getTablesOfPlace ($arResult["ID"]));
            ?>
            <div class="reservation-content">
                <?echo file_get_contents("http://".$_SERVER['HTTP_HOST']."/".CFile::GetPath($arResult["PROPERTIES"]["PLACE_SCHEME"]["VALUE"]));?>
            </div>
        <?}?>
        <div class="reviews-content<?if ($showReviews) echo " active";?>">
            <?$APPLICATION->IncludeComponent(
	"bitrix:catalog.comments", 
	"reviews", 
	array(
		"BLOG_TITLE" => "Comments",
		"BLOG_URL" => "catalog_comments",
		"BLOG_USE" => "N",
		"CACHE_TIME" => "0",
		"CACHE_TYPE" => "A",
		"COMMENTS_COUNT" => "5",
		"COMPONENT_TEMPLATE" => "reviews",
		"ELEMENT_CODE" => "",
		"ELEMENT_ID" => $_REQUEST["ID"],
		"EMAIL_NOTIFY" => "N",
		"FB_APP_ID" => "1121776681198256",
		"FB_COLORSCHEME" => "light",
		"FB_ORDER_BY" => "social",
		"FB_TITLE" => "Facebook",
		"FB_USE" => "N",
		"FB_USER_ADMIN_ID" => "",
		"IBLOCK_ID" => "5",
		"IBLOCK_TYPE" => "catalog",
		"PATH_TO_SMILE" => "/bitrix/images/forum/smile/",
		"RATING_TYPE" => "standart",
		"SHOW_DEACTIVATED" => "N",
		"SHOW_RATING" => "Y",
		"SHOW_SPAM" => "Y",
		"TEMPLATE_THEME" => "blue",
		"URL_TO_COMMENT" => "",
		"VK_API_ID" => "4573601",
		"VK_TITLE" => GetMessage("VKONTAKTE"),
		"VK_USE" => "Y",
		"WIDTH" => "",
		"CHECK_DATES" => "Y"
	),
	false
);?>
            <!--div class="reviews-content-bottom">
                <div class="reviews-vkontakte__cont">
                    Vkontakte content
                </div>
                <div class="reviews-facebook__cont">
                    Facebook content
                </div>
            </div-->
        </div>
    </div>
	<div class="detail-menu-footnote">
	<?=$arResult["PROPERTIES"]["PLACE_FOOTNOTE"]["VALUE"]?>
	</div>
</div>

<!--<a href="#other-place-popup" class="open-other-place-popup" style="color: #000;">Show popup</a>-->

<!--<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function(event) { 
        $('.open-other-place-popup').magnificPopup({
            type:'inline',
            midClick: true
        });
    });
</script>-->

<div style="display: none;">
    <div id="other-place-popup">
    <p><?=GetMessage("POPUP_OTHER_PLACE")?></p>
    <button class="popup-yes"><?=GetMessage("POPUP_YES")?></button>
    <button class="popup-no"><?=GetMessage("POPUP_NO")?></button>
    </div>
</div>

<?
$notAuthorised = !$USER->IsAuthorized();
$isClient = in_array(5, $USER->GetUserGroupArray());
if (($alert != "") && ($notAuthorised || $isClient)) {?>
<div style="display: none;">
    <div id="place-alert-popup" class="white-popup">
        <p><?=$alert?></p>
    </div>
</div>
<?}?>

