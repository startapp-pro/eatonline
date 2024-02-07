<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $USER
 * @var $arResult
 */
$this->setFrameMode(true);
$this->addExternalJS(SITE_TEMPLATE_PATH . '/adaptive/components/bitrix/menu/mobile/script.js');
// $this->addExternalJS(SITE_TEMPLATE_PATH . '/components/bitrix/menu/mobile/script.js');
?>
<? // Главное меню  ?>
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
        <? if ($USER->GetID() && $arResult['USER_ORDERS']): ?>
            <? if ($arResult['CURRENT_ORDER']): ?>
                <div class="left-menu__last-order js-last-order js-screen-order-open" data-order-number="<?= $arResult['CURRENT_ORDER']['ACCOUNT_NUMBER'] ?>">
                    <span>Статус заказа<br>№ <?= $arResult['CURRENT_ORDER']['ACCOUNT_NUMBER'] ?></span>
                    <div class="left-menu__last-order-right">
                        <div><?= COrder::$statusNames[COrder::$orderStatuses[$arResult['CURRENT_ORDER']['STATUS_ID']]] ?></div>
                        <img loading="lazy" src="/local/templates/adaptive/img/dish.svg" />
                        <img loading="lazy" src="/local/templates/adaptive/img/arrow-white.svg" />
                    </div>
                </div>
            <? endif; ?>
            <a href="#" class="left-menu__link _with-border js-screen-orders-open">
                <span class="left-menu__label">История заказов</span>
            </a>
        <? endif; ?>
        <a href="/promo/" class="left-menu__link _with-border">
            <span class="left-menu__label">Акции</span>
        </a>
        <a class="left-menu__link _with-border js-service-screen-open">
            <span class="left-menu__label">О сервисе</span>
        </a>
        <? if ($arResult['PLACES']): ?>
            <a class="left-menu__link _with-border js-screen-places-open">
                <span class="left-menu__label">Мои заведения</span>
            </a>
        <? endif; ?>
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
        <a class="left-menu__item support">
            <span class="left-menu__label">Написать в техподдержку</span>
        </a>
    </div>
</div>
<? // Форма проверки кода для авторизации ?>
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
<? // Экран "Для партнеров"  ?>
<div class="right-menu z-6 js-partner-screen">
    <a class="right-menu__back js-partner-screen-close">назад</a>
    <div class="right-menu__title">Для партнёров</div>
    <div class="right-menu__text">
        Подключайтесь, управляйте заказами через единое приложение и увеличивайте
        ваши продажи
    </div>
    <div class="right-menu__button js-screen-addition-place-open">Открыть ресторан</div>
</div>
<? // Экран "Сервис"  ?>
<div class="right-menu js-screen-service">
    <a class="right-menu__back js-service-form-close">назад</a>
    <div class="right-menu__title">Сервис</div>
    <div class="left-menu__top-block">
        <a href="https://eatonline.ru/about/" class="left-menu__link _with-border">
            <span class="left-menu__label">О нас</span>
        </a>
        <a href="https://eatonline.ru/agreement/" class="left-menu__link _with-border">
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
<? // Экран "Мои заведения"  ?>
<div class="right-menu _dark flex flex-column z-7 js-screen-places">
    <a class="right-menu__back js-screen-places-close">назад</a>
    <div class="right-menu__title">Мои рестораны</div>
    <? foreach ($arResult['PLACES'] as $place): ?>
        <a href="#" data-place-id="<?= $place['ID'] ?>" class="left-menu__item _light justify-between js-screen-place-profile-open">
            <span class="left-menu__label"><?= $place['NAME'] ?></span>
        </a>
    <? endforeach; ?>
    <a class="right-menu__link js-screen-addition-place-open">+ Добавить ресторан</a>
