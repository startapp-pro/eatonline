<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) die();

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$arComponentDescription = array(
    'NAME' => Loc::getMessage('R52_PWA_INSTALL_BTN_NAME'),
    'DESCRIPTION' => Loc::getMessage('R52_PWA_INSTALL_BTN_DESC'),
    'PATH' => array(
        'ID' => 'r52_pwa',
        'NAME' => Loc::getMessage('R52_PWA_INSTALL_BTN_PATH_NAME'),
    ),
);
?>