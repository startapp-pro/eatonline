<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $arResult
 */
$this->setFrameMode(true);
?>
<div class="select-city-cont">
    <a class="close-popup"></a>
    <div class="select-city-block">
        <div class="select-city-selectors">
            <div class="select-city-city">
                <div class="selector-title">
                    Выберите город
                </div>
                <div class="city-input">
                    <input type="text" id="search-city" class="js-search-text" placeholder="Введите название города">
                </div>
            </div>
        </div>
        <div class="modal-select-city-block">
            <div class="modal-select-city-block-default">
                <div class="select-city-items-block">
                    <div class="select-city-items">
                        <? $curLetter = ''; ?>
                        <? foreach ($arResult['SECTIONS'] as $item): ?>
                            <div class="select-city-item js-item" data-name="<?= $item['NAME'] ?>">
                                <? if ($curLetter != substr($item['NAME'], 0, 1)): ?>
                                    <? $curLetter = substr($item['NAME'], 0, 1); ?>
                                    <div class="letter"><?= $curLetter ?></div>
                                <? else: ?>
                                    <div></div>
                                <? endif; ?>
                                <a href="<?= sprintf('https://%s.%s', $item['CODE'], CEnvironment::getParam('domainName')) ?>"
                                   rel="nofollow">
                                    <?= $item['NAME'] ?>
                                </a>
                            </div>
                        <? endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>