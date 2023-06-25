<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
/**
 * @global $arResult
 */
?>

<?
$map = [];
$index = 0;
$markersMap = allSvgMarkers();
?>

<div class="top-row flex align-center justify-between">
    <div class="total-count grey"><span class="hide-on-mobile">Найдено </span><?= count($arResult["ITEMS"]) ?> заведения
    </div>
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
        <div class="card-map hidden">
            <div class="close-card">
                <a href="#">
                    <span class="icon">
                        <svg>
                            <use xlink:href="#icon-close"></use>
                        </svg>
                    </span>
                </a>
            </div>
            <div class="item__card">
                <div class="item__card__body">
                    <div class="item__card__body__top flex align-center">
                        <a href="#" class="item__card__logo">
                            <picture>
                                <source type="image/webp" srcset="">
                                <img decoding="async" loading="lazy" src="" alt="">
                            </picture>
                        </a>
                        <div class="item__card__body__top__data">
                            <div class="text">Кафе</div>
                            <div class="item__card__title h3 font-700">Пешков-Стрит</div>
                            <div class="raiting">
                                <span class="icon green">
                                    <svg>
                                        <use xlink:href="#icon-star"></use>
                                    </svg>
                                </span>
                                <div class="raiting__content"><b>4.8</b> из 5</div>
                            </div>
                        </div>
                    </div>
                    <div class="badges">
                        <div class="badge">Мин. заказ 499 руб.</div>
                        <div class="badge">Доставка 50–80 минут</div>
                        <div class="badge">Есть акции</div>
                    </div>
                    <div class="item__card__options">
                        <div class="item__card__options__item">
                            <span class="icon icon--sm">
                                <svg>
                                    <use xlink:href="#icon-clock"></use>
                                </svg>
                            </span>
                            11:00–22:00
                        </div>
                        <div class="item__card__options__item">
                            <span class="icon icon--sm">
                                <svg>
                                    <use xlink:href="#icon-location"></use>
                                </svg>
                            </span>
                            ул. Толстого 130
                        </div>
                        <div class="item__card__options__item">
                            <span class="icon icon--sm">
                                <svg>
                                    <use xlink:href="#icon-wallet"></use>
                                </svg>
                            </span>
                            Оплата: наличными
                        </div>
                        <div class="item__card__options__item">
                            <span class="icon icon--sm">
                                <svg>
                                    <use xlink:href="#icon-delivery"></use>
                                </svg>
                            </span>
                            Доставка: от 100 ?
                        </div>
                    </div>
                    <div class="reviews-block__item">
                        <div class="raiting">
                            <span class="icon">
                                <svg>
                                    <use xlink:href="#icon-star"></use>
                                </svg>
                            </span>
                            <div class="raiting__content"><b>4.8 Сергей</b></div>
                        </div>
                        <div class="reviews-block__item__body">
                            <p>
                                Лучшая пицца в&nbsp;городе! От&nbsp;подачи до&nbsp;вкуса, всё&nbsp;на&nbsp;высшем уровне.
                                Рекомендую классическую пепперони. Огонь! Lorem ipsum dolor sit amet
                                consectetur adipisicing elit. Veniam et illum doloribus repellat odit
                                asperiores quae iure similique nihil odio.
                            </p>
                        </div>
                        <a href="#" class="link font-700">Смотреть все 319 отзывов</a>
                    </div>
                </div>
                <a href="/places<?= $arItem["DETAIL_PAGE_URL"] ?>/" class="btn btn--full">Смотреть меню</a>
            </div>
        </div>
        <div class="map" id="map"></div>
    </div>
</div>
<!-- /.on-map -->

