<? use Bitrix\Main\UrlPreview\HtmlDocument;

if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);

IncludeTemplateLangFile($_SERVER["DOCUMENT_ROOT"]."/local/templates/".SITE_TEMPLATE_ID."/content.php");

if ($arResult["IPROPERTY_VALUES"]["ELEMENT_META_TITLE"]) {
    $title = $arResult["IPROPERTY_VALUES"]["ELEMENT_META_TITLE"];
} else {
    $title = implode("-", $arResult["PROPERTIES"]["PLACE_TYPE"]["VALUE"])." ".trimCityName($arResult["NAME"]);
}

$APPLICATION->SetTitle(sprintf('%s, %s - доставка, заказать онлайн', $title, CCity::getInstance()->getCurrentCityName()));

$this->AddEditAction($arResult['ID'], $arResult['EDIT_LINK'], CIBlock::GetArrayByID($arResult["IBLOCK_ID"], "ELEMENT_EDIT"));
$this->AddDeleteAction($arResult['ID'], $arResult['DELETE_LINK'], CIBlock::GetArrayByID($arResult["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

// Проверка - рабочий ли сейчас день у заведения
$placeClosed = checkOutputDays($arResult['PROPERTIES']['PLACE_OUTPUTS']['VALUE']);
if (!$placeClosed) {
    // Если рабочий - проверяем расписание и часы работы
    $placeClosed = CPlaceHelper::isPlaceClosed($arResult['PROPERTIES']['PLACE_OPEN_HOUR']['VALUE'], $arResult['PROPERTIES']['PLACE_CLOSE_HOUR']['VALUE'], $arResult['PROPERTIES']['PLACE_WORK_TIME']['VALUE']);
}

$APPLICATION->AddChainItem($arResult['NAME'], '/' . $arResult['CODE']);
$otherPlaceFlag = CCart::getInstance()->getCurrentPlaceID() && $arResult['ID'] !== CCart::getInstance()->getCurrentPlaceID();

$logo = $dish['DETAIL_PICTURE'] ? cropImage($dish["DETAIL_PICTURE"], 400, 300) : cropImage($arResult['PROPERTIES']['PLACE_LOGO']['VALUE'], 400, 300);
?>
<script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Restaurant",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Россия, <?=$arResult['CITIES'][$arResult['IBLOCK_SECTION_ID']]['NAME']?>",
        <?if ($arResult["PROPERTIES"]["PLACE_ADRESS"]["VALUE"]) echo '"streetAddress": "'.$arResult["PROPERTIES"]["PLACE_ADRESS"]["VALUE"].'",' ?>
      },
      <?if (!empty($arResult['RATING']) && $arResult['RATING']!='nan'){?>
      "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "<?=$arResult['RATING']?>",
        "reviewCount": "<?=$arResult['REVIEWS_COUNT']?>"
      },
      <?}?>
      <?if (!empty($logo)) {?>"logo": "<?=$logo?>",<?}?>
      "name": "<?=trimCityName($arResult["NAME"])?>",
      <?if (!empty($arResult['PROPERTIES']['PLACE_WORK_TIME']['VALUE'])){?>
      "openingHours": [
        <?if (!empty($arResult['PROPERTIES']['PLACE_WORK_TIME'])){?>
            <?foreach ($arResult['PROPERTIES']['PLACE_WORK_TIME']['VALUE'] as $num => $value) {?>
                <?if ($value != 'N'){?>
                    "<?=$arResult['PROPERTIES']['PLACE_WORK_TIME']['DESCRIPTION'][$num]?> <?=$value?>",
                <?}?>
            <?}?>
        <?}?>
      ],
      <?} elseif ($arResult['PROPERTIES']['PLACE_WORK_TIME_TEXT']['VALUE']){?>
        "openingHours": "<?=$arResult['PROPERTIES']['PLACE_WORK_TIME_TEXT']['VALUE']?>",

        <?}?>
      <?if (!empty($arResult['PROPERTIES']['PLACE_KITCHENS']['VALUE'])){?>
          "servesCuisine": [
            <? foreach ($arResult['PROPERTIES']['PLACE_KITCHENS']['VALUE'] as $id): ?>
                    "<?= $arResult['COUCINES'][$id]['NAME'] ?>",
                <? endforeach; ?>
          ],
        <?}?>
    }
    </script>
