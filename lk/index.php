<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
/**
 * @var $APPLICATION
 * @var $USER
 */
?>

<?
if ($USER->GetID()) {
    $template = $_REQUEST['page'] ? $_REQUEST['page'] : 'main';

    $APPLICATION->IncludeComponent(
        'eatonline:lk',
        $template,
        [],
        false
    );
} else {
    header('location: /');
}
?>

<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>