</div>
<? // форма добавления заведения  ?>
<form class="right-menu flex flex-column z-8 js-screen-addition-place">
    <a class="right-menu__back js-screen-addition-place-close">назад</a>
    <div class="right-menu__title">Добавить ресторан</div>
    <div class="right-menu__text">Контактные данные</div>
    <div class="right-menu__field _input">
        <input name="name" value="<?= CUserHelper::getInstance()->getUserData()['NAME'] ?>" class="" placeholder="Имя" />
    </div>
    <div class="right-menu__field _input">
        <input name="mail" value="<?= CUserHelper::getInstance()->getUserData()['EMAIL'] ?>" placeholder="Почта" />
    </div>
    <div class="right-menu__field _input">
        <input name="phone" value="<?= CUserHelper::getInstance()->getUserData()['PERSONAL_MOBILE'] ?>" placeholder="Телефон" />
    </div>
    <div class="right-menu__field _select">
        <select name="city">
            <option disabled>Город</option>
            <? foreach ($arResult['CITIES'] as $city): ?>
                <option value="<?= $city['ID'] ?>" <? if ($city['ID'] == CCity::getInstance()->getCurrentCityID()) echo ' selected' ?>><?= $city['NAME'] ?></option>
            <? endforeach; ?>
        </select>
    </div><br>
    <div class="right-menu__text">О ресторане</div>
    <div class="right-menu__field _input">
        <input name="address" placeholder="Адрес" />
    </div>
    <div class="right-menu__field _input">
        <input name="placeName" placeholder="Название ресторана" />
    </div>
    <div class="right-menu__field _select">
        <select name="placeType">
            <option selected disabled>Тип заведения</option>
            <? foreach ($arResult['PLACE_TYPES'] as $placeType): ?>
                <option value="<?= $placeType['ID'] ?>"><?= $placeType['VALUE'] ?></option>
            <? endforeach; ?>
        </select>
    </div>
    <div class="right-menu__field _select">
        <select name="placeKitchens">
            <option selected disabled>Принадлежность к кухне</option>
            <? foreach ($arResult['CUISINES'] as $cuisine): ?>
                <option value="<?= $cuisine['CODE'] ?>"><?= $cuisine['NAME'] ?></option>
            <? endforeach; ?>
        </select>
    </div><br>
    <div class="right-menu__text">Юридическая информация</div>
    <div class="right-menu__field _input">
        <input name="companyName" placeholder="Название ИП или ООО" />
    </div>
    <div class="right-menu__field _input">
        <input name="companyINN" placeholder="Ваш ИНН" />
    </div>
    <div class="right-menu__field _input">
        <input name="companyAddress" placeholder="Юр. адрес" />
    </div>
    <button type="submit" class="right-menu__button js-save-new-place">Открыть ресторан</button>
</form>
<? // Экран "Мои заведения"  ?>
<div class="right-menu _dark flex flex-column z-7 js-screen-review">
    <a class="right-menu__back js-screen-review-close">назад</a>
    <div class="div-2">
        <div class="div-3">
            <div class="right-menu__title js-order-place">Заведение</div>
            <div class="right-menu__text js-order-number">Номер заказа</div>
        </div>
        <div class="div-8 js-order-date">Дата заказа</div>
    </div>
    <div class="div-9">
        <div class="div-10">Ваша оценка заказа</div>
        <div class="div-11">
            <img
                    loading="lazy"
                    src="https://cdn.builder.io/api/v1/image/assets/TEMP/cf8a0c9a3d158290f3ec31e7a6bf02de9a6a52f3f91c02808ae20ae9b3ab2dfc?"
                    class="img-2"
            />
            <img
                    loading="lazy"
                    src="https://cdn.builder.io/api/v1/image/assets/TEMP/cf8a0c9a3d158290f3ec31e7a6bf02de9a6a52f3f91c02808ae20ae9b3ab2dfc?"
                    class="img-3"
            />
            <img
                    loading="lazy"
                    src="https://cdn.builder.io/api/v1/image/assets/TEMP/cf8a0c9a3d158290f3ec31e7a6bf02de9a6a52f3f91c02808ae20ae9b3ab2dfc?"
                    class="img-4"
            />
            <img
                    loading="lazy"
                    src="https://cdn.builder.io/api/v1/image/assets/TEMP/cf8a0c9a3d158290f3ec31e7a6bf02de9a6a52f3f91c02808ae20ae9b3ab2dfc?"
                    class="img-5"
            />
            <img
                    loading="lazy"
                    src="https://cdn.builder.io/api/v1/image/assets/TEMP/eeae28a3007782c87efd0e1544e4458433455dafa8549d2bce11f4d31d89e035?"
                    class="img-6"
            />
        </div>
        <img
                loading="lazy"
                src="https://cdn.builder.io/api/v1/image/assets/TEMP/52d6cad9fa552b6bb01ba662387a3212fe5169b05eb0e6af57d8c916838a900e?"
                class="img-7"
        />
        <div class="div-12">Ваш отзыв</div>
        <div class="div-13">Напишите свой отзыв как можно подробнее...</div>
        <button class="div-14">Оставить отзыв</button>
    </div>