<div class="items-wrapper">
    <div class="place-slider">
        <div class="swiper-container js-main-place-slider">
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
                $placeClosed = CPlaceHelper::isPlaceClosed($arItem["PROPERTIES"]["PLACE_OPEN_HOUR"]["VALUE"], $arItem["PROPERTIES"]["PLACE_CLOSE_HOUR"]["VALUE"]);
                ?>
            <div id="<?=$arItem["ID"]?>" data-name="<?= $arItem["NAME"] ?>" class="item js-item<?= empty($placeSoon || $placeOutput || $placeClosed) ? '' : ' closed';?>" data-id="<?=$arItem["ID"]?>">
                <div class="item-badges flex align-center">
                    <div class="badge badge--outline"><?=implode("-", $arItem["PROPERTIES"]["PLACE_TYPE"]["VALUE"]);?></div>
                    <? if ($placeOutput || $placeClosed) : ?><div class="badge badge--warn">Закрыто</div><? endif; ?>
                    <? if ($placeSoon) : ?><div class="badge badge--wait">Скоро на eatonline.ru</div><? endif; ?>
                    <? if ($arItem["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"]) : ?><div class="badge"><?echo GetMessage("MIN_ORDER")." ".round($arItem["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"])." &#x20bd;"?></div><? endif; ?>
                </div>
                <div class="item__content flex">
                    <div class="item__left">
                        <div class="item__card">
                            <div class="item__card__body">
                                <div class="item__card__body__data">
                                    <div class="item__card__body__data__options">
                                        <div class="item__card__title h2 font-700"><?=trimCityName($arItem["NAME"])?></div>
                                        <div class="raiting">
                                            <span class="icon <?= empty($placeSoon || $placeOutput || $placeClosed) ? ' green' : ' grey';?>">
                                                <svg>
                                                    <use xlink:href="#icon-star"></use>
                                                </svg>
                                            </span>
                                            <div class="raiting__content"><b>4.8</b> из 5</div>
                                        </div>
                                    </div>
                                    <a href="/places<?= $arItem["DETAIL_PAGE_URL"] ?>/" class="item__card__logo">
                                        <picture>
                                            <?$logo = cropImage($arItem["PROPERTIES"]["PLACE_LOGO"]["VALUE"], 298, 264);?>
                                            <source type="image/webp" srcset="<?=$logo?>">
                                            <img decoding="async" loading="lazy" src="<?=$logo?>" alt="<?=$arItem["PROPERTIES"]["PLACE_TYPE"]["VALUE"][0]." ".trimCityName($arItem["NAME"])?>">
                                        </picture>
                                    </a>
                                </div>
                                <div class="badges flex align-center show-mobile">
                                    <? if ($placeClosed) : ?><div class="badge badge--warn">Закрыто</div><? endif; ?>
                                    <? if ($arItem["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"]) : ?><div class="badge"><?echo GetMessage("MIN_ORDER")." ".round($arItem["PROPERTIES"]["PLACE_MIN_ORDER"]["VALUE"])." &#x20bd;"?></div><? endif; ?>
                                </div>
                                <div class="item__card__options">
                                    <div class="item__card__options__item">
                                        <span class="icon icon--sm">
                                            <svg>
                                                <use xlink:href="#icon-clock"></use>
                                            </svg>
                                        </span>
                                        <? if ($placeClosed) : ?>
                                            <? echo $arItem["PROPERTIES"]["PLACE_WORK_TIME_TEXT"]["VALUE"] ?>
                                        <? else : ?>
                                            <? echo GetMessage("PLACE_DELIVERY_TIME") . $arItem["PROPERTIES"]["PLACE_DELIVERY_TIME"]["VALUE"] ?>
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
                                        <?
                                        $delivery = GetMessage("IS_FREE");
                                        if ($arItem["PROPERTIES"]["PLACE_DELIVERY_PRICE"]["VALUE"] > 0) {
                                            $delivery = GetMessage("FROM") . " " . round($arItem["PROPERTIES"]["PLACE_DELIVERY_PRICE"]["VALUE"]) . GetMessage("RUB");
                                        } else {
                                            if ($arItem["PROPERTIES"]["PLACE_FREE_DELIVERY_FROM"]["VALUE"] > 0) {
                                                $delivery .= GetMessage("FREE_FROM") . " " . round($arItem["PROPERTIES"]["PLACE_FREE_DELIVERY_FROM"]["VALUE"]) . GetMessage("RUB");
                                            }
                                        }
                                        ?>
                                        <div class="item__card__options__item">
                                            <span class="icon icon--sm">
                                                <svg>
                                                    <use xlink:href="#icon-delivery"></use>
                                                </svg>
                                            </span>
                                            <?= GetMessage("DELIVERY") . " " . $delivery; ?>
                                        </div>
                                    <? endif; ?>
                                </div>
                            </div>
                            <a href="/places<?= $arItem["DETAIL_PAGE_URL"] ?>/" class="btn btn--full hide-on-mobile">Смотреть меню</a>
                        </div>
                    </div>
                    <div class="item__right">
                        <div class="product-slider">
                            <? foreach ($arItem['DISHES'] as $DISH) : ?>
                                <div class="product-slider__item">
                                    <a href="<?=CFile::GetPath($DISH["DETAIL_PICTURE"]);?>" class="card">
                                        <div class="card__img">
                                            <? if (!empty($topCondition)) : ?>
                                                <div class="card__img__badges">
                                                    <div class="badge badge--outline"><?= GetMessage('TOP')?></div>
                                                </div>
                                            <? endif; ?>
                                            <picture>
                                                <? $img = cropImage($DISH["DETAIL_PICTURE"], 251, 180); ?>
                                                <source type="image/webp" srcset="<?= $img ?>">
                                                <img decoding="async" loading="lazy" src="<?= $img ?>"
                                                     alt="">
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
                            <? if (!empty($arItem["reviews"][0])) : ?>
                                <div class="reviews-block__item">
                                    <div class="raiting">
                                        <span class="icon">
                                            <svg>
                                                <use xlink:href="#icon-star"></use>
                                            </svg>
                                        </span>
                                        <div class="raiting__content"><b>4.8 Сергей</b></div>
                                    </div>
                                    <div class="reviews-block__item__body">
                                        <p>
                                            <?= $arItem["reviews"][0] ?>
                                        </p>
                                    </div>
                                    <a href="#" class="link font-700">Смотреть все 319 отзывов</a>
                                </div>
                            <? endif; ?>
                        </div>
                        <a href="/places<?= $arItem["DETAIL_PAGE_URL"] ?>/" class="btn btn--full show-mobile">Смотреть меню</a>
                    </div>
                </div>
                <div class="item__bottom flex align-center justify-between">
                    <div class="categories">
                        <div class="badge badge--lg badge--grey">&#129386 Сэндвичи</div>
                        <div class="badge badge--lg badge--grey">&#129360 Выпечка</div>
                        <div class="badge badge--lg badge--grey">&#127831 Курица</div>
                        <div class="badge badge--lg badge--grey">&#129473 Десерты</div>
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
        <div class="swiper-pagination"></div>
        </div>
    </div>
</div>
<?
$citiesInfo = citiesInfo();
$cityInfo = $citiesInfo[currentCity()];
$js_map = \Bitrix\Main\Web\Json::encode($map);
$js_map_center = \Bitrix\Main\Web\Json::encode($cityInfo);
echo "<script>var mapCenter = $js_map_center; var mapOfPlaces = $js_map;</script>";
?>

