<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $arResult
 */
$this->setFrameMode(true);
?>
<? // Профиль заведения  ?>
<div class="right-menu _dark flex flex-column z-9 js-screen-place-profile">
    <a class="right-menu__back js-screen-place-profile-close">назад</a>
    <div class="right-menu__title">Профиль заведения</div>
    <div class="right-menu__text"><?= $arResult['NAME'] ?></div><br>
    <a href="#" class="left-menu__item _light justify-between js-screen-place-open">
        <span class="left-menu__label">Сведения о ресторане</span>
    </a>
    <a href="<?= sprintf('%s/crm/place/%s/', CEnvironment::getParam('fullSiteLink'), $arResult['CODE']) ?>" class="left-menu__item _light justify-between js-screen-place-profile-open">
        <span class="left-menu__label">Перейти в CRM</span>
    </a>
    <a href="tel:+79697771175" class="left-menu__item _light justify-between js-screen-place-profile-open">
        <span class="left-menu__label">Связаться с менеджером</span>
    </a>
</div>
<? // Сведения о заведении (ресторане)  ?>
<form class="right-menu flex flex-column z-10 js-update-place-form js-screen-place">
    <a class="right-menu__back js-screen-place-close">назад</a>
    <div class="right-menu__title">Сведения о ресторане</div>
    <div class="right-menu__text">Контактные данные</div>
    <div class="right-menu__field">
        <input name="name" value="<?= $arResult['USER_DATA']['NAME'] ?>" placeholder="Имя" />
    </div>
    <div class="right-menu__field">
        <input name="mail" value="<?= $arResult['USER_DATA']['EMAIL'] ?>" placeholder="Почта" />
    </div>
    <div class="right-menu__field">
        <input name="phone" value="<?= $arResult['USER_DATA']['PERSONAL_MOBILE'] ?>" placeholder="Телефон" />
    </div><br>
    <div class="right-menu__text">О ресторане</div>
    <div class="right-menu__field">
        <input name="city" value="<?= CCity::getInstance()->getCurrentCityName() ?>" placeholder="Город" />
    </div>
    <div class="right-menu__field">
        <input name="placeAddress" value="<?= $arResult['PROPERTIES']['PLACE_ADRESS']['VALUE'] ?>" placeholder="Адрес" />
    </div>
    <div class="right-menu__field">
        <input name="placeName" value="<?= $arResult['NAME'] ?>" placeholder="Название ресторана" />
    </div>
    <div class="right-menu__field _select">
        <select name="placeType">
            <option>Тип заведения</option>
            <? foreach ($arResult['PLACE_TYPES'] as $placeType): ?>
                <option value="<?= $placeType['ID'] ?>"<? if ($placeType['ID'] == $arResult['PROPERTIES']['PLACE_TYPE']['VALUE_ENUM_ID'][0]) echo ' selected'?>><?= $placeType['VALUE'] ?></option>
            <? endforeach; ?>
        </select>
    </div>
    <div class="right-menu__field _select">
        <select name="placeKitchens">
            <option>Принадлежность к кухне</option>
            <? foreach ($arResult['KITCHENS'] as $cuisine): ?>
                <option value="<?= $cuisine['ID'] ?>"<? if ($cuisine['ID'] == $arResult['PROPERTIES']['PLACE_KITCHENS']['VALUE'][0]) echo ' selected'?>><?= $cuisine['NAME'] ?></option>
            <? endforeach; ?>
        </select>
    </div><br>
    <div class="right-menu__text">Юридическая информация</div>
    <div class="right-menu__field">
        <input name="companyName" value="<?= $arResult['PROPERTIES']['PLACE_COMPANY_NAME']['VALUE'] ?>" placeholder="Название ИП или ООО" />
    </div>
    <div class="right-menu__field">
        <input name="companyINN" value="<?= $arResult['PROPERTIES']['PLACE_INN']['VALUE'] ?>" placeholder="Ваш ИНН" />
    </div>
    <div class="right-menu__field">
        <input name="companyAddress" value="<?= $arResult['PROPERTIES']['PLACE_COMPANY_ADDRESS']['VALUE'] ?>" placeholder="Юр. адрес" />
    </div>
    <input name="placeCode" type="hidden" class="js-place-code" value="<?= $arResult['CODE'] ?>" />
    <button type="submit" class="right-menu__button js-update-place">Сохранить</button>
    <button type="submit" class="right-menu__button _without-bg js-delete-place">Удалить ресторан</button>
</form>