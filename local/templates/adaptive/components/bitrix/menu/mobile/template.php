<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $arResult
 */
$this->setFrameMode(true);
$this->addExternalJS(SITE_TEMPLATE_PATH . '/adaptive/components/bitrix/menu/mobile/script.js');
// $this->addExternalJS(SITE_TEMPLATE_PATH . '/components/bitrix/menu/mobile/script.js');
?>
<div class="left-menu">
    <div class="left-menu__top-block">
        <div class="left-menu__auth-form flex flex-column justify-center js-auth-form">
            <div class="left-menu__auth-form-title">Войти или зарегистрироваться</div>
            <div class="left-menu__text">
                <label for="auth-phone">Мы отправим на номер SMS-сообщение с кодом подтверждения</label>
                <div class="text-colored js-wrong-phone-alert" style="display: none;" for="auth-phone">Не верно указан телефон!</div>
            </div>
            <form action="/ajax/auth.php">
            <input id="auth-phone" type="tel" class="left-menu__auth-form-phone js-auth-phone-input" placeholder="Номер телефона" />
            <button type="submit" class="left-menu__auth-form-button js-show-input-code-form">Вход / регистрация</button>
            </form>
        </div>
        <a class="left-menu__link _with-border">
            <span class="left-menu__label">Акции</span>
        </a>
        <a class="left-menu__link _with-border js-service-screen-open">
            <span class="left-menu__label">О сервисе</span>
        </a>
    </div>
    <div class="left-menu__bottom-block">
        <? if ($USER->GetID()): ?>
            <a class="left-menu__link _with-border js-logout">
                <div class="left-menu__box">
                    <span class="left-menu__label"><b><?= $USER->GetParam('NAME') ?></b></span>
                    <span class="left-menu__label-after">Настройки профиля</span>
                </div>
            </a>
        <? else: ?>
            <a class="left-menu__link _with-border js-auth-form-close">
                <span class="left-menu__label">Войти</span>
            </a>
        <? endif; ?>
        <a class="left-menu__link _with-border js-show-city-selector">
            <div class="left-menu__box">
                <span class="left-menu__label">Город</span>
                <span class="left-menu__label-after"><?= CCity::getInstance()->getCurrentCityName() ?></span>
            </div>
        </a>
        <a class="left-menu__item">
            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="none">
                <symbol id="circle" viewBox="0 0 50 50">
                    <circle cx="25" cy="25" r="25" fill="#F5F4F2"/>
                </symbol>
                <symbol id="mess" viewBox="0 0 50 50">
                    <path d="M8.5 19H8C4 19 2 18 2 13V8C2 4 4 2 8 2H16C20 2 22 4 22 8V13C22 17 20 19 16 19H15.5C15.19 19 14.89 19.15 14.7 19.4L13.2 21.4C12.54 22.28 11.46 22.28 10.8 21.4L9.3 19.4C9.14 19.18 8.77 19 8.5 19Z" stroke="#21201F" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M15.9965 11H16.0054" stroke="#21201F" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M11.9955 11H12.0045" stroke="#21201F" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M7.99451 11H8.00349" stroke="#21201F" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                </symbol>
                <use xlink:href="#circle" />
                <use xlink:href="#mess" transform="translate(13, 13)" />
            </svg>
            <span class="left-menu__label">Написать в техподдержку</span>
        </a>
    </div>
</div>
<div class="right-menu js-screen-code-check">
    <a class="right-menu__back js-screen-code-check-close">назад</a>
    <div class="right-menu__title">Введите код из SMS</div>
    <div class="right-menu__info">Код отправлен на номер <span class="js-auth-phone-span">+7 900 000 00 00</span></div>
    <a class="right-menu__change-phone js-screen-code-check-close">Изменить номер</a>
    <div class="right-menu__code">
        <input maxlength="1" tabindex="0" type="text" class="right-menu__code-item js-code" />
        <input maxlength="1" tabindex="1" type="text" class="right-menu__code-item js-code" />
        <input maxlength="1" tabindex="2" type="text" class="right-menu__code-item js-code" />
        <input maxlength="1" tabindex="3" type="text" class="right-menu__code-item js-code" />
    </div>
    <div class="right-menu__code-repeat">Отправить код повторно</div>
    <div class="right-menu__button js-check-auth-code">Далее</div>
</div>
<div class="right-menu z-6 js-partner-screen">
    <a class="right-menu__back js-partner-screen-close">назад</a>
    <div class="right-menu__title">Для партнёров</div>
    <div class="right-menu__text">
        Подключайтесь, управляйте заказами через единое приложение и увеличивайте
        ваши продажи
    </div>
    <div class="right-menu__button js-screen-addition-place-open">Открыть ресторан</div>
