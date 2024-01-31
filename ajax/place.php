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
$result = [];

if ($action == 'getPlaceData' && $placeID = $request->get('placeID')) {
    $APPLICATION->IncludeComponent(
        'bitrix:news.detail',
        CEnvironment::isDesktop() ? 'placeProfileDesktop' : 'placeProfile',
        [
            'ELEMENT_ID' => $placeID,
            'IBLOCK_ID' => CPlace::$iBlockId,
            'IBLOCK_TYPE' => 'catalog',
            'PROPERTY_CODE' => [
                'PLACE_TYPE',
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
} elseif ($action == 'createPlace') {

    parse_str($request->get('fields'), $fields);
    $city = CCity::getInstance()->searchCity($fields['city']);

    if ($city['ID']) {

        $placeID = CPlace::getInstance()->addElement([
            'IBLOCK_ID' => CPlace::$iBlockId,
            'IBLOCK_SECTION_ID' => $city ? $city['ID'] : false,
            'CODE' => strtolower(CStringHelper::translit(trim($fields['placeName'])) . '_' . CStringHelper::translit(trim($fields['address']))),
            'ACTIVE' => 'N',
            'NAME' => trim($fields['placeName']),
            'PROPERTY_VALUES' => [
                // 'PLACE_WITHOUT_ONLINE' => 74,
                'PLACE_ADRESS' => $fields['address'],
                'PLACE_TYPE' => $fields['placeType'],
                'PLACE_ADMIN_PHONES' => $fields['phone'],
                'PLACE_ADMIN_EMAIL' => $fields['email'],
                'PLACE_ADMINS' => [$USER->GetID()],
                'PLACE_COMPANY_NAME' => $fields['companyName'],
                'PLACE_INN' => $fields['companyINN'],
                'PLACE_COMPANY_ADDRESS' => $fields['companyAddress'],
            ]
        ]);

        $result['status'] = $placeID ? 'success' : 'failed';
        CCommunicator::sendEmail('admin@eatonline.ru', 'Новое заведение', sprintf(
                'На проекте Eatonline в городе %s создано заведение %s (ID: %s)',
                $city['NAME'],
                $fields['placeName'],
                $placeID)
        );

    } else {
        $response = [
            'error' => 'failed'
        ];
    }
}

echo json_encode($result);