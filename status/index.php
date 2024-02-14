<? require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
/**
 * @var $APPLICATION
 * @var $USER
 */
use Bitrix\Main\Application;

$APPLICATION->SetTitle(GetMessage('STATUS_TITLE') . ' - EATonline.ru');

$session = Application::getInstance()->getSession();
$orderNumber = empty($session->get('orderNumber')) ? $_REQUEST['orderNumber'] : $session->get('orderNumber');

if (!$orderNumber) {
    LocalRedirect('/');
}

$order = COrder::getInstance()->getUserOrderByNumber($orderNumber);

// @todo Сделать по-человечески обработку ошибок, и завернуть все это добро в компонент
if (!$order) {
    print_r('Заказ с номером ' . $orderNumber . ' не найден!');
    die();
}

// Защита от просмотра чужих заказов
if ($order->getUserId() !== $USER->getId() && !$USER->isAdmin()) {
    print_r('Доступ запрещен!');
    die();
}

$currentOrderStatus = $order->getField('STATUS_ID');
$orderStatusCode = COrder::$orderStatuses[$currentOrderStatus];
$orderStatusName = COrder::$statusNames[$orderStatusCode];

// Получение блюд
$basket = $order->getBasket();
foreach ($basket as $basketItem) {
    $productsIDs[] = $basketItem->getField('PRODUCT_ID');
    $basketItems[$basketItem->getField('PRODUCT_ID')] = intval($basketItem->getField('QUANTITY')); // Костыль чтоб вывести количество
}

// Если в заказ каким-то образом не записались блюда
if (!$productsIDs) {
    print_r('С Вашим заказом произошла ошибка, блюда не были добавлены. Пожалуйста, свяжитесь с техподдержкой!');
    die();
}

$products = CDishes::getInstance()->getDishesByIDs($productsIDs);

// Получение и обработка времени доставки
$collection = $order->getPropertyCollection();
$propDeliveryTime = $collection->getItemByOrderPropertyCode('FOR_TIME');
$propAddress = $collection->getItemByOrderPropertyCode('ADDRESS');
$propPlace = $collection->getItemByOrderPropertyCode('PLACE');
$deliveryTimeFrom = $propDeliveryTime->getValue();
$placeName = $propPlace->getValue();
$placeFields = CPlaceHelper::getPlaceByName($placeName);

$placeAdmin = CUserHelper::getInstance()->getUserData($placeFields['PROPERTY_PLACE_ADMIN_VALUE']);
$telegramChatID = $placeAdmin['UF_TELEGRAM_CHAT_ID'] ? $placeAdmin['UF_TELEGRAM_CHAT_ID'] : false;

// Добавление 1 часа к доставке
$newTimestamp = strtotime($deliveryTimeFrom) + 60*60;
$deliveryTimeTo = date('H:i', $newTimestamp);