</div>
<div class="js-place-screens"></div>
<div class="js-promo-screens"></div>
<div class="js-user-orders-screen"></div>
<div class="js-user-order-screen"></div>

<style>
    .div {
        background-color: #f5f4f2;
        display: flex;
        max-width: 480px;
        width: 100%;
        flex-direction: column;
        margin: 0 auto;
    }
    .div-2 {
        align-self: center;
        display: flex;
        margin-top: 22px;
        width: 100%;
        max-width: 335px;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        color: #21201f;
        font-weight: 400;
        padding: 0 20px;
    }
    .div-3 {
        align-self: start;
        display: flex;
        flex-direction: column;
    }
    .div-4 {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        font-size: 14px;
        white-space: nowrap;
    }
    .img {
        aspect-ratio: 1;
        object-fit: auto;
        object-position: center;
        width: 34px;
        border-radius: 50%;
    }
    .div-5 {
        font-family: Inter, sans-serif;
        margin: auto 0;
    }
    .div-6 {
        margin-top: 27px;
        font: 700 18px Inter, sans-serif;
    }
    .div-7 {
        letter-spacing: -0.24px;
        margin-top: 9px;
        font: 12px/200% Inter, sans-serif;
    }
    .div-8 {
        text-align: right;
        letter-spacing: -0.24px;
        align-self: end;
        margin-top: 87px;
        font: 12px/200% Inter, sans-serif;
    }
    .div-9 {
        border-radius: 20px;
        background-color: #fff;
        align-self: center;
        display: flex;
        margin-top: 28px;
        width: 100%;
        max-width: 335px;
        flex-direction: column;
        padding: 23px 20px;
    }
    .div-10 {
        color: #21201f;
        letter-spacing: -0.28px;
        font: 400 14px/171% Inter, sans-serif;
    }
    .div-11 {
        align-self: center;
        display: flex;
        margin-top: 18px;
        width: 198px;
        max-width: 100%;
        gap: 7px;
    }
    .img-2 {
        aspect-ratio: 1.03;
        object-fit: auto;
        object-position: center;
        width: 100%;
        fill: #f24c4c;
        flex: 1;
    }
    .img-3 {
        aspect-ratio: 1.03;
        object-fit: auto;
        object-position: center;
        width: 100%;
        fill: #f24c4c;
        flex: 1;
    }
    .img-4 {
        aspect-ratio: 1.03;
        object-fit: auto;
        object-position: center;
        width: 100%;
        fill: #f24c4c;
        flex: 1;
    }
    .img-5 {
        aspect-ratio: 1.03;
        object-fit: auto;
        object-position: center;
        width: 100%;
        fill: #f24c4c;
        flex: 1;
    }
    .img-6 {
        aspect-ratio: 1.03;
        object-fit: auto;
        object-position: center;
        width: 100%;
        fill: #ebeae8;
        flex: 1;
    }
    .img-7 {
        object-fit: auto;
        object-position: center;
        width: 100%;
        stroke-width: 1px;
        stroke: #e5e5e5;
        margin-top: 33px;
    }
    .div-12 {
        color: #21201f;
        letter-spacing: -0.28px;
        margin-top: 28px;
        font: 400 14px/171% Inter, sans-serif;
    }
    .div-13 {
        border-radius: 15px;
        border: 1.5px solid #eee;
        background-color: #fff;
        margin-top: 20px;
        color: #222;
        padding: 20px 49px 83px 20px;
        font: 400 14px/22px Inter, sans-serif;
    }
    .div-14 {
        border-radius: 10px;
        background-color: #f24c4c;
        margin-top: 20px;
        justify-content: center;
        align-items: center;
        color: #fff;
        white-space: nowrap;
        text-align: center;
        padding: 25px 60px;
        font: 400 14px Inter, sans-serif;
    }
    .div-15 {
        background-color: #fff;
        display: flex;
        margin-top: 30px;
        width: 100%;
        padding-bottom: 28px;
        flex-direction: column;
    }
</style>