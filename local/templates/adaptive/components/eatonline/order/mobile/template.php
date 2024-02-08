<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $USER
 * @var $arResult
 */
$this->setFrameMode(true);

?>
<div class="right-menu _dark js-user-order">
    <a class="right-menu__back js-user-order-close">назад</a>
    <div>
        <div class="eo-order__head">
            <div class="eo-order__head-place">
                <?= $arResult['PLACE']['NAME'] ?>
            </div>
            <div class="eo-order__place-link">
                <a href="/places/<?= $arResult['PLACE']['CODE'] ?>/">Перейти</a>
            </div>
        </div>
        <div class="eo-order__field pale with-line">
            <span>Заказ</span>
            <span>№ <?= $arResult['ACCOUNT_NUMBER'] ?></span>
        </div>
        <div class="eo-order__field pale with-line">
            <span>Дата</span>
            <span><?= $arResult['DATE_FORMATTED'] ?></span>
        </div>
        <div class="eo-order__field pale">
            <span>Статус</span>
            <span><?= $arResult['STATUS'] ?></span>
        </div>
    </div>
    <div class="eo-order__buttons">
        <div class="eo-order__buttons-item _repeat js-repeat-order" data-order-number="<?= $arResult['ACCOUNT_NUMBER'] ?>">
            <span>Повторить заказ</span>
        </div>
        <? /*
        <div class="eo-order__buttons-item _message">
            <span>Чат поддержки</span>
        </div>
        <div class="eo-order__buttons-item _receipt">
            <span>Чеки</span>
        </div>
        */ ?>
        <div class="eo-order__buttons-item _paint js-screen-review-open"
             data-place-name="<?= $arResult['PLACE']['NAME'] ?>"
             data-order-number="<?= $arResult['ACCOUNT_NUMBER'] ?>"
             data-order-date="<?= $arResult['DATE_FORMATTED'] ?>">
            <span>Оставить отзыв</span>
        </div>
    </div>
    <div class="eo-order__palette">
        <div class="eo-order__title">Ваш заказ</div>
            <? foreach ($arResult['DISHES'] as $dish): ?>
                <? $dish['MEASURE'] = empty($dish['PROPERTIES']['DISH_BY_UNITS']['VALUE']) ? 'гр' : $dish['PROPERTIES']['DISH_BY_UNITS']['VALUE'] ?>
            <div class="eo-order-dish">
                <img loading="lazy" src="<?= $dish['DETAIL_PICTURE'] ? cropImage($dish['DETAIL_PICTURE'], 60, 60) : '/local/templates/adaptive/' ?>" alt="<?= $dish['NAME'] ?>">
                <div class="eo-order__dish-info">
                    <span><?= $dish['NAME'] ?></span>
                    <span class="pale"><?= $dish['CATALOG_WEIGHT'] ?> <?= $dish['MEASURE'] ?></span>
                </div>
                <span><?= $dish['CATALOG_PRICE_1'] ?> &#8381</span>
            </div>
            <? endforeach; ?>
    </div>
    <div class="eo-order__palette">
        <div class="eo-order__title">Детали заказа</div>
        <div class="eo-order__detail pale">Адрес доставки</div>
        <div class="eo-order__detail _with-line">
            <?= $arResult['ADDRESS'] ? $arResult['ADDRESS'] : 'Не указан' ?>
        </div>
        <div class="eo-order__detail pale">Оплата</div>
        <div class="eo-order__detail">
            <div>Стоимость заказа</div>
            <div><?= $arResult['PRICE'] ?> &#8381</div>
        </div>
        <div class="eo-order__detail">
            <div>Доставка</div>
            <div><?= 0 ?> &#8381</div>
        </div>
        <div class="eo-order__detail font-700">
            <div>Итого</div>
            <div><?= $arResult['PRICE'] ?> &#8381</div>
        </div>
    </div>
</div>