<div class="main-content">
    <div class="container">
        <? $APPLICATION->IncludeComponent("bitrix:breadcrumb","",Array(
                "START_FROM" => "0",
                "PATH" => "",
                "SITE_ID" => "s1"
            )
        ); ?>
        <div class="main-content-wrapper flex pad-mobile">
            <div class="aside">
                <div class="aside-wrapper">
                    <a rel="tag" href="/" class="common-link flex align-center">
                        <div class="common-link-icon">
                            <span class="icon icon--sm"><svg><use xlink:href="#icon-arrow"></use></svg></span>
                        </div>
                        Все рестораны
                    </a>
                    <span class="aside-title">Меню</span>
                    <ul class="aside-menu">
                        <? if ($arResult['CATEGORIES']): ?>
                            <? foreach($arResult['CATEGORIES'] as $categoryID => $category) :?>
                                <li><a rel="bookmark" href="#category<?= $category['ID'] ?>"><?= $category['NAME'] ?></a></li>
                            <? endforeach; ?>
                        <? else: ?>
                            <span>Блюда не найдены.</span>
                        <? endif; ?>
                    </ul>
                </div>
            </div>
            <div id="<?=$this->GetEditAreaId($arResult['ID']);?>" class="main__body">
                <div class="product-info js-place-card" data-place-id="<?= $arResult['ID'] ?>">
                    <div class="cart-main-img">
                        <?
                        if ($arResult["DETAIL_PICTURE"]) {
                            $image = cropImage($arResult["DETAIL_PICTURE"], 855, 350);
                        } else {
                            $image = SITE_TEMPLATE_PATH . "/img/meat.jpg";
                        }
                        ?>
                        <img src="<?= $image ?>" alt="<?= $arResult["PROPERTIES"]["PLACE_TYPE"]["VALUE"][0]." ".trimCityName($arResult["NAME"])?>">
                        <div class="item-badges flex align-center">
                            <? if (CPlaceHelper::isPlaceHavePromo()): ?>
                                <div class="badge badge--attention">Есть акции</div>
                            <? endif; ?>
                            <? if ($arResult["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"]) : ?>
                                <div class="badge badge--outline"><?echo GetMessage("MIN_ORDER")." ".round($arResult["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"])." &#x20bd;"?></div>
                            <? endif; ?>
                            <? if ($arResult['IS_PLACE_COMING_SOON']): ?>
                                <div class="badge badge--wait">Скоро на eatonline.ru</div>
                            <? elseif ($arResult['IS_PLACE_CLOSED']): ?>
                                <div class="badge badge--warn">Закрыто</div>
                            <? elseif ($arResult['PLACE_WITHOUT_ONLINE']): ?>
                                <div class="badge badge--outline">Без онлайн заказа</div>
                            <? else : ?>
                                <div class="badge badge--outline"><? echo GetMessage("PLACE_DELIVERY_TIME") . $arResult["PROPERTIES"]["PLACE_DELIVERY_TIME"]["VALUE"] ?></div>
                            <? endif; ?>
                        </div>

                        <div class="main-img-content">
                            <div class="main-img-mobile-content flex align-center justify-between">
                                <a rel="tag" href="/" class="common-link flex align-center">
                                    <div class="common-link-icon">
                                        <span class="icon icon--sm"><svg><use xlink:href="#icon-arrow"></use></svg></span>
                                    </div>
                                </a>
                                <div class="item-badges-mobile flex align-center">
                                    <? if ($arResult["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"]) : ?>
                                        <div class="badge badge--outline"><?echo GetMessage("MIN_ORDER")." ".round($arResult["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"])." &#x20bd;"?></div>
                                    <? endif; ?>
                                    <? if ($arResult['IS_PLACE_CLOSED']) : ?>
                                        <div class="badge badge--warn">Закрыто</div>
                                        <? echo $arResult["PROPERTIES"]["PLACE_WORK_TIME_TEXT"]["VALUE"] ?>
                                    <? else : ?>
                                        <div class="badge badge--outline"><? echo GetMessage("PLACE_DELIVERY_TIME") . $arResult["PROPERTIES"]["PLACE_DELIVERY_TIME"]["VALUE"] ?></div>
                                    <? endif; ?>
                                </div>
                            </div>
                            <div class="main-img-head">
                                <span class="main-img-subtitle"><?= implode("-", $arResult["PROPERTIES"]["PLACE_TYPE"]["VALUE"]) ?></span>
                                <h1 class="h1 main-img-title _inline"><?= trimCityName($arResult["NAME"]) ?></h1>
                                <div>
                                    <div class="raiting">
                                    <span class="icon<?= empty($arResult['IS_PLACE_COMING_SOON'] || $placeClosed || !$arResult['REVIEWS']) ? ' green' : ' grey';?>">
                                        <svg>
                                            <use xlink:href="#icon-star"></use>
                                        </svg>
                                    </span>
                                        <? if ($arResult['REVIEWS']): ?>
                                            <div class="raiting__content"><b><?= $arResult['RATING'] ?></b> из 5</div>
                                        <? else: ?>
                                            <div class="raiting__content grey">Нет оценок</div>
                                        <? endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="main-img-bottom flex justify-between align-center">
                                <a rel="canonical" href="#feedbacks" class="product-testimonial-link flex align-center">
                                    <? if ($arResult['REVIEWS_COUNT'] > 0): ?>
                                        Отзывы<span class="testimonial-num flex align-center"><?= $arResult['REVIEWS_COUNT'] ?></span>
                                    <? else: ?>
                                        Отзывов нет
                                    <? endif; ?>
                                </a>
                                <a rel="nofollow" href="#" class="info-block">
                                    <div class="info">
                                        <span class="icon">
                                            <svg>
                                                <use xlink:href="#icon-info"></use>
                                            </svg>
                                        </span>
                                        <div class="tip">
                                            <span class="close-tip show-mobile">
                                                <svg>
                                                    <use xlink:href="#icon-close"></use>
                                                </svg>
                                            </span>
                                            <div class="h4 font-700"><?= $arResult["PROPERTIES"]["PLACE_TYPE"]["VALUE"][0] ?> <?= $arResult['NAME'] ?></div>
                                            <p>
                                                <?= $arResult['PREVIEW_TEXT'] ?>
                                            </p>
                                        </div>
                                    </div>
                                    <span class="info-block-text">Информация</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="main-product-descript has-hidden-text">
                        <div class="hidden-text">
                            <p><?=$arResult["DETAIL_TEXT"]?></p>
                        </div>
                        <a rel="nofollow" href="#" class="show-more">Читать дальше</a>
                    </div>
                </div>
                <div class="aside-menu-mobile">
                    <ul class="aside-menu flex align-center">
                        <? foreach($arResult['CATEGORIES'] as $category) :?>
                            <li><a rel="bookmark" href="#category<?= $category['ID'] ?>"><?= $category['NAME'] ?></a></li>
                        <? endforeach; ?>
                    </ul>
                </div>
                <? foreach ($arResult['DISHES'] as $categoryID => $dishes) : ?>
                    <div id="category<?= $categoryID ?>" class="product-pack">
                        <span class="h1"><?= $arResult['CATEGORIES'][$categoryID]['NAME'] ?></span>
                        <div class="product-pack-row">
                            <? foreach ($dishes as $dish) : ?>
                                <? $dish['MEASURE'] = empty($dish['PROPERTIES']['DISH_BY_UNITS']['VALUE']) ? GetMessage('GR') : $dish['PROPERTIES']['DISH_BY_UNITS']['VALUE'] ?>
                                <div class="grid-item">
                                    <div class="card js-card" data-id="<?= $dish['ID'] ?>">
                                        <a rel="nofollow" href="#" class="card__img">
                                            <div class="card__img__badges"></div>
                                            <picture>
                                                <? $image = $dish['DETAIL_PICTURE'] ? cropImage($dish["DETAIL_PICTURE"], 400, 300) : cropImage($arResult['PROPERTIES']['PLACE_LOGO']['VALUE'], 400, 300); ?>
                                                <source type="image/webp" srcset="<?= $image ?>">
                                                <img decoding="async" loading="lazy" src="<?= $image ?>>" alt="">
                                            </picture>
                                        </a>
                                        <div class="card__content">
                                            <div class="card__content__body">
                                                <? // @todo При интеграции деталки блюда поменять rel="canonical" ?>
                                                <a rel="nofollow" href="#" class="card__content__title h4 font-700 js-name"><?= $dish['NAME'] ?></a>
                                                <div class="card__content__options text-sm grey"><?= $dish['CATALOG_WEIGHT'] ?> <?= $dish['MEASURE'] ?></div>
                                                <input type="hidden" class="js-description" value="<?= strip_tags($dish["DETAIL_TEXT"]) ?>"/>
                                            </div>
                                            <div class="card__content__price h3 font-700 js-price" data-price="<?= $dish['CATALOG_PRICE_1'] ?>"><?= $dish['CATALOG_PRICE_1'] ?> &#8381</div>
                                            <? if (!$arResult['IS_PLACE_CLOSED'] && !$arResult['IS_PLACE_COMING_SOON'] && !$arResult['PLACE_WITHOUT_ONLINE'] && $arResult['ACTIVE'] == 'Y'): ?>
                                            <a rel="nofollow" href="#" class="btn btn--light js-product-preselection" data-modal="addition-product">+ Добавить</a>
                                            <? endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <? endforeach; ?>
                        </div>
                    </div>
                <? endforeach; ?>
            </div>
            <? if (!CEnvironment::isMobile()): ?>
            <div id="js-cart-view" class="sidebar-corf js-cart-view">
                <?
                    CCart::getInstance()->getView('small');
                ?>
            </div>
            <? endif; ?>
        </div>
    </div>
    <? if (!empty($arResult['PROPERTIES']['PLACE_FAQ']['VALUE'])): ?>
    <section class="place-faq-section section" data-cont="place-faq">
        <div class="container">
            <div class="place-faq-section-block block-with-bp">
                <div class="place-faq-section-title section-title">
                    <span>Частые вопросы</span>
                    о заведении <?= $arResult['NAME'] ?> в г.<?= CCity::getInstance()->getCurrentCityName() ?>
                </div>
                <div class="place-faq-block">
                    <div class="accordeon">
                        <? foreach ($arResult['PROPERTIES']['PLACE_FAQ']['VALUE'] as $key => $faq): ?>
                            <div class="accordeon-item">
                                <? if (!empty($faq)): ?>
                                    <div class="accordeon-title">
                                        <?= $faq ?>
                                    </div>
                                <? endif; ?>
                                <? if (!empty($arResult['PROPERTIES']['PLACE_FAQ']['DESCRIPTION'][$key])): ?>
                                    <div class="accordeon-body">
                                        <?= $arResult['PROPERTIES']['PLACE_FAQ']['DESCRIPTION'][$key] ?>
                                    </div>
                                <? endif; ?>
                            </div>
                        <? endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <? endif; ?>
    <? if ($arResult['REVIEWS']): ?>
        <section id="feedbacks" class="testimonials">
            <div class="container">
                <div class="testimonial-wrapper flex justify-between">
                    <div class="testimonial__aside">
                        <span class="h1">Отзывы</span>
                        <?
                            // @todo блок временно убран, так как нужны соответствующе поля для заполнения на стороне клиентов
                            if (false):
                        ?>
                            <div class="progress" id="scroll-to">
                                <div class="progress-item">
                                    <div class="progress-item-head flex justify-between align-center">
                                        <p>Скорость доставки</p>
                                        <span>5.0</span>
                                    </div>
                                    <div class="progress-container">
                                        <span class="progress-bar" style="width:100%;"></span>
                                    </div>
                                </div>
                                <div class="progress-item">
                                    <div class="progress-item-head flex justify-between align-center">
                                        <p>Упаковка</p>
                                        <span>4.0</span>
                                    </div>
                                    <div class="progress-container">
                                        <span class="progress-bar" style="width:75%;"></span>
                                    </div>
                                </div>
                                <div class="progress-item">
                                    <div class="progress-item-head flex justify-between align-center">
                                        <p>Соотношение цена / качество</p>
                                        <span>5.0</span>
                                    </div>
                                    <div class="progress-container">
                                        <span class="progress-bar" style="width:100%;"></span>
                                    </div>
                                </div>
                            </div>
                        <? endif; ?>
                    </div>

                    <div class="testimonial__body flex justify-between have-hidden-block">
                        <? foreach ($arResult['REVIEWS'] as $key => $review): ?>
                            <div class="testimonial__item js-feedback-item<? if ($key > 5) echo ' hidden-block';?>">
                                <div class="testimonial-head flex align-center">
                                    <span class="icon"><svg><use xlink:href="#icon-star"></use></svg></span>
                                    <span class="testimonial-grade"><?= $review['PROPERTIES']['REVIEW_RATE']['VALUE'] ?></span>
                                    <span class="testimonial-author"><?= $review['PROPERTIES']['REVIEW_AUTHOR']['VALUE'] ?></span>
                                    <span class="testimonial-date"><?= CDateTimeHelper::getInstance()->getDateDD_MM($review["TIMESTAMP_X"]) ?></span>
                                </div>
                                <div class="testimonial-text" data-text="<?= $review['DETAIL_TEXT'] ?>">
                                    <p><?= strlen($review['DETAIL_TEXT']) > 128 ? CStringHelper::getTrimmedString($review['DETAIL_TEXT'], 127) : $review['DETAIL_TEXT'] ?></p>
                                    <? if (strlen($review['DETAIL_TEXT']) > 128): ?>
                                        <a href="#" class="js-feedback-open" data-modal="testimonial-popup">Показать полностью</a>
                                    <? endif; ?>
                                </div>
                            </div>
                        <? endforeach; ?>
                        <? if (count($arResult['REVIEWS']) > 5): ?>
                            <div class="btn-container flex">
                                <button class="btn btn--light show-hidden-block">Показать все <?= count($arResult['REVIEWS']) ?> отзывов</button>
                            </div>
                        <? endif; ?>
                    </div>
                </div>
            </div>
        </section>
    <? endif; ?>
