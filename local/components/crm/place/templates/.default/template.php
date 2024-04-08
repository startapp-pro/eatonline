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

<div class="place content flex">
    <aside class="aside flex">
        <form method="post" action="/ajax/crm/place.php" id="updatePlace">
            <div class="aside__content">
                <h2 class="title">Информация</h2>
                <div class="input-wrapper">
                    <span><label for="PLACE_MARKER">Тип заведения</label></span>
                    <select id="PLACE_MARKER" class="input js-place-marker" name="<?= $arResult['PLACE']['PROPERTIES']['PLACE_MAP_MARKER']['CODE'] ?>">
                        <? foreach ($arResult['MARKERS'] as $marker) : ?>
                            <option style="color: #000" value="<?= $marker['ID'] ?>"<? if ($marker['ID'] == $arResult['PLACE']['PROPERTIES']['PLACE_MAP_MARKER']['VALUE']) echo ' selected'?>><?= $marker['NAME'] ?></option>
                        <? endforeach; ?>
                    </select>
                </div>
                <div class="input-wrapper">
                    <span>Адрес заведения</span>
                    <input name="<?= $arResult['PLACE']['PROPERTIES']['PLACE_ADRESS']['CODE'] ?>" type="text" class="input js-address"
                           value="<?= $arResult['PLACE']['PROPERTIES']['PLACE_ADRESS']['VALUE'] ?>">
                </div>
                <div class="input-wrapper">
                    <span>Минимальный заказ (руб.)</span>
                    <input name="<?= $arResult['PLACE']['PROPERTIES']['PLACE_MIN_ORDER']['CODE'] ?>" type="text" class="input js-price-from" value="<?= $arResult['PLACE']['PROPERTIES']['PLACE_MIN_ORDER']['VALUE'] ?>">
                </div>
                <div class="input-wrapper">
                    <span>Время доставки</span>
                    <input name="<?= $arResult['PLACE']['PROPERTIES']['PLACE_DELIVERY_TIME']['CODE'] ?>" type="text" class="input js-delivery-time"
                        value="<?= $arResult['PLACE']['PROPERTIES']['PLACE_DELIVERY_TIME']['VALUE'] ?>">
                </div>
                <div class="input-wrapper">
                    <span>Стоимость доставки (руб.)</span>
                    <input name="<?= $arResult['PLACE']['PROPERTIES']['PLACE_DELIVERY_PRICE']['CODE'] ?>" type="text" class="input js-delivery-price"
                        value="<?= $arResult['PLACE']['PROPERTIES']['PLACE_DELIVERY_PRICE']['VALUE'] ?>">
                </div>
                <div class="input-wrapper">
                    <div class="dropdown-link">
                        Контактная информация (<a href="#" data-id="contacts">раскрыть</a>)
                    </div>
                    <div id="contacts" class="hidden-block">
                        <div class="input-wrapper">
                            <span>Email администратора</span>
                            <input name="<?= $arResult['PLACE']['PROPERTIES']['PLACE_ADMIN_EMAIL']['CODE'] ?>" type="text" class="input js-admin-email"
                                   value="<?= $arResult['PLACE']['PROPERTIES']['PLACE_ADMIN_EMAIL']['VALUE'] ?>">
                        </div>
                        <div class="input-wrapper">
                            <span>Телефон администратора</span>
                            <input name="<?= $arResult['PLACE']['PROPERTIES']['PLACE_ADMIN_PHONES']['CODE'] ?>" type="text" class="input js-admin-phone"
                                   value="<?= $arResult['PLACE']['PROPERTIES']['PLACE_ADMIN_PHONES']['VALUE'] ?>">
                        </div>
                        <div class="input-wrapper">
                            <span>Whatsapp администратора</span>
                            <input name="<?= $arResult['PLACE']['PROPERTIES']['PLACE_ADMIN_WHATSAPP']['CODE'] ?>" type="text" class="input js-admin-wa"
                                   value="<?= $arResult['PLACE']['PROPERTIES']['PLACE_ADMIN_WHATSAPP']['VALUE'] ?>">
                        </div>
                        <div class="input-wrapper">
                            <span>Телефон после полуночи</span>
                            <input name="<?= $arResult['PLACE']['PROPERTIES']['PLACE_MIDNIGHT_PHONE']['CODE'] ?>" type="text" class="input js-midnight-email"
                                   value="<?= $arResult['PLACE']['PROPERTIES']['PLACE_MIDNIGHT_PHONE']['VALUE'] ?>">
                        </div>
                        <div class="input-wrapper">
                            <span>Телефон доставщика</span>
                            <input name="<?= $arResult['PLACE']['PROPERTIES']['PLACE_COURIER_PHONE']['CODE'] ?>" type="text" class="input js-courier-phone"
                                   value="<?= $arResult['PLACE']['PROPERTIES']['PLACE_COURIER_PHONE']['VALUE'] ?>">
                        </div>
                    </div>
                </div>
                <div class="dropdown-link">
                    Часы работы (<a href="#" data-id="work-time">раскрыть</a>)
                </div>
                <div id="work-time" class="hidden-block">
                    <? foreach ($arResult['PLACE']['WEEKLY_SCHEDULE'] as $key => $day) :?>
                        <div class="input-wrapper js-week-day">
                            <div class="input-wrapper__top flex">
                                <span><?=$day['DESCRIPTION']?></span>
                                <div class="checkbox">
                                    <input class="js-not-work" type="checkbox" data-val='day' id="day<?= $key ?>" <? if ($day['VALUE'] == 'N') echo ' checked'?>>
                                    <label for="day<?= $key ?>">Не работает</label>
                                </div>
                            </div>
                            <input name="<?= $arResult['PLACE']['PROPERTIES']['PLACE_WORK_TIME']['CODE'] . "[" .$key . "]"  ?>"
                                   type="text"
                                   class="input js-time-work"
                                   value="<?= $day['VALUE'] == 'N' ? 'Не работает' : $day['VALUE'] ?>"
                                   placeholder="08:00-20:00">
                        </div>
                    <? endforeach; ?>
                </div>
                <div class="input-wrapper">
                    <div class="dropdown-link">
                        Оплата (<a href="#" data-id="payment">раскрыть</a>)
                    </div>
                    <div id="payment" class="hidden-block">
                        <div class="checkbox">
                            <input type="checkbox" class='js-payment-cash' id="<?= $arResult['PLACE']['PROPERTIES']['PLACE_CASH']['CODE'] ?>"<? if ($arResult['PLACE']['PROPERTIES']['PLACE_CASH']['VALUE']) echo ' checked' ?>>
                            <label for="<?= $arResult['PLACE']['PROPERTIES']['PLACE_CASH']['CODE'] ?>">Наличными</label>
                        </div>
                        <div class="checkbox">
                            <input type="checkbox" class='js-payment-courier' id="<?= $arResult['PLACE']['PROPERTIES']['PLACE_COURIER_CARD']['CODE'] ?>"<? if ($arResult['PLACE']['PROPERTIES']['PLACE_COURIER_CARD']['VALUE']) echo ' checked' ?>>
                            <label for="<?= $arResult['PLACE']['PROPERTIES']['PLACE_COURIER_CARD']['CODE'] ?>">Курьеру картой</label>
                        </div>
                        <div class="checkbox">
                            <input type="checkbox" class='js-payment-sber' id="<?= $arResult['PLACE']['PROPERTIES']['PLACE_SBER_ONLINE']['CODE'] ?>"<? if ($arResult['PLACE']['PROPERTIES']['PLACE_SBER_ONLINE']['VALUE']) echo ' checked' ?>>
                            <label for="<?= $arResult['PLACE']['PROPERTIES']['PLACE_SBER_ONLINE']['CODE'] ?>">Сбербанк онлнайн</label>
                        </div>
                        <div class="checkbox">
                            <input type="checkbox" class='js-payment-acquiring' id="<?= $arResult['PLACE']['PROPERTIES']['PLACE_ACQUIRING']['CODE'] ?>"<? if ($arResult['PLACE']['PROPERTIES']['PLACE_ACQUIRING']['VALUE']) echo ' checked' ?>>
                            <label for="<?= $arResult['PLACE']['PROPERTIES']['PLACE_ACQUIRING']['CODE'] ?>">Эквайринг</label>
                        </div>
                    </div>
                </div>
                <div class="input-wrapper">
                    <div class="dropdown-link">
                        Услуги (<a href="#" data-id="services">раскрыть</a>)
                    </div>
                    <div id="services" class="hidden-block">
                        <div class="checkbox">
                            <input type="checkbox" class='js-service-delivery' id="<?= $arResult['PLACE']['PROPERTIES']['PLACE_DELIVERY']['CODE'] ?>"<? if ($arResult['PLACE']['PROPERTIES']['PLACE_DELIVERY']['VALUE']) echo ' checked' ?>>
                            <label for="<?= $arResult['PLACE']['PROPERTIES']['PLACE_DELIVERY']['CODE'] ?>">Доставка</label>
                        </div>
                        <div class="checkbox">
                            <input type="checkbox" class='js-service-takeaway' id="<?= $arResult['PLACE']['PROPERTIES']['PLACE_TAKEAWAY']['CODE'] ?>"<? if ($arResult['PLACE']['PROPERTIES']['PLACE_TAKEAWAY']['VALUE']) echo ' checked' ?>>
                            <label for="<?= $arResult['PLACE']['PROPERTIES']['PLACE_TAKEAWAY']['CODE'] ?>">На вынос</label>
                        </div>
                        <div class="checkbox">
                            <input type="checkbox" class='js-service-reservation' id="<?= $arResult['PLACE']['PROPERTIES']['PLACE_RESERVATION']['CODE'] ?>"<? if ($arResult['PLACE']['PROPERTIES']['PLACE_RESERVATION']['VALUE']) echo ' checked' ?>>
                            <label for="<?= $arResult['PLACE']['PROPERTIES']['PLACE_RESERVATION']['CODE'] ?>">Бронирование</label>
                        </div>
                    </div>
                </div>
                <div class="input-wrapper">
                    <div class="dropdown-link">
                        Типы блюд (Теги) (<a href="#" data-id="cuisines">раскрыть</a>)
                    </div>
                    <div id="cuisines" class="hidden-block">
                        <? for ($i = 0; $i < 5; $i++): ?>
                            <span><label for="TYPES_OF_DISHES[<?= $i ?>]">Тег <?= $i + 1 ?></label></span>
                            <select class="input" name="TYPES_OF_DISHES[<?= $i ?>]" id="TYPES_OF_DISHES[<?= $i ?>]">
                                <option style="color: #000" value="">Не задано</option>
                                <? foreach ($arResult['ALL_CATEGORIES'] as $category): ?>
                                    <option style="color: #000" <? if ($category['ID'] == $arResult['PLACE']['PROPERTIES']['TYPES_OF_DISHES']['VALUE'][$i]) echo ' selected'?> value="<?= $category['ID'] ?>"><?= $category['UF_HTML_ICON'] ?> <?= $category['NAME'] ?></option>
                                <? endforeach; ?>
                            </select>
                        <? endfor; ?>
                    </div>
                </div>
                <div class="input-wrapper">
                    <span>Доп. информация</span>
                    <textarea name="DETAIL_TEXT" class="input js-addition-info"><?= $arResult['PLACE']['DETAIL_TEXT'] ?></textarea>
                </div>
            </div>
            <div class="btn-container">
                <input type="button" class="btn-orange btn--full js-update-place" data-action="updatePlace" data-place-id="<?=$arResult['PLACE']['ID'] ?>" value="Сохранить">
            </div>
        </form>
    </aside>
    <div class="content__body flex">
        <div class="category-block">
            <?if($arResult['PLACE']['PROPERTIES']['PICKUP']['VALUE']){?>
            <!-- <div class="discount">
                <span>Скидка за самовывоз</span>
                <?$percent = $arResult['PLACE']['PROPERTIES']['DISCOUNT_PICKUP']['VALUE'] ?:0; ?>
                <input type="number" value="<?=$percent?>" min='0' max='100' id="discount_percent">
                <button class="btn-orange" id="discount_save">Сохранить</button>
            </div> -->
            <?}?>
            <h2>Категории</h2>
            <? if (false) : ?>
                <a href="#" class="add-new js-btn" data-id="add-new-cat">
                    Добавить новую категорию +
                </a>
            <? endif; ?>
            <? if (CUserHelper::getInstance()->isUserAdmin() || CUserHelper::getInstance()->isUserPlaceAdmin()) : ?>
                <a href="#" class="add-new js-btn" data-id="add-new-product">
                    Добавить новое блюдо +
                </a>
            <? endif; ?>
            <? if ($arResult['CATEGORIES']): ?>
                <? foreach ($arResult['CATEGORIES'] as $category) : ?>
                    <? $activeElements = count($arResult['DISHES'][$category['ID']]); ?>
                    <?
                        // @todo не реализовано
                        $countDiscount = COrder::DiscountPickupCount($category['ID']);
                        if($countDiscount == $activeElements && $activeElements > 0) {
                            $discount = 'all';
                        } elseif ($countDiscount > 0) {
                            $discount = 'part';
                        } else {
                            $discount = 'no';
                        }
                    ?>
                    <div class="category_item_block">
                        <a href="?section=<?= $category['ID'] ?>" class="category-block__item">
                            <? if (CUserHelper::getInstance()->isUserAdmin() || $arResult['PROPERTIES']['COMPANY_USER']['VALUE'] == $USER->GetID()) { ?>
                                [<?= $category['SORT'] ?>]<? } ?> <?= $category['NAME'] ?> (<?= $activeElements ?>)
                        </a>
                        <? /* if (CUserHelper::getInstance()->isUserAdmin() || $arResult['PROPERTIES']['COMPANY_USER']['VALUE'] == $USER->GetID()) : ?>
                            <a href="#" class='orange js-btn' data-id="update-category" data-countDiscount="<?=$countDiscount?>" data-discount="<?=$discount?>" data-sort-cuisine="<?=$category['SORT']?>" data-name-cuisine="<?=$category['NAME']?>" data-id-cuisine="<?=$category['ID']?>" style="font-size: 1.4rem; font-weight: 600;">
                                <i style="margin-left: 10px;" class="fa fa-pencil" aria-hidden="true"></i>
                            </a>
                            <a href="/?section=<?= $category['ID'] ?>&deleteSection=Y" onclick='return confirm("Вы уверены, что хотите удалить категорию?")' class='orange'  style="font-size: 1.4rem; font-weight: 600;">
                                <i class="fa fa-trash" style="margin-left: 10px;" aria-hidden="true"></i>
                            </a>
                        <? endif; */?>
                    </div>
                <? endforeach; ?>
            <? else: ?>
                <span>Список блюд пуст!</span>
            <? endif; ?>
            <? if (!empty($arResult['DISHES_NON_ACTIVE'])) : ?>
                <div class="category_item_block">
                    <a href="?section=stop" class="category-block__item"> <i class="fa fa-eye-slash" style="display: inline-block; margin-right: .4em;" aria-hidden="true"></i>
                        Стоп-лист (<?= count($arResult['DISHES_NON_ACTIVE']) ?>)
                    </a>
                </div>
            <? endif; ?>
        </div>

        <div class="dish-block">
            <? if (!empty($arResult['SECTION'])) : ?>
                <h2>
                    Блюда в категории <span class="orange" data-id="upd-new-cat">«<?= $arResult['SECTION']['NAME'] ?>»</span>
                </h2>
            <? endif; ?>

            <? if ($arParams['section'] && $arParams['section'] !== 'stop'): ?>
            <ul class="dish-list flex flex--wrap">
                <? foreach ($arResult['SECTION_ACTIVE_DISHES'] as $dish) : ?>
                    <li>
                        <div class="dish__item flex js-btn js-update-dish" data-prid='<?= $dish['ID'] ?>'
                             data-id="edit-product">
                            <div class="dish__img">
                                <img src="<?= CFile::GetPath($dish['DETAIL_PICTURE']) ?>" alt="<?= $dish['NAME'] ?>">
                            </div>
                            <div class="dish__data flex flex--between">
                                <div class="dish__descr">
                                    <h4><?= $dish['NAME'] ?></h4>
                                    <p>
                                        <?= $dish['DETAIL_TEXT'] ?>
                                    </p>
                                    <? if (!empty($dish['BASIS']) || $dish['ADDONS']) : ?>
                                        <span>+ Опции</span>
                                    <? endif; ?>
                                </div>

                                <div class="dish__option">
                                    <div class="price <?= empty($dish['OLD_PRICE']) ?: 'orange'; ?>">
                                        <?= $dish['CATALOG_PRICE_1'] ?>
                                    </div>
                                    <? if (!empty($dish['OLD_PRICE'])): ?>
                                        <div class="price old">
                                            <?= $dish['OLD_PRICE'] ?>
                                        </div>
                                    <? endif; ?>
                                    <div class="weight">
                                        <?= $dish['CATALOG_WEIGHT'] ?> <?= $dish['PROPERTIES']['DISH_BY_UNITS']['VALUE'] ? $dish['PROPERTIES']['DISH_BY_UNITS']['VALUE'] : ' гр.' ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                <? endforeach; ?>
            </ul>
            <? endif; ?>
            <? if (!empty($arResult['DISHES_NON_ACTIVE']) && $arParams['section'] == 'stop') : ?>
                <h2>
                    Блюда в Стоп-листе <p style="font-family: Open Sans SemiBold;
