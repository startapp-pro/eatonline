<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
/**
 * @var $APPLICATION
 */
setPageTitle(GetMessage("CHECKOUT_TITLE"));?>
<?
if (CCart::getInstance()->isCartEmpty()) {
    LocalRedirect('/');
}
$APPLICATION->AddChainItem('Оформление заказа', '/checkout/');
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

<div class="popup-overlay"></div>
<!-- SMS popup -->
<div class="sms-popup popup-window js-sms-popup">
    <span class="close-popup"></span>
    <div class="popup__content">
        <span class="h2">Введите код из SMS</span>
        <p>Код отправлен на номер <span class="js-phone"></span></p>
        <div class="addition-subtitle-block">
            <a class="js-close-popup" href="#">Изменить номер</a>
        </div>
        <p>
            <input class="code-input js-code" type="text">
            <input class="code-input js-code" type="text">
            <input class="code-input js-code" type="text">
            <input class="code-input js-code" type="text">
        </p>
        <p>
            <span class="wrong-code" style="display: none">Неверный код</span>
        </p>
        <p>
            <a href="#">Отправить код повторно</a>
        </p>
        <div class="addition-product-row flex align-center justify-between">
            <div class="addition-product flex">
                <button rel="nofollow" href="#" class="btn js-check-code">Далее</button>
            </div>
        </div>
    </div>
</div>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>