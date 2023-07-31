<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$this->setFrameMode(true);?>

<!-- dish-search-->
  <!--div class="dish-search">
    <form class="dish-search-form" action="">
      <input type="text" name="dish_search_request" placeholder="<?//=GetMessage("SEARCH_BY_DISHES")?>"/>
      <button type="submit">
        <?//drawSVG("magnifier.svg")?>
      </button>
    </form>
  </div-->
<!-- dish-search-->

<?if ($arResult["SECTIONS_COUNT"] > 0) {?>
<!-- dish-slider-->
<div class="dish-slider">
    <div class="swiper-container main-dish-slider">
        <div class="swiper-wrapper">
            <?foreach ($arResult['SECTIONS'] as &$arSection) {
                if ($arSection["UF_DTYPE_COL_ICON"] && ($arSection["CODE"])) {
                        //dump($arSection);
                        $imageSRC = CFile::GetPath($arSection["UF_DTYPE_COL_ICON"]);?>
                        <a href="/<?=$arSection["CODE"]?>" class="swiper-slide dish-slider-item" style="background-image:url(<?=$imageSRC;?>);">
                            <div class="dish-slider-item__text">
                                <?=$arSection["NAME"];?>
                            </div>
                        </a>
                        <?
                    }
                }
		unset($arSection);
		?>
        </div>
    </div>
    <div class="pagination-wrapper">
        <div class="dish-slider-pagination"></div>
    </div>
</div>

<?}?>