font-size: 14px;
line-height: 19px;
text-align: center;
color: #A6A6A6;">Блюда в данной категории не показываются пользователям</p>
                </h2>
                <ul class="dish-list flex flex--wrap">
                <? foreach ($arResult['DISHES_NON_ACTIVE'] as $dish) : ?>
                    <li>
                        <div class="dish__item flex js-btn js-update-dish" data-prid='<?= $dish['ID'] ?>'
                             data-id="edit-product">
                            <div class="dish__img">
                                <img src="<?= CFile::GetPath($dish['DETAIL_PICTURE']) ?>" alt="<?= $dish['NAME'] ?>">
                            </div>
                            <div class="dish__data flex flex--between">
                                <div class="dish__descr">
                                    <h4><?= $dish['NAME'] ?></h4>
                                    <p>
                                        <?= $dish['DETAIL_TEXT'] ?>
                                    </p>
                                    <? if (!empty($dish['BASIS']) || $dish['ADDONS']) : ?>
                                        <span>+ Опции</span>
                                    <? endif; ?>
                                </div>

                                <div class="dish__option">
                                    <div class="price">
                                        <?= $dish['CATALOG_PRICE_1'] ?>
                                    </div>
                                    <div class="weight">
                                        <?= $dish['CATALOG_WEIGHT'] ?> <?= $dish['MEASURE_NAME'] ? $dish['MEASURE_NAME'] : ' гр.' ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                <? endforeach; ?>
            </ul>
        <? endif; ?>
        </div>
    </div>
