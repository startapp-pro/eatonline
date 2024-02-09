<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $USER
 * @var $arResult
 */
$this->setFrameMode(true);
?>
<div class="right-menu _dark js-user-orders">
    <a class="right-menu__back js-user-orders-close">назад</a>
    <div class="right-menu__title">История заказов</div>
    <? foreach ($arResult as $order): ?>
        <div class="eo-order js-screen-order-open" data-order-number="<?= $order['ACCOUNT_NUMBER'] ?>">
            <div class="eo-order__info">
                <div class="eo-order__block strong">
                    <span><?= $order['PLACE_NAME'] ?></span>
                    <span><?= $order['PRICE'] ?> &#x20bd;</span>
                </div>
                <div class="eo-order__block pale font-400">
                    <span>Номер: <?= $order['ACCOUNT_NUMBER'] ?></span>
                    <span><?= CStringHelper::formatOrderDate($order['DATE_INSERT']) ?></span>
                </div>
            </div>
            <div class="eo-order__block eo-order__pictures">
                <? foreach ($order['DISHES'] as $dish): ?>
                <div class="eo-order__picture-container">
                    <? if ($dish['QUANTITY'] > 1): ?>
                        <span class="eo-order__dish-counter pale">&#215;<?= $dish['QUANTITY'] ?></span>
                    <? endif; ?>
                    <img alt="<?= $dish['NAME'] ?>" loading="lazy" src="<?= $dish['DETAIL_PICTURE'] ? $dish['DETAIL_PICTURE'] : '/local/templates/adaptive/img/no-image.svg' ?>" />
                </div>
                <? endforeach; ?>
                <? if ($order['DISHES_COUNT'] > 5): ?>
                    <span class="pale">
                        +<?= $order['DISHES_COUNT'] - 5 ?>
                    </span>
                <? endif; ?>
            </div>
            <span class="eo-order__status pale"><?= COrder::$statusNames[COrder::$orderStatuses[$order['STATUS_ID']]] ?></span>
        </div>
    <? endforeach; ?>
</div>
<style>
    .eo-order {
        border-radius: 20px;
        background-color: #fff;
        display: flex;
        margin-top: 10px;
        width: 100%;
        flex-direction: column;
        padding: 22px 20px;
    }
    .eo-order__info {
        display: flex;
        flex-direction: column;
    }
    .eo-order__block {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
    }
    .strong {
        font: 700 14px/171% Inter, sans-serif;
    }
    .font-400 {
        font: 400 12px/200% Inter, sans-serif;
    }
    .eo-order__pictures {
        display: flex;
        align-items: center;
        margin-top: 13px;
        width: 95px;
    }
    .eo-order__status {
        color: #21201f;
        letter-spacing: -0.24px;
        margin-top: 13px;
        font: 400 12px/200% Inter, sans-serif;
    }
</style>