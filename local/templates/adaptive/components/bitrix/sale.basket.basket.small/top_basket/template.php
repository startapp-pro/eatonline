<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $arResult
 */
?>

<a href="/checkout/" class="header-cart <?= $arResult['SUMMARY'] < 0 ? '' : 'header-cart--not-empty'?>" title="Перейти в корзину">
    <span class="icon icon--lg">
        <svg>
            <use xlink:href="#icon-cart"></use>
        </svg>
    </span>
    <? if ($arResult['SUMMARY'] > 0) : ?>
        <span class="header-cart__content"><?= $arResult['SUMMARY']?> руб.</span>
    <? endif; ?>
</a>
