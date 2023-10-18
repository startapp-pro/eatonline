<?

if (empty($_SERVER['DOCUMENT_ROOT'])) {
    $_SERVER['HTTP_HOST'] = 'http://eatonline.local/';
    $_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../../');
}

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

/**
 * —крипт дл€ регул€рного уменьшени€ рейтинга блюд
 */

$ratingValue = intval(isset($argv) && is_array($argv) ? $argv[1] : 0);

if ($ratingValue && $ratingValue <> 0) {

    define('BX_BUFFER_USED', true);
    define('NO_KEEP_STATISTIC', true);
    define('NOT_CHECK_PERMISSIONS', true);
    define('NO_AGENT_STATISTIC', true);
    define('STOP_STATISTICS', true);
    define('SITE_ID', 's1');

    try {
        Bitrix\Main\Loader::includeModule('iblock');
    } catch (Exception $e) {
        echo 'Unable to include iblock module';
        exit;
    }

    $arFilter = [
        '>PROPERTY_DISH_RATING' => 0
    ];

    $dbDishes = CDishes::getInstance()->getList(
        ['SORT' => 'ASC'],
        $arFilter,
        false,
        false,
        ['ID', 'NAME', 'PROPERTY_DISH_RATING']
    );

    while ($arDish = $dbDishes->Fetch()) {
        $dishes[] = $arDish;
    }

    CDishes::getInstance()->reduceDishesRating($dishes, $ratingValue);
}
