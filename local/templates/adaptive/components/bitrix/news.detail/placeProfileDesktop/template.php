<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $arResult
 */
$this->setFrameMode(true);
?>
<div class="lk-screen js-screen-place-profile">
    <div class="lk-buttons">
        <a href="#" class="lk-buttons__back js-screen-place-profile-close">
            <span>Назад</span>
        </a>
        <a href="#" class="lk-buttons__exit js-logout">
            <div class="div-12">Выйти</div>
        </a>
    </div>
    <div class="lk-main-page">
        <div class="lk-container">
            <div class="lk-title">Профиль заведения</div>
            <div class="lk-menu">
                <span><?= $arResult['NAME'] ?></span>
                <div class="lk-menu__top">
                    <a href="#" class="lk-menu__item js-screen-place-fields-open">
                        <span>Сведения о ресторане</span>
                    </a>
                    <a href="<?= sprintf('%s/crm/places/?place=%s', CEnvironment::getParam('fullSiteLink'), $arResult['CODE']) ?>" class="lk-menu__item">
                        <span>Перейти в CRM</span>
                    </a>
                    <a href="tel:+79697771175" class="lk-menu__item">
                        <span>Связаться с менеджером</span>
                    </a>
                </div>
                <a href="#" class="lk-menu__bottom support js-screen-support-open">
                    <span>Написать в техподдержку</span>
                </a>
            </div>
        </div>
    </div>
</div>
<div class="lk-screen js-screen-place-fields">
    <div class="lk-buttons">
        <a href="#" class="lk-buttons__back js-screen-place-fields-close">
            <span>Назад</span>
        </a>
        <a href="#" class="lk-buttons__exit js-logout">
            <div class="div-12">Выйти</div>
        </a>
    </div>
    <form class="lk-container js-update-place-form">
        <div class="lk-title">Сведения о ресторане</div>
        <div class="lk-menu">
            <span>Контактные данные</span>
            <div class="lk-field">
                <input name="name" value="<?= $arResult['USER_DATA']['NAME'] ?>" placeholder="Имя" disabled />
            </div>
            <div class="lk-field">
                <input name="mail" value="<?= $arResult['USER_DATA']['EMAIL'] ?>" placeholder="Почта" disabled />
            </div>
            <div class="lk-field">
                <input name="phone" value="<?= $arResult['USER_DATA']['PERSONAL_MOBILE'] ?>" placeholder="Телефон" disabled />
            </div>
            <span>О ресторане</span>
            <div class="lk-field _input">
                <input name="city" value="<?= CCity::getInstance()->getCurrentCityName() ?>" placeholder="Город" />
            </div>
            <div class="lk-field _input">
                <input class="js-field-validate" name="placeAddress" value="<?= $arResult['PROPERTIES']['PLACE_ADRESS']['VALUE'] ?>" placeholder="Адрес" />
            </div>
            <div class="lk-field _input">
                <input class="js-field-validate" name="placeName" value="<?= $arResult['NAME'] ?>" placeholder="Название ресторана" />
            </div>

            <div class="lk-field _select">
                <select class="js-field-validate" name="placeType">
                    <option>Тип заведения</option>
                    <? foreach ($arResult['PLACE_TYPES'] as $placeType): ?>
                        <option value="<?= $placeType['ID'] ?>"<? if ($placeType['ID'] == $arResult['PROPERTIES']['PLACE_TYPE']['VALUE_ENUM_ID'][0]) echo ' selected'?>><?= $placeType['VALUE'] ?></option>
                    <? endforeach; ?>
                </select>
            </div>
            <div class="lk-field _select">
                <select class="js-field-validate" name="placeKitchens">
                    <option selected disabled>Принадлежность к кухне</option>
                    <? foreach ($arResult['KITCHENS'] as $cuisine): ?>
                        <option value="<?= $cuisine['ID'] ?>"<? if ($cuisine['ID'] == $arResult['PROPERTIES']['PLACE_KITCHENS']['VALUE'][0]) echo ' selected'?>><?= $cuisine['NAME'] ?></option>
                    <? endforeach; ?>
                </select>
            </div>
            <span>Юридическая информация</span>
            <div class="lk-field _input">
                <input class="js-field-validate" name="companyName" value="<?= $arResult['PROPERTIES']['PLACE_COMPANY_NAME']['VALUE'] ?>" placeholder="Название ИП или ООО" />
            </div>
            <div class="lk-field _input">
                <input class="js-field-validate" name="companyINN" value="<?= $arResult['PROPERTIES']['PLACE_INN']['VALUE'] ?>" placeholder="Ваш ИНН" />
            </div>
            <div class="lk-field _input">
                <input class="js-field-validate" name="companyAddress" value="<?= $arResult['PROPERTIES']['PLACE_COMPANY_ADDRESS']['VALUE'] ?>" placeholder="Юр. адрес" />
            </div>
            <input name="placeCode" type="hidden" class="js-place-code" value="<?= $arResult['CODE'] ?>" />
            <button type="button" class="lk-button js-update-place">Сохранить</button>
            <button type="button" class="lk-button _without-bg js-delete-place-popup-open">Удалить ресторан</button>
        </div>
    </form>
</div>
<div id="delete-place" class="popup-window">
    <span class="close-popup"></span>
    <div class="popup-window__container">
        <span class="h2">Вы действительно хотите удалить заведение?</span>
        <div class="popup-window__buttons">
            <button type="button" class="popup-window__buttons-enter js-delete-place">Удалить</button>
            <button type="button" class="popup-window__buttons-enter js-delete-place-popup-close">Отмена</button>
        </div>
    </div>
</div>
<div id="failed" class="popup-window">
    <span class="close-popup"></span>
    <div class="popup-window__container">
        <span class="h2">Произошла ошибка!</span>
    </div>
</div>