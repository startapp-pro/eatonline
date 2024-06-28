<? require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
/**
 * @var $APPLICATION
 * @var $USER
 */
use Bitrix\main\page\Asset,
    Bitrix\Main\Localization\Loc;
Loc::loadMessages(sprintf('%s/bitrix/templates/%s/header.php', $_SERVER["DOCUMENT_ROOT"], SITE_TEMPLATE_PATH));

CJSCore::Init(['fx']);
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?= LANGUAGE_ID ?>" lang="<?= LANGUAGE_ID ?>">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <?
    echo '<meta http-equiv="Content-Type" content="text/html; charset=' . LANG_CHARSET . '"' . (true ? ' /' : '') . '>' . "\n";
    $APPLICATION->ShowMeta("robots", false, true);
    $APPLICATION->ShowMeta("keywords", false, true);
    $APPLICATION->ShowMeta("description", false, true);
    $APPLICATION->ShowCSS(true, true);

    $APPLICATION->ShowHeadStrings();
    $APPLICATION->ShowHeadScripts();

    CJSCore::Init(['jquery']);

    Asset::getInstance()->addJs(sprintf('%s/js/libs.js', SITE_TEMPLATE_PATH));
    Asset::getInstance()->addJs(sprintf('%s/js/slick.min.js', SITE_TEMPLATE_PATH));
    Asset::getInstance()->addJs(sprintf('%s/js/common.js', SITE_TEMPLATE_PATH));

    Asset::getInstance()->addCss(sprintf('%s/css/eatonline.css', SITE_TEMPLATE_PATH));
    Asset::getInstance()->addCss(sprintf('%s/css/responsive.css', SITE_TEMPLATE_PATH));
    Asset::getInstance()->addCss(sprintf('%s/css/magnific-popup.css', SITE_TEMPLATE_PATH));

    if (CEnvironment::isMobile()) {
        Asset::getInstance()->addCss(sprintf('%s/assets/vendor/hamburgers/hamburgers.min.css', SITE_TEMPLATE_PATH));
    }
    ?>
    <title><? $APPLICATION->ShowTitle() ?></title>
    <? Asset::getInstance()->addJs(sprintf('%s/js/googleAnalytics.js', SITE_TEMPLATE_PATH)); ?>
</head>
<body class="u-body u-xl-mode<?= $USER->IsAdmin() || in_array(6, $USER->GetUserGroupArray()) || in_array(7, $USER->GetUserGroupArray()) ? 'with-panel' : '' ?>">
    <!-- header-->
<header class="header">
    <div class="container container--full flex align-center justify-between">
        <div class="header__left flex align-center">
            <a href="#" data-panel="left" class="menu-link link open-panel js-mobile-menu">
                <i class="hamburger hamburger--squeeze">
                    <span class="hamburger-box">
                        <span class="hamburger-inner"></span>
                    </span>
                </i>
            </a>
            <a rel="icon" href="/" class="logo">
                <img src="<?= SITE_TEMPLATE_PATH ?>/img/logo.svg" alt="EatOnline.ru">
            </a>
        </div>
        <div class="header__right flex align-center">
            <div class="js-cart-small">
            <? $APPLICATION->IncludeComponent(
                "bitrix:sale.basket.basket.small",
                "top_basket",
                array(
                    "PATH_TO_BASKET" => "/personal/cart/",
                    "PATH_TO_ORDER" => "/personal/order/"
                ),
                false,
                array("HIDE_ICONS" => "Y")
            ); ?>
            </div>
        </div>
    </div>
</header>
<!-- header-->