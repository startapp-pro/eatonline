<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * @var $APPLICATION
 * @var $USER
 */
$placeID = (int)CUserHelper::getInstance()->getUserPlaceID();
$place = CPlace::getInstance()->getPlaceByID($placeID);
?>
</main>
<? if ($APPLICATION->GetCurPage() == "/crm/"): ?>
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
        <a href="/crm/history/" class="btn-white">История</a>
    </div>
<? endif; ?>
<footer class="footer">
    <div class="footer-content flex flex--between">
        <a href="/" class="logo" target="_blank">
            <img src="<?= SITE_TEMPLATE_PATH ?>/img/logo.svg" alt="">
        </a>
        <a href="/place/<?= $place['CODE'] ?>/" class="orange" target="_blank">Перейти на страницу ресторана</a>
        <ul class="footer-menu">
            <li><a href="https://cosget.com/agreement/" target="_blank">Пользовательское соглашение</a></li>
            <li><a href="https://cosget.com/crm/support/">Обратная связь</a></li>
        </ul>
    </div>
    <div id="overlay"></div>
    <div class="popup" id="edit-product">
        <div class="popup-product flex flex--between upd">
            <? $APPLICATION->IncludeComponent("bitrix:main.file.input", "drag_n_drop",
                            [
                                "INPUT_NAME" => "TEST_NAME_INPUT2",
                                "MULTIPLE" => "N",
                                "MODULE_ID" => "main",
                                "MAX_FILE_SIZE" => "",
                                "ALLOW_UPLOAD" => "A",
                                "ALLOW_UPLOAD_EXT" => ""
                            ],
                            false
                        ); ?>
        </div>
    </div>

    <div class="popup" id="add-new-product">
        <form method="post">
            <div class="add-new__img ">
                <img class="addimg2" src="img/product.png" alt="">
                <div class="file file--orange">
                    <input onclick="upl(); return false;" type="button" id="file1">
                    <label for="file1" class="btn-orange btn--lt">
                        Добавить фото
                    </label>
                </div>
            </div>
            <div class="popup-product__title">
                <div class="edit-container">
                    <div class="edit-field edit-element">
                        <input name="name" type="text" placeholder="Название" autocomplete="off" required>
                    </div>
                </div>
            </div>
            <div class="popup-product__composition">
                <div class="edit-container">
                    <div class="edit-field edit-element">
                        <textarea name="two" type="text" placeholder="Список ингредиентов или описание блюда" autocomplete="off"></textarea>
                    </div>
                </div>
            </div>
            <div class="popup-product__options flex flex--between">
                <div class="edit-container">
                    <div class="edit-field js-focus-sender">
                        <div class="weight edit-element">
                            <input maxlength='12' class="js-focus-receiver" name="AddNewDishWeight" type="text" value="">
                            <div class="measure">гр.</div>
                        </div>
                    </div>
                    гр.
                    <span class="custom-checkbox js-custom-checkbox">
                        <label class="custom-checkbox-button"></label>
                        <input type="checkbox" name="ml" class="ml">
                    </span>
                    мл.
                </div>
                <div class="edit-container">
                    <div class="edit-field">
                        <div class="price edit-element">
                            <input maxlength='5' name="AddNewDishPrice" required type="text" value="">
                        </div>
                    </div>
                </div>
                <button class="btn-orange" type="submit">Готово</button>
            </div>
            <input type="hidden" name="section" value="<?= $_GET['section'] ?>"/>
            <input type="hidden" name="action" value="add"/>
            <input type="hidden" name="restID" value="<?= CUserHelper::getInstance()->getUserPlaceID() ?>"/>
            <div class="addimg" style="display: none;">
                <? $APPLICATION->IncludeComponent("bitrix:main.file.input", "drag_n_drop",
                    [
                        "INPUT_NAME" => "TEST_NAME_INPUT",
                        "MULTIPLE" => "N",
                        "MODULE_ID" => "main",
                        "MAX_FILE_SIZE" => "",
                        "ALLOW_UPLOAD" => "A",
                        "ALLOW_UPLOAD_EXT" => ""
                    ],
                    false
                ); ?>
            </div>
        </form>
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
    <? $responsibleUsers = CPlace::getResponsibleUsers(CUserHelper::getInstance()->getUserPlaceID()); ?>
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

<? if ($_SERVER['PHP_SELF'] == '/crm/index.php') { ?>
    <script>
        function refresh() {
            let tab = $('.tab-list li a.active').data('content');
            $.ajax({
                url: "/ajax/crm/request.php",
                cache: false,
                data: 'tab=' + tab,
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