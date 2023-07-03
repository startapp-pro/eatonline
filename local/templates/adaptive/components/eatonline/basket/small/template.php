<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $arResult
 * @var $arParams
 */
?>

<div class="sidebar-wrapper js-cart-sidebar" data-cart-place-id="<?= CCart::getInstance()->getCurrentPlaceID() ?>">
    <div class="corf-head flex align-center justify-between">
        <span class="h2"><b>Корзина <?= (!$arResult['ITEMS']) ? ' пуста' : ''?></b></span>
        <? if ($arResult['ITEMS']): ?>
            <a rel="nofollow" href="#" class="clear-cart js-clear-cart">Очистить</a>
        <? endif; ?>
    </div>
    <? if ($arResult['ITEMS']): ?>
        <? foreach ($arResult['ITEMS'] as $item): ?>
            <div id="<?= $item['ID'] ?>" class="corf-inner flex align-center justify-between js-cart-item">
                <div class="corf-inner-info flex align-center">
                    <div class="corf-inner-img">
                        <? $picture = cropImage($item['DETAIL_PICTURE'], 70, 70) ?>
                        <img src="<?= $picture ?>" alt="<?= $item['NAME'] ?>">
                    </div>
                    <div class="corf-inner-descript">
                        <span class="corf-inner-title"><?= $item['NAME'] ?></span>
                        <div class="corf-inner-option flex">
                            <span class="corf-prod-price"><?= $item['CATALOG_PRICE_1'] ?> &#8381</span>
                            <span class="corf-prod-weight"><?= $item['CATALOG_WEIGHT'] ?> гр</span>
                        </div>
                    </div>
                </div>
                <div class="corf-num">
                    <div class="number">
                        <div class="min js-del"></div>
                        <input type="text" value="<?= $item['QUANTITY'] ?>" size="5">
                        <div class="max js-add"></div>
                    </div>
                </div>
            </div>
        <? endforeach; ?>
        <div class="sidebar-total">
            <? if ($arResult['ORDER_PRICE'] < $arResult['PROPERTY_PLACE_MIN_ORDER_VALUE']): ?>
                <span class="sidebar-total-title">До минимального заказа ещё <b><?= $arResult['PROPERTY_PLACE_MIN_ORDER_VALUE'] - $arResult['ORDER_PRICE'] ?> &#8381</b></span>
            <? endif; ?>
            <a rel="canonical" href="/checkout/" class="sidebar-total-price flex align-center justify-between">
                <span class="stp-text">К оплате</span>
                <span class="total-price"><span class="js-order-total"><?= $arResult['ORDER_PRICE'] ?></span> рублей</span>
            </a>
        </div>
    <? endif; ?>
</div>
