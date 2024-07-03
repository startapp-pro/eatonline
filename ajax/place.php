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

if (!$USER->GetID()) {
    header('Location: /');
}

if ($action == 'getPlaceData' && $placeID = $request->get('placeID')) {
    $APPLICATION->IncludeComponent(
        'bitrix:news.detail',
        CEnvironment::isDesktop() ? 'placeProfileDesktop' : 'placeProfile',
        [
            'ELEMENT_ID' => $placeID,
            'IBLOCK_ID' => CPlace::$iBlockId,
            'IBLOCK_TYPE' => 'catalog',
            'CACHE_TYPE' => 'N',
            'CACHE_TIME' => '0',
            'CACHE_FILTER' => 'N',
            'CACHE_GROUPS' => 'N',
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
} elseif ($action == 'createPlace') {

    parse_str($request->get('fields'), $fields);

    $arCities = CCity::getInstance()->getAllCities();
    $needleCityName = strtolower(CStringHelper::toWin($fields['city']));
    foreach ($arCities as $arCity) {
        if (strtolower($arCity['NAME']) == strtolower($needleCityName)) {
            $city = $arCity;
            break;
        }
    }

    // Если в базе городов найдено совпадение - добавляем раздел в битрикс
    if (($city == NULL || empty($city)) && CCity::getInstance()->searchNameDB($needleCityName)) {
        $city = CCity::add($needleCityName);
    }

    if ($city['ID']) {

        $placeName = CStringHelper::toWin(trim($fields['placeName']));
        $placeAddress = CStringHelper::toWin(trim($fields['address']));

        $placeID = CPlace::getInstance()->addElement([
            'IBLOCK_ID' => CPlace::$iBlockId,
            'IBLOCK_SECTION_ID' => $city ? $city['ID'] : false,
            'CODE' => strtolower(CStringHelper::translit($placeName) . '_' . CStringHelper::translit($placeAddress)),
            'ACTIVE' => 'Y',
            'NAME' => $placeName,
            'PROPERTY_VALUES' => [
                // 'PLACE_WITHOUT_ONLINE' => 74,
                'PLACE_ADRESS' => $placeAddress,
                'PLACE_TYPE' => $fields['placeType'],
                'PLACE_ADMIN_PHONES' => $fields['phone'],
                'PLACE_ADMIN_EMAIL' => $fields['email'],
                'PLACE_ADMINS' => [$USER->GetID()],
                'PLACE_COMPANY_NAME' => CStringHelper::toWin($fields['companyName']),
                'PLACE_INN' => $fields['companyINN'],
                'PLACE_COMPANY_ADDRESS' => CStringHelper::toWin($fields['companyAddress']),
            ]
        ]);

        if ($placeID) {
            $response['status'] = 'ok';
            $response['placeID'] = $placeID;
        } else {
            $response['error'] = '002';
        }
        CCommunicator::sendEmail(CEnvironment::getParam('adminEmail'), 'Новое заведение', sprintf(
            'На проекте Eatonline в городе %s создано заведение %s (ID: %s)%sКонтактные данные: %s, телефон: %s',
            $city['NAME'],
            $placeName,
            $placeID,
            PHP_EOL,
            CStringHelper::toWin($fields['name']),
            CStringHelper::toWin($fields['phone'])
        ));

        // Если у пользователя больше нет заведений @todo Убрать, заведение не должно храниться в пользователе
        $userPlaces = CPlace::getInstance()->getUserPlacesID($USER->GetID());
        $userPlaces[] = $placeID;
        $USER->update($USER->GetID(), ['UF_PLACE' => $userPlaces]);

        // Если это первое заведение пользователя - записываем его в группу админов заведений
        if (!CPlace::getInstance()->getUserPlacesID()) {
            if (!CUserHelper::getInstance()->isUserPlaceAdmin() && !CUserHelper::getInstance()->isUserAdmin()) {
                CUser::SetUserGroup(
                    $USER->GetID(),
                    array_merge(CUser::GetUserGroup($USER->GetID()),
                        [
                            CUserHelper::$groupsOfUsers['placeAdmin'],
                            CUserHelper::$groupsOfUsers['placeEditor']
                        ]
                    ));
            }
        }

    } else {
        $response['error'] = '001';
    }

    echo json_encode($response);

} elseif ($action == 'updatePlace') {

    parse_str($request->get('fields'), $fields);

    if ($place = CPlace::getInstance()->getPlaceByCode($fields['placeCode'])) {

        CPlace::getInstance()->updateElementProperties($place['ID'],
            [
                'PLACE_ADRESS'          => empty($fields['placeAddress']) ? $place['PROPERTIES']['PLACE_ADRESS']['VALUE'] : CStringHelper::toWin($fields['placeAddress']),
                'PLACE_TYPE'            => empty($fields['placeType']) ? $place['PROPERTIES']['PLACE_TYPE']['VALUE'] : $fields['placeType'],
                'PLACE_KITCHENS'        => empty($fields['placeKitchens']) ? $place['PROPERTIES']['PLACE_KITCHENS']['VALUE'] : $fields['placeKitchens'],
                'PLACE_COMPANY_NAME'    => empty($fields['companyName']) ? $place['PROPERTIES']['PLACE_COMPANY_NAME']['VALUE'] : CStringHelper::toWin($fields['companyName']),
                'PLACE_INN'             => empty($fields['companyINN']) ? $place['PROPERTIES']['PLACE_INN']['VALUE'] : CStringHelper::toWin($fields['companyINN']),
                'PLACE_COMPANY_ADDRESS' => empty($fields['companyAddress']) ? $place['PROPERTIES']['PLACE_COMPANY_ADDRESS']['VALUE'] : CStringHelper::toWin($fields['companyAddress']),
            ]);
        $response = [
            'status' => $fields['placeCode']
        ];

    } else {
        $response = [
            'error' => sprintf('place "%s" not found!', $fields['placeName'])
        ];
    }

    echo json_encode($response);

} elseif ($action == 'deletePlace') {

    $place = CPlace::getInstance()->getPlaceByCode($request->get('placeCode'));

    if (empty($place['CODE'])) {
        $response = ['status' => 'failed'];
    } else {

        $userPlacesID = CPlace::getInstance()->getUserPlacesID($USER->GetID());
        unset($userPlacesID[$place['ID']]);
        $USER->update($USER->GetID(), $userPlacesID);
        CPlace::getInstance()->deleteElement($place['ID']);

        // Если у пользователя больше нет заведений @todo Убрать, заведение не должно храниться в пользователе
        if ($userPlacesID && !CUserHelper::getInstance()->isUserAdmin()) {
            CUser::SetUserGroup(
                $USER->GetID(),
                [
                    CUserHelper::$groupsOfUsers['clients']
                ]
            );
        }
        $response = ['status' => 'success'];
    }
    echo json_encode($response);
}
