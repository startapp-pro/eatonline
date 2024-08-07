<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\main\page\Asset,
    Bitrix\Main\Localization\Loc;

global $APPLICATION;
global $USER;

Loc::loadMessages(sprintf('%s/bitrix/templates/%s/header.php', $_SERVER["DOCUMENT_ROOT"], SITE_TEMPLATE_PATH));

$wizTemplateId = COption::GetOptionString("main", "wizard_template_id", "eshop_adapt_horizontal", SITE_ID);
CJSCore::Init(array("fx"));
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?= LANGUAGE_ID ?>" lang="<?= LANGUAGE_ID ?>">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
<? /*
    <link rel="apple-touch-icon" sizes="57x57" href="/include/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="/include/favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="/include/favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="/include/favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="/include/favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="/include/favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="/include/favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/include/favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/include/favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/include/favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/include/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="/include/favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/include/favicon/favicon-16x16.png">
    <link rel="manifest" href="/include/favicon/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/include/favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
*/ ?>
    <link rel="canonical" href="https://<?= $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] ?>"/>
    <?
    echo '<meta http-equiv="Content-Type" content="text/html; charset=' . LANG_CHARSET . '"' . (true ? ' /' : '') . '>' . "\n";
    $APPLICATION->ShowMeta("robots", false, true);
    $APPLICATION->ShowMeta("keywords", false, true);
    $APPLICATION->ShowMeta("description", false, true);
    $APPLICATION->ShowCSS(true, true);

    $APPLICATION->ShowHeadStrings();
    $APPLICATION->ShowHeadScripts();

    if (!strpos($_SERVER['REQUEST_URI'], 'partner/') && !strpos($_SERVER['REQUEST_URI'], 'about/')) {
        Asset::getInstance()->addCss(sprintf('%s/css/slick.css', SITE_TEMPLATE_PATH));
        Asset::getInstance()->addCss(sprintf('%s/css/global.css', SITE_TEMPLATE_PATH));
    }

    CJSCore::Init(['jquery']);

    Asset::getInstance()->addJs(sprintf('%s/js/libs.js', SITE_TEMPLATE_PATH));
    Asset::getInstance()->addJs(sprintf('%s/js/slick.min.js', SITE_TEMPLATE_PATH));
    Asset::getInstance()->addJs(sprintf('%s/js/Cart.js', SITE_TEMPLATE_PATH));
    Asset::getInstance()->addJs(sprintf('%s/js/common.js', SITE_TEMPLATE_PATH));

    Asset::getInstance()->addCss(sprintf('%s/css/style.css', SITE_TEMPLATE_PATH));
    Asset::getInstance()->addCss(sprintf('%s/css/responsive.css', SITE_TEMPLATE_PATH));
    Asset::getInstance()->addCss(sprintf('%s/css/magnific-popup.css', SITE_TEMPLATE_PATH));

    if (CEnvironment::isMobile()) {
        Asset::getInstance()->addCss(sprintf('%s/assets/vendor/hamburgers/hamburgers.min.css', SITE_TEMPLATE_PATH));
    }

    //$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH."/script.js");
    if ($title = CSEOHelper::getPageTitle()) $APPLICATION->SetPageProperty('title', $title);

    $description = CSEOHelper::getPageDescription();
    if (!$description) $description = GetMessage("SITE_DESCRIPTION");
    $APPLICATION->SetPageProperty('description', $description) ;

    if ($keyWords = CSEOHelper::getPageKeyWords()) $APPLICATION->SetPageProperty('keywords', $keyWords);
    ?>
    <title><? $APPLICATION->ShowTitle() ?></title>
    <? Asset::getInstance()->addJs(sprintf('%s/js/googleAnalytics.js', SITE_TEMPLATE_PATH)); ?>
    <script type="text/javascript">(window.Image ? (new Image()) : document.createElement('img')).src = 'https://vk.com/rtrg?p=VK-RTRG-151787-7cUWa';</script>
</head>
<? if ($USER->IsAdmin() || in_array(6, $USER->GetUserGroupArray()) || in_array(7, $USER->GetUserGroupArray())) {
    $adminPanel = true;
}
$mainPage = ($APPLICATION->GetCurPage(false) == SITE_DIR);

