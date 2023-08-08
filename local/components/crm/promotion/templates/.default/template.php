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
    <div class="promo_add"><button class="btn-orange" id="promo_add" type="button">Добавить акцию</button></div>
    <div class="promo_list">
        <? foreach ($arResult['PROMOS'] as $promo) :?>
            <div class="promo_card"
                 data-type="<?=$promo['PROPERTIES']['BANNER_TYPE']['VALUE_XML_ID']?>"
                 data-result="<?=$promo['PROPERTIES']['PROMOTION_RESULT']['VALUE']?>"
                 data-sum="<?=$promo['PROPERTIES']['PROMOTION_PRICE']["VALUE"]?>"
                 data-section="<?=$promo['SECTION_ID']?>"
                 data-present="<?=$promo['PROMOTION_PRESENT']['VALUE']?>"
                 data-discount="<?=$promo['PROMOTION_DISCOUNT']['VALUE']?>"
                 data-img="<?=$promo['DETAIL_PICTURE']['VALUE']?>"
            >
                <div class="titles">
                    <h3><?=$promo['NAME']?></h3>
                    <h5><?=$promo['PROMOTION_TYPE']['VALUE']?></h5>
                </div>
                <div class="imgContainer">
                    <?if(CFile::GetPath($promo['DETAIL_PICTURE'])){?>
                        <img class="promo_img" src="<?=CFile::GetPath($promo['DETAIL_PICTURE'])?>" alt="promo">
                    <?}?>
                </div>
                <ul>
                    <?if ($promo['PROMOTION_TYPE']['VALUE_XML_ID'] == 'sale'):?>
                        <li>Сумма для скидки: <?=$promo['PROMOTION_PRICE']['VALUE']?> р.</li>
                    <? elseif ($promo['PROMOTION_TYPE']['VALUE_XML_ID'] == 'dishForAmount'): ?>
                        <li>Сумма для подарка: <?=$promo['PROMOTION_PRICE']['VALUE']?> р.</li>
                    <? else: ?>
                        <?foreach($promo['DECODE'] as $key => $value): ?>
                            <li><?=$value['NAME']?></li>
                        <?endforeach;?>
                    <? endif; ?>
                </ul>
                <div class="sum">
                    <? if ($promo["PROMOTION_TYPE"]["VALUE_XML_ID"] == 'dishForAmount' || $promo["PROMOTION_TYPE"]["VALUE_XML_ID"] == 'dishForDish') {?>
                        <sum>Подарок: <span><?=$promo["PROPERTY_PROMOTION_PRESENT_NAME"]?></span></sum>
                    <?} else if ($promo["PROMOTION_TYPE"]["VALUE_XML_ID"] == 'sale' || $promo["PROMOTION_DISCOUNT"]["VALUE"]){?>
                        <sum>Скидка: <span><?=$promo["PROMOTION_DISCOUNT"]["VALUE"]?>%</span></sum>
                    <?} else if ($promo["PROMOTION_PRICE"]["VALUE"]) {?>
                        <sum>Сумма: <span><?=$promo["PROMOTION_PRICE"]["VALUE"]?> р.</span></sum>
                    <?}?>
                    <div class="buttons">
                        <div class="errors"></div>
                        <button class="btn-orange update" data-id="<?=$promo['ID']?>"> Изменить</button>
                        <button class="btn-orange delete" data-id="<?=$promo['ID']?>"> Удалить</button>
                    </div>
                </div>
            </div>
        <? endforeach; ?>
    </div>
    <!-- Добавление новой акции -->
    <div class="promo_popup" id="promo_popup">
        <div class="promo_new">
            <h3>Добавление акции</h3>
            <div id="close"></div>
            <form action="#" method="POST" id="new">
                <input type="hidden" value="<?=$promo['SECTION_ID']?>" name="section" >
                <input type="hidden" value="false" name="update" >
                <label>Название акции<input type="text" required name="name"></label>
                <div class='imgInput'>
                    <input onclick="uplp(this); return false;" class="addImg" type="button" value="Добавить изображение">
                    <div class="img_name"></div>
                    <span class="error-text"></span>

                    <div class="addimgpromo" style="display: none;">
                        <? $Res = $APPLICATION->IncludeComponent("bitrix:main.file.input", "drag_n_drop",
                            [
                                "INPUT_NAME" => "addimgpromo",
                                "MULTIPLE" => "N",
                                "MODULE_ID" => "main",
                                "MAX_FILE_SIZE" => "",
                                "ALLOW_UPLOAD" => "I",
                                "ALLOW_UPLOAD_EXT" => ""
                            ],
                            false
                        ); ?>
                    </div>
                </div>
                <label>
                    Выберите тип акции
                    <select name="type">
                        <?
                        foreach ($arResult['PROMO_TYPES'] as $key => $type) {
                            ?>
                            <option value="<?=$type['xml_id']?>" data-type-id="<?=$type['id']?>"><?=$type['name']?></option>
                            <?
                        }
                        ?>
                    </select>
                </label>
                <div id="promoBody"></div>
                <button type="submit">Создать акцию</button>
            </form>
        </div>
    </div>

    <!-- Шаблон для акции "Промонабор" -->
    <div class="promoType promoSet">
        <div class="selects">
            <label>
                Выберите блюдо или весь раздел
                <select name="select">
                    <?foreach ($arParams as $key => $section) {
                        ?><option value="s_<?=$section["ID"]?>" style="font-weight: bold"><?=$section["NAME"]?></option><?
                        foreach ($section["DISHES"] as $dish) {
                            ?><option value="e_<?=$dish["ID"]?>" style="padding-left: 10px">&nbsp;&nbsp;<?=$dish["NAME"]?></option><?
                        }
                    }?>
                </select>
            </label>

            <div id="logic">
                И
            </div>
            <label>
                Выберите блюдо или весь раздел
                <select name="select">
                    <?foreach ($section_rest as $key => $section) {
                        ?><option value="s_<?=$section["ID"]?>" style="font-weight: bold"><?=$section["NAME"]?></option><?
                        foreach ($section["DISHES"] as $dish) {
                            ?><option value="e_<?=$dish["ID"]?>" style="padding-left: 10px">&nbsp;&nbsp;<?=$dish["NAME"]?></option><?
                        }
                    }?>
                </select>
            </label>
        </div>
        <button type="button" class="addString">Добавить строку</button>
        <label>
            Стоимость акции
            <input type="number" required name="sum" min="0" max="100000" placeholder="0">
        </label>
    </div>

    <!-- Шаблон для акции "Скидка за блюдо" -->
    <div class="promoType discountOnDish">
        <label>
            Выберите блюдо или весь раздел
            <select name="selectDiscountOnDish">
                <?foreach ($section_rest as $key => $section) {
                    ?><option value="s_<?=$section["ID"]?>" style="font-weight: bold"><?=$section["NAME"]?></option><?
                    foreach ($section["DISHES"] as $dish) {
                        ?><option value="e_<?=$dish["ID"]?>" style="padding-left: 10px">&nbsp;&nbsp;<?=$dish["NAME"]?></option><?
                    }
                }?>
            </select>
        </label>
        <label>
            Укажите скидку на выбранное блюдо/раздел (%)
            <input name="discount" required type="number" max="100"  placeholder="0">
        </label>
    </div>

    <!-- Шаблон для акции "Скидка за сумму" -->
    <div class="promoType discountForAmount">
        <label>
            Укажите сумму для скидки
            <input name="sum" required type="number" placeholder="0">
        </label>
        <label>
            Укажите скидку (%)
            <input name="discount" required type="number" max="100" placeholder="0">
        </label>
    </div>

    <!-- Шаблон для акции "Блюдо за сумму" -->
    <div class="promoType dishForAmount">
        <label>
            Укажите сумму для блюда в подарок
            <input name="sum" required type="number" placeholder="0">
        </label>
        <label>
            Выберите подарок
            <select name="present">
                <?foreach ($section_rest as $key => $section) {
                    foreach ($section["DISHES"] as $dish) {
                        ?><option value="e_<?=$dish["ID"]?>">&nbsp;&nbsp;<?=$dish["NAME"]?></option><?
                    }
                }?>
            </select>
        </label>
    </div>

    <!-- Шаблон для акции "Блюдо за блюдо" -->
    <div class="promoType dishForDish">
        <label>
            Выберите блюдо или весь раздел
            <select name="selectDishForDish">
                <?foreach ($section_rest as $key => $section) {
                    ?><option value="s_<?=$section["ID"]?>" style="font-weight: bold"><?=$section["NAME"]?></option><?
                    foreach ($section["DISHES"] as $dish) {
                        ?><option value="e_<?=$dish["ID"]?>" style="padding-left: 10px">&nbsp;&nbsp;<?=$dish["NAME"]?></option><?
                    }
                }?>
            </select>
        </label>
        <label>
            Выберите подарок
            <select name="present">
                <?foreach ($section_rest as $key => $section) {
                    foreach ($section["DISHES"] as $dish) {
                        ?><option value="e_<?=$dish["ID"]?>">&nbsp;&nbsp;<?=$dish["NAME"]?></option><?
                    }
                }?>
            </select>
        </label>
    </div>

    <!-- Инпут для редактирования -->
    <div class='imgInputUpdate' style="display: none;">
        <input onclick="uplpu(); return false;" class="addImg" type="button" value="Изменить изображение">
        <div class="img_name"></div>
        <span class="error-text"></span>

        <div class="updateimgpromo" style="display: none;">
            <? $Res = $APPLICATION->IncludeComponent("bitrix:main.file.input", "drag_n_drop",
                [
                    "INPUT_NAME" => "updateimgpromo",
                    "MULTIPLE" => "N",
                    "MODULE_ID" => "main",
                    "MAX_FILE_SIZE" => "",
                    "ALLOW_UPLOAD" => "F",
                    "ALLOW_UPLOAD_EXT" => "jpg, jpeg, png"
                ],
                false
            ); ?>
        </div>
    </div>

    <script>
        let img = '';

        const clearFile = () => {
            $('.files-storage-block .del-but').click();
            $('.img_name').text('')
        }

        const uplp = (e) => {
            if($('input[name="addimgpromo"]').length) {
                clearFile();
            }
            $('.addimgpromo').find('.file-selectdialog-switcher').click();

            $('.addimgpromo').find('.file-fileUploader').click();
            let pointsCount = 1;
            var interv = setInterval(function () {
                if($('.addimgpromo .error-text').text()) {
                    $('.imgInput .error-text').text($('.addimgpromo .error-text').text());
                    clearInterval(interv);
                    setTimeout(() => {
                        $('.imgInput .error-text').text('')
                    }, 3000);
                }
                if ($('input[name="addimgpromo"]').length) {
                    var pic = $('input[name="addimgpromo"]').val();
                    $.post(
                        "/ajax/get_img.php",
                        {
                            pic: pic,

                        },
                        onAjaxSuccess
                    );

                    function onAjaxSuccess(data) {
                        // Здесь мы получаем данные, отправленные сервером и выводим их на экран.
                        img = data;
                        $('.img_name').text(data);
                        $('<span>', { class: 'del-but', onclick: 'clearFile();return false'}).appendTo('.img_name');
                    }

                    clearInterval(interv);
                }
            }, 500);
        }

        const uplpu = () => {
            if($('input[name="updateimgpromo"]').length) {
                clearFile();
            }
            $('.updateimgpromo').find('.file-selectdialog-switcher').click();

            $('.updateimgpromo').find('.file-fileUploader').click();

            let pointsCount = 1;
            var interv = setInterval(function () {
                if($('.updateimgpromo .error-text').text()) {
                    $('.imgInputUpdate .error-text').text($('.updateimgpromo .error-text').text());
                    clearInterval(interv);
                    setTimeout(() => {
                        $('.imgInputUpdate .error-text').text('')
                    }, 3000);
                }
                if ($('input[name="updateimgpromo"]').length) {
                    var pic = $('input[name="updateimgpromo"]').val();
                    $.post(
                        "/ajax/get_img.php",
                        {
                            pic: pic,

                        },
                        onAjaxSuccess
                    );

                    function onAjaxSuccess(data) {
                        // Здесь мы получаем данные, отправленные сервером и выводим их на экран.
                        img = data;
                        $('.img_name').text(data);
                        $('input[name="updateimgpromo"]').attr('data-src', data);
                        $('<span>', { class: 'del-but', onclick: 'clearFile();return false'}).appendTo('.img_name');
                        $('.img_name').closest('.promo_card').find('.promo_img').remove();
                        $('.img_name').closest('.promo_card').find('.delete_img').remove();
                    }

                    clearInterval(interv);
                }
            }, 500);
        }
        window.onload = function() {
            const url = "/ajax/crm/promotion/";
            const form = document.getElementById('new');
            const logic = document.getElementById('logic');
            const addStr = document.querySelector('.addString');
            const deletes = document.getElementsByClassName('delete');
            const types = document.querySelector('select[name="type"]');
            const addPromo = document.getElementById('promo_add');
            const promoPopup = document.getElementById('promo_popup');
            const overlay = document.getElementById('overlay');
            const popupClose = document.getElementById('close');
            const updateInput = document.querySelector('input[name="update"]');
            const updates = document.getElementsByClassName('update');

            // Валидация редактирования
            const validateEdit = (card) => {
                const name = card.querySelector('[name="name"]');
                const sum = card.querySelector('[name="sum"]');
                const discount = card.querySelector('[name="discount"]');
                const regSum = /^([1-9][0-9]{0,3}|10000)$/;
                const regDiscount = /^[1-9][0-9]?$|^100$/;
                if (name.value.length < 3) {
                    return { message: 'Короткое название', validate: false};
                }
                if (sum && !regSum.test(sum.value)) {
                    return { message: 'Неправильная сумма', validate: false};
                }
                if (discount && !regDiscount.test(discount.value)) {
                    return { message: 'Неправильная скидка', validate: false};
                }
                return { message: 'Все отлично', validate: true };
            }

            // Редактирование акции
            [...updates].forEach((upd) => {
                upd.addEventListener('click', (e) => {
                    const card = upd.closest('.promo_card');
                    const type = card.dataset.type;
                    const result = card.dataset.result.split('&');
                    const price = card.dataset.sum;
                    const discount = card.dataset.discount;
                    const name = card.querySelector('h3');
                    const img = card.querySelector('.promo_img');
                    const imgContainer = card.querySelector('.imgContainer');
                    if(img) {
                        const deleteImg = document.createElement('span');
                        deleteImg.classList.add('delete_img');
                        deleteImg.addEventListener('click', (e) => {
                            $.post(
                                "/ajax/delete_img.php",
                                {
                                    pic: card.dataset.img,

                                }
                            );
                            img.remove();
                            deleteImg.remove();
                        });
                        imgContainer.append(deleteImg);
                    }


                    const updateImg = document.querySelector('.imgInputUpdate');
                    updateImg.setAttribute('style', '');
                    imgContainer.prepend(updateImg);

                    name.innerHTML = `<input type="text" required name="name" value="${name.textContent}">`;
                    upd.textContent = 'Сохранить';
                    switch (type) {
                        case 'promoSet':
                            // Изменение карточки для редактирования
                            const select = document.querySelector('select[name="select"]');
                            const sum = card.querySelector('sum');
                            let list = card.querySelectorAll('li');
                            list = [...list].filter(li => li.textContent !== 'И');
                            list.forEach((li, key) => {
                                const newSelect = select.cloneNode(select);
                                newSelect.value = result[key];
                                li.replaceWith(newSelect);
                            });
                            sum.innerHTML = `<input type="number" required name="sum" min="0" max="100000" value='${price}'>`;
                            // Сохранение новых данных
                            upd.addEventListener('click', (event) => {
                                const check = validateEdit(card)
                                if (check.validate) {
                                    const selects = card.querySelectorAll('select[name="select"]');
                                    updatePromo(card, selects, type, +upd.dataset.id);
                                } else {
                                    const error = card.querySelector('.errors');
                                    error.textContent = check.message;
                                    setTimeout(() => {
                                        error.textContent = '';
                                    }, 5000);
                                }
                            });
                            break;
                        case ('dishForDish'):
                            // Изменение карточки для редактирования
                            const selectDishForDish = document.querySelector('select[name="selectDishForDish"]');
                            const sumDishForDish = card.querySelector('sum');
                            const newSelectDishForDish = selectDishForDish.cloneNode(selectDishForDish);
                            const selectPresent = document.querySelector('select[name="present"]');
                            const li = card.querySelector('li');
                            newSelectDishForDish.value = result[0];
                            li.replaceWith(newSelectDishForDish);
                            selectPresent.value = `e_${card.dataset.present}`;
                            sumDishForDish.replaceWith(selectPresent);
                            // Сохранение новых данных
                            upd.addEventListener('click', (event) => {
                                const check = validateEdit(card)
                                if (check.validate) {
                                    const selects = card.querySelectorAll('select[name="selectDishForDish"]');
                                    updatePromo(card, selects, type, +upd.dataset.id);
                                } else {
                                    const error = card.querySelector('.errors');
                                    error.textContent = check.message;
                                    setTimeout(() => {
                                        error.textContent = '';
                                    }, 5000);
                                }
                            });
                            break;
                        case ('discountOnDish'):
                            const selectDiscountOnDish = document.querySelector('select[name="selectDiscountOnDish"]');
                            const discountOnDish = card.querySelector('sum');
                            const newSelectDiscountOnDish = selectDiscountOnDish.cloneNode(selectDiscountOnDish);
                            discountOnDish.innerHTML = `<input type="number" required name="discount" min="0" max="100" value='${discount}'>`;
                            const liDish = card.querySelector('li');
                            newSelectDiscountOnDish.value = result[0];
                            liDish.replaceWith(newSelectDiscountOnDish);
                            // Сохранение новых данных
                            upd.addEventListener('click', (event) => {
                                const check = validateEdit(card)
                                if (check.validate) {
                                    const selects = card.querySelectorAll('select[name="selectDiscountOnDish"]');
                                    updatePromo(card, selects, type, +upd.dataset.id);
                                } else {
                                    const error = card.querySelector('.errors');
                                    error.textContent = check.message;
                                    setTimeout(() => {
                                        error.textContent = '';
                                    }, 5000);
                                }
                            });
                            break;
                        case ('dishForAmount'):
                            const selectPresentDish = document.querySelector('select[name="present"]');
                            const newSelectPresentDish = selectPresentDish.cloneNode(selectPresentDish);
                            const sumDishForAmount = card.querySelector('sum');
                            const liAmount = card.querySelector('li');
                            newSelectPresentDish.value = `e_${card.dataset.present}`;
                            sumDishForAmount.replaceWith(newSelectPresentDish);
                            liAmount.innerHTML = `<input type="number" required name="sum" min="0" max="100000" value='${price}'>`;
                            // Сохранение новых данных
                            upd.addEventListener('click', (event) => {
                                const check = validateEdit(card)
                                if (check.validate) {
                                    const selects = card.querySelectorAll('select[name="present"]');
                                    updatePromo(card, selects, type, +upd.dataset.id);
                                } else {
                                    const error = card.querySelector('.errors');
                                    error.textContent = check.message;
                                    setTimeout(() => {
                                        error.textContent = '';
                                    }, 5000);
                                }
                            });
                            break;
                        case ('sale'):
                            const liAmountD = card.querySelector('li');
                            const sumDiscount = card.querySelector('sum');
                            liAmountD.innerHTML = `<input type="number" required name="sum" min="0" max="100000" value='${price}'>`;
                            sumDiscount.innerHTML = `<input type="number" required name="discount" min="0" max="100" value='${discount}'>`;
                            upd.addEventListener('click', (event) => {
                                const check = validateEdit(card)
                                if (check.validate) {
                                    const selects = [];
                                    updatePromo(card, selects, type, +upd.dataset.id);
                                } else {
                                    const error = card.querySelector('.errors');
                                    error.textContent = check.message;
                                    setTimeout(() => {
                                        error.textContent = '';
                                    }, 5000);
                                }
                            });
                            break;
                        default:
                            break;
                    }
                }, {once: true});
            });

            //Отправка редактированой акции
            const updatePromo = (card, selects, type, id) => {
                let newResult = '';
                const sections = [];
                const dishes = [];
                const data = {};

                [...selects].forEach((element, index) => {
                    if(/s_/.test(element.value)) {
                        sections.push(element.value.replace('s_', ''));
                    } else if(/e_/.test(element.value)) {
                        dishes.push(element.value.replace('e_', ''));
                    }
                    newResult += element.value;
                    if (index < selects.length - 1) {
                        newResult += '&';
                    }
                });
                // Формирование объекта data с новыми значениями
                data.result = newResult;
                data.dishes = dishes;
                data.sections = sections;
                data.type = type;
                data.img = $('input[name="updateimgpromo"]').attr('data-src');
                data.sum = card.querySelector('[name="sum"]') ? card.querySelector('[name="sum"]').value : '';
                data.discount = card.querySelector('[name="discount"]') ? card.querySelector('[name="discount"]').value : '';
                data.present = card.querySelector('[name="present"]') ? card.querySelector('[name="present"]').value.replace('e_', '') : '';
                data.section = card.dataset.section;
                data.name = card.querySelector('[name="name"]').value;
                data.nameRest = '<?= $arResult['PLACE']['NAME'] ?>';
                data.idRest = '<?= $arResult['PLACE']['ID'] ?>';
                data.idPromo = id;
                console.log()
                request(data, url);
            }

            //Удаление акции
            [...deletes].forEach((del) => {
                del.addEventListener('click', (e) => {
                    const ok = confirm('Вы действительно хотите удалить акцию?');
                    if (ok) {
                        const data = {};
                        data.type = 'delete';
                        data.id = e.target.getAttribute('data-id');
                        request(data, url);
                    }
                });
            });

            addPromo.addEventListener('click', (e) => {
                promoPopup.style.display = 'flex';
                overlay.style.display = 'block';
                updateInput.value = "false";
            });

            popupClose.addEventListener('click', (e) => {
                promoPopup.style.display = 'none';
                overlay.style.display = 'none';
            });

            promoPopup.addEventListener('click', (e) => {
                if(e.currentTarget === e.target){
                    promoPopup.style.display = 'none';
                    overlay.style.display = 'none';
                }
            });

            // Добавление акции
            const promoAdd = () => {
                let result = '';
                const sections = [];
                const dishes = [];
                const data = {};
                type = types.value;
                let selects = [];
                if (type === 'promoSet') {
                    selects = form.querySelectorAll('select[name="select"]');
                } else if (type === "discountOnDish") {
                    selects = form.querySelectorAll('select[name="selectDiscountOnDish"]');
                } else if (type === "dishForDish") {
                    selects = form.querySelectorAll('select[name="selectDishForDish"]');
                }
                [...selects].forEach((element, index) => {
                    if(/s_/.test(element.value)) {
                        sections.push(element.value.replace('s_', ''));
                    } else if(/e_/.test(element.value)) {
                        dishes.push(element.value.replace('e_', ''));
                    }
                    result += element.value;
                    if (index < selects.length - 1) {
                        result += '&';
                    }
                });

                data.result = result;
                data.dishes = dishes;
                data.sections = sections;
                data.discount = form.elements.discount ? form.elements.discount.value : '';
                data.img = img;
                data.present = form.elements.present ? form.elements.present.value.replace('e_', '') : '';
                data.type = types.value;
                data.sum = form.elements.sum ? form.elements.sum.value : '';
                data.section = form.elements.section.value;
                data.name = form.elements.name.value;
                data.nameRest = '<?= $arResult['PLACE']['NAME'] ?>';
                data.idRest = '<?= $arResult['PLACE']['ID'] ?>';
                request(data, url);
            }

            //Отправка новой акции
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                promoAdd();
            });
            // Добавление селекта с блюдами и разделами в форму создания акции
            const addString = () => {
                const selectContainer = document.querySelector('.selects');
                const newSelect = selectContainer.firstElementChild.cloneNode(true);
                const newLogic = logic.cloneNode(true);
                const removeString = document.createElement('span');
                removeString.textContent = 'Удалить строку';
                removeString.classList.add('removeString');
                removeString.addEventListener('click', (e) => {
                    newSelect.remove();
                    newLogic.remove();
                })
                selectContainer.append(newLogic);
                selectContainer.append(newSelect);
                newSelect.append(removeString);
            }
            // Добавление формы в соответствии выбранной акции
            const insertForm = (type) => {
                const form = document.querySelector(`.${type}`);
                const newForm = form.cloneNode(form);
                const promoBody = document.getElementById('promoBody');
                const child = promoBody.firstElementChild;
                if (child) {
                    child.replaceWith(newForm);
                } else {
                    promoBody.append(newForm);
                }
                const addStr = newForm.querySelector('.addString');
                if (addStr) {
                    addStr.addEventListener('click', addString);
                }
            }

            types.addEventListener('change', (e) => {
                insertForm(e.target.value);
            })

            insertForm('promoSet');
        }
    </script>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>