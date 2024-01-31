<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $USER
 * @var $arResult
 */
$this->setFrameMode(true);
$this->addExternalJS(SITE_TEMPLATE_PATH . '/adaptive/components/bitrix/menu/mobile/script.js');
// $this->addExternalJS(SITE_TEMPLATE_PATH . '/components/bitrix/menu/mobile/script.js');
?>
<div class="container">
    <div class="lk">
        <div class="lk-buttons">
            <a href="<?= sprintf('%s/lk/', CEnvironment::getParam('fullSiteLink')) ?>" class="lk-buttons__back">
                <div class="div-11">Назад</div>
            </a>
            <a href="#" class="lk-buttons__exit js-logout">
                <div class="div-12">Выйти</div>
            </a>
        </div>
        <div class="lk-title">Мои рестораны</div>
        <div class="lk-menu">
            <div class="lk-menu__top">
                <a href="<?= sprintf('%s/lk/places/', CEnvironment::getParam('fullSiteLink')) ?>" class="lk-menu__item js-get-places">
                    <span class="left-menu__label">Базилик</span>
                </a>
            </div>
            <a href="#" class="lk-menu__add-place">+ Добавить ресторан</a>
        </div>
        <div class="lk-menu__bottom support">
            <span>Написать в техподдержку</span>
        </div>
    </div>
</div>
<style>
    .div-11 {
        color: #21201f;
        margin: auto 0;
        font: 400 14px Inter, sans-serif;
    }
</style>