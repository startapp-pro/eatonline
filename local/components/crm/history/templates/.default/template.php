<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * Bitrix vars
 * @global CMain $APPLICATION
 * @global CUser $USER
 * @var array $arParams
 * @var array $arResult
 * @param CBitrixComponentTemplate $this
 */
?>

<h2 class="title">История заказов</h2>
<form method="post" action="/crm/<?= $_REQUEST['place'] ?>/history/">
    <div class="filter-row flex flex--center">
        <span class="filter-row__text">Начиная с</span>
        <div class="date">
            <input value="<?= $arParams['from'] ?>" name="from" class="input" type="text" id="date1">
        </div>
        <span class="filter-row__text">До</span>
        <div class="date">
            <input value="<?= $arParams['to'] ?>" name="to" class="input" type="text" id="date2">
        </div>
    </div>
    <div class="btn-container text-center" style="margin-bottom: 30px;">
        <button name="action" type="submit" class="btn-orange">Выбрать</button>
    </div>
</form>
<div class="history-block row-block flex flex--wrap">
    <? foreach($arResult['STATUSES'] as $tabStatus): ?>
        <? foreach($arResult['ORDERS'][$tabStatus] as $order): ?>
            <div class="order-item-container">
                <div class="order-item flex">
                    <div class="order__left flex">
                        <div class="order-list-container">
                            <div class="order-data">
                                <span class="order-data__title">Номер / код заказа</span>
                                <span class="order-data__value"><?= $order['ID'] ?> / <?= $order['ACCOUNT_NUMBER'] ?></span>
                            </div>
                            <ul class="order-list js-list">
                                <? foreach ($order['DISHES'] as $dish): ?>
                                    <li><?= sprintf('%s %s x%s', $dish['NAME'], $dish['PRICE'], $dish['QUANTITY']) ?></li>
                                <? endforeach; ?>
                            </ul>
                            <p class="sum_order">Сумма заказа:</p>
                            <p class="sum"><?= intval($order['PRICE']) + intval($order['BONUS_PAY']) ?> р.</p>
                            <? if (count($order['DISHES']) - 1 > 5): ?>
                                <span class="more-text">Еще позиции</span>
                            <? endif; ?>
                        </div>
                        <? if (count($order['DISHES']) - 1 > 5): ?>
                            <a href="#" class="btn-white js-more">Раскрыть</a>
                        <? endif; ?>
                    </div>
                    <div class="order__right flex">
                        <div class="order__right__data">
                            <div class="order-data">
                            <span class="order-data__title">
                                Выдать <span class="order-data__place"><?= $order['PLACE']; ?></span>
                            </span>
                                <span class="order-data__value"><em
                                            class="order-data__time"><?= $order['FOR_TIME'] ?></em> <em
                                            class="order-data__tableware">на <?= $order['PERSONS'] ?><em
                                                class="fa fa-user"></em></em></span>
                            </div>
                        </div>
                        <div class="order__right__comment">
                            <div class="order-comment">
                                <div class="order-comment__title">Комментарий</div>
                                <div class="order-comment__value"><?= $order['USER_DESCRIPTION'] ? $order['USER_DESCRIPTION'] : '—' ?></div>
                            </div>
                        </div>
                        <div class="btn-group">
                            <?
                                $date = strtotime($order['DATE_UPDATE']);
                                $date2 = date('H:i:s', $date);
                                $date3 = date('d.m.y', $date);
                                $issued = $tabStatus == 'F' ? 'Выдан' : 'Не выдан';
                                $showDate = strtotime($date3) < strtotime(date('d.m.y')) ? $date3 : 'в '.$date2;
                            ?>
                            <a href="#" class="btn <?= $tabStatus == 'F' ? 'btn--black' : 'btn--red' ?>">
                                <?= sprintf('%s %s', $issued, $showDate) ?>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- /.order-item -->
            </div>
        <? endforeach; ?>
    <? endforeach; ?>
    <div class="btn-container text-right">
        <a href="/crm/" class="btn-orange">Вернуться к заказам</a>
    </div>
</div>
<!-- /.order-block -->
