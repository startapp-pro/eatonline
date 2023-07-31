<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $arResult
 */
?>

<a rel="nofollow" href="/checkout/" class="header-cart <?= $arResult['SUMMARY'] < 1 ? '' : 'header-cart--not-empty'?> js-top-cart" title="Перейти в корзину">
    <span class="icon icon--lg">
        <svg>
            <use xlink:href="#icon-cart"></use>
        </svg>
    </span>
    <? if ($arResult['SUMMARY'] > 0) : ?>
        <span class="header-cart__content"><span class="js-order-total"><?= $arResult['SUMMARY']?></span> руб.</span>
    <? endif; ?>
</a>
