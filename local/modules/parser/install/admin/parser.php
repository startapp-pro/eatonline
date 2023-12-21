<?
// Определение директории (Bitrix или Local)
if (is_dir($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/parser/")) {
    // присоединяем и копируем файл
    require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/parser/admin/Parser.php");
}
if (is_dir($_SERVER["DOCUMENT_ROOT"] . "/local/modules/parser/")) {
    // присоединяем и копируем файл
    require_once($_SERVER["DOCUMENT_ROOT"] . "/local/modules/parser/admin/Parser.php");
}