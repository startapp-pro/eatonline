<?
/**
 * @var $arResult
 */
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
    <div class="lk-menu">
        <span>Контактные данные</span>
        <div class="lk-field _input">
            <input name="name" value="<?= $arResult['USER_DATA']['NAME'] ?>" placeholder="Имя" />
        </div>
        <div class="lk-field _input">
            <input name="mail" value="<?= $arResult['USER_DATA']['EMAIL'] ?>" placeholder="Почта" />
        </div>
        <div class="lk-field _input">
            <input name="phone" value="<?= $arResult['USER_DATA']['PERSONAL_MOBILE'] ?>" placeholder="Телефон" />
        </div>
        <span>О ресторане</span>
        <div class="lk-field _input">
            <input name="city" value="<?= CCity::getInstance()->getCurrentCityName() ?>" placeholder="Город" />
        </div>
        <div class="lk-field _input">
            <input name="address" placeholder="Адрес" />
        </div>
        <div class="lk-field _input">
            <input name="placeName" placeholder="Название ресторана" />
        </div>

        <div class="lk-field _select">
            <select name="placeType">
                <option selected disabled>Тип заведения</option>
                <? foreach ($arResult['PLACE_TYPES'] as $placeType): ?>
                    <option value="<?= $placeType['ID'] ?>"><?= $placeType['VALUE'] ?></option>
                <? endforeach; ?>
            </select>
        </div>
        <div class="lk-field _select">
            <select name="placeCuisine">
                <option selected disabled>Принадлежность к кухне</option>
                <? foreach ($arResult['CUISINES'] as $cuisine): ?>
                    <option value="<?= $cuisine['CODE'] ?>"><?= $cuisine['NAME'] ?></option>
                <? endforeach; ?>
            </select>
        </div>
        <span>Юридическая информация</span>
        <div class="lk-field _input">
            <input name="companyName" value="<? $arResult['USER_DATA']['NAME'] ?>" placeholder="Название ИП или ООО" />
        </div>
        <div class="lk-field _input">
            <input name="companyINN" value="<? $arResult['USER_DATA']['NAME'] ?>" placeholder="Ваш ИНН" />
        </div>
        <div class="lk-field _input">
            <input name="companyAddress" value="<? $arResult['USER_DATA']['NAME'] ?>" placeholder="Юр. адрес" />
        </div>
        <button type="submit" class="lk-button js-save-new-place">Открыть ресторан</button>
        <a href="#" class="lk-menu__bottom support">
            <span>Написать в техподдержку</span>
        </a>
    </div>
</div>