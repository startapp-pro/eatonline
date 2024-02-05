<? require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');
/**
 * @var $APPLICATION
 * @var $USER
 */

define('NO_KEEP_STATISTIC', 'Y');
define('NO_AGENT_STATISTIC','Y');
define('NOT_CHECK_PERMISSIONS', true);

use Bitrix\Main\Application;

$request = Application::getInstance()->getContext()->getRequest();

$action = $request->get('action') ? $request->get('action') : NULL;
$response = [];

if ($action == 'getPromos') {
    $APPLICATION->IncludeComponent(
        'bitrix:news.list',
        'promo',
        [
            'IBLOCK_ID' => CPromo::$iBlockId,
            'IBLOCK_TYPE' => 'news',
            'CACHE_TYPE' => 'A',
            'CACHE_TIME' => '36000000',
            'CACHE_FILTER' => 'N',
            'CACHE_GROUPS' => 'Y',
            'FIELD_CODE' => [
                0 => 'CODE',
                1 => 'NAME',
                2 => 'PREVIEW_PICTURE',
                3 => 'DETAIL_PICTURE',
            ],
            'PROPERTY_CODE' => [
                'PLACE_TYPE',
                'PLACE_KITCHENS',
                'PLACE_ADRESS',
                'PLACE_FREE_DELIVERY_FROM',
                'PLACE_DELIVERY_PRICE',
                'PLACE_WORK_TIME_TEXT',
                'PLACE_INTERRIORS_WSIGN',
                'PLACE_ZONES_INFO',
                'PLACE_DELIVERY',
                'PLACE_TAKEAWAY',
                'PLACE_SCHEME',
                'PLACE_MFIRST_PAGE',
                'PLACE_COURIER_CARD'
            ],
        ]
    );
} elseif ($action == 'getPromo' && $itemCode = $request->get('itemCode')) {
    $APPLICATION->IncludeComponent(
        'bitrix:news.detail',
        'promo',
        [
            'IBLOCK_ID' => CPromo::$iBlockId,
            'IBLOCK_TYPE' => 'news',
            'ELEMENT_CODE' => $itemCode,
            'CACHE_TYPE' => 'A',
            'CACHE_TIME' => '36000000',
            'CACHE_FILTER' => 'N',
            'CACHE_GROUPS' => 'Y',
            'FIELD_CODE' => [
                0 => 'CODE',
                1 => 'NAME',
                2 => 'PREVIEW_PICTURE',
                3 => 'DETAIL_PICTURE',
                4 => 'ACTIVE_TO',
            ],
            'PROPERTY_CODE' => [
                'BANNER_TYPE',
                'BANNER_PLACE',
                'BANNER_ON_MAIN',
            ],
        ]
    );
}
