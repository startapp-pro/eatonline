<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
setPageTitle(GetMessage("CHECKOUT_TITLE"));?>
<?
$currentBasket = CCart::getInstance()->getCartItems();
$currentPlace = CCart::getInstance()->getCurrentPlaceFields();

if (!$currentPlace) {
    LocalRedirect('/');
}
?>

<main class="main">
    <div class="main-content">
        <div class="container">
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