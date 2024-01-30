<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $USER
 * @var $arResult
 */
$this->setFrameMode(true);
// $this->addExternalJS(SITE_TEMPLATE_PATH . '/adaptive/components/bitrix/menu/mobile/script.js');
// $this->addExternalJS(SITE_TEMPLATE_PATH . '/components/bitrix/menu/mobile/script.js');
?>

<div class="lk">
    <div class="lk-title">Личный кабинет</div>
    <div class="lk-menu js-menu">
        <div class="lk-menu__top">
            <a href="<?= sprintf('%s/places/', CEnvironment::getParam('fullSiteLink')) ?>" class="lk-menu__item js-get-places">
                <span class="left-menu__label">Мои рестораны</span>
            </a>
        </div>
    </div>
    <div class="lk-menu__bottom support">
        <span>Написать в техподдержку</span>
    </div>
</div>