<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * Bitrix vars
 * @global CUser $USER
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $arResult
 * @var CBitrixComponent $this
 */
CJSCore::Init();
?>

<div class="bx-system-auth-form form-page">
    <h2>Вход в личный кабинет Eatonline</h2>
    <? if ($arResult['SHOW_ERRORS'] == 'Y' && $arResult['ERROR']) ShowMessage($arResult['ERROR_MESSAGE']); ?>

    <?if($arResult["FORM_TYPE"] == "login"):?>

    <form name="system_auth_form<?=$arResult["RND"]?>" method="post" target="_top" action="<?=$arResult["AUTH_URL"]?>">
    <?if($arResult["BACKURL"] <> ''):?>
        <input type="hidden" name="backurl" value="<?=$arResult["BACKURL"]?>" />
    <?endif?>
    <?foreach ($arResult["POST"] as $key => $value):?>
        <input type="hidden" name="<?=$key?>" value="<?=$value?>" />
    <?endforeach?>
        <input type="hidden" name="AUTH_FORM" value="Y" />
        <input type="hidden" name="TYPE" value="AUTH" />
        <table>
            <tr>
                <td colspan="2">
                <span class="input-title"><?=GetMessage("AUTH_LOGIN")?></span>
                <input type="text" class="input" name="USER_LOGIN" maxlength="50" value="" size="17" />
                <script>
                    BX.ready(function() {
                        var loginCookie = BX.getCookie("<?=CUtil::JSEscape($arResult["~LOGIN_COOKIE_NAME"])?>");
                        if (loginCookie) {
                            var form = document.forms["system_auth_form<?=$arResult["RND"]?>"];
                            var loginInput = form.elements["USER_LOGIN"];
                            loginInput.value = loginCookie;
                        }
                    });
                </script>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                <span class="input-title"><?=GetMessage("AUTH_PASSWORD")?></span>
                <input type="password" class="input" name="USER_PASSWORD" maxlength="50" size="17" autocomplete="off" />
                    <? if ($arResult["SECURE_AUTH"]): ?>
                        <span class="bx-auth-secure" id="bx_auth_secure<?= $arResult["RND"] ?>"
                              title="<? echo GetMessage("AUTH_SECURE_NOTE") ?>" style="display:none">
                        <div class="bx-auth-secure-icon"></div>
                    </span>
                        <noscript>
                    <span class="bx-auth-secure" title="<? echo GetMessage("AUTH_NONSECURE_NOTE") ?>">
                        <div class="bx-auth-secure-icon bx-auth-secure-unlock"></div>
                    </span>
                        </noscript>
                        <script type="text/javascript">
                            document.getElementById('bx_auth_secure<?=$arResult["RND"]?>').style.display = 'inline-block';
                        </script>
                    <? endif ?>
                </td>
            </tr>
        <?if ($arResult["CAPTCHA_CODE"]):?>
            <tr>
                <td colspan="2">
                <?echo GetMessage("AUTH_CAPTCHA_PROMT")?>:<br />
                <input type="hidden" name="captcha_sid" value="<?echo $arResult["CAPTCHA_CODE"]?>" />
                <img src="/bitrix/tools/captcha.php?captcha_sid=<?echo $arResult["CAPTCHA_CODE"]?>" width="180" height="40" alt="CAPTCHA" /><br /><br />
                <input type="text" name="captcha_word" maxlength="50" value="" /></td>
            </tr>
        <?endif?>
            <tr>
                <td colspan="2"><input style="display: none;" class="hidebtn"   type="submit" name="Login" value="<?=GetMessage("AUTH_LOGIN_BUTTON")?>" /></td>
            </tr>
            <tr>
                <td>
                    <a href="#" style="cursor: pointer" onclick="clk(); return false;" class="btnCrmEnter">Вход</a>
                </td>
            </tr>
            <tr>
                <td colspan="2"><noindex><a class="forgotPassword" href="<?=$arResult["AUTH_FORGOT_PASSWORD_URL"]?>" rel="nofollow"><?=GetMessage("AUTH_FORGOT_PASSWORD_2")?></a></noindex></td>
            </tr>
            <?if($arResult["AUTH_SERVICES"]):?>
            <tr>

            </tr>
    <?endif?>
        </table>

        <p class="supportConnection">Вы можете связаться с поддержкой,<br> написав нам на <a href="mailto:admin@eatonline.ru" class="supportEmail">admin@eatonline.ru</a></p>
        <a href="/" class="returnToTheSite">Вернуться на сайт</a>
    </form>

    <? elseif($arResult["FORM_TYPE"] == "otp"): ?>

    <form name="system_auth_form<?=$arResult["RND"]?>" method="post" target="_top" action="<?=$arResult["AUTH_URL"]?>">
    <?if($arResult["BACKURL"] <> ''):?>
        <input type="hidden" name="backurl" value="<?=$arResult["BACKURL"]?>" />
    <?endif?>
        <input type="hidden" name="AUTH_FORM" value="Y" />
        <input type="hidden" name="TYPE" value="OTP" />
        <table>
            <tr>
                <td colspan="2">
                <?echo GetMessage("auth_form_comp_otp")?><br />
                <input type="text" name="USER_OTP" maxlength="50" value="" size="17" autocomplete="off" /></td>
            </tr>
    <?if ($arResult["CAPTCHA_CODE"]):?>
            <tr>
                <td colspan="2">
                <?echo GetMessage("AUTH_CAPTCHA_PROMT")?>:<br />
                <input type="hidden" name="captcha_sid" value="<?echo $arResult["CAPTCHA_CODE"]?>" />
                <img src="/bitrix/tools/captcha.php?captcha_sid=<?echo $arResult["CAPTCHA_CODE"]?>" width="180" height="40" alt="CAPTCHA" /><br /><br />
                <input type="text"  name="captcha_word" maxlength="50" value="" /></td>
            </tr>
    <?endif?>
            <tr>
                <td colspan="2">
                <div class="btnCrmEnterWrap">
                <input   type="submit" name="Login" value="<?=GetMessage("AUTH_LOGIN_BUTTON")?>" /></td>
            </div>

            </tr>
            <tr>
                <td colspan="2"><noindex><a  href="<?=$arResult["AUTH_LOGIN_URL"]?>" rel="nofollow"><?echo GetMessage("auth_form_comp_auth")?></a></noindex><br /></td>
            </tr>
        </table>
    </form>

    <? else: ?>
    <form action="<?=$arResult["AUTH_URL"]?>">
        <table width="95%">
            <tr>
                <td align="center">
                    <?=$arResult["USER_NAME"]?><br />
                    [<?=$arResult["USER_LOGIN"]?>]<br />
                    <a href="<?=$arResult["PROFILE_URL"]?>" title="<?=GetMessage("AUTH_PROFILE")?>"><?=GetMessage("AUTH_PROFILE")?></a><br />
                </td>
            </tr>
            <tr>
                <td align="center">
                <?foreach ($arResult["GET"] as $key => $value):?>
                    <input type="hidden" name="<?=$key?>" value="<?=$value?>" />
                <?endforeach?>
                <input type="hidden" name="logout" value="yes" />
                <input type="submit" name="logout_butt" value="<?=GetMessage("AUTH_LOGOUT_BUTTON")?>" />
                </td>
            </tr>
        </table>
    </form>
    <?endif?>
</div>
