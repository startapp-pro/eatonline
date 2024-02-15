<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * @global $APPLICATION
 * @var $component
 * @var $arResult
 * @var $arParams
 */
CJSCore::Init();
?>
<div id="auth" class="popup-window">
    <form method="post" action="<?= $arResult["AUTH_URL"] ?>">
    <span class="close-popup"></span>
    <div class="popup-window__container">
        <span class="h2">Вход на сайт</span>
        <input class="js-login" type="email" name="login" placeholder="Электронная почта" />
        <input class="js-password" type="password" name="password" placeholder="Пароль">
        <div class="popup-window__buttons">
            <div class="popup-window__buttons-remember">
                <div class="grid-item">
                    <div class="checkbox-wrap">
                        <input id="rememberMe" type="checkbox" class="checkbox" name="rememberMe">
                        <label for="rememberMe">Запомнить меня</label>
                    </div>
                </div>
            </div>
            <a href="#" class="popup-window__buttons-forgot js-forgot-pass">Забыли пароль?</a>
        </div>
        <button type="submit" class="popup-window__buttons-enter js-enter">Войти</button>
    </div>
    </form>
</div>