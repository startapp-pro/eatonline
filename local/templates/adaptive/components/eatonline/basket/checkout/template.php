<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $USER
 * @var $arParams
 * @var $arResult
 */
?>
<div class="aside">
    <form id="orderForm">
    <div class="aside-wrapper">
        <a rel="prev" href="/place/<?= $arResult['PLACE']['CODE'] ?>/" class="common-link flex align-center">
            <div class="common-link-icon">
                <span class="icon icon--sm"><svg><use xlink:href="#icon-arrow"></use></svg></span>
            </div>
            Назад
        </a>
        <ul class="aside-menu">
            <li><a rel="bookmark" href="#conditions">Условия доставки</a></li>
            <li><a rel="bookmark" href="#deliveryTime">Время доставки</a></li>
            <li><a rel="bookmark" href="#yoursOrder">Ваш заказ</a></li>
        </ul>
    </div>
</div>
<div class="main__body">
    <a rel="prev" href="/places/<?= $arResult['PLACE']['CODE'] ?>/" class="common-link flex align-center">
        <div class="common-link-icon">
            <span class="icon icon--sm"><svg><use xlink:href="#icon-arrow"></use></svg></span>
        </div>
        Назад
    </a>
    <div id="conditions" class="delivery-wrapper common-wrapper">
            <div class="delivery-block">
                <span class="h2">Условия доставки</span>
                <div class="delivery-select flex align-center">
                    <div class="delivery-select__item">
                        <input type="radio" name="orderType" id="delivery" value="delivery" checked>
                        <label for="delivery">
                            Доставка
                        </label>
                    </div>
                    <div class="delivery-select__item">
                        <input type="radio" name="orderType" id="takeaway" value="takeaway">
                        <label for="takeaway">
                            Навынос
                        </label>
                    </div>
                </div>
                <div class="form-block">
                    <div class="form-row">
                        <div class="input-wrapper">
                            <input class="js-customer-name" type="text" placeholder="<?=GetMessage("INPUT_NAME")?>" value="<? if ($arResult['USER_DATA']) echo $arResult['USER_DATA']['NAME'] ?>">
                        </div>
                        <div class="input-wrapper">
                            <input class="js-customer-phone" type="tel" placeholder="<?=GetMessage("INPUT_PHONE")?>" value="<? if ($arResult['USER_DATA']) echo $arResult['USER_DATA']['PERSONAL_MOBILE'] ?>">
                        </div>
                    </div>
                    <div class="input-wrapper address">
                        <input class="js-customer-address" type="text" placeholder="<?=GetMessage("INPUT_ADDRESS")?>">
                    </div>
                    <div class="input-wrapper">
                        <input class="js-comment" type="text" placeholder="<?=GetMessage("INPUT_COMMENTS")?>">
                    </div>
                </div>
            </div>
            <div class="delivery-block">
                <span id="deliveryTime" class="h2">Время доставки</span>
                <div class="delivery-select flex align-center">
                    <div class="delivery-select__item">
                        <input type="radio" name="timing" id="express-delivery" checked>
                        <label for="express-delivery">
                            Как можно быстрее
                        </label>
                    </div>
                    <div class="delivery-select__item">
                        <input type="radio" name="timing" id="time-delivery">
                        <label for="time-delivery">
                            Ко времени
                        </label>
                    </div>
                </div>
                <div class="delivery-time-row">
                    <div class="grid-item">
                        <div class="delivery-select flex align-center">
                            <div class="delivery-select__item" style="width: 100%">
                                <input type="radio" name="day" id="today" value="today" <?= $arResult['ALLOWED_HOURS'] ? 'checked' : 'disabled' ?>>
                                <label for="today">
                                    Сегодня
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="grid-item">
                        <div class="time-select-block">
                            <? if ($arResult['ALLOWED_HOURS']): ?>
                                <div class="time-select flex align-center justify-between">
                                    Выберите время
                                    <span class="icon icon-arrow-down">
                                        <svg><use xlink:href="#icon-arrow-down"></use></svg>
                                    </span>
                                </div>
                                <div class="time-block">
                                    <div class="time-list-wrap">
                                        <ul class="time-list">
                                            <? for ($i = $arResult['OPEN_HOUR'] + 1; $i <= $arResult['CLOSE_HOUR']; $i++): ?>
                                            <? $time = date('H:i', mktime($i,00)) ?>
                                            <li class="<?= $arResult['ALLOWED_HOURS'] && $i < $arResult['CURRENT_HOUR'] ? 'js-disabled-today' : '' ?>">
                                                <div class="time-unite">
                                                    <input type="radio" name="time" id="time-<?= $i ?>" value="<?= $time ?>" <?= ($i == $arResult['CURRENT_HOUR']) || (is_null($arResult['ALLOWED_HOURS']) && $i == $arResult['OPEN_HOUR']+1)  ? ' checked' : '' ?>>
                                                    <label for="time-<?= $i ?>"><?= $time ?></label>
                                                </div>
                                            </li>
                                            <? endfor; ?>
                                        </ul>
                                    </div>
                                    <div class="btn-wrapper">
                                        <a rel="nofollow" href="#" class="btn js-close-time-list">Выбрать</a>
                                    </div>
                                </div>
                            <? else: ?>
                                <div class="time-select flex align-center justify-between">
                                    Заведение закрыто
                                </div>
                            <? endif; ?>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    <div id="yoursOrder" class="order-pack common-wrapper">
        <div class="order-pack-head flex align-center justify-between">
            <span class="h2">Ваш заказ из <a rel="canonical" href="/places/<?= $arResult['PLACE']['CODE'] ?>/" class="text-colored"><?= $arResult['PLACE']['NAME'] ?></a></span>
            <a rel="nofollow" href="#" class="clear-order js-clear-cart">Очистить</a>
        </div>
        <? foreach ($arResult['ITEMS'] as $itemIndex => $item) : ?>
            <div data-cart-id="<?= $itemIndex ?>" class="corf-inner flex align-center justify-between js-cart-item" data-price="<?= $item['CATALOG_PRICE_1'] ?>">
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
                <span class="h3 order-pack-price"><span class="js-item-total"><?= $item['CATALOG_PRICE_1'] * $item['QUANTITY'] ?></span> &#8381</span>
            </div>
        <? endforeach; ?>
        <div class="corf-inner flex align-center justify-between">
            <div class="corf-inner-info flex align-center">
                <div class="corf-inner-descript">
                    <span class="corf-inner-title">Приборы</span>
                </div>
            </div>
            <div class="corf-num">
                <div class="number">
                    <div class="min js-min"></div>
                    <input type="text" name="persons" value="1" size="5">
                    <div class="max js-max"></div>
                </div>
            </div>
            <span class="h3 order-pack-price">0 &#8381</span>
        </div>
    </div>
