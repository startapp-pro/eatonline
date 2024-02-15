<?
/**
 * @var $arResult
 */
$arResult['PLACE_TYPES'] = CPlace::getInstance()->getPlaceTypes();
$arResult['KITCHENS'] = CCuisines::getInstance()->getCuisines();
?>
<div class="lk-buttons">
    <a href="#" class="lk-buttons__back js-screen-place-add-close">
        <span>Назад</span>
    </a>
    <a href="#" class="lk-buttons__exit js-logout">
        <div class="div-12">Выйти</div>
    </a>
</div>
<div class="lk-container">
    <div class="lk-title">Добавить ресторан</div>
    <form class="lk-menu js-screen-addition-place">
        <span>Контактные данные</span>
        <div class="lk-field _input">
            <input class="" name="name" value="<?= $arResult['USER_DATA']['NAME'] ?>" placeholder="Имя" />
        </div>
        <div class="lk-field _input">
            <input name="mail" value="<?= $arResult['USER_DATA']['EMAIL'] ?>" placeholder="Почта" />
        </div>
        <div class="lk-field _input">
            <input name="phone" value="<?= $arResult['USER_DATA']['PERSONAL_MOBILE'] ?>" placeholder="Телефон" />
        </div>
        <span>О ресторане</span>
        <div class="lk-field _input">
            <input class="js-field-validate" name="city" value="<?= CCity::getInstance()->getCurrentCityName() ?>" placeholder="Город" />
        </div>
        <div class="lk-field _input">
            <input class="js-field-validate" name="address" placeholder="Адрес" />
        </div>
        <div class="lk-field _input">
            <input class="js-field-validate" name="placeName" placeholder="Название ресторана" />
        </div>

        <div class="lk-field _select">
            <select class="js-field-validate" name="placeType">
                <option selected disabled>Тип заведения</option>
                <? foreach ($arResult['PLACE_TYPES'] as $placeType): ?>
                    <option value="<?= $placeType['ID'] ?>"><?= $placeType['VALUE'] ?></option>
                <? endforeach; ?>
            </select>
        </div>
        <div class="lk-field _select">
            <select class="js-field-validate" name="placeKitchens">
                <option selected disabled>Принадлежность к кухне</option>
                <? foreach ($arResult['KITCHENS'] as $kitchen): ?>
                    <option value="<?= $kitchen['CODE'] ?>"><?= $kitchen['NAME'] ?></option>
                <? endforeach; ?>
            </select>
        </div>
        <span>Юридическая информация</span>
        <div class="lk-field _input">
            <input class="js-field-validate" name="companyName" value="<? $arResult['USER_DATA']['NAME'] ?>" placeholder="Название ИП или ООО" />
        </div>
        <div class="lk-field _input">
            <input class="js-field-validate" name="companyINN" value="<? $arResult['USER_DATA']['NAME'] ?>" placeholder="Ваш ИНН" />
        </div>
        <div class="lk-field _input">
            <input class="js-field-validate" name="companyAddress" value="<? $arResult['USER_DATA']['NAME'] ?>" placeholder="Юр. адрес" />
        </div>
        <button type="submit" class="lk-button js-save-new-place">Открыть ресторан</button>
    </form>
</div>