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
<div class="order-block flex">
    <? foreach ($arResult['TABS'] as $tabKey => $tabStatuses) : ?>
        <div class="order-col">
            <h2><?= $arResult['TAB_NAMES'][$tabKey] ?></h2>
            <div class="order-item-container">
                <? foreach ($tabStatuses as $tabStatus): ?>
                    <? foreach($arResult['ORDERS'][$tabStatus] as $order): ?>
                        <? // @todo Это лучше сделать на этапе формирования списка заказов ?>
                        <? $arContractor = CUserHelper::getInstance()->getUserData($order['PROP']['CONTRACTOR']) ?>
                        <? $arUser = CUserHelper::getInstance()->getUserData($order['PROP']['OTV']) ?>
                        
                        <div class="order-item flex <? if($order['TYPE'] == 'доставка'){?>delivery<?}?>">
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

                                    <? if (count($order['DISHES']) > 4): ?>
                                        <span class="more-text">Еще позиции</span>
                                    <? endif; ?>
                                </div>
                                <? if (count($order['DISHES']) > 4) : ?>
                                    <a href="#" class="btn-white js-more">Раскрыть</a>
                                <? endif; ?>
                            </div>
                            <div class="order__right flex">
                                <div class="order__right__data">
                                    <div class="order-data">
                                        <span class="order-data__title">
                                            Выдать <span class="order-data__place"><?= $order['PLACE']; ?></span>
                                        </span>
                                            <span class="order-data__title">
                                            Оплата <span class="order-data__place"><?= $order['PAY_SYSTEM_NAME']; ?><br> <? if ($order['PAYED'] == 'N') echo 'не '  ?>оплачен</span>
                                            </span>
                                        <span class="order-data__value">в
                                            <em class="order-data__time"><?= $order['FOR_TIME'] ?></em>
                                            <? if ($order['PERSONS']): ?>
                                            <em class="order-data__tableware">на <?= $order['PERSONS'] ?>
                                                <em class="fa fa-user"></em>
                                            </em>
                                            <? endif; ?>
                                        </span>
                                    </div>
                                    <? if ($tabStatus !== 'accepted'):?>
                                        <?
                                        $restime = CDateTimeHelper::getOrderTimeDifference($order['DATE_UPDATE']);
                                        $interval = CDateTimeHelper::getOrderTimeDifferenceObject($order['DATE_UPDATE']);
                                        ?>
                                    <? endif; ?>
                                </div>

                                <? if ($order['USER_DESCRIPTION']): ?>
                                <div class="order__right__comment">
                                    <div class="order-comment">
                                        <div class="order-comment__title">Комментарий</div>
                                        <div class="order-comment__value"><?= $order['USER_DESCRIPTION'] ? $order['USER_DESCRIPTION'] : '—' ?></div>
                                    </div>
                                </div>
                                <? endif; ?>

                                <? if ($order['TYPE'] == 'доставка'): ?>
                                    <div class="order__right__comment">
                                        <div class="order-comment">
                                            <div class="order-comment__title">Адрес доставки</div>
                                            <div class="order-comment__value"><?= $order['ADDRESS'] ?></div>
                                        </div>
                                    </div>
                                <? endif; ?>
                                <div class="btn-group <?= $tabStatus == 'waiting' ? 'expect' : '' ?>">

                                    <? if ($tabStatus == 'accepted'): ?>
                                        <a href="#" data-order-id='<?= $order['ID'] ?>' data-action="cancel" class="btn btn--red js-send-action">Отменить</a>
                                        <a href="#" data-order-id='<?= $order['ID'] ?>' data-id="choose_employee" class="btn btn--orange js-show-popup">Принять</a>

                                    <? elseif ($tabStatus == 'processing'): ?>

                                        <?/* Если понадобится выводить ответственного ?>
                                            <div class="order-author__title">Ответственный</div>
                                            <div class="order-author">
                                                <?= $arUser['NAME'] ?>
                                            </div>
                                        */ ?>
                                            <div class="order-author__title">Повар/время</div>
                                            <div class="order-author">
                                                <?= $arContractor['NAME'] ?><span data-seconds='<?=$restime?>' class="timer">(<?=$interval->format('%h:%I:%S')?>)</span>
                                            </div>

                                        <? if (CUserHelper::getInstance()->isUserAdmin() || CUserHelper::getInstance()->isUserPlaceAdmin()): ?>
                                            <br />
                                            <a href="#" data-order-id='<?= $order['ID'] ?>' data-action="accept" class="btn btn--red js-send-action">Отменить</a>
                                            <a href="#" data-order-id='<?= $order['ID'] ?>' data-action="ready" class="btn btn--orange js-send-action">Готово</a>
                                        <? else: ?>
                                            <br />
                                            <a href="#" class="btn btn--black">
                                                Готовлю
                                                <!-- <span class="rest-time">(<span data-seconds='<?=$restime?>' class="timer"><?=$interval->format('%h:%I:%S')?></span></span> -->
                                            </a>
                                        <? endif; ?>

                                    <? elseif ($tabStatus == 'ready'): ?>
                                        <div class="order-author__title">Повар/время</div>
                                        <div class="order-author order-author--complete">
                                            <?= $arContractor['NAME'] ?><span data-seconds='<?= $restime ?>' class="timer">(<?= $interval->format('%h:%I:%S') ?>)</span>
                                        </div>
                                        <br />                                       
                                        <?if($order['TYPE'] == 'доставка'): ?>
                                            <a href="#" data-order-id='<?= $order['ID'] ?>' data-action="delivery" class="btn btn--orange js-send-action">Доставка</a>
                                        <? else: ?>
                                            <a href="#" data-order-id='<?= $order['ID'] ?>' data-action="dontIssued" class="btn btn--red js-send-action">Не выдан</a>
                                            <a href="#" data-order-id='<?= $order['ID'] ?>' data-action="finish" class="btn btn--orange js-send-action">Выдан</a>
                                        <? endif; ?>
                                    <? elseif ($tabStatus == 'delivered'): ?>
                                        <a href="#" data-order-id='<?= $order['ID'] ?>' data-action="dontIssued" class="btn btn--red js-send-action">Не выдан</a>
                                        <a href="#" data-order-id='<?= $order['ID'] ?>' data-action="finish" class="btn btn--orange js-send-action">Выдан</a>
                                    <? endif; ?>
                                </div>
                            </div>
                        </div>
                    <? endforeach; ?>
                <? endforeach; ?>
            </div>
        </div>
    <? endforeach; ?>
</div>
