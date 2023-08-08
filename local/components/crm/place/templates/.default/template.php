<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * Bitrix vars
 * @global CMain $APPLICATION
 * @global CUser $USER
 * @var array $arParams
 * @var array $arResult
 * @param CBitrixComponentTemplate $this
 */
$week = array('Пн.', 'Вт.', 'Ср.', 'Чт.', 'Пт.', 'Сб.', 'Вс.');
?>

<? if (!empty($arResult['NOTICE'] && is_array($arResult['NOTICE']))) : ?>
    <div id="overlay" style="display: block;"></div>
    <div class="popup active">
            <i style="float: right; right: 0.9em; top: 1em; position: fixed;" class="fa fa-times close"
               aria-hidden="true"></i>
        <div style="color: <?= $arResult['NOTICE']['COLOR'] ?>; font-size: medium;"><?= $arResult['NOTICE']['TEXT'] ?></div>
    </div>
<? endif; ?>

<div class="PLACE content flex">
    <aside class="aside flex">
        <form method="post" action="#" id="form_rest_upd">
            <div class="aside__content">
                <h2 class="title">Информация</h2>
                <div class="input-wrapper">
                    <span>Номер телефона</span>
                    <input name="<?= $arResult['PLACE']['PROPERTIES']['PLACE_ADMIN_PHONES']['CODE'] ?>" type="text" class="input"
                           value="<?= $arResult['PLACE']['PROPERTIES']['PLACE_ADMIN_PHONES']['VALUE'] ?>">
                </div>
                <div class="input-wrapper">
                    <!--<span>Минимальный заказ(руб.)</span>
								<input name="<?= $arResult['PLACE']['PROPERTIES']['PRICE_FROM']['CODE'] ?>" type="text" class="input" value="<?= $arResult['PROPERTIES']['PRICE_FROM']['VALUE'] ?>">-->
                </div>
                <div class="input-wrapper">
                    <span>Время приготовления (мин.)</span>
                    <input name="<?= $arResult['PLACE']['PROPERTIES']['COOKING_TIME']['CODE'] ?>" type="text" class="input"
                           value="<?= $arResult['PLACE']['PROPERTIES']['COOKING_TIME']['VALUE'] ?>">
                </div>
                <div class="input-wrapper">
                    <span>Время доставки</span>
                    <input name="<?= $arResult['PLACE']['PROPERTIES']['PLACE_DELIVERY_TIME']['CODE'] ?>" type="text" class="input"
                        value="<?= $arResult['PLACE']['PROPERTIES']['PLACE_DELIVERY_TIME']['VALUE'] ?>">
                </div>
                <?if($arResult['PLACE']['PROPERTIES']['PICKUP']['VALUE']){?>
                    <div class="input-wrapper">
                        <span>Скидка за самовывоз</span>
                        <input name="<?= $arResult['PLACE']['PROPERTIES']['DISCOUNT_PICKUP']['CODE'] ?>" type="text" class="input"
                            value="<?= $arResult['PLACE']['PROPERTIES']['DISCOUNT_PICKUP']['VALUE'] ?>">
                    </div>
                <?}?>
                <div class="input-wrapper">
                    <span>Бонусный процент (в приложении)</span>
                    <input name="<?= $arResult['PLACE']['PROPERTIES']['BONUS_PERCENT']['CODE'] ?>" type="text" class="input"
                        value="<?= $arResult['PLACE']['PROPERTIES']['BONUS_PERCENT']['VALUE'] ?>">
                </div>
                <!-- BONUS_PERCENT -->
                <div class="dropdown-link">
                    Часы работы (<a href="#" data-id="work-time">раскрыть</a>)
                </div>

                <div id="work-time" class="hidden-block">
                    <? foreach ($arResult['WEEKLY_SHEDULE'] as $key => $day) :?>
                        <div class="input-wrapper">
                            <div class="input-wrapper__top flex">
                                <span><?=$week[$key]?></span>
                                <div class="checkbox">
                                    <input type="checkbox" data-val='day' id="day<?= $key ?>">
                                    <label for="day<?= $key ?>">Не работает</label>
                                </div>
                            </div>
                            <input name="<?= $arResult['PLACE']['PROPERTIES']['TIME_START_END']['CODE'] . "[" .$key . "]"  ?>"
                                   type="text"
                                   class="input time_work"
                                   value="<?= empty($arResult['PLACE']['PROPERTIES']['TIME_START_END']['VALUE'][$key]) ? '00:00 00:00' : $arResult['PLACE']['PROPERTIES']['TIME_START_END']['VALUE'][$key]; ?>"
                                   placeholder="<?= $day['TIME_PLACEHOLDER'] ?>">
                        </div>
                    <? endforeach; ?>
                </div>
                <div class="input-wrapper">
                    <span>Доп. информация</span>
                    <textarea name="PREVIEW_TEXT" class="input"><?= $arResult['PREVIEW_TEXT'] ?></textarea>
                </div>

                <div class="dropdown-link">
                    Кухни (<a href="#" data-id="cuisine">раскрыть</a>)
                </div>

                <div class="cuisine hidden-block" id="cuisine">
                    <? $i = 1; ?>
                    <fieldset name="">
                    <? foreach ($arResult['TYPES_OF_DISHES'] as $k => $type) : ?>
                        <div class="checkbox">
                            <input name="<?= $k ?>" value='<?= $type['ID'] ?>'
                                   <? if (in_array($type['VALUE'], $arResult['PLACE']['PROPERTIES']['TYPES_OF_DISHES']['VALUE'])){
                                   ?>checked="checked"<? } ?> type="checkbox" id="check<?= $i ?>">
                            <label for="check<?= $i ?>"><?= $type['VALUE'] ?></label>
                        </div>
                        <? $i++; ?>
                    <? endforeach; ?>
                    </fieldset>
                </div>
            </div>
            <div class="btn-container">
                <input type="hidden" name="rest" value="<?=$arResult['PLACE']['ID'] ?>"/>
                <input type="hidden" name="action" value="upd_rest"/>
                <input type="button" class="btn-orange btn--full" id="rest_upd" value="Сохранить">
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
            <? if (CUserHelper::getInstance()->isUserPlaceAdmin() || $arResult['PLACE']['PROPERTIES']['COMPANY_USER']['VALUE'] == $USER->GetID()) : ?>
                <a href="#" class="add-new js-btn" data-id="add-new-cat">
                    Добавить новую категорию +
                </a>
            <? endif; ?>
            <? foreach ($arResult['CATEGORIES'] as $category) : ?>
                <? $activeElements = CIBlockSection::GetSectionElementsCount($category['ID'], Array("CNT_ACTIVE" => "Y", 'PROPERTY' => ['DISH_PLACE' => $arResult['PLACE']])); ?>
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
                        <? if (CUserHelper::getInstance()->isUserPlaceAdmin() || $arResult['PROPERTIES']['COMPANY_USER']['VALUE'] == $USER->GetID()) { ?>
                            [<?= $category['SORT'] ?>]<? } ?> <?= $category['NAME'] ?> (<?= $activeElements ?>)
                    </a>
                    <? if (CUserHelper::getInstance()->isUserPlaceAdmin() || $arResult['PROPERTIES']['COMPANY_USER']['VALUE'] == $USER->GetID()) : ?>
                        <a href="#" class='orange js-btn' data-id="update-category" data-countDiscount="<?=$countDiscount?>" data-discount="<?=$discount?>" data-sort-cuisine="<?=$category['SORT']?>" data-name-cuisine="<?=$category['NAME']?>" data-id-cuisine="<?=$category['ID']?>" style="font-size: 1.4rem; font-weight: 600;">
                            <i style="margin-left: 10px;" class="fa fa-pencil" aria-hidden="true"></i>
                        </a> 
                        <a href="/?section=<?= $category['ID'] ?>&deleteSection=Y" onclick='return confirm("Вы уверены, что хотите удалить категорию?")' class='orange'  style="font-size: 1.4rem; font-weight: 600;">
                            <i class="fa fa-trash" style="margin-left: 10px;" aria-hidden="true"></i>
                        </a>
                    <? endif; ?>
                </div>
            <? endforeach; ?>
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

                <a href="#" class="add-new js-btn" data-id="add-new-product">
                    Добавить новое блюдо +
                </a>
            <? endif; ?>

            <? if (!empty($arResult['DISHES_NON_ACTIVE'])) : ?>
                <h2>
                    Блюда в Стоп-листе <p style="font-family: Open Sans SemiBold;
