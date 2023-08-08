<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * Bitrix vars
 * @global CMain $APPLICATION
 * @global CUser $USER
 * @var array $arParams
 * @var array $arResult
 * @param CBitrixComponentTemplate $this
 */

if ($_REQUEST['email'] != NULL) {

    $arEventFields = array(
        'EMAIL' => $_REQUEST['email'],
        'USER' => CUserHelper::getInstance()->getUserData()['LOGIN'],
        'MESSAGE' => $_REQUEST['mess'],
        'CRM' => 'Заявка crm'
    );

    if (CEvent::Send("SUPPORT_MESSAGE", "s1", $arEventFields)) {

        $text = 'Обращение успешно отправлено!';
        $color = 'green';

    } else {
        $text = 'Обращение не отправлено!';
        $color = 'red';
    }
} ?>

<? if ($text) : ?>
    <div id="overlay" style="display: block;"></div>
    <div class="popup active">
        <a href="#" style="color: red;">
            <i style="float: right; right: 0.9em; top: 1em; position: fixed;" class="fa fa-times"
               aria-hidden="true"></i>
        </a>
        <h4>
            <span style="color: <?= $color ?> font-size: medium;"><?= $text ?></span>
        </h4>
    </div>
<? endif; ?>
    <div class="support">
        <div class="title">
            <h2>
                Написать в поддержку «Eatonline»
            </h2>
            <p>
                Либо напишите нам на <a href="mailto:support@example.ru">admin@eatonline.ru</a>

            </p>
        </div>
        <div class="support-form">
            <form action="#" method="post">
                <textarea required  name="mess" class="input" placeholder="Ваше сообщение"></textarea>

                <div class="input-row flex flex--between">
                    <input value="<?=CUserHelper::getInstance()->getUserData()['EMAIL']?>" name="email" type="text" class="input" readonly="readonly">
                    <button class="btn-orange">Отправить</button>
                </div>
            </form>
        </div>
        <div class="title">
            <h2>
                Информация о работе с личным кабинетом
            </h2>
            <p>
                Нажмите на интересующий раздел, чтобы узнать больше
            </p>
        </div>
        <div class="tab-container">
            <ul class="tab-list flex">
                <li><a href="#" class="active" data-content="order-tab">Заказы</a></li>
                <li><a href="#" data-content="rest-tab">Заведение</a></li>
                <li><a href="#" data-content="analytic-tab">Аналитика</a></li>
                <li><a href="#" data-content="settings-tab">Настройки</a></li>
            </ul>
            <div class="tab-content active" id="order-tab">
                <div class="tab-content__text">
<? require_once 'include/support1.svg'?>
                </div>
            </div>
            <div class="tab-content" id="settings-tab">
                <div class="tab-content__text">
                    <img src='<?= SITE_TEMPLATE_PATH ?>/img/support.png' />
                </div>
            </div>
        </div>
    </div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>