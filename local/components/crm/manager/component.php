<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/** @var CBitrixComponent $this
 * @var array $arParams
 * @var array $arResult
 * @var string $componentPath
 * @var string $componentName
 * @var string $componentTemplate
 * @global CUser $USER
 * @global CMain $APPLICATION
 */

// Если компонент не вызыван напрямую - берем стандартный
$componentCode = empty($arParams['COMPONENT_CODE']) ? CUtilCRM::getDefaultComponent() : $arParams['COMPONENT_CODE'];

// Если пользователь без админских прав пытается попасть на страницу добавления ресторана
if ($componentCode == 'addPlace' && !CUserHelper::getInstance()->isUserAdmin()) {
    header('Location: /crm/');
}

if (CUtilCRM::isComponentValid($componentCode)) {

    $allowComponents = CUtilCRM::getComponentsList();
    $callComponent = sprintf('crm:%s', $allowComponents[$componentCode]);

    $template = CUtilCRM::getTemplate($componentCode);

    $APPLICATION->IncludeComponent(
        $callComponent,
        $template,
        $arParams
    );

} else {
    // Обработка - если был вызван неизвестный компонент
    print_r('CRM: an unknown component was called');
}