</div>

<div class="popup" id="add-new-cat">
    <form method="post" id="add_cat">
        <div class="new-member__content">
            <h2>Добавить категорию</h2>

            <div class="input-wrapper">
                <span>Категория</span>
                <input name="NEW_CAT_NAME" type="text" class="input" required>
            </div>

            <div class="input-wrapper">
                <span>Сортировка</span>
                <input name="SORT" type="text" class="input" required>
            </div>

            <div class="btn-row flex flex--between">
                <button class="btn-orange" id="submitAddCat" type="button">Добавить</button>
                <a href="" class="btn-black" style="margin-left: 10px;" >Отмена</a>
            </div>
        </div>
    </form>
</div>

<div class="popup" id="update-category">
    <form method="get" id="update-cat">
        <div class="new-member__content">
            <h2>Изменить категорию</h2>
            <input name="CAT_ID_UPD" type="hidden" value="<?= CDishes::getInstance()->cuisineSection['ID'] ?>" class="input"  required>
            <div class="input-wrapper">
                <span>Категория</span>
                <input name="CAT_NAME_UPD" type="text" class="input" value="<?= CDishes::getInstance()->cuisineSection['NAME'] ?>"  required>
            </div>
            <div class="input-wrapper">
                <span>Сортировка</span>
                <input name="SORT" type="text" value="<?= CDishes::getInstance()->cuisineSection['SORT'] ?>" class="input"  required>
            </div>

            <div class="checkbox">
                <input name="pickup" value="Y" checked="checked" type="checkbox" id="pickup">
                <label for="pickup">Скидка за самовывоз</label>
            </div>

            <div class="btn-row flex flex--between">
                <button class="btn-orange" type="button" id="update_submit">Изменить</button>
                <a href="?section=<?= $arParams['section'] ?>"  class="btn-black" style="margin-left: 10px;" >Отмена</a>
            </div>
        </div>
    </form>
