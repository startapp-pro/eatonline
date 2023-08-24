<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * Bitrix vars
 * @global CMain $APPLICATION
 * @global CUser $USER
 * @var array $arParams
 * @var array $arResult
 * @param CBitrixComponentTemplate $this
 */
?>

<? if (!empty($arResult['NOTICE'] && is_array($arResult['NOTICE']))) : ?>
    <div id="overlay" style="display: block;"></div>
    <div class="popup js-popup active">
        <i style="float: right; right: 0.9em; top: 1em; position: fixed;" class="fa fa-times close"
           aria-hidden="true"></i>
        <div style="color: <?= $arResult['NOTICE']['COLOR'] ?>; font-size: medium;"><?= $arResult['NOTICE']['TEXT'] ?></div>
    </div>
<? endif; ?>
<? if(CUserHelper::getInstance()->isUserAdmin() || CUserHelper::getInstance()->isUserPlaceAdmin() and $_GET['mob']==NULL): ?>
    <div class="restaurant content flex">
        <aside class="aside flex">
            <form method="post" action="#" class="edit_user">
                <div class="aside__content">
                    <h2 class="title">Мои данные</h2>
                    <div class="input-wrapper">
                        <span>Имя</span>
                        <input type="text" name="user[<?=$arResult['USER']['ID']?>][NAME]" class="input" value="<?=$arResult['USER']['NAME']?>">
                    </div>
                    <div class="input-wrapper">
                        <span>Фамилия</span>
                        <input type="text" class="input" name="user[<?=$arResult['USER']['ID']?>][LAST_NAME]" value="<?=$arResult['USER']['LAST_NAME']?>">
                    </div>
                    <div class="input-wrapper">
                        <span>Номер телефона</span>
                        <input type="text" class="input" name="user[<?=$arResult['USER']['ID']?>][PERSONAL_MOBILE]" value="<?=$arResult['USER']['PERSONAL_MOBILE']?>">
                    </div>
                    <div class="input-wrapper">
                        <span>E-mail</span>
                        <input type="text" class="input"  name="user[<?=$arResult['USER']['ID']?>][EMAIL]" value="<?=$arResult['USER']['EMAIL']?>">
                    </div>
                </div>
                <div class="btn-container text-center">
                    <div class="message"></div>
                    <input name="action" type="submit" class="btn-orange" value="Сохранить">
                    <a href="/crm/change/" class="btn-white btn--ful">Изменить пароль</a>
                    <a href="?logout=yes" class="btn-white btn--full red-text">Выйти из системы</a>
                </div>
            </form>
        </aside>
        <div class="content__body content__body--column">
            <div class="team">
                <h2>Сотрудники</h2>
                <div class="manager-block">
                    <h3>Касса</h3>
                    <div class="manager__table">
                        <div class="table-head flex">
                            <div class="td">Имя</div>
                            <div class="td">Без интерфейса (работа в паре с кассиром)</div>
                            <div class="td">Редактирование ресторана</div>
                            <div class="td">Просмотр аналитики</div>
                            <div class="td">Доступ в систему</div>
                        </div>
                        <div class="table-body">
                            <? foreach($arResult['PLACE_USERS'] as $user): ?>
                                <div class="table-row flex">
                                    <div class="td">
                                        <span class="js-btn name" data-uid='<?=$user['ID']?>' data-id="edit-member"><?=$user['NAME']?></span>
                                    </div>
                                    <div class="td">
                                        <div class="switcher">
                                            <input name="<?=$user['ID']?>" data-type="UF_INTERFACE" type="checkbox" value="1" <?if($user['UF_INTERFACE']==1){?> checked='checked'<?}?> id="<?=$user['ID']?>_interface">
                                            <label for="<?=$user['ID']?>_interface">
                                                <span class="switcher__answer">Да</span>
                                                <span class="switcher-toggle"></span>
                                                <span class="switcher__answer">Нет</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="td">
                                        <div class="switcher">
                                            <input name="<?=$user['ID']?>" data-type="UF_REST_AC" type="checkbox" value="1" <?if($user['UF_REST_AC']==1){?> checked='checked'<?}?> id="<?=$user['ID']?>_rest_ac">
                                            <label for="<?=$user['ID']?>_rest_ac">
                                                <span class="switcher__answer">Да</span>
                                                <span class="switcher-toggle"></span>
                                                <span class="switcher__answer">Нет</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="td">
                                        <div class="switcher">
                                            <input name="<?=$user['ID']?>" data-type="UF_ANALITIC_AC" type="checkbox" value="1" <?if($user['UF_ANALITIC_AC']==1){?> checked='checked'<?}?> id="<?=$user['ID']?>_analitic">
                                            <label for="<?=$user['ID']?>_analitic">
                                                <span class="switcher__answer">Да</span>
                                                <span class="switcher-toggle"></span>
                                                <span class="switcher__answer">Нет</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="td">
                                        <div class="switcher">
                                            <input name="<?=$user['ID']?>" data-type="UF_ORDER_AC" type="checkbox" value="1" <?if($user['UF_ORDER_AC']==1){?> checked='checked'<?}?> id="<?=$user['ID']?>_order_ac">
                                            <label for="<?=$user['ID']?>_order_ac">
                                                <span class="switcher__answer">Да</span>
                                                <span class="switcher-toggle"></span>
                                                <span class="switcher__answer">Нет</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            <? endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="manager-block">
                    <h3>Кухня</h3>
                    <div class="manager__table">
                        <div class="table-body">
                            <? foreach($arResult['PLACE_USERS'] as $user): ?>
                                <? if(CUserHelper::getInstance()->isUserDishesEditor()): ?>
                                    <div class="table-row flex">
                                        <div class="td">
                                            <span class="js-btn name" data-uid='<?=$user['ID']?>' data-id="edit-member"><?=$user['NAME']?></span>
                                        </div>
                                        <div class="td">
                                            <div class="switcher">
                                                <input name="<?=$user['ID']?>" data-type="UF_INTERFACE" type="checkbox" value="1" <?if($user['UF_INTERFACE']==1){?> checked='checked'<?}?> id="<?=$user['ID']?>_interface_cook">
                                                <label for="<?=$user['ID']?>_interface_cook">
                                                    <span class="switcher__answer">Да</span>
                                                    <span class="switcher-toggle"></span>
                                                    <span class="switcher__answer">Нет</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="td">
                                        </div>
                                        <div class="td">
                                            <div class="switcher">
                                                <input name="<?=$user['ID']?>" data-type="UF_ANALITIC_AC" type="checkbox" value="1" <?if($user['UF_ANALITIC_AC']==1){?> checked='checked'<?}?>id="<?=$user['ID']?>_analitic_cook">
                                                <label for="<?=$user['ID']?>_analitic_cook">
                                                    <span class="switcher__answer">Да</span>
                                                    <span class="switcher-toggle"></span>
                                                    <span class="switcher__answer">Нет</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="td">
                                        </div>
                                    </div>
                                <? endif; ?>
                            <? endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="btn-container text-center">
                <a href="#" class="btn-white js-btn" data-id="add-new-member">Добавить сотрудника</a>
            </div>
        </div>
    </div>
