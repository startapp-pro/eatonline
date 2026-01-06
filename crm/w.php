<?
/**
 * Скрипт для тестов
 */

$start = microtime(true);

if (empty($_SERVER['DOCUMENT_ROOT'])) {
    // Для запуска из консоли
    $_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../');
    require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
} else {
    require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
}

$arOrders = COrder::getInstance()->getOrders([
    '>=DATE_CREATE' => '2024-01-01 00:00',
    'ACTIVE_DATE' => 'Y',
    'ACTIVE' => 'Y'
]);

CFG::dump($arOrders);

echo 'Время выполнения: '.round(microtime(true) - $start, 4).' сек.';