</div>
<div class="popup" id="add-new-product">
    <form method="post" class="js-add-dish-form">
        <div class="add-new__img">
            <img class="addimg2" src="/local/templates/crm/img/empty-photo.png" alt="">
            <div class="file file--orange">
                <input onclick="uploadImg(); return false;" type="button" id="file1">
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
                    <textarea name="description" type="text" placeholder="Список ингредиентов или описание блюда" autocomplete="off"></textarea>
                </div>
            </div>
        </div>
        <div class="popup-product__composition">
            <div class="edit-container">
                <div class="edit-field js-focus-sender">
                    <span style="margin: 40px 0;
                font-weight: 600;
                font-size: 14px;
                line-height: 19px;
                color: #A6A6A6;">Категория:
                        <label>
                            <select class="selector js-focus-receiver" name="category">
                            <? foreach ($arResult['ALL_CATEGORIES'] as $category): ?>
                                <option value="<?= $category['ID'] ?>"><?= $category['NAME'] ?></option>
                            <? endforeach; ?>
                            </select>
                        v</label>
                    </span>
                </div>
            </div>
        </div>
        <div class="popup-product__title">
            <div class="edit-container">
                <div class="edit-field edit-element">
                    <input name="rating" type="number" min="0" maxlength="3" placeholder="Рейтинг (не обязательно, 0 - 100)">
                </div>
            </div>
        </div>
        <div class="popup-product__options flex flex--between">
            <div class="edit-container">
                <div class="edit-field js-focus-sender">
                    <div class="weight edit-element">
                        <input maxlength='12' class="js-focus-receiver" name="weight" type="text" value="">
                    </div>
                </div>
            </div>
            <div class="edit-container">
                <div class="edit-container">
                    <div class="edit-field js-focus-sender">
                        <div class="weight edit-element">
                            <label for="selectMeasure"></label>
                            <select name="measure" id="selectMeasure" class="measure">
                                <option value="0">гр.</option>
                                <? foreach ($arResult['MEASURE_TYPES'] as $measureType): ?>
                                    <option value="<?= $measureType['ID'] ?>"><?= $measureType['VALUE'] ?></option>
                                <? endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="edit-container">
                <div class="edit-field js-focus-sender">
                    <div class="price edit-element">
                        <input class="js-focus-receiver" maxlength='5' name="price" required type="text" value="">
                    </div>
                </div>
            </div>
            <button class="btn-orange js-add-dish" type="submit">Готово</button>
        </div>
        <input type="hidden" name="action" value="add"/>
        <div class="addimg" style="display: none;">
            <? $APPLICATION->IncludeComponent("bitrix:main.file.input", "drag_n_drop",
                [
                    "INPUT_NAME" => "DISH_PICTURE",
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