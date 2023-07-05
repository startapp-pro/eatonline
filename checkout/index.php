<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
/**
 * @var $APPLICATION
 */
setPageTitle(GetMessage("CHECKOUT_TITLE"));?>
<?
if (CCart::getInstance()->isCartEmpty()) {
    LocalRedirect('/');
}
$APPLICATION->AddChainItem('ќформление заказа', '/checkout/');
?>

<main class="main">
    <div class="main-content">
        <div class="container">
            <? $APPLICATION->IncludeComponent("bitrix:breadcrumb","",Array(
                    "START_FROM" => "0",
                    "PATH" => "",
                    "SITE_ID" => "s1"
                )
            ); ?>
            <div class="main-content-wrapper flex js-cart-view">
                <? CCart::getInstance()->getView('checkout'); ?>
            </div>
        </div>
    </div>
</main>

<div style="display: none;">
    <div id="other-place-popup" class="sms-popup js-sms-popup">
        <p><?=GetMessage("CHECKOUT_WAIT_CODE")?></p>
        <p><?=GetMessage("WRONG_CODE")?></p>
        <input type="text" placeholder="<?=GetMessage("CHECKOUT_CODE")?>">
        <button class="popup-yes" onclick="yaCounter31773131.reachGoal('Zakaz'); return true;">
            <span><?=GetMessage("STATUS_CHECK")?></span>
            <img src="/include/img/indicator.gif">
        </button>
    </div>
</div>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>