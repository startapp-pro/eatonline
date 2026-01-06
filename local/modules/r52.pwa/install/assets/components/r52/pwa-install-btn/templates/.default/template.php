<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) die();

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$fixed = $arParams["BTN_POSITION"] === "Y" ? 'r52-install-like-app--fixed' : '';
?>

<button class="r52-install-like-app <?=$fixed?>" type="button"><?=Loc::getMessage('R52_PWA_INSTALL_BTN_TXT')?></button>