<? else: ?>
    <div class="super-user-data">
        <h2>Мои данные</h2>
        <div class="form">
            <form action="#" method="post">
                <div class="input-row flex flex--between">
                    <div class="input-wrapper">
                        <span>Имя</span>
                        <input type="text" name="users[<?=$arResult['USER']['ID']?>][NAME]" class="input" value="<?=$arResult['USER']['NAME']?>">
                    </div>
                    <div class="input-wrapper">
                        <span>Номер телефона</span>
                        <input type="text" class="input" name="users[<?=$arResult['USER']['ID']?>][PERSONAL_MOBILE]" value="<?=$arResult['USER']['PERSONAL_MOBILE']?>">
                    </div>
                </div>
                <div class="input-row flex flex--between">
                    <div class="input-wrapper">
                        <span>Фамилия</span>
                        <input type="text" class="input" name="users[<?=$arResult['USER']['ID']?>][LAST_NAME]" value="<?=$arResult['USER']['LAST_NAME']?>">
                    </div>
                    <div class="input-wrapper">
                        <span>E-mail</span>
                        <input type="text" class="input"  name="users[<?=$arResult['USER']['ID']?>][EMAIL]" value="<?=$arResult['USER']['EMAIL']?>">
                    </div>
                </div>
                <div class="btn-container text-center">
                    <button class="btn-orange" name="action" type="submit" value="Сохранить">Сохранить</button>
                </div>
                <div class="input-row flex flex--between">
                    <a href="/crm/change/?mob=<?=$_GET['mob']?>" class="btn-white">Изменить пароль</a>
                    <a href="?logout=yes&mob=<?=$_GET['mob']?>" class="btn-white red-text">Выйти из системы</a>
                </div>
            </form>
            <? if ($_GET['mob'] != NULL): ?>
                <div class="btn-container text-right">
                    <a href="/crm/" class="btn-orange">Вернуться к заказам</a>
                </div>
            <? endif; ?>
        </div>
    </div>
<? endif; ?>