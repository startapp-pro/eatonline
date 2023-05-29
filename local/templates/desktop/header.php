<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
IncludeTemplateLangFile($_SERVER["DOCUMENT_ROOT"] . "/bitrix/templates/" . SITE_TEMPLATE_ID . "/header.php");
$wizTemplateId = COption::GetOptionString("main", "wizard_template_id", "eshop_adapt_horizontal", SITE_ID);
CUtil::InitJSCore();
CJSCore::Init(array("fx"));
$curPage = $APPLICATION->GetCurPage(true);

/*if ($_SERVER['SERVER_NAME'] == "eatonline.ru") {
	if (isMobileDevice()) { 
	  $APPLICATION->set_cookie("MOBILE_VISITOR_MB", "MOBILE", time()+60*60); 
	  LocalRedirect(redirectToMobilePage($APPLICATION->GetCurUri()));
	  exit(); 
	}
}*/
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?= LANGUAGE_ID ?>" lang="<?= LANGUAGE_ID ?>">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>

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

    <? //$APPLICATION->ShowHead();
    echo '<meta http-equiv="Content-Type" content="text/html; charset=' . LANG_CHARSET . '"' . (true ? ' /' : '') . '>' . "\n";
    $APPLICATION->ShowMeta("robots", false, true);
    $APPLICATION->ShowMeta("keywords", false, true);
    $APPLICATION->ShowMeta("description", false, true);
    $APPLICATION->ShowCSS(true, true);
    CJSCore::Init(['jquery']);
    ?>
    <link rel="stylesheet" type="text/css"
          href="<?= CUtil::GetAdditionalFileURL(SITE_TEMPLATE_PATH . "/css/magnific-popup.css") ?>"/>
    <link rel="stylesheet" type="text/css"
          href="<?= CUtil::GetAdditionalFileURL(SITE_TEMPLATE_PATH . "/css/main.css") ?>"/>
    <?
    $APPLICATION->ShowHeadStrings();
    $APPLICATION->ShowHeadScripts();
    $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . "/js/libs.js");

    $APPLICATION->SetPageProperty("description", GetMessage("SITE_DESCRIPTION"));
    //$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH."/script.js");
    ?>
    <title><? $APPLICATION->ShowTitle() ?></title>
    <script>
        (function (i, s, o, g, r, a, m) {
            i['GoogleAnalyticsObject'] = r;
            i[r] = i[r] || function () {
                (i[r].q = i[r].q || []).push(arguments)
            }, i[r].l = 1 * new Date();
            a = s.createElement(o),
                m = s.getElementsByTagName(o)[0];
            a.async = 1;
            a.src = g;
            m.parentNode.insertBefore(a, m)
        })(window, document, 'script', 'https://www.google-analytics.com/analytics.js', 'ga');
        ga('create', 'UA-104407787-1', 'auto');
        ga('send', 'pageview');
    </script>
    <script type="text/javascript">(window.Image ? (new Image()) : document.createElement('img')).src = 'https://vk.com/rtrg?p=VK-RTRG-151787-7cUWa';</script>
</head>
<? if ($USER->IsAdmin() || in_array(6, $USER->GetUserGroupArray()) || in_array(7, $USER->GetUserGroupArray())) {
    $adminPanel = true;
}

$GLOBALS["all_actions"] = allActions();
$mainPage = ($APPLICATION->GetCurPage(false) == SITE_DIR);

if ($_REQUEST["src"]) {
    $_SESSION['SOURCE'] = $_REQUEST["src"];
    $APPLICATION->set_cookie("SOURCE", $_REQUEST["src"], time() + 60 * 60 * 24 * 30 * 12 * 2, "", $_SERVER['HTTP_HOST']);
}
?>
<body class="<?= $adminPanel ? 'with-panel' : '' ?> <?= $mainPage ? "main-page" : '' ?>">

<div id="panel"><? $APPLICATION->ShowPanel(); ?></div>
<div class="wrapper">
    <!-- header-->
    <header class="main-header">
        <div class="container">
            <div class="row">
                <div class="main-header-left">
                    <div class="logo">
                        <a href="/"><span>eat</span><span>online</span></a>
                        <img src="/include/img/logo.png">
                    </div>

                    <div class="main-header-left__desc"><?= GetMessage("SITE_SLOGAN"); ?></div>
                </div>
                <div class="main-header-right">
                    <nav>
                        <ul class="main-nav clearfix">
                            <? $APPLICATION->IncludeComponent(
                                "bitrix:catalog.section.list",
                                "top_city_select",
                                array(
                                    "ADD_SECTIONS_CHAIN" => "N",
                                    "CACHE_GROUPS" => "N",
                                    "CACHE_TIME" => "36000000",
                                    "CACHE_TYPE" => "N",
                                    "COMPONENT_TEMPLATE" => "top_city_select",
                                    "COUNT_ELEMENTS" => "N",
                                    "IBLOCK_ID" => "5",
                                    "IBLOCK_TYPE" => "catalog",
                                    "SECTION_CODE" => "",
                                    "SECTION_FIELDS" => array(
                                        0 => "",
                                        1 => "",
                                    ),
                                    "SECTION_ID" => "",
                                    "SECTION_URL" => "",
                                    "SECTION_USER_FIELDS" => array(
                                        0 => "",
                                        1 => "",
                                    ),
                                    "SHOW_PARENT_NAME" => "Y",
                                    "TOP_DEPTH" => "2",
                                    "VIEW_MODE" => "LINE"
                                ),
                                false,
                                array("HIDE_ICONS" => "Y")
                            ); ?>
                            <li class="main-nav-place">
                                <? $APPLICATION->IncludeComponent(
                                    "bitrix:menu",
                                    "places_menu",
                                    array(
                                        "ALLOW_MULTI_SELECT" => "N",
                                        "CHILD_MENU_TYPE" => "left",
                                        "DELAY" => "N",
                                        "MAX_LEVEL" => "1",
                                        "MENU_CACHE_GET_VARS" => array(),
                                        "MENU_CACHE_TIME" => "3600",
                                        "MENU_CACHE_TYPE" => "N",
                                        "MENU_CACHE_USE_GROUPS" => "Y",
                                        "ROOT_MENU_TYPE" => "places",
                                        "USE_EXT" => "N",
                                        "COMPONENT_TEMPLATE" => "places_menu"
                                    ),
                                    false,
                                    array("HIDE_ICONS" => "Y")
                                ); ?>
                            </li>
                            <? include("dtype_links.php"); ?>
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
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- header-->

    <? if ($mainPage) { ?>
        <!-- map-->
        <div class="map" id="map"></div>
        <!-- map-->
    <? } ?>
    <!-- content-->
    <div class="content parent">
        <div class="shadow">
            <? if ($mainPage) { ?>
                <a class="google-play" href="https://play.google.com/store/apps/details?id=biz.ibschool.eatonl"
                   target="_blank">
                    <div class="google-play__icon"><? drawSVG("google_play.svg") ?></div>
                    <div class="google-play__top"><?= GetMessage("DOWNLOAD_FROM"); ?></div>
                    <div class="google-play__bottom">Google Play</div>
                </a>
                <a class="app-store" href="https://itunes.apple.com/us/app/eatonine/id982213880" target="_blank">
                    <div class="app-store__icon"><? drawSVG("app_store.svg") ?></div>
                    <div class="app-store__top"><?= GetMessage("DOWNLOAD_FROM"); ?></div>
                    <div class="app-store__bottom">AppStore</div>
                </a>
            <? } ?>
        </div>
        <div class="container">