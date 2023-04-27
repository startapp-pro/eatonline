<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
setPageTitle(GetMessage("DISHES_SEARCH_TITLE"));?>
<?
$APPLICATION->AddHeadScript('/bitrix/templates/desktop/components/bitrix/news.list/dtype_places_list/script.js');
$APPLICATION->AddHeadScript('/bitrix/templates/desktop/components/bitrix/catalog.section.list/dtypes_on_main/script.js');

$searchText = $_REQUEST["SEARCH_TEXT"];

$searchText = strtolower($searchText);

//$searchText = iconv('UTF-8', 'WINDOWS-1251', $searchText);
// echo "Search for: ".$searchText;

if ($searchText) {
    setPageTitle(GetMessage("DISHES_SEARCH_BY_TITLE").$searchText);
}

$RESULT_PLACES = searchDishes($searchText);
// dump($RESULT_PLACES);
?>



<!-- dish-search-->
<div class="dish-search dish-search-page">
    <form class="dish-search-form" action="">
        <input type="text" name="dish_search_request" placeholder="<?=GetMessage("SEARCH_BY_DISHES")?>"/>
        <button type="submit">
        <?drawSVG("magnifier.svg")?>
        </button>
    </form>
</div>
<!-- dish-search-->



<div class="dishes-list">
    <?$sliderCounter = 0;?>
    <?foreach($RESULT_PLACES as $arItem):?>

        <?//dump($arItem);?>

        <div class="detail-place">
            <a href="<?=$arItem["PLACE_INFO"]["DETAIL_PAGE_URL"]?>" class="detail-place-left">
                <div class="place-slider-item-top">
                    <span class="place-slider-item-top__title"><?=trimCityName($arItem["PLACE_INFO"]["NAME"])?></span>
                    <span class="place-slider-item-top__type"><?=$arItem["PLACE_INFO"]["PROPERTY_PLACE_TYPE_VALUE"]?></span>
                </div>
                <div class="place-slider-item-middle">
                    <?
                    $logo = cropImage($arItem["PLACE_INFO"]["PROPERTY_PLACE_LOGO_VALUE"], 240, 240);
                    ?>
                    <img src="<?=$logo?>" alt="<?=$arItem["PLACE_INFO"]["PROPERTY_PLACE_TYPE_VALUE"]." ".trimCityName($arItem["PLACE_INFO"]["NAME"])?>">
                </div>
                
                <div class="detail-place-bottom">
                    <div class="place-slider-item-bottom">
                        <div class="place-slider-item-bottom__time">
                            <?echo $arItem["PLACE_INFO"]["PROPERTY_PLACE_WORK_TIME_TEXT_VALUE"]?>
                            <?drawSVG("watch.svg")?>
                        </div>
                        <div class="place-slider-item-bottom__address">
                            <?echo $arItem["PLACE_INFO"]["PROPERTY_PLACE_ADRESS_VALUE"]?>
                            <?drawSVG("address.svg")?>
                        </div>
                        <?if ($arItem["PLACE_INFO"]["PROPERTY_PLACE_DELIVERY_VALUE"]) {
                            $delivery = GetMessage("IS_FREE");
                            if ($arItem["PLACE_INFO"]["PROPERTY_PLACE_DELIVERY_PRICE_VALUE"] > 0) {
                                $delivery = GetMessage("FROM")." ".$arItem["PLACE_INFO"]["PROPERTY_PLACE_DELIVERY_PRICE_VALUE"].GetMessage("RUB");
                            } else {
                                if ($arItem["PLACE_INFO"]["PROPERTY_PLACE_FREE_DELIVERY_FROM_VALUE"] > 0) {
                                    $delivery .= GetMessage("FREE_FROM")." ".$arItem["PLACE_INFO"]["PROPERTY_PLACE_FREE_DELIVERY_FROM_VALUE"].GetMessage("RUB");
                                }
                            }?>
                            <div class="place-slider-item-bottom__delivery">
                                <?=GetMessage("DELIVERY")." ".$delivery;?>
                                <?drawSVG("delivery.svg")?>
                            </div>
                        <?}?>
                        <?if ($arItem["PLACE_INFO"]["PROPERTY_PLACE_ACQUIRING_VALUE"]) {?>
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
                            <?foreach($arItem['DISHES'] as $dish):?>
                                <div class="swiper-slide dishes-slider-item">
                                    <a href="<?=$arItem["PLACE_INFO"]["DETAIL_PAGE_URL"]."?dish=".$dish["ID"]?>" class="dishes-slider-item__pic" title="<?=str_replace("\n", " ", strip_tags($dish["DESCRIPTION"]))?>">
                                        <?$pic = cropImage($dish["DETAIL_PICTURE"], 220, 180);?>
                                        <div class="dishes-slider-item__image" style="background-image: url('<?=$pic?>');"></div>
                                        <div class="dishes-slider-item__pane">
                                            <?$units = ($dish["OTHER_UNITS"]) ? $dish["OTHER_UNITS"] : GetMessage("GR");?>
                                            <span class="dishes-slider-item__weight"><?=$dish['WEIGTH']." ".$units?></span>
                                            <span class="dishes-slider-item__amount"><?=$dish["DET_WEIGHT"]?></span>
                                        </div>
                                    </a>
                                    <p><?=$dish['NAME']?></p>
                                    <span><?=mb_substr($dish['PRICE'], 0, strlen($dish['PRICE']) - 3)?> <?=GetMessage("RUB");?></span>
                                    <a data-dish-id="<?=$dish["ID"]?>" class="dishes-slider-item__btn"><?=GetMessage("ORDER");?></a>
                                </div>
                            <?endforeach;?>
                        </div>
                    </div>
                    <div class="pagination-wrapper">
                        <div class="swiper-pagination dishes-swiper-pagination<?=$sliderCounter++?>"></div>
                    </div>
                </div>

            </div>
        </div>
    <?endforeach;?>
</div>

<a href="#other-place-popup" class="open-other-place-popup" style="color: #000;"></a>

<div style="display: none;">
    <div id="other-place-popup">
    <p><?=GetMessage("POPUP_OTHER_PLACE")?></p>
    <button class="popup-yes"><?=GetMessage("POPUP_YES")?></button>
    <button class="popup-no"><?=GetMessage("POPUP_NO")?></button>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var searchedWord = '<?echo $searchText?>';
        var topDishInput = document.querySelector('.dish-search-form input');
        topDishInput.value = searchedWord;

        var dishItemNames = document.querySelectorAll('.dishes-slider-item p');
        dishItemNames.forEach(function(item, i, arr) {
            var name = item.innerHTML;
            var lowerName = name.toLowerCase();
            if(lowerName.indexOf(searchedWord) !== -1) {
                // Word
                if(name.indexOf(searchedWord.charAt(0).toUpperCase() + searchedWord.substr(1)) !== -1) {
                    var newName = name.replace(searchedWord.charAt(0).toUpperCase() + searchedWord.substr(1), '<b>' + searchedWord.charAt(0).toUpperCase() + searchedWord.substr(1) +'</b>');
                }
                // WORD
                else if (name.indexOf(searchedWord.toUpperCase()) !== -1) {
                    var newName = name.replace(searchedWord.toUpperCase(), '<b>' + searchedWord.toUpperCase() +'</b>');
                }
                // word
                else {
                    var newName = name.replace(searchedWord, '<b>' + searchedWord +'</b>');
                }
                item.innerHTML = newName;
            }
        });
    });
</script>



<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>