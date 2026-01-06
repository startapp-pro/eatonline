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
$arDishes = CDishes::getInstance()->getDishes([
    '>=DATE_ACTIVE_FROM' => '2024-06-01 00:00',
    'ACTIVE_DATE' => 'N',
    'ACTIVE' => 'N'
]);
Logger::dump($arDishes);

echo 'Время выполнения: '.round(microtime(true) - $start, 4).' сек.';