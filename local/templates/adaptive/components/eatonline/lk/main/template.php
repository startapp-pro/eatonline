<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $USER
 * @var $arResult
 */
$this->setFrameMode(true);
?>

<div class="lk">
    <div class="lk-screen active js-screen-main">
        <div class="lk-container">
            <div class="lk-title">Личный кабинет</div>
            <div class="lk-menu">
                <div class="lk-menu__top">
                    <a href="#" class="lk-menu__item <?= CEnvironment::isDesktop() ? ' js-screen-places-open' : 'js-mobile-screen-places-open' ?>">
                        <span class="left-menu__label">Мои рестораны</span>
                    </a>
                    <? if (CUserHelper::getInstance()->isUserAdmin()): ?>
                        <a href="#" class="lk-menu__item js-screen-pushes-open">
                            <span class="left-menu__label">Отправка пушей</span>
                        </a>
                    <? endif; ?>
                </div>
            </div>
            <a href="#" class="lk-menu__bottom support js-screen-support-open">
                <span>Написать в техподдержку</span>
            </a>
        </div>
    </div>
    <? if (CEnvironment::isDesktop()): ?>
    <div class="lk-screen js-screen-places">
        <div class="lk-buttons js-buttons">
            <a href="#" class="lk-buttons__back js-screen-places-close">
                <span>Назад</span>
            </a>
            <a href="#" class="lk-buttons__exit js-logout">
                <span>Выйти</span>
            </a>
        </div>
        <div class="lk-container">
            <div class="lk-title">Мои рестораны</div>
            <div class="lk-menu">
                <div class="lk-menu__top">
                    <? foreach ($arResult['USER_PLACES'] as $place): ?>
                        <a href="#" data-place-id="<?= $place['ID'] ?>" class="lk-menu__item js-screen-place-open">
                            <span><?= $place['NAME'] ?></span>
                        </a>
                    <? endforeach; ?>
                </div>
                <a href="#" class="lk-menu__add-place js-screen-place-add-open">+ Добавить ресторан</a>
            </div>
            <a href="#" class="lk-menu__bottom support js-screen-support-open">
                <span>Написать в техподдержку</span>
            </a>
        </div>
    </div>
    <div class="js-screen-place" style="width: 100%"></div>
    <div class="lk-screen js-screen-support">
        <div class="lk-buttons js-buttons">
            <a href="#" class="lk-buttons__back js-screen-support-close">
                <span>Назад</span>
            </a>
            <a href="#" class="lk-buttons__exit js-logout">
                <span>Выйти</span>
            </a>
        </div>
        <div class="lk-container">
            <div class="lk-title">Написать в техподдержку</div>
            <div class="lk-menu">
                <span>Здесь вы можете задать нам любой вопрос, либо оставить пожелание по работе сервиса</span>
                <div class="lk-field">
                    <input class="js-support-phone-input js-phone-input" name="contact" placeholder="Телефон / email для обратной связи" />
                </div>
                <div class="lk-field">
                    <input class="js-support-text" name="text" placeholder="Сообщение..." />
                </div>
                <button type="submit" class="lk-button js-send-support-message _disabled">Отправить</button>
            </div>
        </div>
    </div>
    <? endif; ?>
    <div class="lk-screen js-screen-pushes">
        <div class="lk-buttons js-buttons">
            <a href="#" class="lk-buttons__back js-screen-pushes-close">
                <span>Назад</span>
            </a>
            <a href="#" class="lk-buttons__exit js-logout">
                <span>Выйти</span>
            </a>
        </div>
        <div class="lk-container">
            <div class="lk-title">Отправка пуш</div>
            <div class="lk-menu">
                <input id="android" type="checkbox" class="js-android" name="android" checked />
                <label for="android">Android</label><br>
                <input id="ios" type="checkbox" class="js-ios" name="ios" checked />
                <label for="ios">ios</label><br>
                <input id="debug" type="checkbox" class="js-debug" name="debug" />
                <label for="debug">Отладка</label>
                <div class="lk-field">
                    <input class="js-push-title" name="title" placeholder="Заголовок" />
                </div>
                <div class="lk-field">
                    <input class="js-push-message" name="message" placeholder="Сообщение..." />
                </div>
                <button type="submit" class="lk-button js-send-push">Отправить</button>
            </div>
        </div>
    </div>
    <div class="lk-screen z-10 js-screen-place-add<? if ($_REQUEST['action'] == 'add-restaurant') echo ' active' ?>">
        <? require_once 'placeAdd.php' ?>
    </div>
</div>
<div id="support-modal" class="popup-window">
    <a class="close-popup js-screen-support-close"></a>
    <div class="popup__content">
        <span class="h2">Ваше обращение успешно отправлено!</span>
        <p>&nbsp</p>
        <div class="addition-product-row flex align-center justify-center">
            <div class="addition-product flex">
                <a rel="nofollow" href="#" class="btn js-close-popup js-screen-support-close">Закрыть</a>
            </div>
        </div>
    </div>
</div>