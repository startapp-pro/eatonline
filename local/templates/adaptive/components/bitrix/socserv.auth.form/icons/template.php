<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * @var $arParams
 * @var $arResult
 */
require_once 'img/icons.svg';
?>
<div class="eo-auth__block">
    <?foreach($arParams["~AUTH_SERVICES"] as $service):?>
    <a title="<?=htmlspecialcharsbx($service["NAME"])?>" href="javascript:void(0)" onclick="BxShowAuthFloat('<?=$service["ID"]?>', '<?=$arParams["SUFFIX"]?>')" class="eo-auth__icon <?=htmlspecialcharsbx($service["ICON"])?>">
        <svg width="36" height="36">
            <use xlink:href="#<?=htmlspecialcharsbx($service["ICON"])?>"></use>
        </svg>
    </a>
    <?endforeach?>
</div>