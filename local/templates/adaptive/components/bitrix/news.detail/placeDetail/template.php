<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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

$APPLICATION->SetTitle(sprintf('%s, %s - EATonline.ru', $title, CCity::getInstance()->getCurrentCityName()));
$APPLICATION->SetPageProperty("description", strip_tags($arResult["DETAIL_TEXT"]));

$this->AddEditAction($arResult['ID'], $arResult['EDIT_LINK'], CIBlock::GetArrayByID($arResult["IBLOCK_ID"], "ELEMENT_EDIT"));
$this->AddDeleteAction($arResult['ID'], $arResult['DELETE_LINK'], CIBlock::GetArrayByID($arResult["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

$placeClosed = (CPlaceHelper::isPlaceClosed($arResult["PROPERTIES"]["PLACE_OPEN_HOUR"]["VALUE"], $arResult["PROPERTIES"]["PLACE_CLOSE_HOUR"]["VALUE"]));
$APPLICATION->AddChainItem('Заведения', '/places/');
$APPLICATION->AddChainItem($arResult['NAME'], '/places/' . $arResult['CODE']);
?>

<main class="main">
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
                            <? foreach($arResult['CATEGORIES'] as $categoryID => $category) :?>
                                <li><a rel="bookmark" href="#category<?= $category['ID'] ?>"><?= $category['NAME'] ?></a></li>
                            <? endforeach; ?>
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
                                <? if ($placeClosed) : ?>
                                    <div class="badge badge--warn">Закрыто</div>
                                <? else : ?>
                                    <div class="badge badge--outline"><? echo GetMessage("PLACE_DELIVERY_TIME") . $arResult["PROPERTIES"]["PLACE_DELIVERY_TIME"]["VALUE"] ?></div>
                                <? endif; ?>
                            </div>

                            <div class="main-img-content">
                                <div class="main-img-mobile-content flex align-center justify-between">
                                    <a rel="tag" href="#" class="common-link flex align-center">
                                        <div class="common-link-icon">
                                            <span class="icon icon--sm"><svg><use xlink:href="#icon-arrow"></use></svg></span>
                                        </div>
                                    </a>
                                    <div class="item-badges-mobile flex align-center">
                                        <? if ($arResult["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"]) : ?>
                                            <div class="badge badge--outline"><?echo GetMessage("MIN_ORDER")." ".round($arResult["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"])." &#x20bd;"?></div>
                                        <? endif; ?>
                                        <? if ($placeClosed) : ?>
                                            <div class="badge badge--warn">Закрыто</div>
                                            <? echo $arResult["PROPERTIES"]["PLACE_WORK_TIME_TEXT"]["VALUE"] ?>
                                        <? else : ?>
                                            <div class="badge badge--outline"><? echo GetMessage("PLACE_DELIVERY_TIME") . $arResult["PROPERTIES"]["PLACE_DELIVERY_TIME"]["VALUE"] ?></div>
                                        <? endif; ?>
                                    </div>
                                </div>
                                <div class="main-img-head">
                                    <span class="main-img-subtitle"><?= implode("-", $arResult["PROPERTIES"]["PLACE_TYPE"]["VALUE"]) ?></span>
                                    <span class="h1 main-img-title"><?= trimCityName($arResult["NAME"]) ?></span>
                                    <div class="raiting">
                                            <span class="icon green">
                                                <svg>
                                                    <use xlink:href="#icon-star"></use>
                                                </svg>
                                            </span>
                                        <div class="raiting__content"><b>4.8</b> из 5</div>
                                    </div>
                                </div>
                                <div class="main-img-bottom flex justify-between align-center">
                                    <? /* @todo Скрыто до разработки отзывов
                                    <a rel="canonical" href="#" class="product-testimonial-link flex align-center">
                                        Отзывы
                                        <span class="testimonial-num flex align-center">12</span>
                                    </a>
                                    */ ?>
                                    <a rel="nofollow" href="#" class="info-block">
                                        <div class="info">
                                            <span class="icon">
                                                <svg>
                                                    <use xlink:href="#icon-info"></use>
                                                </svg>
                                            </span>
                                        </div>
                                        Информация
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
                                    <div class="grid-item">
                                        <div class="card js-card" data-id="<?= $dish['ID'] ?>">
                                            <a rel="nofollow" href="#" class="card__img">
                                                <div class="card__img__badges"></div>
                                                <picture>
                                                    <? $image = cropImage($dish["DETAIL_PICTURE"], 855, 350); ?>
                                                    <source type="image/webp" srcset="<?= $image ?>">
                                                    <img decoding="async" loading="lazy" src="<?= $image ?>>" alt="">
                                                </picture>
                                            </a>
                                            <div class="card__content">
                                                <div class="card__content__body">
                                                    <? // @todo При интеграции деталки блюда поменять rel="canonical" ?>
                                                    <a rel="nofollow" href="#" class="card__content__title h4 font-700 js-name"><?= $dish['NAME'] ?></a>
                                                    <div class="card__content__options text-sm grey"><?= $dish['CATALOG_WEIGHT'] ?> гр</div>
                                                    <input type="hidden" class="js-description" value="<?= $dish["DETAIL_TEXT"] ?>"/>
                                                </div>
                                                <div class="card__content__price h3 font-700 js-price" data-price="<?= $dish['CATALOG_PRICE_1'] ?>"><?= $dish['CATALOG_PRICE_1'] ?> &#8381</div>
                                                <a rel="nofollow" href="#" class="btn btn--light js-product-preselection" data-modal="addition-product">+ Добавить</a>
                                            </div>
                                        </div>
                                    </div>
                                <? endforeach; ?>
                            </div>
                        </div>
                    <? endforeach; ?>
                </div>
                <div id="js-cart-view" class="sidebar-corf js-cart-view">
                    <?
                        CCart::getInstance()->getView('small');
                    ?>
                </div>
            </div>
        </div>
        <? /*
        <section class="testimonials">
            <div class="container">
                <div class="testimonial-wrapper flex justify-between">
                    <div class="testimonial__aside">
                        <span class="h1">Отзывы</span>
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
                    </div>
                    <div class="testimonial__body flex justify-between have-hidden-block">
                        <div class="testimonial__item">
                            <div class="testimonial-head flex align-center">
                                <span class="icon"><svg><use xlink:href="#icon-star"></use></svg></span>
                                <span class="testimonial-grade">5.0</span>
                                <span class="testimonial-autor">Сергей</span>
                                <span class="testimonial-date">17 апреля</span>
                            </div>
                            <div class="testimonial-text">
                                <p>Лучшая пицца в городе! От подачи до вкуса, всё на высшем уровне. Рекомендую классическую пепперони. Огонь!...</p>
                                <a href="#" class="js--popup" data-modal="testimonial-popup">Показать полностью</a>
                            </div>
                        </div>
                        <div class="testimonial__item">
                            <div class="testimonial-head flex align-center">
                                <span class="icon"><svg><use xlink:href="#icon-star"></use></svg></span>
                                <span class="testimonial-grade">5.0</span>
                                <span class="testimonial-autor">Сергей</span>
                                <span class="testimonial-date">17 апреля</span>
                            </div>
                            <div class="testimonial-text">
                                <p>Лучшая пицца в городе! От подачи до вкуса, всё на высшем уровне. Рекомендую классическую пепперони. Огонь!...</p>
                                <a href="#" class="js--popup" data-modal="testimonial-popup">Показать полностью</a>
                            </div>
                        </div>
                        <div class="testimonial__item">
                            <div class="testimonial-head flex align-center">
                                <span class="icon"><svg><use xlink:href="#icon-star"></use></svg></span>
                                <span class="testimonial-grade">5.0</span>
                                <span class="testimonial-autor">Сергей</span>
                                <span class="testimonial-date">17 апреля</span>
                            </div>
                            <div class="testimonial-text">
                                <p>Лучшая пицца в городе! От подачи до вкуса, всё на высшем уровне. Рекомендую классическую пепперони. Огонь!...</p>
                                <a href="#" class="js--popup" data-modal="testimonial-popup">Показать полностью</a>
                            </div>
                        </div>
                        <div class="testimonial__item mobile-hidden-block">
                            <div class="testimonial-head flex align-center">
                                <span class="icon"><svg><use xlink:href="#icon-star"></use></svg></span>
                                <span class="testimonial-grade">5.0</span>
                                <span class="testimonial-autor">Сергей</span>
                                <span class="testimonial-date">17 апреля</span>
                            </div>
                            <div class="testimonial-text">
                                <p>Лучшая пицца в городе! От подачи до вкуса, всё на высшем уровне. Рекомендую классическую пепперони. Огонь!...</p>
                                <a href="#" class="js--popup" data-modal="testimonial-popup">Показать полностью</a>
                            </div>
                        </div>
                        <div class="testimonial__item mobile-hidden-block">
                            <div class="testimonial-head flex align-center">
                                <span class="icon"><svg><use xlink:href="#icon-star"></use></svg></span>
                                <span class="testimonial-grade">5.0</span>
                                <span class="testimonial-autor">Сергей</span>
                                <span class="testimonial-date">17 апреля</span>
                            </div>
                            <div class="testimonial-text">
                                <p>Лучшая пицца в городе! От подачи до вкуса, всё на высшем уровне. Рекомендую классическую пепперони. Огонь!...</p>
                                <a href="#" class="js--popup" data-modal="testimonial-popup">Показать полностью</a>
                            </div>
                        </div>
                        <div class="testimonial__item mobile-hidden-block">
                            <div class="testimonial-head flex align-center">
                                <span class="icon"><svg><use xlink:href="#icon-star"></use></svg></span>
                                <span class="testimonial-grade">5.0</span>
                                <span class="testimonial-autor">Сергей</span>
                                <span class="testimonial-date">17 апреля</span>
                            </div>
                            <div class="testimonial-text">
                                <p>Лучшая пицца в городе! От подачи до вкуса, всё на высшем уровне. Рекомендую классическую пепперони. Огонь!...</p>
                                <a href="#" class="js--popup" data-modal="testimonial-popup">Показать полностью</a>
                            </div>
                        </div>

                        <div class="testimonial__item hidden-block">
                            <div class="testimonial-head flex align-center">
                                <span class="icon"><svg><use xlink:href="#icon-star"></use></svg></span>
                                <span class="testimonial-grade">5.0</span>
                                <span class="testimonial-autor">Сергей</span>
                                <span class="testimonial-date">17 апреля</span>
                            </div>
                            <div class="testimonial-text">
                                <p>Лучшая пицца в городе! От подачи до вкуса, всё на высшем уровне. Рекомендую классическую пепперони. Огонь!...</p>
                                <a href="#" class="js--popup" data-modal="testimonial-popup">Показать полностью</a>
                            </div>
                        </div>
                        <div class="testimonial__item hidden-block">
                            <div class="testimonial-head flex align-center">
                                <span class="icon"><svg><use xlink:href="#icon-star"></use></svg></span>
                                <span class="testimonial-grade">5.0</span>
                                <span class="testimonial-autor">Сергей</span>
                                <span class="testimonial-date">17 апреля</span>
                            </div>
                            <div class="testimonial-text">
                                <p>Лучшая пицца в городе! От подачи до вкуса, всё на высшем уровне. Рекомендую классическую пепперони. Огонь!...</p>
                                <a href="#" class="js--popup" data-modal="testimonial-popup">Показать полностью</a>
                            </div>
                        </div>
                        <div class="testimonial__item hidden-block">
                            <div class="testimonial-head flex align-center">
                                <span class="icon"><svg><use xlink:href="#icon-star"></use></svg></span>
                                <span class="testimonial-grade">5.0</span>
                                <span class="testimonial-autor">Сергей</span>
                                <span class="testimonial-date">17 апреля</span>
                            </div>
                            <div class="testimonial-text">
                                <p>Лучшая пицца в городе! От подачи до вкуса, всё на высшем уровне. Рекомендую классическую пепперони. Огонь!...</p>
                                <a href="#" class="js--popup" data-modal="testimonial-popup">Показать полностью</a>
                            </div>
                        </div>
                        <div class="testimonial__item hidden-block">
                            <div class="testimonial-head flex align-center">
                                <span class="icon"><svg><use xlink:href="#icon-star"></use></svg></span>
                                <span class="testimonial-grade">5.0</span>
                                <span class="testimonial-autor">Сергей</span>
                                <span class="testimonial-date">17 апреля</span>
                            </div>
                            <div class="testimonial-text">
                                <p>Лучшая пицца в городе! От подачи до вкуса, всё на высшем уровне. Рекомендую классическую пепперони. Огонь!...</p>
                                <a href="#" class="js--popup" data-modal="testimonial-popup">Показать полностью</a>
                            </div>
                        </div>
                        <div class="testimonial__item hidden-block">
                            <div class="testimonial-head flex align-center">
                                <span class="icon"><svg><use xlink:href="#icon-star"></use></svg></span>
                                <span class="testimonial-grade">5.0</span>
                                <span class="testimonial-autor">Сергей</span>
                                <span class="testimonial-date">17 апреля</span>
                            </div>
                            <div class="testimonial-text">
                                <p>Лучшая пицца в городе! От подачи до вкуса, всё на высшем уровне. Рекомендую классическую пепперони. Огонь!...</p>
                                <a href="#" class="js--popup" data-modal="testimonial-popup">Показать полностью</a>
                            </div>
                        </div>
                        <div class="testimonial__item hidden-block">
                            <div class="testimonial-head flex align-center">
                                <span class="icon"><svg><use xlink:href="#icon-star"></use></svg></span>
                                <span class="testimonial-grade">5.0</span>
                                <span class="testimonial-autor">Сергей</span>
                                <span class="testimonial-date">17 апреля</span>
                            </div>
                            <div class="testimonial-text">
                                <p>Лучшая пицца в городе! От подачи до вкуса, всё на высшем уровне. Рекомендую классическую пепперони. Огонь!...</p>
                                <a href="#" class="js--popup" data-modal="testimonial-popup">Показать полностью</a>
                            </div>
                        </div>
                        <div class="btn-container flex">
                            <a rel="canonical" href="#" class="btn btn--light show-hidden-block">Показать все 12 отзывов</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        */?>
    </div>
</main>

<div id="overlay"></div>

<!-- Popup -->
<div class="popup-overlay"></div>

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
        <div class="hidden js-other-place-alert">У вас есть товары, добавленные из другого заведения. Они будут удалены!
            <a rel="nofollow" href="/checkout/" style="color: #a00">вернуться к оформлению.</a>
            <input class="js-other-place" type="hidden" value="0">
        </div>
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
<div class="fixed-price-wrapper js-min-order-alert<?= $arResult['orderPrice'] > $arResult['PROPERTIES']['PLACE_MIN_ORDER']['VALUE'] ? '' : ' hidden' ?>" data-min-price="<?= $arResult['PROPERTIES']['PLACE_MIN_ORDER']['VALUE'] ?>">
    <a rel="nofollow" href="#" class="fixed-price-info flex align-center justify-between">
        <p>До минимального заказа <br>ещё <b><span class="js-min-price"><?= $arResult['orderPrice'] - $arResult['PROPERTIES']['PLACE_MIN_ORDER']['VALUE'] ?></span> &#8381</b></p>
        <div class="fixed-price-col flex align-center justify-between">
            <span class="fixed-price-text">К заказу</span>
            <span class="fixed-price-text">640 &#8381 <span class="icon icon--sm"><svg><use xlink:href="#icon-arrow"></use></svg></span></span>
        </div>
    </a>
</div>