font-size: 14px;
line-height: 19px;
text-align: center; 
color: #A6A6A6;">Блюда в данной категории не показываются пользователям</p>
                </h2>
            <? endif; ?>

            <? if ($arParams['section']): ?>
            <ul class="dish-list flex flex--wrap">
                <? foreach ($arResult['DISHES'] as $dish) : ?>
                    <? if ($dish['ACTIVE'] == 'N') continue; ?>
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
                                        <?= $dish['CATALOG_WEIGHT'] ?> <?= $dish['MEASURE_NAME'] ? $dish['MEASURE_NAME'] : ' гр.' ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                <? endforeach; ?>

                <? foreach ($arResult['DISHES_NON_ACTIVE'] as $dish) : ?>
                    <? if ($dish['ACTIVE'] == 'Y') continue; ?>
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
<script>
    const url = "/ajax/crm/PLACE.php";
    const discount = document.getElementById('discount_save');
    const percent = document.getElementById('discount_percent');
    const updates = document.querySelectorAll('[data-id="update-category"]');
    const formUpdates = document.getElementById('update-cat');
    const submitUpdate = document.getElementById('update_submit');
    const submitAddCat = document.getElementById('submitAddCat');
    const updateRest = document.getElementById('rest_upd');
    // discount.addEventListener('click', (e) => {
    //     const data = {};
    //     data.type = 'discount';
    //     data.percent = percent.value;
    //     data.PLACE = <?=$arResult['PLACE']['ID']?>;
    //     request(data, url);
    // });

    formUpdates.elements['pickup'].addEventListener('click', (e) => {
        if (e.target.checked) {
            formUpdates.elements['pickup'].classList.add('all');
        } else {
            formUpdates.elements['pickup'].classList.remove('all', 'part', 'no');
        }
    });

    updates.forEach(update => {
        update.addEventListener('click', (e) => {
            formUpdates.elements['CAT_ID_UPD'].value = update.getAttribute('data-id-cuisine');
            formUpdates.elements['CAT_NAME_UPD'].value = update.getAttribute('data-name-cuisine');
            formUpdates.elements['SORT'].value = update.getAttribute('data-sort-cuisine');
            formUpdates.elements['pickup'].classList.remove('all', 'part', 'no');
            formUpdates.elements['pickup'].classList.add(update.getAttribute('data-discount'));
            if(update.getAttribute('data-discount') === 'no') {
                formUpdates.elements['pickup'].checked = false;
            } else {
                formUpdates.elements['pickup'].checked = true;
            }
        });
    });

    submitUpdate.addEventListener('click', (e) => {
        const form = submitUpdate.closest('form');
        const data = {};
        data.type = 'update_sec';
        data.name = form.elements['CAT_NAME_UPD'].value;
        data.sort = form.elements['SORT'].value;
        data.id = form.elements['CAT_ID_UPD'].value;
        data.pickup = form.elements['pickup'].checked ? 'Y' : 'N';        
        request(data, url);
    });

    submitAddCat.addEventListener('click', (e) => {
        const form = submitAddCat.closest('form');
        const data = {};
        data.type = 'add_sec';
        data.section_id = <?= CDishes::getInstance()->cuisineSection['ID'] ?>;
        data.name = form.elements['NEW_CAT_NAME'].value;
        data.sort = form.elements['SORT'].value;
        request(data, url);
    });

    updateRest.addEventListener('click', (e) =>  {
        e.preventDefault();
        const form = document.getElementById('form_rest_upd');
        const fieldset = form.querySelector('fieldset');
        const types = fieldset.querySelectorAll('input[type=checkbox]:checked');
        
        data = {
            'TYPES_OF_DISHES': {}
        };
        [...types].forEach(type => {            
            data['TYPES_OF_DISHES'][type.name] = type.value;
        });
        
        [...form.elements].forEach(element => {
            data[element.name] = element.value;
        });
        const weekly = []
        for (let i = 0; i < 7; i++) {
            weekly.push(form.elements[`TIME_START_END[${i}]`].value);
        }
        data['TIME_START_END'] = weekly;
        request(data, url)
    });
    
</script>