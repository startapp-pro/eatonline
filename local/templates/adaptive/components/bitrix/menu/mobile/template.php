<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $arResult
 */
$this->setFrameMode(true);
?>
<div class="left-menu">
    <div class="left-menu__top-block">
        <div style="height: 64px" ></div>
        <a class="left-menu__link _with-border">
            <span class="left-menu__label">Акции</span>
        </a>
        <a class="left-menu__link _with-border">
            <span class="left-menu__label">О сервисе</span>
        </a>
    </div>
    <div class="left-menu__bottom-block">
        <a class="left-menu__link _with-border">
            <span class="left-menu__label">Войти</span>
        </a>
        <a class="left-menu__link _with-border">
            <div class="left-menu__city-box">
                <span class="left-menu__city-label">Город</span>
                <span class="left-menu__city-name"><?= CCity::getInstance()->getCurrentCityName() ?></span>
            </div>
        </a>
        <a class="left-menu__item">
            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="none">
                <symbol id="circle" viewBox="0 0 50 50">
                    <circle cx="25" cy="25" r="25" fill="#F5F4F2"/>
                </symbol>
                <symbol id="mess" viewBox="0 0 50 50">
                    <path d="M8.5 19H8C4 19 2 18 2 13V8C2 4 4 2 8 2H16C20 2 22 4 22 8V13C22 17 20 19 16 19H15.5C15.19 19 14.89 19.15 14.7 19.4L13.2 21.4C12.54 22.28 11.46 22.28 10.8 21.4L9.3 19.4C9.14 19.18 8.77 19 8.5 19Z" stroke="#21201F" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M15.9965 11H16.0054" stroke="#21201F" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M11.9955 11H12.0045" stroke="#21201F" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M7.99451 11H8.00349" stroke="#21201F" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                </symbol>
                <use xlink:href="#circle" />
                <use xlink:href="#mess" transform="translate(13, 13)" />
            </svg>
            <span class="left-menu__label">Написать в техподдержку</span>
        </a>
    </div>
  </span>
</div>
<style>
    .left-menu {
        display: flex;
        overflow: hidden;
        transition: 0.5s;
        position: absolute;
        width: 0;
        height: 100%;
        background: #fff;
        flex-wrap: wrap;
        flex-direction: column;
        justify-content: space-between;
        margin: 0 auto;
        z-index: 4;
        padding: 10px 0 20px;
    }
    .left-menu.active {
        width: 100%;
        padding: 10px 20px 20px;
    }
    .left-menu__link,.left-menu__item {
        display: flex;
        gap: 20px;
        padding: 24px 0;
    }
    .left-menu__link {
        justify-content: space-between;
    }
    .left-menu__link:after {
        content: url(<?= sprintf('%s/img/arrow.svg', SITE_TEMPLATE_PATH) ?>);
        width: 24px;
    }
    ._with-border {
        border-top: 1px solid #e5e5e5;
        border-bottom: 1px solid #e5e5e5;
    }
    .left-menu__bottom-block {
        position: relative;
        bottom: 0;
    }
    .left-menu__city-box {
        display: flex;
        justify-content: space-between;
        width: 100%;
        margin: auto 0;
    }
    .left-menu__city-name {
        align-items: start;
        opacity: 0.5;
    }
    .left-menu__label {
        margin: auto 0;
    }
</style>
