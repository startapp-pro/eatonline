<?php
/**
 * Шлюз для приема ajax-запросов с CRM
 */

define('STOP_STATISTICS', true);
define('NO_AGENT_CHECK', true);

/** @global $APPLICATION CMain */
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

if(!CModule::IncludeModule('iblock')) {
    die();
}

$data = CEnvironment::getRequest();

$action = sprintf('%sState', $data['action']);
$_REQUEST['place'] ??= $data['placeCode'];

if (in_array($action, COrder::$availableActions)) {
    // Если мы принимаем заказ, нужно назначить ответственного
    if ($action == 'processState') {
        COrder::getInstance()->$action($data['order'], $data['contractorID']);
    } else {
        COrder::getInstance()->$action($data['order']);
    }
} elseif ($data['action'] != NULL) {
    Logger::dump('Action not found!', false);
}
$arParams['PLACE'] = $data['placeCode'] ? CPlace::getInstance()->getPlaceByCode($data['placeCode'])['ID'] : CPlace::getInstance()->getUserPlaceID();

if (CEnvironment::isMobile()) {

    if (!empty($data['tab'])) {
        CEnvironment::setCookie('tab', $data['tab']);
    }
    $arParams['TAB'] = CEnvironment::getCookie('tab');
}

# Нам нужно по-разному выводить заказы - в зависимости от устройства
# Полноценный адаптив пока не завезли, соответственно пока обходимся так
$template = CEnvironment::isMobile() ? 'mobile' : 'desktop';

$APPLICATION->IncludeComponent(
    'crm:manager',
    $template,
    $arParams
);
