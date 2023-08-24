<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
use Bitrix\Main\Application;
global $APPLICATION;
global $USER;
$arUser = CUserHelper::getInstance()->getUserData();
$arPlace = CPlace::getInstance()->getPlaceByID((int)$arUser['UF_PLACE']);
$CPlaceBalance = new CPlaceBalance(CEnvironment::getParam('balanceHLBlockID'));
$placeBalance =  $CPlaceBalance->getPlaceBalance($arPlace['ID']);
$debt = $placeBalance < 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="windows-1251">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css"
          integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= SITE_TEMPLATE_PATH ?>/css/select2.css">
    <link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/css/font-awesome/css/font-awesome.min.css" />
    <? $APPLICATION->ShowHead() ?>
    <title><? $APPLICATION->ShowTitle() ?></title>
</head>

<? $APPLICATION->ShowPanel();?>
<body>
<div class="wrapper">
    <? if (CUserHelper::getInstance()->checkCRMAccessPermission()): ?>
    <header class="header flex flex--between">
        <nav class="nav">
            <ul class="menu flex">
                <li>
                    <a href="/crm/" <? if ($_SERVER['REQUEST_URI'] == '/crm/') { ?> class="active"<? } ?>>Заказы</a>
                </li>
                <? if (CUserHelper::getInstance()->isUserAdmin() || CUserHelper::getInstance()->isUserPlaceAdmin()): ?>
                <li>
                    <a href="/crm/place/" <? if (strpos($_SERVER['REQUEST_URI'], 'crm/place/') > 0) { ?> class="active"<? } ?>>Заведение</a>
                </li>
                <? endif; ?>
                <? if (CUserHelper::getInstance()->isUserAdmin()): ?>
                <li>
                    <a href="/crm/promotion/"<? if (strpos($_SERVER['REQUEST_URI'], 'crm/promotion/') > 0) { ?> class="active"<? } ?>>Акции</a>
                </li>
                <? endif; ?>
                <? if (CUserHelper::getInstance()->isUserAdmin()): ?>
                <li>
                    <a href="/crm/analytic/" <? if (strpos($_SERVER['REQUEST_URI'],  'crm/analytic/') > 0) { ?> class="active"<? } ?> >Аналитика</a>
                </li>
                <? endif; ?>
            </ul>
        </nav>

        <div class="place-name"><?= $arPlace['NAME'] ?></div>
        <? if (CUserHelper::getInstance()->isUserAdmin() || CUserHelper::getInstance()->isUserPlaceAdmin()): ?>
            <div class="place-balance"<?= $debt ? ' style="color: red"' : '' ?>>
                <span><?= $debt ? sprintf('Задолженность: %s р.', $placeBalance) : sprintf("Баланс: %s р.", $placeBalance) ?></span>
                <a class="js-btn" data-id="balanceReplenishment" href="#"><b><?= $debt ? 'Оплатить' : 'Пополнить' ?></b></a>
            </div>
        <? endif; ?>

        <ul class="menu flex">
            <li>
                <a href="/crm/support/" <? if (strpos($_SERVER['REQUEST_URI'],  'crm/support/') > 0) { ?> class="active"<? } ?> >Поддержка</a>
            </li>
            <li>
                <a href="/crm/settings/" <? if (strpos($_SERVER['REQUEST_URI'],  'crm/settings/') || strpos($_SERVER['REQUEST_URI'],  'crm/change/') > 0) { ?> class="active"<? } ?>>
                    <span class="fa fa-user"></span>
                    <span class="user_data">
						<span class="user_name"><?= $arUser['NAME'] ?></span>
						<span class="user_email"><?= $arUser['EMAIL'] ?></span>
						</span>
                </a>
            </li>
        </ul>
    </header>
    <? endif; ?>
    <main class="main">