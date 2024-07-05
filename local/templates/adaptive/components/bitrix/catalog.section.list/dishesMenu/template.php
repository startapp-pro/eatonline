<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $arResult
 */
$this->setFrameMode(true);
$pageTitle = "Блюда";

foreach ($arResult['SECTIONS'] as $section) {
    if (strpos($_SERVER['REQUEST_URI'], "/dishes/$section[CODE]") !== false && !empty($section['UF_NAME_CHEGO'])) {
        $pageTitle = "Доставка ".strtolower($section['UF_NAME_CHEGO']);
        break;
    }
}
foreach ($arResult['HIDDEN_SECTIONS'] as $section) {
    if (strpos($_SERVER['REQUEST_URI'], "/dishes/$section[CODE]") !== false && !empty($section['UF_NAME_CHEGO'])) {
        $pageTitle = "Доставка ".strtolower($section['UF_NAME_CHEGO']);
        break;
    }
}
?>

<div class="main-menu-wrapper">
    
    <h1 class="h1"><?=$pageTitle ?></h1>
    <div class="main-menu-block flex align-center justify-between">
        <ul class="menu-category">
            <li><a rel="tag" href="/">Все</a></li>
            <? foreach ($arResult['SECTIONS'] as $section) : ?>
                <? if (empty($section["CODE"])) continue ?>
                <li><a rel="tag" href="/dishes/<?= $section["CODE"] ?>/"<? if ($_REQUEST['dishType'] == $section['CODE']) echo ' class="active"' ?>><?= str_replace(',', '', explode(' ', $section['NAME'])[0]); ?></a></li>
            <? endforeach; ?>
            <? if ($arResult['HIDDEN_SECTIONS'] && !CEnvironment::isMobile()) : ?>
                <li class="has-submenu dropdown hide-on-mobile">
                    <a rel="nofollow" href="#" class="dropdown__title">Ещё</a>
                    <div class="dropdown__content">
                        <ul class="submenu">
                            <? foreach ($arResult['HIDDEN_SECTIONS'] as $section) :?>
                                <? if (empty($section["CODE"])) continue ?>
                                <li><a rel="tag" href="/dishes/<?= $section["CODE"] ?>/"<? if ($_REQUEST['dishType'] == $section['CODE']) echo ' class="active"' ?>><?= str_replace(',', '', explode(' ', $section['NAME'])[0]); ?></a></li>
                            <? endforeach; ?>
                        </ul>
                    </div>
                </li>
            <? endif; ?>
        </ul>
        <!-- /.menu-category -->
        <div class="filter dropdown">
            <div class="dropdown__title">Сортировать</div>
            <div class="dropdown__content">
                <div class="filter-form">
                    <form action="#">
                        <div class="filter-form__main">
                            <div class="h3 font-700">Какие показать сначала?</div>
                            <div class="radio">
                                <input type="checkbox" id="rad-1" checked>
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
    </div>
</div>