if ($_REQUEST["src"]) {
    $_SESSION['SOURCE'] = $_REQUEST["src"];
    $APPLICATION->set_cookie("SOURCE", $_REQUEST["src"], time() + 60 * 60 * 24 * 30 * 12 * 2, "", $_SERVER['HTTP_HOST']);
}
?>
<body class="<?= $APPLICATION->GetCurPage(false) == '/' || strpos($APPLICATION->GetCurPage(false), 'dishes') || strpos($APPLICATION->GetCurPage(false), 'promo') || strpos($APPLICATION->GetCurPage(false), 'places ') ? '' : 'gray--bg' ?> <?= $adminPanel ? 'with-panel' : '' ?> <?= $mainPage ? "main-page" : '' ?>">

<div class="statusbar-overlay"></div>
<div class="panel-overlay"></div>
<? if (CEnvironment::isDesktop()): ?>
<div id="panel"><? $APPLICATION->ShowPanel(); ?></div>
<? endif; ?>
<div class="wrapper view-main">
    <header class="header">
        <!-- header-->
        <? if (empty($_COOKIE['app-window-closed'])): ?>
            <div class="app-window visible js-app-window" data-link="<?= CEnvironment::isIOS() ? 'https://itunes.apple.com/us/app/eatonine/id982213880' : 'https://play.google.com/store/apps/details?id=is.ru.eatonline'  ?>">
                <div class="app-window__container">
                    <span class="close-popup app-window-close js-close-app-window"></span>
                    <div class="app-window__content flex align-center justify-around">
                        <div class="fpsmart__content">
                            <div class="app-window__title">Скачай мобильное приложение!</div>
                            <div class="app-window__text">Получай промокоды, скидки <br>и акции раньше других!</div>
                        </div>
                        <p class="app-window__links store-links">
                            <a rel="nofollow" href="https://itunes.apple.com/us/app/eatonine/id982213880">
                                <img src="<?= SITE_TEMPLATE_PATH ?>/img/appStore.svg" alt="" loading="lazy">
                            </a>
                            <a rel="nofollow" href="https://play.google.com/store/apps/details?id=is.ru.eatonline">
                                <img src="<?= SITE_TEMPLATE_PATH ?>/img/googleMarket.svg" alt="" loading="lazy">
                            </a>
                        </p>
                        <div class="app-store-link">
                            <img class="app-window__logo" src="/favicon.ico">
                            <span class="app-window__label">Eatonline</span>
                        </div>
                    </div>
                </div>
            </div>
        <? endif; ?>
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
                <form class="dish-search-form">
                    <div class="search-field">
                        <input type="search" name="search_request" class="input js-search-text" placeholder="Найти ресторан">
                        <input type="submit" class="submit js-search-button" value="Найти">
                    </div>
                </form>
                <? if (CEnvironment::isDesktop()) :?>
                    <ul class="menu-category city">
                        <li class="has-submenu">
                            <a rel="nofollow" href="#" class="dropdown__title city-selector js-show-city-selector"><?= CCity::getInstance()->getCurrentCityName() ?></a>
                        </li>
                    </ul>
                <? endif; ?>
            </div>
            <div class="header__center flex align-center justify-evenly">
                <div class="header__center-block">
                    <div class="h3"><a rel="nofollow" href="/partner/">Информация для<br> партнёров</a></div>
                </div>
                <div class="header__center-block">
                    <div class="h3"><a rel="nofollow" href="<?= CEnvironment::getParam('fullSiteLink') ?>/lk/?action=add-restaurant">Добавить ресторан<br> бесплатно</a></div>
                </div>
                <div class="header__center-block">
                    <div class="h3"><a rel="nofollow" href="<?= CEnvironment::getParam('fullSiteLink') ?>/about/">О проекте</a></div>
                </div>
            </div>
            <div class="header__right flex align-center">
                <div class="search-btn show-mobile">
						<span class="icon icon--lg grey">
							<svg>
								<use xlink:href="#icon-search"></use>
							</svg>
							<svg>
								<use xlink:href="#icon-close"></use>
							</svg>
						</span>
                </div>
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

    <? // Подключение кнопки меню "шторки" на мобильной версии
    if (CEnvironment::isMobile()) {
        $APPLICATION->IncludeComponent(
            'bitrix:menu',
            'mobile',
            [
            ],
            false,
            []
        );
    }
    ?>

    <!-- header-->
    <!--main-->
    <main class="main">
        <? $APPLICATION->AddChainItem('Главная', '/'); ?>