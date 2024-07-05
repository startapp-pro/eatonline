<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
/**
 * @var $APPLICATION
 * @global $arResult
 */
?>

<?
$map = [];
$index = 0;
$markersMap = allSvgMarkers();
?>

<div class="top-row flex align-center justify-between">
    <div class="flex flex-column">
        <? $APPLICATION->IncludeComponent("bitrix:breadcrumb","",Array(
                "START_FROM" => "0",
                "PATH" => "",
                "SITE_ID" => "s1"
            )
        ); ?>
        <div class="total-count grey">
            <span class="hide-on-mobile">Найдено </span><?= CStringHelper::getPlaceTermination(count($arResult['ITEMS'])) ?>
        </div>
    </div>
    <? if ($arResult['BANNER']): ?>
    <? $banner = cropImage($arResult['BANNER']['DETAIL_PICTURE'], 800, 200);?>
    <div class="banner">
        <a href="<?= $arResult['BANNER']['PROPERTIES']['BANNER_LINK']['VALUE'] ?>"><img src="<?= $banner ?>" alt="<?= $arResult['BANNER']['NAME'] ?>"></a>
    </div>
    <? endif; ?>
    <div class="sort-block flex align-center">
        <div class="filter dropdown show-mobile">
            <div class="dropdown__title">
                <span class="icon icon--sm show-mobile">
                    <svg>
                        <use xlink:href="#icon-sort"></use>
                    </svg>
                </span>
                Сортировать
            </div>
            <div class="dropdown__content">
                <div class="filter-form">
                    <form action="#">
                        <div class="filter-form__main">
                            <div class="h3 font-700">Какие показать сначала?</div>
                            <div class="radio">
                                <input type="checkbox" id="rad-1" checked="">
                                <label for="rad-1">С высоким рейтингом</label>
                            </div>
                            <div class="radio">
                                <input type="checkbox" id="rad-2">
                                <label for="rad-2">Быстрые</label>
                            </div>
                            <div class="radio">
                                <input type="checkbox" id="rad-3">
                                <label for="rad-3">Недорогие</label>
                            </div>
                            <div class="radio">
                                <input type="checkbox" id="rad-4">
                                <label for="rad-4">Дорогие</label>
                            </div>
                        </div>
                        <div class="filter-form__bottom">
                            <input type="submit" value="Показать" class="btn btn--full">
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <span class="grey hide-on-mobile">Показывать</span>
        <div class="toggler flex align-center">
            <div class="toggler__item">
                <input type="radio" name="sort" id="list" checked>
                <label for="list" title="Показать заведения списком">
                    <span class="icon show-mobile">
                        <svg>
                            <use xlink:href="#icon-list"></use>
                        </svg>
                    </span>
                    Списком
                </label>
            </div>
            <div class="toggler__item">
                <input type="radio" name="sort" id="openMap">
                <label for="openMap" title="Показать заведения на карте">
                    <span class="icon show-mobile">
                        <svg>
                            <use xlink:href="#icon-map"></use>
                        </svg>
                    </span>
                    На карте
                </label>
            </div>
        </div>
    </div>
</div>
<!-- /.top-row -->

<div class="container">
    <!-- on-map--overlay класс на мобильном. Для подложки -->
    <div class="on-map">
        <? // @todo добавить карточку ресторана! ?>
        <div class="map" id="map"></div>
    </div>
</div>
<!-- /.on-map -->

