<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
global $APPLICATION;
global $USER;
$userPlacesID = CPlace::getInstance()->getUserPlacesID();

if ($userPlacesID) {
    $userPlaces = CPlace::getInstance()->getPlaces(['ID' => $userPlacesID]);
    $_REQUEST['place'] ??= current($userPlaces)['CODE']; // Принудительно задаём код заведения, если маршрутизация не отработала
    $arPlace = CPlace::getInstance()->getPlaceByCode($_REQUEST['place']);
}

if ($USER->isAuthorized() && !in_array($arPlace['ID'], $userPlacesID)) {
    echo 'У вас нет доступа к этому заведению!';
    exit();
}

$arUser = CUserHelper::getInstance()->getUserData();
$CPlaceBalance = new CPlaceBalance(CEnvironment::getParam('balanceHLBlockID'));
$placeBalance = $CPlaceBalance->getPlaceBalance($arPlace['ID']);
if (empty($placeBalance)) $placeBalance = 0;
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
                    <a href="/crm/<?= $_REQUEST['place'] ?>/" <? if ($_SERVER['REQUEST_URI'] == '/crm/' . $_REQUEST['place'] . '/') { ?> class="active"<? } ?>>Заказы</a>
                </li>
                <? if (CUserHelper::getInstance()->isUserAdmin() || CUserHelper::getInstance()->isUserPlaceAdmin()): ?>
                <li>
                    <a href="/crm/<?= $_REQUEST['place'] ?>/place/" <? if (strpos($_SERVER['REQUEST_URI'], '/place/') > 0) { ?> class="active"<? } ?>>Заведение</a>
                </li>
                <? endif; ?>
                <? if (CUserHelper::getInstance()->isUserAdmin()): ?>
                <li>
                    <a href="/crm/<?= $_REQUEST['place'] ?>/promotion/"<? if (strpos($_SERVER['REQUEST_URI'], '/promotion/') > 0) { ?> class="active"<? } ?>>Акции</a>
                </li>
                <? endif; ?>
                <? if (CUserHelper::getInstance()->isUserAdmin()): ?>
                <li>
                    <a href="/crm/<?= $_REQUEST['place'] ?>/analytic/" <? if (strpos($_SERVER['REQUEST_URI'],  '/analytic/') > 0) { ?> class="active"<? } ?> >Аналитика</a>
                </li>
                <? endif; ?>
            </ul>
        </nav>

        <? if ($userPlaces): ?>
        <div class="place-name _select">
            <select class="js-place-selector" data-place-code="<?= $_REQUEST['place'] ?>">
                <? foreach ($userPlaces as $place): ?>
                    <option<? if ($place['CODE'] == $_REQUEST['place']) echo ' selected' ?> value="<?= sprintf('%s/crm/%s/', CEnvironment::getParam('fullSiteLink'), $place['CODE']) ?>"><?= $place['NAME'] ?></option>
                <? endforeach; ?>
            </select>
        </div>
        <? else: ?>
            <div class="place-name"><?= $arPlace['NAME'] ?></div>
        <? endif; ?>
        <? if (CUserHelper::getInstance()->isUserAdmin() || CUserHelper::getInstance()->isUserPlaceAdmin()): ?>
            <div class="place-balance"<?= $debt ? ' style="color: red"' : '' ?>>
                <span><?= $debt ? sprintf('Задолженность: %s р.', $placeBalance) : sprintf("Баланс: %s р.", $placeBalance) ?></span>
                <a class="js-btn" data-id="balanceReplenishment" href="#"><b><?= $debt ? 'Оплатить' : 'Пополнить' ?></b></a>
            </div>
        <? endif; ?>
        <ul class="menu flex">
            <li>
                <a href="/crm/<?= $_REQUEST['place'] ?>/support/" <? if (strpos($_SERVER['REQUEST_URI'],  'support/') > 0) { ?> class="active"<? } ?> >Поддержка</a>
            </li>
            <li>
                <a href="/crm/<?= $_REQUEST['place'] ?>/settings/" <? if (strpos($_SERVER['REQUEST_URI'],  'settings/') || strpos($_SERVER['REQUEST_URI'],  'crm/change/') > 0) { ?> class="active"<? } ?>>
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