<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $arResult
 */
$this->setFrameMode(true);
?>

<ul class="menu-category city">
    <li class="has-submenu dropdown">
        <a rel="nofollow" href="#" class="dropdown__title city-selector"><?= CCity::getCurrentCityName() ?></a>
        <div class="dropdown__content">
            <ul class="submenu">
                <? foreach ($arResult['SECTIONS'] as $arSection): ?>
                    <li>
                        <a rel="nofollow" href="#" class="js-city-select" data-city-code="<?= $arSection['CODE'] ?>"><? echo ($arSection['DEPTH_LEVEL'] > 1) ? " - " : "" ?><?= $arSection['NAME'] ?></a>
                    </li>
                <? endforeach; ?>
            </ul>
        </div>
    </li>
</ul>