</div>
<div class="right-menu js-screen-service">
    <a class="right-menu__back js-service-form-close">назад</a>
    <div class="right-menu__title">Сервис</div>
    <div class="left-menu__top-block">
        <a class="left-menu__link _with-border">
            <span class="left-menu__label">О нас</span>
        </a>
        <a class="left-menu__link _with-border">
            <span class="left-menu__label">Пользовательское соглашение</span>
        </a>
        <a class="left-menu__link _with-border js-partner-screen-open">
            <span class="left-menu__label">Для партнёров</span>
        </a>
        <a class="left-menu__link _with-border js-screen-addition-place-open">
            <span class="left-menu__label">Добавить ресторан</span>
        </a>
    </div>
</div>
<div class="right-menu flex flex-column z-7 js-screen-addition-place">
    <a class="right-menu__back js-screen-addition-place-close">назад</a>
    <div class="right-menu__title">Добавить ресторан</div>
    <div class="right-menu__text">
        Контактные данные
    </div>
    <input name="name" class="right-menu__input" placeholder="Имя" />
    <input name="mail" class="right-menu__input" placeholder="Почта" />
    <input name="phone" class="right-menu__input" placeholder="Телефон" /><br>
    <div class="right-menu__text">О ресторане</div>
    <input name="city" class="right-menu__input" placeholder="Город" />
    <input name="address" class="right-menu__input" placeholder="Адрес" />
    <input name="placeName" class="right-menu__input" placeholder="Название ресторана" />
    <select name="placeType" class="right-menu__input _select">
        <option selected>Тип заведения</option>
        <? foreach ($arResult['PLACE_TYPES'] as $placeType): ?>
            <option><?= $placeType['NAME'] ?></option>
        <? endforeach; ?>
    </select>
    <select name="placeCuisine" class="right-menu__input _select">
        <option selected>Принадлежность к кухне</option>
        <? foreach ($arResult['CUISINES'] as $cuisine): ?>
            <option><?= $cuisine['NAME'] ?></option>
        <? endforeach; ?>
    </select><br>
    <div class="right-menu__text">Юридическая информация</div>
    <input name="companyName" class="right-menu__input" placeholder="Название ИП или ООО" />
    <input name="companyINN" class="right-menu__input" placeholder="Ваш ИНН" />
    <input name="companyAddress" class="right-menu__input" placeholder="Юр. адрес" />
    <button type="submit" class="right-menu__button">Открыть ресторан</button>
</div>
<style>
    .div-2 {
        display: flex;
        width: 100%;
        flex-direction: column;
    }
    .div-12 {
        color: #21201f;
        letter-spacing: -0.28px;
        margin-top: 28px;
        white-space: nowrap;
        font: 400 14px/157% Inter, sans-serif;
    }
    .div-16 {
        border-radius: 15px;
        border: 1px solid #d7d9da;
        background-color: #fff;
        display: flex;
        margin-top: 10px;
        justify-content: space-between;
        gap: 20px;
        padding: 24px 20px;
    }
    .div-17 {
        color: #21201f;
        letter-spacing: -0.28px;
        font: 400 14px/171% Inter, sans-serif;
    }
    .img-4 {
        aspect-ratio: 2;
        object-fit: contain;
        object-position: center;
        width: 12px;
        stroke-width: 1.2px;
        stroke: #21201f;
        overflow: hidden;
        align-self: start;
        margin-top: 4px;
        max-width: 100%;
    }
    .div-18 {
        border-radius: 15px;
        border: 1px solid #d7d9da;
        background-color: #fff;
        display: flex;
        margin-top: 10px;
        justify-content: space-between;
        gap: 20px;
        padding: 24px 20px;
    }
    .div-19 {
        color: #21201f;
        letter-spacing: -0.28px;
        flex-grow: 1;
        flex-basis: auto;
        font: 400 14px/171% Inter, sans-serif;
    }
    .img-5 {
        aspect-ratio: 2;
        object-fit: contain;
        object-position: center;
        width: 12px;
        stroke-width: 1.2px;
        stroke: #21201f;
        overflow: hidden;
        align-self: start;
        margin-top: 4px;
        max-width: 100%;
    }
    .div-20 {
        color: #21201f;
        letter-spacing: -0.28px;
        margin-top: 28px;
        white-space: nowrap;
        font: 400 14px/157% Inter, sans-serif;
    }
</style>