<div class="items-wrapper">
    <?foreach($arResult['ITEMS'] as $arItem):?>
    <?
        $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
        $properties = [];
        $filter = '';

        if($arItem["PROPERTIES"]["PLACE_DELIVERY"]["VALUE"]) {
            $properties[] = "delivery";
        }
        if($arItem["PROPERTIES"]["PLACE_TAKEAWAY"]["VALUE"]) {
            $properties[] = "takeaway";
        }
        if($arItem["PROPERTIES"]["PLACE_RESERVATION"]["VALUE"]) {
            $properties[] = "reservation";
        }
        if($arItem["PROPERTIES"]["PLACE_ACQUIRING"]["VALUE"]) {
            $properties[] = "paycard";
        }
        if ($properties) {
            $filter = implode(' ', $properties);
        }

        $placeOutput = false;
        if ($arItem["PROPERTIES"]["PLACE_OUTPUTS"]["VALUE"]) $placeOutput = checkOutputDays($arItem["PROPERTIES"]["PLACE_OUTPUTS"]["VALUE"]);
        $placeSoon = $arItem["PROPERTIES"]["PLACE_COMINGSOON"]["VALUE"] ? true : false;
        $placeWithoutOnlineOrder = $arItem["PROPERTIES"]["PLACE_WITHOUT_ONLINE"]["VALUE"] ? true : false;
        if ($placeClosed = CPlaceHelper::isPlaceClosed($arItem['PROPERTIES']['PLACE_OPEN_HOUR']['VALUE'], $arItem['PROPERTIES']['PLACE_CLOSE_HOUR']['VALUE'], $arItem['PROPERTIES']['PLACE_WORK_TIME']['VALUE'])) {
            $placeWorkTime = $arItem['PROPERTIES']['PLACE_WORK_TIME']['VALUE'][CDateTimeHelper::getCurrentWeekDay()-1] ?: $placeWorkTime = $arItem["PROPERTIES"]["PLACE_WORK_TIME_TEXT"]["VALUE"];
        }
        $placeRating = $arItem['RATING'];

        $logo = cropImage($arItem["PROPERTIES"]["PLACE_LOGO"]["VALUE"], 298, 264);
        ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Restaurant",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Россия, <?=$arResult['CITIES'][$arItem['IBLOCK_SECTION_ID']]['NAME']?>",
        <?if ($arItem["PROPERTIES"]["PLACE_ADRESS"]["VALUE"]) echo '"streetAddress": "'.$arItem["PROPERTIES"]["PLACE_ADRESS"]["VALUE"].'",' ?>
      },
      <?if (!empty($arItem['RATING'])){?>
      "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "<?=$arItem['RATING']?>",
        "reviewCount": "<?=$arItem['REVIEWS_COUNT']?>"
      },
      <?}?>
      <?if (!empty($logo)) {?>"logo": "<?=$logo?>",<?}?>
      "name": "<?=trimCityName($arItem["NAME"])?>",
      <?if (!empty($arItem['PROPERTIES']['PLACE_WORK_TIME']['VALUE'])){?>
      "openingHours": [
        <?if (!empty($arItem['PROPERTIES']['PLACE_WORK_TIME'])){?>
            <?foreach ($arItem['PROPERTIES']['PLACE_WORK_TIME']['VALUE'] as $num => $value) {?>
                <?if ($value != 'N'){?>
                    "<?=$arItem['PROPERTIES']['PLACE_WORK_TIME']['DESCRIPTION'][$num]?> <?=$value?>",
                <?}?>
            <?}?>
        <?}?>
      ],
      <?} elseif ($arItem['PROPERTIES']['PLACE_WORK_TIME_TEXT']['VALUE']){?>
        "openingHours": "<?=$arItem['PROPERTIES']['PLACE_WORK_TIME_TEXT']['VALUE']?>",

        <?}?>
      <?if (!empty($arItem['PROPERTIES']['PLACE_KITCHENS']['VALUE'])){?>
          "servesCuisine": [
            <? foreach ($arItem['PROPERTIES']['PLACE_KITCHENS']['VALUE'] as $id): ?>
                    "<?= $arResult['COUCINES'][$id]['NAME'] ?>",
                <? endforeach; ?>
          ],
        <?}?>
    }
    </script>
    <div id="<?=$arItem["ID"]?>" data-name="<?= $arItem["NAME"] ?>" class="item js-item<?= empty($placeSoon || $placeOutput || $placeClosed) ? '' : ' closed';?>" data-id="<?=$arItem["ID"]?>">
        <div class="item-badges flex align-center">
            <div class="badge badge--outline"><?=implode("-", $arItem["PROPERTIES"]["PLACE_TYPE"]["VALUE"]);?></div>
            <? if ($placeOutput || $placeClosed) : ?><div class="badge badge--warn">Закрыто</div><? endif; ?>
            <? if ($placeWithoutOnlineOrder) : ?><div class="badge badge--attention">Без онлайн заказа</div><? endif; ?>
            <? if ($placeSoon) : ?><div class="badge badge--wait">Скоро на eatonline.ru</div><? endif; ?>
            <? if ($arItem["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"]) : ?><div class="badge"><?echo GetMessage("MIN_ORDER")." ".round($arItem["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"])." &#x20bd;"?></div><? endif; ?>
        </div>
        <div class="item__content flex">
            <div class="item__left">
                <div class="item__card">
                    <div class="item__card__body">
                        <div class="item__card__body__data">
                            <div class="item__card__body__data__options">
                                <div class="item__card__title h2 font-700"><a href="/place<?= $arItem["DETAIL_PAGE_URL"] ?>/"><?=trimCityName($arItem["NAME"])?></a></div>
                                <div class="raiting">
                                    <span class="icon<?= empty($placeSoon || $placeOutput || $placeClosed || !$placeRating) ? ' green' : ' grey';?>">
                                        <svg>
                                            <use xlink:href="#icon-star"></use>
                                        </svg>
                                    </span>
                                    <? if ($placeRating): ?>
                                        <div class="raiting__content"><b><?= $placeRating ?></b> из 5</div>
                                    <? else: ?>
                                        <div class="raiting__content grey">Нет оценок</div>
                                    <? endif; ?>
                                </div>
                            </div>
                            <a rel="canonical" href="/place<?= $arItem["DETAIL_PAGE_URL"] ?>/" class="item__card__logo">
                                <picture>
                                    <source type="image/webp" srcset="<?=$logo?>">
                                    <img decoding="async" loading="lazy" src="<?=$logo?>" alt="<?=$arItem["PROPERTIES"]["PLACE_TYPE"]["VALUE"][0]." ".trimCityName($arItem["NAME"])?>">
                                </picture>
                            </a>
                        </div>
                        <div class="badges flex align-center show-mobile">
                            <? if ($placeClosed): ?><div class="badge badge--warn">Закрыто</div><? endif; ?>
                            <? if ($placeWithoutOnlineOrder): ?><div class="badge badge--attention">Без онлайн заказа</div><? endif; ?>
                            <? if ($arItem["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"]) : ?><div class="badge"><?echo GetMessage("MIN_ORDER")." ".round($arItem["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"])." &#x20bd;"?></div><? endif; ?>
                        </div>
                        <div class="item__card__options">
                            <div class="item__card__options__item">
                                <span class="icon icon--sm">
                                    <svg>
                                        <use xlink:href="#icon-clock"></use>
                                    </svg>
                                </span>
                                <? if ($placeClosed && $placeWorkTime !== 'N') : ?>
                                    <?= $placeWorkTime ?>
                                <? else : ?>
                                    <?= GetMessage("PLACE_DELIVERY_TIME") . $arItem["PROPERTIES"]["PLACE_DELIVERY_TIME"]["VALUE"] ?>
                                <? endif; ?>
                            </div>
                            <div class="item__card__options__item">
                                <span class="icon icon--sm">
                                    <svg>
                                        <use xlink:href="#icon-location"></use>
                                    </svg>
                                </span>
                                <? if ($arItem["PROPERTIES"]["PLACE_ADRESS"]["VALUE"]) echo $arItem["PROPERTIES"]["PLACE_ADRESS"]["VALUE"]; ?>
                            </div>
                            <div class="item__card__options__item">
                                <span class="icon icon--sm">
                                    <svg>
                                        <use xlink:href="#icon-wallet"></use>
                                    </svg>
                                </span>
                                <? $payment = GetMessage("PAYMENT_CACHE");
                                if ($arItem["PROPERTIES"]["PLACE_COURIER_CARD"]["VALUE"]) {
                                    $payment .= " / " . GetMessage("PAYMENT_COURIER");
                                }
                                if ($arItem["PROPERTIES"]["PLACE_SBER_ONLINE"]["VALUE"]) {
                                    $payment .= " / " . GetMessage("PAYMENT_SBER");
                                } ?>
                                <?= GetMessage("PAYMENT") . " " . $payment; ?>
                            </div>
                            <? if ($arItem["PROPERTIES"]["PLACE_DELIVERY"]["VALUE"]) : ?>
                                <div class="item__card__options__item">
                                    <span class="icon icon--sm">
                                        <svg>
                                            <use xlink:href="#icon-delivery"></use>
                                        </svg>
                                    </span>
                                    <?= GetMessage("DELIVERY"); ?>
                                    <? if ($arItem["PROPERTIES"]["PLACE_DELIVERY_PRICE"]["VALUE"]) echo sprintf('от %s %s', round($arItem["PROPERTIES"]["PLACE_DELIVERY_PRICE"]["VALUE"]), GetMessage("RUB")) ?>
                                    <? if ($arItem["PROPERTIES"]["PLACE_FREE_DELIVERY_FROM"]["VALUE"]) echo sprintf('<br>При заказе от %s %s - БЕСПЛАТНО', round($arItem["PROPERTIES"]["PLACE_FREE_DELIVERY_FROM"]["VALUE"]), GetMessage("RUB")) ?>
                                </div>
                            <? endif; ?>
                        </div>
                    </div>
                    <a rel="canonical" href="/place<?= $arItem["DETAIL_PAGE_URL"] ?>/" class="btn btn--full hide-on-mobile">Смотреть меню</a>
                </div>
            </div>
            <div class="item__right">
                <div class="product-slider">
                    <? foreach ($arItem['DISHES'] as $DISH) : ?>
                        <div class="product-slider__item">
                            <a rel="nofollow" href="/place<?= $arItem["DETAIL_PAGE_URL"] ?>/" class="card">
                                <div class="card__img">
                                    <? if ($DISH['PROPERTY_DISH_RATING_VALUE']) : ?>
                                        <div class="card__img__badges">
                                            <div class="badge badge--outline"><?= GetMessage('TOP')?></div>
                                        </div>
                                    <? endif; ?>
                                    <picture>
                                        <? $img = $DISH['DETAIL_PICTURE'] ? cropImage($DISH['DETAIL_PICTURE'], 251, 180) : $logo; ?>
                                        <source type="image/webp" srcset="<?= $img ?>">
                                        <img decoding="async" <?= CEnvironment::isMobile() ? 'loading="lazy"' : 'class="lazyload"' ?> data-src="<?= $img ?>" alt="<?= $arItem['NAME'] ?>">
                                    </picture>
                                </div>
                                <div class="card__content">
                                    <div class="card__content__body">
                                        <? $units = ($DISH['PROPERTY_DISH_BY_UNITS_VALUE']) ? $DISH['PROPERTY_DISH_BY_UNITS_VALUE'] : GetMessage('GR'); ?>
                                        <div class="card__content__title h4 font-700"><?= $DISH['NAME'] ?></div>
                                        <div class="card__content__options text-sm grey">
                                            <?= $DISH['CATALOG_WEIGHT'] . ' ' . $units ?><?= empty($DISH['PROPERTY_DISH_DET_WEIGHT_VALUE']) ? "" : " • " . $DISH['PROPERTY_DISH_DET_WEIGHT_VALUE'] ?>
                                        </div>
                                    </div>
                                    <div class="card__content__price h3 font-700"><?= $DISH['CATALOG_PRICE_1'] ?> &#8381</div>
                                </div>
                            </a>
                        </div>
                    <? endforeach; ?>
                </div>
                <!-- /.product-slider -->
                <div class="reviews-block flex">
                    <div class="reviews-block__item reviews-block__item--description hide-on-mobile">
                        <p>
                            <?= $arItem["DETAIL_TEXT"] ?>
                        </p>
                    </div>
                    <div class="reviews-block__item">
                        <? if ($arItem['REVIEW']): ?>
                            <div class="raiting">
                                <span class="icon">
                                    <svg>
                                        <use xlink:href="#icon-star"></use>
                                    </svg>
                                </span>
                            </div>
                            <div class="raiting__content <?= $arItem['REVIEW'] ? ' grey' : '' ?>">
                                <b><?= $arItem['REVIEW']['PROPERTIES']['REVIEW_RATE']['VALUE'] ?></b> <?= $arItem['REVIEW']['PROPERTIES']['REVIEW_AUTHOR']['VALUE'] ?>
                            </div>
                            <div class="reviews-block__item__body">
                                <p>
                                    <?= $arItem['REVIEW']['PREVIEW_TEXT'] ?>
                                </p>
                            </div>
                            <? if ($arItem['REVIEWS_COUNT'] > 0): ?>
                                <a href="/place<?= $arItem["DETAIL_PAGE_URL"] ?>/#feedbacks" class="link font-700">Смотреть все <?= $arItem['REVIEWS_COUNT'] ?> отзывов</a>
                            <? else: ?>
                                <a href="/place<?= $arItem["DETAIL_PAGE_URL"] ?>/" class="link font-700">Сделать заказ</a>
                            <? endif; ?>
                        <? else: ?>
                            <div class="raiting">
                                <span class="icon grey">
                                    <svg>
                                        <use xlink:href="#icon-star"></use>
                                    </svg>
                                </span>
                                <div class="raiting__content grey">Нет отзывов</div>
                            </div>
                            <div class="reviews-block__item__body">
                                <p class="grey">
                                    Хочешь оставить отзыв первым? Сделай заказ и оставь отзыв первым.
                                </p>
                                <a href="/place<?= $arItem["DETAIL_PAGE_URL"] ?>/" class="link font-700">Сделать заказ</a>
                            </div>
                        <? endif; ?>
                    </div>
                </div>
                <a rel="canonical" href="/place<?= $arItem["DETAIL_PAGE_URL"] ?>/" class="btn btn--full show-mobile">Смотреть меню</a>
            </div>
        </div>
        <div class="item__bottom flex align-center justify-between">
            <div class="categories">
                <? foreach ($arItem['PROPERTIES']['TYPES_OF_DISHES']['VALUE'] as $sectionID): ?>
                    <? if ($icon = $arResult['CATEGORIES'][$sectionID]['UF_HTML_ICON']): ?>
                        <div class="badge badge--lg badge--grey"><?= $icon ?> <?= $arResult['CATEGORIES'][$sectionID]['NAME'] ?></div>
                    <? endif; ?>
                <? endforeach; ?>
            </div>
            <div class="info-block">
                <div class="info">
                    <span class="icon"><svg>
                            <use xlink:href="#icon-info"></use>
                        </svg></span>
                    <div class="tip">
                        <span class="close-tip show-mobile">
                            <svg>
                                <use xlink:href="#icon-close"></use>
                            </svg>
                        </span>
                        <div class="h4 font-700"><?= $arItem["PROPERTIES"]["PLACE_TYPE"]["VALUE"][0] ?> <?= $arItem['NAME'] ?></div>
                        <p>
                            <?= $arItem['PREVIEW_TEXT'] ?>
                        </p>
                    </div>
                </div>
                <span class="hide-on-mobile">Юридическая информация</span>
                <span class="show-mobile">Информация о ресторане</span>
            </div>
        </div>
    </div>
    <?
    $map[$index]["ID"] = $arItem["ID"];
    $map[$index]["NAME"] = trimCityName($arItem["NAME"]);
    $map[$index]["MARKER"] = $markersMap[$arItem["PROPERTIES"]["PLACE_MAP_MARKER"]["VALUE"]];
    $map[$index]["PLACE_TYPE"] = $arItem["PROPERTIES"]["PLACE_TYPE"]["VALUE"][0];
    $map[$index]["PLACE_ADRESS"] = $arItem["PROPERTIES"]["PLACE_ADRESS"]["VALUE"];
    $map[$index]["PLACE_ON_MAP"] = $arItem["PROPERTIES"]["PLACE_ON_MAP"]["VALUE"][0];
    $map[$index]["DETAIL_PAGE_URL"] = $arItem["DETAIL_PAGE_URL"];
    $map[$index]["LOGO_SRC"] = $logo;
    $index++;
    ?>
    <?endforeach;?>
</div>
<? if (!empty($arResult['PROPERTIES']['CITY_FAQ']['VALUE'])): ?>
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
                                <? if (!empty($arResult['PROPERTIES']['CITY_FAQ']['DESCRIPTION'][0])): ?>
                                    <div class="accordeon-body">
                                        <?= $arResult['PROPERTIES']['CITY_FAQ']['DESCRIPTION'][0] ?>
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
<?
// @todo Сделать нормально
$citiesInfo = CPlace::getInstance()->getPlacesCoordinates();
$cityInfo = $citiesInfo[CCity::getInstance()->getCurrentCityID()];
$js_map = \Bitrix\Main\Web\Json::encode($map);
$js_map_center = \Bitrix\Main\Web\Json::encode($cityInfo);
echo "<script>var mapCenter = $js_map_center; var mapOfPlaces = $js_map;</script>";
?>

