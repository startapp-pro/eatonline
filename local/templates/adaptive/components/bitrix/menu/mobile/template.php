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
                <div class="left-menu__last-order js-last-order">
                    <span>Статус заказа<br>№ <?= $arResult['CURRENT_ORDER']['ACCOUNT_NUMBER'] ?></span>
                    <div class="left-menu__last-order-right">
                        <div><?= COrder::$statusNames[COrder::$orderStatuses[$arResult['CURRENT_ORDER']['STATUS_ID']]] ?></div>
                        <img loading="lazy" src="/local/templates/adaptive/img/dish.svg" />
                        <img loading="lazy" src="/local/templates/adaptive/img/arrow-white.svg" />
                    </div>
                </div>
            <? endif; ?>
            <a href="#" class="left-menu__link _with-border js-user-orders-open">
                <span class="left-menu__label">История заказов</span>
            </a>
        <? endif; ?>
        <a class="left-menu__link _with-border">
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
<?/*
<div class="right-menu__field _input">
    <input name="city" placeholder="Город" />
</div>
*/?>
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
        <select name="placeCuisine">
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
<div class="js-place-screens"></div>