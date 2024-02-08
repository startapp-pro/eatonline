<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $arResult
 */
$this->setFrameMode(true);
?>
<div class="right-menu _dark flex flex-column z-7 js-screen-city-select">
    <a class="right-menu__back js-screen-city-select-close">назад</a>
    <div class="right-menu__title">Выберите город</div>
    <div class="eo-search _city-search _white">
        <input class="js-search-city" placeholder="Найти акцию или ресторан">
        <img src="/local/templates/adaptive/img/location.svg" />
    </div>
    <? foreach ($arResult['SECTIONS'] as $section): ?>
        <a href="<?= sprintf('http://%s.%s/', $section['CODE'], CEnvironment::getParam('domainName')) ?>"
           class="eo-search__city-link js-city-link<? if ($section['IBLOCK_SECTION_ID'] > 0) echo ' _subcategory'; if (CCity::getInstance()->getCurrentCityID() == $section['ID']) echo ' _active'; ?>" data-name="<?= $section['NAME'] ?>">
            <span class="left-menu__label"><?= $section['NAME'] ?></span>
        </a>
    <? endforeach; ?>
</div>