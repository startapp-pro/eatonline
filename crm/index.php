<? require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
/**
 * @global CUser $USER
 * @global CMain $APPLICATION
 */

use Bitrix\Main\Application;
$request = Application::getInstance()->getContext()->getRequest();

// Проверка прав доступа
if (CUserHelper::getInstance()->checkCRMAccessPermission()) {

    $arParams = [
        // @todo от выборок на данном этапе нужно избавиться
        'PLACE' => $request->get('place') ? CPlace::getInstance()->getPlaceByCode($request->get('place'))['ID'] : CPlace::getInstance()->getUserPlacesID()[0],
        'COMPONENT_CODE' => $request->get('componentCode'),
    ];

    $APPLICATION->IncludeComponent(
        'crm:manager',
        '',
        array_merge($arParams, $request->getValues())
    );

} elseif ($request->get('key') !== NULL) {

    $APPLICATION->IncludeComponent(
        'crm:main.register',
        '',
        [
            'USER_PROPERTY' => 'UF_PLACE',
            'SEF_MODE' => 'Y',
            'SHOW_FIELDS' => ['UF_PLACE'],
            'REQUIRED_FIELDS' => [],
            'AUTH' => 'Y',
            'USE_BACKURL' => 'Y',
            'SUCCESS_PAGE' => '',
            'SET_TITLE' => 'Y',
            'SEF_FOLDER' => '/',
            'VARIABLE_ALIASES' => []
        ]
    );

} elseif ($request->get('forgotPassword')) {

    $APPLICATION->IncludeComponent(
        'crm:system.auth.forgotpasswd',
        '',
        ['AUTH_RESULT' => $APPLICATION->arAuthResult]
    );

} elseif ($request->get('changePass')) {

    $APPLICATION->IncludeComponent(
        'crm:system.auth.changepasswd',
        '',
        ['AUTH_RESULT' => $APPLICATION->arAuthResult]
    );

} else {

    $APPLICATION->IncludeComponent(
        'crm:system.auth.form',
        '',
        [
            'REGISTER_URL' => 'index.php',
            'FORGOT_PASSWORD_URL' => '',
            'PROFILE_URL' => 'profile.php',
            'SHOW_ERRORS' => 'Y']
    );
}

require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php');
