<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $arResult
 */
?>
<? // Экран Акций  ?>
<div class="main-menu-wrapper">
    <div class="h1">Акции</div>
    <div class="eo-search">
        <input class="js-search-text" placeholder="Найти акцию или ресторан">
    </div>
    <div class="main-menu-wrapper">
        <div class="main-menu-block flex align-center justify-between">
            <ul class="menu-category">
                <li><a rel="tag" href="/">Все</a></li>
                <? foreach ($arResult['SECTIONS'] as $section) : ?>
                    <? if (empty($section["CODE"])) continue ?>
                    <li><a rel="tag" href="/dishes/<?= $section["CODE"] ?>/"><?= str_replace(',', '', explode(' ', $section['NAME'])[0]); ?></a></li>
                <? endforeach; ?>
                <? if ($arResult['HIDDEN_SECTIONS'] && !CEnvironment::isMobile()) : ?>
                    <li class="has-submenu dropdown hide-on-mobile">
                        <a rel="nofollow" href="#" class="dropdown__title">Ещё</a>
                        <div class="dropdown__content">
                            <ul class="submenu">
                                <? foreach ($arResult['HIDDEN_SECTIONS'] as $section) :?>
                                    <? if (empty($section["CODE"])) continue ?>
                                    <li><a rel="tag" href="/dishes/<?= $section["CODE"] ?>/"><?= str_replace(',', '', explode(' ', $section['NAME'])[0]); ?></a></li>
                                <? endforeach; ?>
                            </ul>
                        </div>
                    </li>
                <? endif; ?>
            </ul>
        </div>
    </div>
    <div class="top-row flex align-center justify-between">
        <div class="flex flex-column">
            <? if (CEnvironment::isDesktop()) $APPLICATION->IncludeComponent("bitrix:breadcrumb","",Array(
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
            </div>
        </div>
    </div>
</div>
<div class="items-wrapper">
    <? foreach ($arResult['ITEMS'] as $arItem): ?>
        <div class="eo-promo__item js-item js-screen-promo-open" data-name="<?= $arItem['NAME'] ?>" data-code="<?= $arItem['CODE'] ?>">
            <div class="item-badges flex align-center">
                <? if (true) : ?><div class="badge badge--outline"><?= $arResult['PLACES'][$arItem['PROPERTIES']['BANNER_PLACE']['VALUE']]['NAME'] ?></div><? endif; ?>
            </div>
            <img alt="<?= $arItem['NAME'] ?>" loading="lazy" src="<?= cropImage($arItem['DETAIL_PICTURE']['ID'], 300, 135, true) ?>" />
            <div class="eo-promo__about">
                <span><?= $arResult['PLACES'][$arItem['PROPERTIES']['BANNER_PLACE']['VALUE']]['NAME'] ?></span>
                <? if ($arItem['ACTIVE_TO']): ?>
                    <span>до <?= CStringHelper::formatDateToDayMonth($arItem['ACTIVE_TO']) ?></span>
                <? endif; ?>
            </div>
            <div class="item__card__title h2 font-700"><?= $arItem['NAME'] ?></div>
            <div><?= $arItem['PREVIEW_TEXT'] ?></div>
        </div>
    <? endforeach; ?>
</div>
<div class="js-promo-detail"></div>