</div>

<!-- Testimonial popup -->
<div class="popup-window testimonial-popup js-feedback-popup" id="testimonial-popup">
    <span class="close-popup"></span>
    <div class="popup__content">
        <div class="testimonial-head flex align-center">
            <span class="icon"><svg><use xlink:href="#icon-star"></use></svg></span>
            <span class="testimonial-grade js-feedback-points">5.0</span>
            <span class="testimonial-author js-feedback-author">Сергей</span>
            <span class="testimonial-date js-feedback-date">17 апреля</span>
        </div>
        <div class="testimonial-text">
            <p class="js-feedback-text">Лучшая пицца в городе! От подачи до вкуса, всё на высшем уровне. Рекомендую классическую пепперони. Огонь! Отдельное спасибо за аккуратную доставку и качественные приборы. Ребята стараются. Спасибо.</p>
        </div>
    </div>
</div>

<div id="overlay"></div>

<!-- Add to order popup -->
<div class="popup-window addition-product" id="addition-product">
    <span class="close-popup"></span>
    <div class="popup__content">
        <span class="h2 js-name">Название товара</span>
        <p class="js-description">Описание товара</p>
        <? /* // @todo Реалзизовать в рамках задачи по допам
        <div class="addition-subtitle-block">
            <span class="h3">Соус</span>
            <p>Выберите до 4</p>
        </div>
        <div class="addition-check-wrapper">
            <div class="grid-item">
                <div class="checkbox-wrap">
                    <input type="checkbox" class="checkbox" id="check1" checked>
                    <label for="check1">Сырный <span>+50 &#8381</span></label>
                </div>
            </div>
            <div class="grid-item">
                <div class="checkbox-wrap">
                    <input type="checkbox" class="checkbox" id="check2">
                    <label for="check2">Сырный <span>+50 &#8381</span></label>
                </div>
            </div>
            <div class="grid-item">
                <div class="checkbox-wrap">
                    <input type="checkbox" class="checkbox" id="check3">
                    <label for="check3">Кисло-сладкий <span>+50 &#8381</span></label>
                </div>
            </div>
            <div class="grid-item">
                <div class="checkbox-wrap">
                    <input type="checkbox" class="checkbox" id="check4">
                    <label for="check4">Кисло-сладкий <span>+50 &#8381</span></label>
                </div>
            </div>
        </div>
        */?>
        <div class="addition-product-row flex align-center justify-between">
            <div class="addition-product flex">
                <a rel="nofollow" href="#" class="btn js-item-id js-add-to-cart">Добавить</a>
                <div class="number">
                    <div class="min js-minus"></div>
                    <input class="js-items-quantity" type="number" value="1" size="5">
                    <div class="max js-plus"></div>
                </div>
            </div>
            <div class="add-total">
                <p>Сумма</p>
                <span class="h2 add-total-price"><label class="js-product-price" data-price="250">250</label> &#8381</span>
            </div>
        </div>
    </div>
