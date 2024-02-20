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
    $APPLICATION->IncludeComponent(
        'bitrix:system.auth.form',
        'modal',
        [
            'IS_ACTIVE' => 'Y'
        ],
        false
    );
}
?>

<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>