<?
/** @var CBitrixComponent $this */
/** @var array $arParams */
/** @var array $arResult */
/** @var string $componentPath */
/** @var string $componentName */
/** @var string $componentTemplate */
/** @global CDatabase $DB */
/** @global CUser $USER */
/** @global CMain $APPLICATION */

if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();


if (CModule::IncludeModule("iblock")) {

    $arResult['TYPES_OF_DISHES'] = CRestaurant::getDishTypes();

    $city = new CCity();

    $arResult['CITIES'] = $city->getCities();

    // Если пришло новое заведение
    if (!empty($arParams['name'])) {

        $fields = array(
            'NAME'              => $arParams['name'],
            'PREVIEW_PICTURE'   => $arParams['preview_picture'],
            'PREVIEW_TEXT'      => $arParams['preview_text'],
            'PROPERTIES' => array(
                'IMAGE_BG'          => $arParams['image_bg'],
                'ADDRESS'           => $arParams['address'],
                'COMPANY_CITIES'    => $arParams['company_cities'],
                'TYPES_OF_DISHES'   => $arParams['dishes'],
                'PHONE_RESTAURANT'  => $arParams['phone_restaurant'],
                'TIME_ZONE'         => $arParams['time_zone'],
                'INFORM_PHONE'      => $arParams['inform_phone'],
                'INFORM_EMAIL'      => $arParams['inform_email'],
                'LAT'               => $arParams['lat'],
                'LON'               => $arParams['lon'],
                'COOKING_TIME'      => $arParams['cooking_time'],
                'LINK'              => $arParams['link'],
                'TIME_START_END'    => $arParams['time_start_end'],
            )
        );
        // @todo разработать валидатор
        if (CRestaurant::validateFields($fields)) {

            $restaurant = new CRestaurant();
            $dishes = new CDishes();

            $restaurantID = $restaurant->add($fields);

            // Нужно как то убрать добавление раздела в CDishes
            $arSectionFields = Array(
                'ACTIVE' => 'Y',
                'IBLOCK_SECTION_ID' => false,
                'IBLOCK_ID' => CEnvironment::idIblock('PZA'),
                'NAME' => $fields['NAME'],
                'UF_REST' => $restaurantID
            );

            $dishesSectionID = $dishes->addSection($arSectionFields);

            $arResult['SUCCESS'] = 'Y';
            $arResult['MESS'] = 'Ресторан успешно добавлен';

        } else {
            $arResult['SUCCESS'] = 'N';
            $arResult['MESS'] = 'Введены некорректные данные';
        }
    }

    $arResult['WEEKLY_SHEDULE'] = CRestaurant::getWeeklySchedulePlaceholder();

    $arResult['PROPERTIES'] = CRestaurant::getPropertiesList();

} else {
    $APPLICATION->AuthForm("");
}

$this->IncludeComponentTemplate();