</div>
<div class="sidebar-pay js-cart-sidebar"
     data-min-order="<?= $arResult['PLACE']['PROPERTIES']['PLACE_MIN_ORDER']['VALUE'] ?>"
     data-current-order="<?= $arResult['ORDER_PRICE'] ?>"
     data-cart-place-id="<?= CCart::getInstance()->getCurrentPlaceID() ?>">
    <div class="sidebar-pay-block common-wrapper">
        <span class="h2">Оплата</span>
        <div class="select pay-type-select">
            <span class="icon icon-arrow-down">
                <svg>
                    <use xlink:href="#icon-arrow-down"></use>
                </svg>
            </span>
            <div class="placeholder flex align-center">Наличными курьеру</div>
            <ul>
                <? foreach ($arResult['PLACE']['PAYMENT_TYPES'] as $paymentType => $paymentName) : ?>
                    <li data-payment="<?= $paymentType ?>"><?= $paymentName ?></li>
                <? endforeach; ?>
            </ul>
            <input name="paymentType" type="hidden" value="<?= array_keys($arResult['PLACE']['PAYMENT_TYPES'])[0] ?>" />
        </div>
        <div class="pay-detail">
            <p>Детали:</p>
            <div class="pay-detail-row flex justify-between">
                <span>Стоимость заказа</span>
                <span class="pay-total"><span class="js-order-total"><?= $arResult['ORDER_PRICE'] ?></span> &#8381</span>
            </div>
            <div class="pay-detail-row flex justify-between">
                <span>Доставка</span>
                <span class="pay-total"><?= empty($arResult['DELIVERY_PRICE']) ? 0 : $arResult['DELIVERY_PRICE'] ?> &#8381</span>
            </div>
            <? // @todo Отложено до изобретения промокодов <a rel="nofollow" href="#" class="promo-link">Есть промокод?</a> ?>
        </div>
        <div class="sidebar-pay-bottom">
            <div class="summ-row flex justify-between">
                <span class="h2">Итого</span>
                <span class="h2 summ-price"><span class="js-cart-total"><?= $arResult['ORDER_PRICE'] ?></span> &#8381</span>
            </div>
            <span class="sidebar-total-title js-min-order-notify<? if (!$arResult['NEED_TO_COMPLETE']) echo ' hidden' ?>" data-min-order="<?= CCart::getInstance()->getCurrentPlaceMinOrder() ?>">До минимального заказа ещё <b><?= $arResult['NEED_TO_COMPLETE'] ?></b> &#8381</span>
            <? if ($arResult['PLACE']['PROPERTIES']['PLACE_COMINGSOON_VALUE']['VALUE']): ?>
                <span class="sidebar-total-title">Заведение еще не открылось!</span>
            <? endif; ?>
            <? if ($arResult['IS_PLACE_CLOSED']): ?>
                <span class="sidebar-total-title js-place-closed">Завдение закрыто!</span>
            <? else: ?>
                <a rel="nofollow" href="#" class="btn <?= $USER->isAuthorized() ? 'js-order-submit' : 'js-get-code' ?><? if ($arResult['NEED_TO_COMPLETE'] || $arResult['PLACE']['PROPERTIES']['PLACE_COMINGSOON']['VALUE'] || $arResult['IS_PLACE_CLOSED']) echo ' inactive' ?>">Заказать</a>
            <? endif; ?>
            <span class="text-colored js-wrong-phone-alert" style="display: none;">Не верно указан телефон!</span>
        </div>
    </div>
    </form>
</div>

<div class="popup-window js-place-timeout-alert addition-product">
    <div class="popup__content">
    <span class="h2">Произошла ошибка оформления заказа в <a><?= CCart::getInstance()->getCurrentPlaceName() ?></a>!</span>
        <p class="js-place-timeout-text">Заведение закрыто!</p>
        <div class="addition-product-row flex align-center justify-center">
            <div class="addition-product flex">
                <a rel="nofollow" href="/place/<?= CCart::getInstance()->getCurrentPlaceCode() ?>/" class="btn">К заведению</a>
                <a rel="nofollow" href="http://<?= $_SERVER['HTTP_HOST'] ?>" class="btn">К городу</a>
            </div>
        </div>
    </div>
</div>

<div class="popup-window js-order-waiting addition-product">
    <div class="popup__content">
        <span class="h2" style="text-align: center;">Оформляем, пожалуйста подождите!</span>
        <div class="order-preloader js-order-preloader"></div>
    </div>
</div>