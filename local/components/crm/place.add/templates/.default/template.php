<?
/**
 * Bitrix vars
 * @global CMain $APPLICATION
 * @global CUser $USER
 * @param array $arParams
 * @param array $arResult
 * @param CBitrixComponentTemplate $this
 */

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die();
?>

<style>
    .container{
        max-width: 680px;
        padding: 0 20px;
        margin: 0 auto;
    }
    .restaurant-form{
        font-size: 12px;
        display: flex;
        flex-direction: column;
        background: #F7F7F7;
        box-shadow: 1px 1px 30px rgba(30, 30, 30, 0.22);
        border-radius: 25px;
        padding: 20px 0;
    }
    .restaurant-form__field{
        display: flex;
        flex-direction: row;
    }
    .restaurant-form__field-left{
        width: 40%;
        padding: 10px;
        text-align: right;
        margin: auto;
    }
    .restaurant-form__field-right{
        width: 60%;
        padding: 10px;
    }
    .restaurant-form__field-right input{
        border: 1px solid #C0CAD5;
        padding: 4px 12px;
    }
    .restaurant-form__submit{
        width: 160px;
        margin: 10px auto;
    }
    .notice{
        font-size: 22px;
        text-align: center;
        color: green;
    }
</style>

<div class="container">
    <form name="addrest" method="post" enctype="multipart/form-data">
        <div class="restaurant-form">

            <? if (!empty($arResult['SUCCESS'])): ?>
                <p class="notice">
                    <?= $arResult['MESS'] ?>
                </p>
            <? else: ?>
                <h2>Добавление ресторана</h2>
            <? endif; ?>

            <? /* // @todo было бы неплохо переделать вывод как-то так:
                        <? foreach($arResult['FIELDS'] as $key => $field):?>
                            <div class="restaurant-form__field">
                                <div class="restaurant-form__field-left">
                                    <?= $field['NAME']?>
                                </div>
                                <div class="restaurant-form__field-right"> // тут беда со свойствами типа список:
                                    <input id="NAME" type="text" name="PROPERTY[<?= $field['CODE'] ?>][0]" size="25" value="" placeholder="">
                                </div>
                            </div>
                        <? endforeach; ?>
            */ ?> 

            <div class="restaurant-form__field">
                <div class="restaurant-form__field-left">
                    Название
                </div>
                <div class="restaurant-form__field-right">
                    <input type="text" name="name" size="25" required>
                </div>
            </div>
            <div class="restaurant-form__field">
                <div class="restaurant-form__field-left">
                    Лого
                </div>
                <div class="restaurant-form__field-right">
                    <input type="file" name="preview_picture">
                </div>
            </div>
            <div class="restaurant-form__field">
                <div class="restaurant-form__field-left">
                    Картинка для фона
                </div>
                <div class="restaurant-form__field-right">
                    <input type="file" name="image_bg">
                </div>
            </div>
            <div class="restaurant-form__field">
                <div class="restaurant-form__field-left">
                    Описание
                </div>
                <div class="restaurant-form__field-right">
                    <textarea cols="60" rows="5" name="preview_text" style="margin: 0px; width: 218px; height: 87px;"></textarea>
                </div>
            </div>
            <div class="restaurant-form__field">
                <div class="restaurant-form__field-left">
                    Адрес
                </div>
                <div class="restaurant-form__field-right">
                    <input type="text" name="address" size="25">
                </div>
            </div>
            <div class="restaurant-form__field">
                <div class="restaurant-form__field-left">
                    Город работы
                </div>
                <div class="restaurant-form__field-right">
                    <select class="js-cities-select2" autocomplete="off" type="text" name="company_cities">
                        <? foreach ($arResult['CITIES'] as $key => $cityName): ?>
                            <option value="<?= $key ?>"><?= $cityName ?></option>
                        <? endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="restaurant-form__field">
                <div class="restaurant-form__field-left">
                    Типы блюд
                </div>
                <div class="restaurant-form__field-right">
                    <? foreach ($arResult['TYPES_OF_DISHES'] as $dish): ?>
                        <input type="checkbox" name="dishes[<?= $dish['ID'] ?>]"
                            value="<?= $dish['ID'] ?>" id="dish_<?= $dish['ID'] ?>">
                            <label for="dish_<?= $dish['ID'] ?>"><?= $dish['VALUE'] ?></label>
                            <br>
                    <? endforeach; ?>
                </div>
            </div>
            <div class="restaurant-form__field">
                <div class="restaurant-form__field-left">
                    Телефон ресторана
                </div>
                <div class="restaurant-form__field-right">
                    <input type="text" name="phone_restaurant" size="25">
                </div>
            </div>
            <div class="restaurant-form__field">
                <div class="restaurant-form__field-left">
                    Часовой пояс(UTC)
                </div>
                <div class="restaurant-form__field-right">
                    <select name="time_zone">
                        <option value="">(не установлено)</option>
                        <option value="56">10</option>
                        <option value="57">11</option>
                        <option value="58">12</option>
                        <option value="48" selected="selected">2</option>
                        <option value="49">3</option>
                        <option value="50">4</option>
                        <option value="51">5</option>
                        <option value="52">6</option>
                        <option value="53">7</option>
                        <option value="54">8</option>
                        <option value="55">9</option>
                    </select>
                </div>
            </div>
            <div class="restaurant-form__field">
                <div class="restaurant-form__field-left">
                    Телефон для уведомлений о заказах
                </div>
                <div class="restaurant-form__field-right">
                    <input type="text" name="inform_phone" size="25">
                </div>
            </div>
            <div class="restaurant-form__field">
                <div class="restaurant-form__field-left">
                    Почта для уведомлений о заказах
                </div>
                <div class="restaurant-form__field-right">
                    <input type="text" name="inform_email" size="25">
                </div>
            </div>
            <div class="restaurant-form__field">
                <div class="restaurant-form__field-left">
                    Широта
                </div>
                <div class="restaurant-form__field-right">
                    <input type="text" name="lat" size="25">
                </div>
            </div>
            <div class="restaurant-form__field">
                <div class="restaurant-form__field-left">
                    Долгота
                </div>
                <div class="restaurant-form__field-right">
                    <input type="text" name="lon" size="25">
                </div>
            </div>
            <div class="restaurant-form__field">
                <div class="restaurant-form__field-left">
                    Времени приготовления(в минутах)
                </div>
                <div class="restaurant-form__field-right">
                    <input type="text" name="cooking_time" size="25">
                </div>
            </div>
            <div class="restaurant-form__field">
                <div class="restaurant-form__field-left">
                    Ссылка на сайт ресторана
                </div>
                <div class="restaurant-form__field-right">
                    <input type="text" name="link" size="25" value="" placeholder="">
                </div>
            </div>
            <div class="restaurant-form__field">
                <div class="restaurant-form__field-left">
                    Режим работы пн-вск <br>
                    (ЧЧ-ММ ЧЧ-ММ (по МСК))
                </div>
                <div class="restaurant-form__field-right">
                    <? foreach ($arResult['WEEKLY_SHEDULE'] as $key => $item): ?>
                        <div>
                            <input type="checkbox" data-val="day" class="not-work" id="day<?= $key ?>" placeholder="">
                            <label for="day<?= $key ?>">Не работает</label>
                            <input class="inputtext" type="text" name="time_start_end[<?= $key ?>]" size="16" placeholder="<?= $item['TIME_PLACEHOLDER'] ?>">
                        </div>
                    <? endforeach; ?>
                </div>
            </div>
            <input class="btn-orange restaurant-form__submit" type="submit" value="Добавить">
        </div>
    </form>
</div>
