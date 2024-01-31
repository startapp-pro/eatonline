<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $arResult
 */
$this->setFrameMode(true);
?>
<div class="lk-buttons">
    <a href="#" class="lk-buttons__back js-screen-place-close">
        <span>Назад</span>
    </a>
    <a href="#" class="lk-buttons__exit js-logout">
        <div class="div-12">Выйти</div>
    </a>
</div>
<div class="lk-main-page">
    <div class="lk-container">
        <div class="lk-title">Профиль заведения</div>
        <div class="lk-menu">
            <span><?= $arResult['NAME'] ?></span>
            <div class="lk-menu__top">
                <a href="<?= sprintf('%s/lk/places/', CEnvironment::getParam('fullSiteLink')) ?>" class="lk-menu__item">
                    <span class="left-menu__label">Сведения о ресторане</span>
                </a>
                <a href="<?= sprintf('%s/crm/places/?place=%s', CEnvironment::getParam('fullSiteLink'), $arResult['CODE']) ?>" class="lk-menu__item">
                    <span class="left-menu__label">Перейти в CRM</span>
                </a>
                <a href="tel:+79697771175" class="lk-menu__item">
                    <span class="left-menu__label">Связаться с менеджером</span>
                </a>
            </div>
            <a href="#" class="lk-menu__bottom support">
                <span>Написать в техподдержку</span>
            </a>
        </div>
    </div>
</div>