<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * @var $arParams
 * @var $arResult
 */
require_once 'img/icons.svg';

$arAuthServices = $arPost = [];
if(is_array($arParams["~AUTH_SERVICES"]))
{
    $arAuthServices = $arParams["~AUTH_SERVICES"];
}
if(is_array($arParams["~POST"]))
{
    $arPost = $arParams["~POST"];
}
?>
<?if(($arParams["~CURRENT_SERVICE"] <> '') && $arParams["~FOR_SPLIT"] != 'Y'):?>
    <script type="text/javascript">
        BX.ready(function(){BxShowAuthService('<?=CUtil::JSEscape($arParams["~CURRENT_SERVICE"])?>', '<?=$arParams["~SUFFIX"]?>')});
    </script>
<?endif?>
<form method="post" name="bx_auth_services<?=$arParams["SUFFIX"]?>" target="_top" action="<?=$arParams["AUTH_URL"]?>">
    <div class="eo-auth__block" id="bx_auth_serv<?=$arParams["SUFFIX"]?>">
        <?foreach($arAuthServices as $service):?>
            <a title="<?=htmlspecialcharsbx($service["NAME"])?>" href="javascript:void(0)" onclick="<?=$service['ONCLICK']?>" class="eo-auth__icon <?=htmlspecialcharsbx($service["ICON"])?>">
                <svg width="36" height="36">
                    <use xlink:href="#<?=htmlspecialcharsbx($service["ICON"])?>"></use>
                </svg>
            </a>
        <?endforeach?>
    </div>
    <?foreach($arPost as $key => $value):?>
        <?if(!preg_match("|OPENID_IDENTITY|", $key)):?>
            <input type="hidden" name="<?=$key?>" value="<?=$value?>" />
        <?endif;?>
    <?endforeach?>
    <input type="hidden" name="auth_service_id" value="" />
</form>
