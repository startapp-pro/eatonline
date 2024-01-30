<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
/**
 * @var $APPLICATION
 */
?>

<?
$template = $_REQUEST['page'] ? $_REQUEST['page'] : 'main';

$APPLICATION->IncludeComponent(
    'eatonline:lk',
    $template,
    [],
    false
);
?>

<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>