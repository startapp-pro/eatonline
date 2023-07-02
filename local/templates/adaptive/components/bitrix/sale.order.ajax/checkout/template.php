<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $arResult
 * @var $arParams
 */

?>

<main class="main">
    <div class="main-content">
        <div class="container">
            <div class="main-content-wrapper flex js-cart-view">
                <div class="aside">
                    <form id="orderForm">
                    <div class="aside-wrapper">
                        <a href="#" class="common-link flex align-center">
                            <div class="common-link-icon">
                                <span class="icon icon--sm"><svg><use xlink:href="#icon-arrow"></use></svg></span>
                            </div>
                            Назад
                        </a>
                        <ul class="aside-menu">
                            <li><a href="#conditions">Условия доставки</a></li>
                            <li><a href="#deliveryTime">Время доставки</a></li>
                            <li><a href="#yoursOrder">Ваш заказ</a></li>
                        </ul>
                    </div>
                </div>
                <div class="main__body">
                    <a href="#" class="common-link flex align-center">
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
                                        <input type="radio" name="delivery" id="delivery" checked>
                                        <label for="delivery">
                                            Доставка
                                        </label>
                                    </div>
                                    <div class="delivery-select__item">
                                        <input type="radio" name="delivery" id="takeaway">
                                        <label for="takeaway">
                                            На вынос
                                        </label>
                                    </div>
                                </div>
                                <div class="form-block">
                                    <div class="form-row">
                                        <div class="input-wrapper">
                                            <input class="js-customer-name" type="text" placeholder="<?=GetMessage("INPUT_NAME")?>">
                                        </div>
                                        <div class="input-wrapper">
                                            <input class="js-customer-phone" type="tel" placeholder="<?=GetMessage("INPUT_PHONE")?>">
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
                                            <div class="delivery-select__item">
                                                <input type="radio" name="day" id="today" value="today" checked>
                                                <label for="today">
                                                    Сегодня
                                                </label>
                                            </div>
                                            <div class="delivery-select__item">
                                                <input type="radio" name="day" id="yesterday" value="yesterday">
                                                <label for="yesterday">
                                                    Завтра
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="grid-item">
                                        <div class="time-select-block">
                                            <div class="time-select flex align-center justify-between">
                                                Выберете время
                                                <span class="icon icon-arrow-down"><svg>
                                                                        <use xlink:href="#icon-arrow-down"></use>
                                                                    </svg></span>
                                            </div>
                                            <div class="time-block">
                                                <div class="time-list-wrap">
                                                    <ul class="time-list">
                                                        <? for ($i = 1; $i <= 24; $i++): ?>
                                                        <li>
                                                            <div class="time-unite">
                                                                <input type="radio" name="time" id="time-<?= $i ?>" value="<?= date('H:00', strtotime('+'.$i.' hours')) ?>">
                                                                <label for="time-<?= $i ?>"><?= date('H:00', strtotime('+'.$i.' hours')) ?></label>
                                                            </div>
                                                        </li>
                                                        <? endfor; ?>
                                                    </ul>
                                                </div>
                                                <div class="btn-wrapper">
                                                    <a href="#" class="btn">Выбрать</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div id="yoursOrder" class="order-pack common-wrapper">
                        <div class="order-pack-head flex align-center justify-between">
                            <span class="h2">Ваш заказ из <a href="/places/<?= $arResult['PLACE']['CODE'] ?>/" class="text-colored"><?= $arResult['PLACE']['NAME'] ?></a></span>
                            <a href="#" class="clear-order js-clear-cart">Очистить</a>
                        </div>
                        <? foreach ($arResult['ITEMS'] as $item) : ?>
                            <div id="<?= $item['INDEX'] ?>" class="corf-inner flex align-center justify-between js-cart-item" data-price="<?= $item['CATALOG_PRICE_1'] ?>">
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
                                    <input type="text" value="1" size="5">
                                    <div class="max js-max"></div>
                                </div>
                            </div>
                            <span class="h3 order-pack-price">0 &#8381</span>
                        </div>
                    </div>
                </div>
                <div class="sidebar-pay">
                    <div class="sidebar-pay-block common-wrapper">
                        <span class="h2">Оплата</span>
                        <div class="select pay-type-select">
                            <span class="icon icon-arrow-down">
                                <svg>
                                    <use xlink:href="#icon-arrow-down"></use>
                                </svg>
                            </span>
                            <div class="placeholder flex align-center">Картой на сайте</div>
                            <ul>
                                <li data-payment="card"><a href="#">Картой на сайте</a></li>
                                <li data-payment="cash"><a href="#">Наличными</a></li>
                            </ul>
                            <input type="hidden" name="paymentType" value="card"/>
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
                            <? // @todo Отложено до изобретения промокодов <a href="#" class="promo-link">Есть промокод?</a> ?>
                        </div>
                        <div class="sidebar-pay-bottom">
                            <div class="summ-row flex justify-between">
                                <span class="h2">Итого</span>
                                <span class="h2 summ-price"><span class="js-cart-total"><?= $arResult['ORDER_PRICE'] ?></span> &#8381</span>
                            </div>
                            <a href="#" class="btn js-order-submit">Оплатить заказ</a>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>