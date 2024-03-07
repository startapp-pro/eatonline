<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * @global $APPLICATION
 * @var $component
 * @var $arResult
 * @var $arParams
 */
CJSCore::Init();
?>
<div id="auth" class="popup-window _auto">
    <form method="post" action="<?= $arResult["AUTH_URL"] ?>">
    <span class="close-popup"></span>
    <div class="popup-window__container">
        <span class="h2">Войти или зарегистрироваться</span>
        <p>
            Мы отрпавим на номер SMS-сообщение<br>с кодом подтверждения
        </p>
        <input class="js-auth-phone-input" name="login" placeholder="Введите номер" />
        <button type="submit" class="popup-window__buttons-enter js-get-auth-code">Вход / регистрация</button>
    </div>
    </form>
    <div class="popup-window__container">
        <? if($arResult["AUTH_SERVICES"] && COption::GetOptionString("main", "allow_socserv_authorization", "Y") != "N"):?>
        <p class="login_as"><?=GetMessage("LOGIN_AS_USER")?></p>
        <?$APPLICATION->IncludeComponent("bitrix:socserv.auth.form", "icons",
            array(
                "AUTH_SERVICES"=>$arResult["AUTH_SERVICES"],
                "SUFFIX"=>"form",
            ),
            $component,
            array("HIDE_ICONS"=>"Y")
        );?>
        <?$APPLICATION->IncludeComponent("bitrix:socserv.auth.form", "",
            array(
                "AUTH_SERVICES"=>$arResult["AUTH_SERVICES"],
                "AUTH_URL"=>$arResult["AUTH_URL"],
                "POST"=>$arResult["POST"],
                "POPUP"=>"Y",
                "SUFFIX"=>"form",
            ),
            $component,
            array("HIDE_ICONS"=>"Y")
        );?>
        <?endif?>
    </div>
</div>
<div id="interCode" class="sms-popup popup-window _auto">
    <span class="close-popup"></span>
    <div class="popup__content">
        <span class="h2">Введите код из SMS</span>
        <p>Код отправлен на номер <span class="js-auth-phone">8 800 80 80 80</span></p>
        <div class="addition-subtitle-block">
            <a class="js-change-phone-desktop" href="#">Изменить номер</a>
        </div>
        <p>
            <input name="code-0" class="code-input js-auth-code" maxlength="1" tabindex="0" pattern="\d">
            <input name="code-1" class="code-input js-auth-code" maxlength="1" tabindex="1" pattern="\d">
            <input name="code-2" class="code-input js-auth-code" maxlength="1" tabindex="2" pattern="\d">
            <input name="code-3" class="code-input js-auth-code" maxlength="1" tabindex="3" pattern="\d">
        </p>
        <p>
            <span class="wrong-code js-wrong-code" style="display: none">Неверный код</span>
        </p>
        <p>
            <span class="js-repeat-code-span" style="display: none">Код отправлен повторно</span>
        </p>
        <p>
            <a class="js-repeat-auth-code" href="#">Отправить код повторно</a>
        </p><br>
        <button rel="nofollow" href="#" class="btn btn--full js-check-auth-code-desktop" tabindex="4">Вход</button>
    </div>
</div>
<? if ($arParams['IS_ACTIVE']): ?>
<script>
    $(document).ready(function () {
        eatonlineApp.showModal('auth')
    })
</script>
<? endif; ?>