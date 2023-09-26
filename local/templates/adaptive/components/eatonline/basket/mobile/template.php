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
?>
<div class="fixed-price-wrapper js-min-order-alert js-cart-view<? if (CCart::getInstance()->isCartEmpty()) echo ' hidden' ?>" data-min-price="<?= $arResult['PLACE']['PROPERTIES']['PLACE_MIN_ORDER']['VALUE'] ?>">
    <a rel="nofollow" href="/checkout/" class="fixed-price-info flex align-center justify-between">
        <p class="js-min-order-notify<? if (!$arResult['NEED_TO_COMPLETE'] || $arResult['ORDER_PRICE'] < 1) echo ' hidden'?>">До минимального заказа <br>ещё <b><span class="js-min-price"><?= $arResult['PLACE']['PROPERTIES']['PLACE_MIN_ORDER']['VALUE'] - $arResult['ORDER_PRICE'] ?></span> &#8381</b></p>
        <div class="fixed-price-col flex align-center justify-between">
            <span class="fixed-price-text">К заказу</span>
            <span class="fixed-price-text"><span class="js-order-total"><?= $arResult['ORDER_PRICE'] ?></span> &#8381 <span class="icon icon--sm"><svg><use xlink:href="#icon-arrow"></use></svg></span></span>
        </div>
    </a>
</div>