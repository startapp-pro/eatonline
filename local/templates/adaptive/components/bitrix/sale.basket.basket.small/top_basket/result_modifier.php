<?php
/**
 * @var $arResult
 */
$arResult['SUMMARY'] = 0;
foreach ($arResult['ITEMS'] as $item) {
    $arResult['SUMMARY'] += $item['PRICE'] * $item['QUANTITY'];
}