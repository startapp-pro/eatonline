<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $arResult
 * @var $arParams
 */
?>

<div class="sidebar-wrapper js-cart-sidebar"
     data-min-order="<?= $arResult['PLACE']['PROPERTIES']['PLACE_MIN_ORDER']['VALUE'] ?>"
     data-current-order="<?= $arResult['ORDER_PRICE'] ?>"
     data-cart-place-id="<?= CCart::getInstance()->getCurrentPlaceID() ?>">
    <div class="corf-head flex align-center justify-between">
        <span class="h2"><b>Корзина <?= (!$arResult['ITEMS']) ? ' пуста' : ''?></b></span>
        <? if ($arResult['ITEMS']): ?>
            <a rel="nofollow" href="#" class="clear-cart js-clear-cart">Очистить</a>
        <? endif; ?>
    </div>
    <? if ($arResult['ITEMS']): ?>
        <? foreach ($arResult['ITEMS'] as $item): ?>
            <div data-cart-id="<?= $item['ID'] ?>" class="corf-inner flex align-center justify-between js-cart-item">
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
            <span class="sidebar-total-title <? if (!$arResult['NEED_TO_COMPLETE']) echo ' hidden' ?> js-min-order-notify" data-min-order="<?= CCart::getInstance()->getCurrentPlaceMinOrder() ?>">До минимального заказа ещё <b><?= $arResult['NEED_TO_COMPLETE'] ?></b> &#8381</span>
            <a rel="canonical" href="<?= $arResult['NEED_TO_COMPLETE'] ? '#' : '/checkout/' ?>" class="sidebar-total-price<? if ($arResult['NEED_TO_COMPLETE']) echo ' inactive' ?> flex align-center justify-between js-order-link">
                <span class="stp-text">К оплате</span>
                <span class="total-price"><span class="js-order-total"><?= $arResult['ORDER_PRICE'] ?></span> рублей</span>
            </a>
        </div>
    <? endif; ?>
</div>
