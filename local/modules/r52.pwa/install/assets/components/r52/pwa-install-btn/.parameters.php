<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) die();

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$arComponentParameters = array(
    'GROUPS' => array(),
    'PARAMETERS' => array(
        'BTN_POSITION' => array(
            'PARENT' => 'VISUAL',
            'NAME' => Loc::getMessage('R52_PWA_INSTALL_BTN_PARAM_POSITION'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'N',
            'REFRESH' => 'Y',
        ),
    ),
);
?>