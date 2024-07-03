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

<div class="mobile-order">
    <ul class="tab-list flex">
        <? foreach ($arResult['TABS'] as $tabKey => $tabStatuses) : ?>
            <li>
                <a href="#" data-content="<?= $tabKey ?>"<? if ($arResult['TAB'] == $tabKey) { ?> class="active"<? } ?>>
                    <?= $arResult['TAB_NAMES'][$tabKey] ?> <b><?= $tabKey == 1 ? count($arResult['ORDERS']['waiting']) + count($arResult['ORDERS']['processing']) : count($arResult['ORDERS'][$tabStatuses[0]]); ?></b>
                </a>
            </li>
        <? endforeach; ?>
    </ul>

    <? foreach ($arResult['TABS'] as $tabKey => $tabStatuses) : ?>
        <div class="tab-content<? if ($arResult['TAB'] == $tabKey) { ?> active <? } ?>" id="<?= $tabKey ?>">
            <div class="order-item-container">
                <? foreach ($tabStatuses as $tabStatus): ?>
                    <? foreach ($arResult['ORDERS'][$tabStatus] as $order) : ?>
                        <? $arContractor = CUserHelper::getUserData($order['CONTRACTOR']) ?>
                        <? $arUser = CUserHelper::getUserData($order['OTV']) ?>
                        <div class="order-item flex <?if($order['PLACE'] == 'доставка'){?>delivery<?}?>">
                            <div class="order__left flex">
                                <div class="order-list-container">
                                    <div class="order-data">
                                        <span class="order-data__title">Номер / код заказа </span>
                                        <span class="order-data__value"><?= $order['ID'] ?> / <?= $order['ACCOUNT_NUMBER'] ?></span>
                                    </div>
                                    <ul class="order-list js-list">
                                        <? foreach ($order['DISHES'] as $dish): ?>
                                            <li><?= sprintf('%s %s x%s', $dish['NAME'], $dish['PRICE'], $dish['QUANTITY']) ?></li>
                                        <? endforeach; ?>
                                    </ul>
                                    <p class="sum_order">Сумма заказа:</p>
                                    <p class="sum"><?= floatval($order['PRICE']) ?> р.</p>
                                    <? if ($order['BONUS_PAY']): ?>
                                        <p class="sum_order">оплачено бонусами:</p>
                                        <p class="sum"><?= $order['BONUS_PAY'] ?></p>
                                    <? endif; ?>
                                    <? if ($order['DISCOUNT_PICKUP']): ?>
                                        <p class="sum_order">Скидка за самовывоз:</p>
                                        <p class="sum"><?= $order['DISCOUNT_PICKUP'] ?></p>
                                    <? endif; ?>
                                    <? if ($order['DELIVERY_PRICE']): ?>
                                        <p class="sum_order">Стоимость доставки:</p>
                                        <p class="sum"><?= $order['DELIVERY_PRICE'] ?> р.</p>
                                    <? endif; ?>
                                    <p class="sum_order">К оплате: </p>
                                    <p class="sum"><?= floatval($order['PRICE']) - $order['BONUS_PAY'] - $order['DISCOUNT_PICKUP'] + $order['DELIVERY_PRICE'] ?>
                                        р.</p>
                                    <? if (count($order['DISHES']) - 1 > 5): ?>
                                        <span class="more-text">Еще позиции</span>
                                    <? endif; ?>
                                </div>
                                <? if (count($order['DISHES']) - 1 > 5) { ?>
                                    <a href="#" class="btn-white js-more">Раскрыть</a>
                                <? } ?>
                            </div>
                            <div class="order__right flex">
                                <div class="order__right__data">
                                    <div class="order-data">
                                        <span class="order-data__title">
                                        Выдать <span class="order-data__place"><?= $order['PLACE']; ?></span>
                                        </span>
                                        <?if($order['FROM_APP']){?>
                                            <span class="order-data__title">
                                            Оплата <span class="order-data__place"><?= $order['ORDER_PAY']; ?><br> (<? if ($order['PAYED'] == 'N') echo 'не '  ?>оплачен)</span>
                                            </span>
                                        <?}?>
                                        <span class="order-data__value">
                                            <em class="order-data__time" ><?= $order['FOR_TIME'] ?></em>
                                            <em class="order-data__tableware">на <?= $order['TABLEWARE'] ?>
                                                <em class="fa fa-user"></em>
                                            </em>
                                        </span>
                                    </div>
                                </div>
                                <div class="order__right__comment">
                                    <div class="order-comment">
                                        <div class="order-comment__title">Комментарий</div>
                                        <div class="order-comment__value"><?= $order['USER_DESCRIPTION'] ? $order['USER_DESCRIPTION'] : '—' ?></div>
                                    </div>
                                </div>
                                <? if($order['PLACE'] == 'на доставку'){?>
                                    <div class="order__right__comment">
                                        <div class="order-comment">
                                            <div class="order-comment__title">Адрес доставки</div>
                                            <div class="order-comment__value"><?= $order['ADDRESS'] ?></div>
                                        </div>
                                    </div>
                                <?}?>
                                <? if ($tabStatus !== 'accepted'):?>
                                    <?
                                    $restime = CDateTimeHelper::getOrderTimeDifference($order['TIMESTAMP_X']);
                                    $interval = CDateTimeHelper::getOrderTimeDifferenceObject($order['TIMESTAMP_X']);
                                    ?>
                                <? endif; ?>

                                <div class="btn-group">
                                    <? if ($tabStatus == 'accepted'): ?>

                                        <a href="#" data-order-id='<?= $order['ID'] ?>' data-action="cancel" data-tab="1" class="btn btn--red js-send-action">Отменить</a>
                                        <a href="#" data-order-id='<?= $order['ID'] ?>' data-id="choose_employee" class="btn btn--orange js-show-popup">Принять</a>

                                    <?//@todo Вероятно, статус больше не используется ?>
                                    <? elseif ($tabStatus == 'waiting'): ?>

                                        <? if ($order['OTV'] != NULL): ?>
                                            <div class="order-author__title">Повар/время</div>
                                            <div class="order-author">
                                                <?= $arContractor['NAME'] ?>
                                            </div>
                                        <? endif; ?>
                                        <a href="#" class="btn btn--black">В ожидании</a>

                                    <? elseif ($tabStatus == 'processing'): ?>

                                        <? if ($order['OTV'] != NULL) : ?>
                                            <div class="order-author__title">Повар/время</div>
                                            <div class="order-author">
                                                <?= $arContractor['NAME'] ?>
                                                <span data-seconds='<?= $restime ?>' class="timer">(<?=$interval->format('%h:%I:%S')?>)</span>
                                            </div>
                                        <? endif; ?>
                                        <? if ($order['OTV'] == $USER->GetID() || $arContractor['UF_INTERFACE'] == 1): ?>
                                            <br />
                                            <a href="#" data-order-id='<?= $order['ID'] ?>' data-action="accept" data-tab="0" class="btn btn--red js-send-action">Отменить</a>
                                            <a href="#" data-order-id='<?= $order['ID'] ?>' data-action="ready" data-tab="2" class="btn btn--orange js-send-action">Готово</a>
                                        <? else: ?>
                                            <a href="#" class="btn btn--black">
                                                Готовлю
                                                <?=$interval->format('%H:%I:%S')?>
                                            </a>
                                        <? endif; ?>

                                    <? elseif ($tabStatus == 'ready'): ?>
                                        <div class="order-author__title">Повар/время</div>
                                        <div class="order-author order-author--complete">
                                            <?= $arContractor['NAME'] ?><span data-seconds='<?= $restime ?>' class="timer">(<?= $interval->format('%h:%I:%S') ?>)</span>
                                        </div>
                                        <br />
                                            <?if($order['PLACE'] === 'на доставку') {?>
                                                <a href="#" data-order-id='<?= $order['ID'] ?>' data-action="delivered" class="btn btn--orange js-send-action">Доставляется</a>
                                            <?} else {?>
                                                <a href="#" data-order-id='<?= $order['ID'] ?>' data-action="dontIssued" class="btn btn--red js-send-action">Не выдан</a>
                                                <a href="#" data-order-id='<?= $order['ID'] ?>' data-action="issued" class="btn btn--orange js-send-action">Выдан</a>
                                            <?}?> 
                                        <? elseif ($tabStatus == 'delivered'): ?>
                                        <div class="order-author__title">Повар/время</div>
                                        <div class="order-author order-author--complete">
                                            <?= $arContractor['NAME'] ?><span data-seconds='<?= $restime ?>' class="timer">(<?= $interval->format('%h:%I:%S') ?>)</span>
                                        </div>
                                        <br />
                                        <a href="#" data-order-id='<?= $order['ID'] ?>' data-action="dontIssued" class="btn btn--red js-send-action">Не выдан</a>
                                        <a href="#" data-order-id='<?= $order['ID'] ?>' data-action="issued" class="btn btn--orange js-send-action">Выдан</a>
                                    <? endif; ?>
                                </div>
                            </div>
                        </div>
                    <? endforeach; ?>
                <? endforeach; ?>
            </div>
        </div>
    <? endforeach; ?>

    <div class="bottom-fixed-line">
        <a href="/crm/<?= $_REQUEST['place'] ?>/history/" class="">История</a>
        <span class="time_now"></span>
        <a href="/crm/<?= $_REQUEST['place'] ?>/settings/?mob=Y">Профиль</a>
    </div>
</div>
<script>
    var dates = new Date();
    $('.time_now').text(dates.getHours() +":"+(dates.getMinutes()<10?'0':'') + dates.getMinutes());
</script>