$address = $propAddress->getValue();
$APPLICATION->AddChainItem('Статус заказа', '/checkout/');
?>
    <div class="main-content">
        <div class="container">
            <? $APPLICATION->IncludeComponent("bitrix:breadcrumb", "", array(
                    "START_FROM" => "0",
                    "PATH" => "",
                    "SITE_ID" => "s1"
                )
            ); ?>
            <div class="main-content-wrapper flex">
                <div class="status-section flex">
                    <div class="status__body common-wrapper">
                        <div class="status__body__head flex justify-between">
                            <div class="status__head__item">
                                <span class="h2">Заказ в <?= $placeName ?></span>
                                <span class="articul"><?= $orderNumber ?></span>
                            </div>
                            <div class="status__head__item">
                                <span class="h2 status-price"><?= $order->getPrice() ?> &#8381</span>
                                <span class="status"><?= $orderStatusName ?></span>
                            </div>
                        </div>
                        <? foreach ($products as $product): ?>
                        <? $product['MEASURE'] = empty($product['PROPERTIES']['DISH_BY_UNITS']['VALUE']) ? GetMessage('GR') : $product['PROPERTIES']['DISH_BY_UNITS']['VALUE'] ?>
                            <div class="status-row flex align-center justify-between">
                                <div class="corf-inner-info flex align-center">
                                    <div class="corf-inner-img">
                                        <img src="<?= cropImage($product['DETAIL_PICTURE'], 70, 70) ?>" alt="<?= $product['NAME'] ?>">
                                    </div>
                                    <div class="corf-inner-descript">
                                        <span class="corf-inner-title"><?= $product['NAME'] ?><? if ($basketItems[$product['ID']] > 1) echo sprintf(' (x%s)', $basketItems[$product['ID']])?></span>
                                        <div class="corf-inner-option flex">
                                            <span class="corf-prod-weight"><?= $product['CATALOG_WEIGHT'] ?> <?= $product['MEASURE'] ?></span>
                                        </div>
                                    </div>
                                </div>
                                <span class="status-row-price"><?= $product['CATALOG_PRICE_1'] ?> &#8381</span>
                            </div>
                        <? endforeach; ?>
                    </div>
                    <div class="status__aside common-wrapper">
                        <span class="h2">Приедет в <?= $deliveryTimeFrom . '-' . $deliveryTimeTo ?> </span>
                        <span class="status-date">Создан <?= $order->getField('DATE_INSERT')->toString() ?></span>
                        <div class="order-prosses flex">
                            <div class="order-prosses__item flex align-center<?= COrder::isOrderAccepted($order) || COrder::isOrderProcessing($order) || COrder::isOrderReady($order) || COrder::isOrderDelivering($order) || COrder::isOrderFinished($order) ? ' active' : '' ?>">
                                <div class="prosses-icon-wrap">
                                    <span class="icon status-icon"><svg><use xlink:href="#icon-status-1"></use></svg></span>
                                </div>
                            </div>
                            <div class="order-prosses__item flex align-center<?= COrder::isOrderProcessing($order) || COrder::isOrderReady($order) || COrder::isOrderDelivering($order) || COrder::isOrderFinished($order)? ' active' : '' ?>"">
                                <div class="prosses-icon-wrap">
                                    <span class="icon status-icon"><svg><use xlink:href="#icon-status-2"></use></svg></span>
                                </div>
                            </div>
                            <div class="order-prosses__item flex align-center<?=   COrder::isOrderDelivering($order) || COrder::isOrderFinished($order) ? ' active' : '' ?>">
                                <div class="prosses-icon-wrap">
                                    <span class="icon status-icon"><svg><use xlink:href="#icon-status-3"></use></svg></span>
                                </div>
                            </div>
                            <div class="order-prosses__item flex align-center<?= COrder::isOrderFinished($order) ? ' active' : '' ?>">
                                <div class="prosses-icon-wrap">
                                    <span class="icon status-icon"><svg><use xlink:href="#icon-status-4"></use></svg></span>
                                </div>
                            </div>
                        </div>
                        <span class="order-status-text"><b>Заказ <?= $orderStatusName ?></b></span>
                        <p class="order-status-text">Контактные телефоны<br>
                            <?= $placeFields['PROPERTY_PLACE_ADMIN_PHONES_VALUE'] ? sprintf('Администратор: %s<br>', $placeFields['PROPERTY_PLACE_ADMIN_PHONES_VALUE']) : '' ?>
                            <? // @todo при необходимости добавить: $placeFields['PROPERTY_PLACE_COURIER_PHONE_VALUE'] ? sprintf('Курьер: %s<br>', $placeFields['PROPERTY_PLACE_COURIER_PHONE_VALUE']) : '' ?>
                        </p>
                        <? if (COrder::isOrderAccepted($order) || COrder::isOrderProcessing($order)): ?>
                        <div class="order-status-text">Комментарий к заказу: <br>
                            <textarea maxlength="192" class="status-comment js-comment-text" id="comment" data-order-number="<?= $orderNumber ?>"><?= $order->getField('USER_DESCRIPTION') ?></textarea>
                            <label for="comment"><button rel="nofollow" href="#" class="btn btn--light js-change-comment">Изменить</button></label>
                            <br>
                        </div>
                        <? endif; ?>
                        <? if ($telegramChatID): ?>
                        <div class="btn-row flex justify-between">
                            <a rel="nofollow" href="https://telegram.me/eatonlinebot?start=<?= base64_encode($USER->getId()) ?>" class="btn btn--light">Отслеживание в telegram</a>
                        </div>
                        <? endif; ?>
                        <div class="acc-item status-detail">
                            <div class="acc__head flex align-center justify-between">
                                <h1 class="acc__head__text">Детали заказа</h1>
                                <div class="acc-right-icon">
                                        <span class="icon icon-arrow-down"><svg>
                                            <use xlink:href="#icon-arrow-down"></use>
                                        </svg></span>
                                </div>
                            </div>
                            <div class="acc__body">
                                <div class="acc__body__item">
                                    <p>Адрес доставки</p>
                                    <span><?= $address ?></span>
                                </div>
                                <div class="acc__body__item">
                                    <p>Оплата</p>
                                    <div class="acc__body__row flex justify-between">
                                        <span class="detail__text">Стоимость заказ</span>
                                        <span class="detail__price"><?= $basket->getPrice() ?> &#8381</span>
                                    </div>
                                    <div class="acc__body__row flex justify-between">
                                        <span class="detail__text">Доставка</span>
                                        <span class="detail__price"><?= $order->getDeliveryPrice() ?> &#8381</span>
                                    </div>
                                </div>
                                <div class="acc__body__item">
                                    <div class="detail-total-row flex justify-between">
                                        <span class="h2">Итого</span>
                                        <span class="h2 detail-total-price"><?= $basket->getPrice() ?> &#8381</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>