</div>
<? if ($otherPlaceFlag): ?>
<? // Дубль попапа, не очень хорошо. По клику стирает корзину и перезагружает корзину ?>
<div class="popup-overlay js-clear-cart" style="display: block;"></div>
<div class="popup-window new-place-alert addition-product active">
    <div class="popup__content">
        <span class="h2">У вас остались товары в корзине заведения:<br>
            <a><?= CCart::getInstance()->getCurrentPlaceName() ?></a></span>
        <p>Если хотите продолжить - корзина с товарами будет очищена!</p>
        <div class="addition-product-row flex align-center justify-center">
            <div class="addition-product flex">
                <a rel="nofollow" href="/place/<?= CCart::getInstance()->getCurrentPlaceCode() ?>/" class="btn">Перейти</a>
                <a rel="nofollow" href="#" class="btn js-clear-cart">Остаться</a>
            </div>
        </div>
    </div>
</div>
<? endif; ?>

<div class="js-bottom-order-panel">
<? if (CEnvironment::isMobile()) {
    CCart::getInstance()->getView('mobile');
} ?>
</div>
<?
$phone = $arResult['PROPERTIES']['PLACE_ADMIN_PHONES']['VALUE'] ? formatTelephone($arResult['PROPERTIES']['PLACE_ADMIN_PHONES']['VALUE']) : formatTelephone($arResult['PROPERTIES']['PLACE_ADMIN_WHATSAPP']['VALUE']);
?>
<div class="without-order-window flex align-center space-evenly js-modal<? if (empty($_COOKIE['modalClosed']) && $arResult['PROPERTIES']['PLACE_WITHOUT_ONLINE']['VALUE']) echo ' active' ?>">
    <img src="/local/templates/adaptive/img/iphone.png" />
    <div class="without-order-window__text flex flex-column">
        <span>Ресторан <b>не принимает</b> заказы онлайн, </span>
        <span>только по телефону: <a href="tel: <?= $arResult['PROPERTIES']['PLACE_ADMIN_PHONES']['VALUE'] ? $arResult['PROPERTIES']['PLACE_ADMIN_PHONES']['VALUE'] : $arResult['PROPERTIES']['PLACE_ADMIN_WHATSAPP']['VALUE'] ?>"><?= $phone ?></span>
    </div>
    <a class="without-order-window__button js-close-modal">Понятно</a
</div>