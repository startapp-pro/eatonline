<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var CBitrixComponent $this
 * @var array $arParams
 * @var array $arResult
 * @var string $componentPath
 * @var string $componentName
 * @var string $componentTemplate
 * @global CDatabase $DB
 * @global CUser $USER
 * @global CMain $APPLICATION
 */

if(!CModule::IncludeModule("iblock")) {
    $this->abortResultCache();
    return;
}

// Обновление полей пользователя
if ($_REQUEST['user']) {
    foreach ($_REQUEST['user'] as $userID => $user) {

        $USER->Update($userID, [
            'NAME'            => $user['NAME'],
            'LAST_NAME'       => $user['LAST_NAME'],
            'EMAIL'           => $user['EMAIL'],
            'PERSONAL_MOBILE' => $user['PERSONAL_MOBILE'],
        ]);
    }
    $arResult['NOTICE']['TEXT'] = 'Данные успешно обновлены';
    $arResult['NOTICE']['COLOR'] = 'green';
}

$arResult['USER'] = CUserHelper::getInstance()->getUserData($USER->GetID());
$arResult['PLACE_USERS'] = CUserHelper::getUsersByID(CPlace::getInstance()->getPlaceAdmins($arParams['PLACE']));

$this->IncludeComponentTemplate();