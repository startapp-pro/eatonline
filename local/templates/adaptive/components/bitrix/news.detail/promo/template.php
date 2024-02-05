<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $arResult
 */
?>

<div class="right-menu _dark js-screen-promo">
    <div class="eo-promo__item-detail">
        <a class="right-menu__back js-screen-promo-close">назад</a>
        <img alt="<?= $arResult['NAME'] ?>" loading="lazy" src="<?= $arResult['DETAIL_PICTURE']['SRC'] ?>" />
        <div class="eo-promo__about detail">
            <span><?= $arResult['PLACE']['NAME'] ?></span>
            <? if ($arResult['ACTIVE_TO']): ?>
                <span>до <?= CStringHelper::formatDateToDayMonth($arResult['ACTIVE_TO']) ?></span>
            <? endif; ?>
        </div>
        <span class="right-menu__title"><?= $arResult['NAME'] ?></span>
        <div class="eo-promo__about pale">Условия</div>
        <div class="right-menu__text">
            <?= $arResult['DETAIL_TEXT'] ?>
        </div>
        <a href="/places/<?= $arResult['PLACE']['CODE'] ?>/" class="right-menu__button">Перейти в меню заведения</a>
    </div>
</div>