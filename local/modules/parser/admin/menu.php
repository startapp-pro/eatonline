<? defined('B_PROLOG_INCLUDED') and (B_PROLOG_INCLUDED === true) or die();

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$aMenu = [
    [
        // пункт меню в разделе Контент
        'parent_menu' => 'global_menu_parser',
        'sort' => 1,
        // название пункта меню
        'text' => 'Парсер',
        // идентификатор ветви
        'items_id' => 'menu_webforms',
        'url' => 'parser.php?lang=' . LANGUAGE_ID
    ]
];

return $aMenu;