<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * @var $placeBalance
 * @var $debt
 * @var $APPLICATION
 * @var $USER
 */
if ($_REQUEST['place']) {
    $place = CPlace::getInstance()->getPlaceByID(CPlace::getInstance()->getPlaceByCode($_REQUEST['place'])['ID']);
}
?>
</main>
<? if (!$arParams['COMPONENT_CODE'] && $USER->IsAuthorized()): ?>
    <div class="legend__time">
        <span class="time_now"></span>
        <span class="delivery__legend">
            <div class="frame"></div>
            <b> - на доставку</b>
        </span>
        <span class="legends">Выдать в течении:
            <i class="greenB dot"></i> Более часа 
            <i class="blackB dot"></i> Часа
            <i class="redB dot"></i> 20 минут
        </span>
        <a href="https://telegram.me/eatonlinebot?start=<?= base64_encode($USER->getId() . '&' . $place['ID']) ?>" class="btn-white js-telegram-link" target="_blank">Перейти к боту</a>
        <a href="#" class="btn-white js-telegram-copy">Скопировать ссылку</a>
        <a href="/crm/<?= $place['CODE'] ?>/history/" class="btn-white">История</a>
    </div>
<? endif; ?>
<footer class="footer">
    <div class="footer-content flex flex--between">
        <a href="/" class="logo" target="_blank">
            <img src="<?= SITE_TEMPLATE_PATH ?>/img/logo.svg" alt="">
        </a>
        <a href="/place/<?= $place['CODE'] ?>/" class="orange" target="_blank">Перейти на страницу ресторана</a>
        <ul class="footer-menu">
            <li><a href="<?= CEnvironment::getParam('fullSiteLink') ?>/agreement/" target="_blank">Пользовательское соглашение</a></li>
            <li><a href="<?= CEnvironment::getParam('fullSiteLink') ?>/crm/support/">Обратная связь</a></li>
        </ul>
    </div>
    <div id="overlay"></div>

    <div class="popup" id="add-new-member">
        <form method="post">
            <div class="new-member__content">
                <h2>Добавить сотрудника</h2>
                <p>
                    Введите e-mail нового сотрудника. На него придёт ссылка на регистрацию.
                </p>
                <div class="input-wrapper">
                    <span>E-mail</span>
                    <input name="email" type="text" class="input" placeholder="andrey@yandex.ru" required>
                </div>

                <div class="popup-notice">
                    <div class="change-type">
                        <input name="GROUP" type="checkbox" id="type" value="9" checked="checked">
                        <label for="type">
                            Группа: <b><span class="type-active">Касса</span> (<span class="orange">изменить на <span class="type-disable">Кухню</span></span>)</b>
                        </label>
                    </div>
                </div>

                <div class="btn-row flex flex--between">
                    <button class="btn-orange" type="submit">Отправить</button>
                    <button class="btn-black" type="reset">Отмена</button>
                </div>
            </div>
        </form>
    </div>
    <div class="popup" id="balanceReplenishment">
        <div class="new-member__content">
            <div class="input-wrapper">
                <span><label for="balance">Введите сумму:</label></span>
                <input id="balance" class="js-amount" type="number" value="<?= $debt ? -$placeBalance : 100 ?>" required>
            </div>
            <div class="btn-row flex flex--between">
                <button class="btn-orange js-balance-replenishment" type="button" data-place="<?= $place['ID'] ?>">Оплатить</button>
                <a href="" class="btn-black" style="margin-left: 10px;" >Отмена</a>
            </div>
        </div>
    </div>
    <div class="popup" id="add-new-member">
        <form method="post">
            <div class="new-member__content">
                <h2>Добавить сотрудника</h2>
                <p>
                    Введите e-mail нового сотрудника. На него придёт ссылка на регистрацию.
                </p>
                <div class="input-wrapper">
                    <span>E-mail</span>
                    <input name="email" type="text" class="input" placeholder="andrey@yandex.ru" required>
                </div>

                <div class="popup-notice">
                    <div class="change-type">
                        <input name="GROUP" type="checkbox" id="type" value="9" checked="checked">
                        <label for="type">
                            Группа: <b><span class="type-active">Касса</span> (<span class="orange">изменить на <span class="type-disable">Кухню</span></span>)</b>
                        </label>
                    </div>
                </div>

                <div class="btn-row flex flex--between">
                    <button class="btn-orange" type="submit">Отправить</button>
                    <button class="btn-black" type="reset">Отмена</button>
                </div>
            </div>
        </form>
    </div>
    <? $responsibleUsers = CUserHelper::getUsersByID(CPlace::getInstance()->getPlaceAdmins($place['ID'])); ?>
    <div class="popup" id="choose_employee">
        <div class="choose_employee-content">
            <h2>Выберите сотрудника,<br> который будет готовить заказ</h2>
            <form method="post" id="accept-form">
                <div class="choose-employee-container">
                    <? foreach ($responsibleUsers as $i => $user) : ?>
                        <div class="choose_member">
                            <input type="radio"
                                   id="radio<?= ++$i ?>"
                                   name="contractorID"
                                   value="<?= $user['ID'] ?>"
                                <? if ($USER->GetID() == $user['ID']) : ?>
                                   checked="checked"
                                <? endif; ?>
                            >
                            <label for="radio<?= $i ?>"><?= $user['NAME'] ?></label>
                        </div>
                    <? endforeach; ?>
                </div>

                <div class="input-row flex flex--between">
                    <input name="action" type="hidden" value="process">
                    <input class="order-id" name="order" type="hidden" value="">
                    <input name="tab" type="hidden" value="1">
                    <button type="submit" class="btn-orange js-submit-ajax">Выбрать и принять</button>
                    <a href="" type="reset" class="btn-black">Отмена</a>
                </div>
            </form>
        </div>
    </div>
    <div class="popup" id="edit-member"></div>
</footer>
</div><!-- end wrapper -->

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="<?= SITE_TEMPLATE_PATH ?>/js/jquery.cookie.js"></script>
<script src="<?= SITE_TEMPLATE_PATH ?>/js/select2.full.min.js"></script>
<script src="<?=SITE_TEMPLATE_PATH?>/js/jquery.maskedinput.min.js"></script>
<script src="<?= SITE_TEMPLATE_PATH ?>/js/common.js?V=10.3"></script>
<? if (empty($arParams['COMPONENT_CODE'])) { ?>
    <script>
        function refresh() {
            $.ajax({
                url: "/ajax/crm/request.php",
                cache: false,
                data: {
                    tab: $('.tab-list li a.active').data('content'),
                    placeCode: $('.js-place-selector').data('place-code')
                },
                success: function (html) {
                    $("main").html(html);

                    // Инициализация таймера заказа после перезагрузки
                    $('.timer').myTimer(function (el, str) {
                        el.text(str)
                    });
                }
            });
        }

        $(document).ready(function () {
            setInterval('refresh()', 5000);
        });
    </script>
<? } ?>

</body>
</html>