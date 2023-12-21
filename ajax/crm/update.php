<? require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');
/**
 * @global CUser $USER
 * @global CMain $APPLICATION
 */

use Bitrix\Main\Application;
if (!CModule::IncludeModule('iblock')) {
    return;
}
$measureTypes = CDishes::getMeasureTypes();
$request = Application::getInstance()->getContext()->getRequest();
$dish = CDishes::getInstance()->getDishByID($request->get('ID'));
$categories = CDishes::getInstance()->getSections();
?>
<script>
    $('body .edit-element').on('blur', function () {
        var parent = $(this).closest('.edit-container');
        var value = $(this).html();
        var input = $('input', parent);
        if (value != '') {
            input.val(value);
            console.log(input.val());
        }
    })
</script>

<form method="post">
    <div class="popup-product__descr">
        <div class="popup-product__img">
            <? $file = CFile::ResizeImageGet($dish['DETAIL_PICTURE'], array('width' => 390, 'height' => 140), BX_RESIZE_IMAGE_EXACT, true); ?>
            <img class='primg' src="<?= $file['src'] ?>" alt="">
            <a href="#" onclick="addimg(this); return false;" class="btn-orange btn--lt">Изменить фото</a>
        </div>
        <div class="popup-product__title">
            <div class="edit-container">
                <div class="edit-field edit-element">
                    <input name="name" type="text" value="<?= $dish['NAME'] ?>" required>
                </div>
            </div>
        </div>
        <div class="popup-product__composition">
            <div class="edit-container">
                <div class="edit-field edit-element">
                    <textarea name="description" type="text" placeholder="Список ингредиентов или описание блюда"><?= $dish['DETAIL_TEXT'] ?></textarea>
                </div>
            </div>
        </div>
        <div class="popup-product__options flex flex--between">
            <div class="edit-container">
                <div class="edit-container">
                    <div class="edit-field js-focus-sender">
                        <div class="weight edit-element">
                            <input maxlength='12' class="js-focus-receiver" name="weight" type="text"
                                   value="<?= $dish['CATALOG_WEIGHT'] ?>">
                            <div class="measure">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="edit-container">
                <div class="edit-container">
                    <div class="edit-field js-focus-sender">
                        <div class="weight edit-element">
                            <label for="selectMeasure"></label>
                            <select name="measure" id="selectMeasure" class="measure">
                                <option value="0"<? if ($dish['PROPERTIES']['DISH_BY_UNITS']['VALUE']) echo ' selected' ?>>гр.</option>
                                <? foreach ($measureTypes as $measureType): ?>
                                    <option value="<?= $measureType['ID'] ?>" <? if ($dish['PROPERTIES']['DISH_BY_UNITS']['VALUE'] == $measureType['VALUE']) echo ' selected' ?>><?= $measureType['VALUE'] ?></option>
                                <? endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="edit-container">
                <div class="edit-container flex">
                    <div class="edit-field">
                        <div class="price edit-element">
                            <input class="js-price" maxlength='5' name="price" type="text" value="<?= $dish['CATALOG_PRICE_1'] ?>" required>
                        </div>
                    </div>
                    <div class="old-price-container js-old-price-block">
                        <div class="old-price-element price">
                            <input class="old-price-input js-old-price" maxlength='5' name="oldPrice" type="text" value="<?= $dish['PROPERTIES']['OLD_PRICE']['VALUE'] ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="upimg" style="display: none;">
            <? 
            $Res = $APPLICATION->IncludeComponent("bitrix:main.file.input", "drag_n_drop",
                [
                    "INPUT_NAME" => "TEST_NAME_INPUT2",
                    "MULTIPLE" => "N",
                    "MODULE_ID" => "main",
                    "MAX_FILE_SIZE" => "",
                    "ALLOW_UPLOAD" => "A",
                    "ALLOW_UPLOAD_EXT" => "",
                    "INPUT_ID" => "TEST_NAME_INPUT2"
                ],
                false
            ); 
            ?>
        </div>
    </div>

    <!-- /.popup-product__data -->
    <div class="popup-product__option">
        <div class="popup-product__btns">
            <button type="submit" class="btn-orange">Сохранить</button>
            <a href="" class="btn-black" style="width: 100%;" type="reset">Отмена</a>
            <span style="
    float:left;
    margin: 15px 0;
    font-style: normal;
    font-weight: 600;
    font-size: 14px;
    line-height: 19px;
    width: 100%;"><span style="color: #A6A6A6;">Категория:</span>
                <select name="dishCategory">
                <? foreach ($categories as $category): ?>
                    <option value="<?= $category['ID'] ?>" <? if ($category['ID'] == $dish['IBLOCK_SECTION_ID']) echo ' selected'?>><?= $category['NAME'] ?></option>
                <? endforeach; ?>
                </select>
            </span>
            <span style="
    float:left;
    margin: 15px 0;
    font-style: normal;
    font-weight: 600;
    font-size: 14px;
    line-height: 19px;
    width: 100%;"><span style="color: #A6A6A6;">Рейтинг блюда:</span>
    <span style="cursor: pointer" title="На главной странице выводится 10 блюд.&#10Чем выше рейтинг - тем раньше данное блюдо будет выведено&#10Рейтинг автоматически меняется в зависимости от частоты заказов&#10Можно оставить пустым">?</span>
                <div class="edit-container">
                    <div class="edit-field edit-element">
                        <input name="rating" type="text" max="100" min="0" placeholder="от 0 до 100" value="<?= $dish['PROPERTIES']['DISH_RATING']['VALUE'] ?>" />
                    </div>
                </div>
            </span>
            <input type="hidden" name="itemID" value="<?= $dish['ID'] ?>"/>
            <input type="hidden" name="category" value="<?= $dish['IBLOCK_SECTION_ID'] ?>"/>
            <input type="hidden" name="action" value="upd"/>
            <input type="hidden" name="placeID" value="<?= $dish['PROPERTIES']['DISH_PLACE']['VALUE'] ?>"/>
        </div>
        <?
        $tag_icon = 'fa-tag-icon';
        $isEmptyOptions = empty($dish['PROP']['BASIS']['VALUE']) && empty($dish['PROP']['ADDONS']['VALUE']) ? 1 : 0;

        if ($dish['ACTIVE'] == 'Y') {

            $active = 'N';
            $text = 'Добавить в стоп-лист';
            $eye = 'fa-eye-slash';

        } else {

            $active = 'Y';
            $text = 'Убрать из стоп-листа';
            $eye = 'fa-eye';
        }
        $stopListLink = sprintf('?active=%s&itemID=%s&section=%s',
            $active,
            $dish['ID'],
            $dish['IBLOCK_SECTION_ID']
        );
        ?>
        <div class="links-block">
            <? /*
            <div class="checkbox">
                <input name="pickupDish" value="Y" <?if($dish['PROP']['DISCOUNT_PICKUP']['VALUE'] == 'Да'){?>checked="checked"<?}?> type="checkbox">
                <label for="pickupDish">Скидка за самовывоз</label>
            </div>
            */ ?>
            <a href="<?= $stopListLink ?>"
               style='
                        display: inline-flex;
                        color: var(--orange);
                        font-size: 1.4rem;
                        font-weight: 600;'>
                <i class="fa <?= $eye ?>"
                   style="
                            display: inline-block;
                            margin-right: .4em;"
                   aria-hidden="true">
                </i><?= $text ?>
            </a>
            <a href="#" class="js-hide-addons" style='display: inline-flex;  color: var(--orange); font-size: 1.4rem; font-weight: 600;'>
                <i class="fa fa-list" style="display: inline-block; margin-right: .4em;" aria-hidden="true"></i>
                <span><?= $isEmptyOptions ? 'Добавить опции' : 'Убрать опции'?></span>
                <input type="hidden" name="deleteOptions" value="<?= $isEmptyOptions ?>">
            </a>
            <a href="?deleteProduct=Y&itemID=<?= $dish['ID'] ?>&section=<?= $dish['IBLOCK_SECTION_ID'] ?>" onclick='return confirm("Вы уверены, что хотите удалить блюдо?")'
               class="delete">Удалить блюдо</a>
        </div>
    </div>

    <div class="popup-product__addons js-addons"<?= $isEmptyOptions ? ' hidden' : ''?>>

        <div class="basis-title">
            Обязательный выбор
        </div>

        <div class="basis-list js-items-list" data-type="basis">
            <? foreach ($dish['PROP']['BASIS']['VALUE'] as $key => $basis) : ?>
                <div class="edit-container _margin flex" data-id="<?= $key ?>">
                    <div class="edit-field">
                        <div class="button _dark edit-element">
                            <input name="basisNames[]" type="text"
                                   size="<?= strlen($dish['PROP']['BASIS']['DESCRIPTION'][$key]) + 2 ?>"
                                   value="<?= $dish['PROP']['BASIS']['DESCRIPTION'][$key] ?>"
                                   onkeydown="size=value.length+5||10" onkeyup="onkeydown()" onkeypress="onkeydown()" onchange="onkeydown()">
                        </div>
                    </div>
                    <div class="edit-field" style="margin: auto 20px">
                        <div class="price edit-element">
                            <input name="basisPrices[]" type="text" value="<?= $basis ?>">
                        </div>
                    </div>
                    <a href="#" class="orange" style="font-size: 1.4rem; font-weight: 600; margin: auto 10px;">
                        <i class="fa fa-trash js-del-item" style="margin-left: 10px;" aria-hidden="true"></i>
                    </a>
                </div>
            <? endforeach; ?>

            <div class="edit-container _margin flex js-add-item">
                <input class="button _center _dark" type="text" value="+ Добавить" style="width: 190px;" disabled>
            </div>
        </div>

        <div class="addon-title">
            Дополнительно
        </div>

        <div class="basis-list js-items-list" data-type="addons">
            <? foreach ($dish['PROP']['ADDONS']['VALUE'] as $key => $addon) : ?>
                <div class="edit-container flex" data-id="<?= $key ?>">
                    <div class="checkbox-right">
                        <input type="checkbox" class="js-del-item" value="<?= $key ?>" id="addon<?= $key ?>" checked>
                        <label for="addon<?= $key ?>"></label>
                    </div>
                    <div class="edit-field js-focus-sender">
                        <div class="edit-element">
                            <input class="js-focus-receiver" type="text" name="addonsNames[]"
                                   size="<?= strlen($dish['PROP']['ADDONS']['DESCRIPTION'][$key]) + 5 ?>"
                                   value="<?= $dish['PROP']['ADDONS']['DESCRIPTION'][$key] ?>" onkeydown="size=value.length+5||10" onkeyup="onkeydown()" onkeypress="onkeydown()" onchange="onkeydown()">
                        </div>
                    </div>
                    <div class="edit-field" style="margin: auto 20px;">
                        <div class="price edit-element">
                            +<input name="addonsPrices[]" type="text" value="<?= $addon ?>">
                        </div>
                    </div>
                </div>
            <? endforeach; ?>
            <div class="edit-container _grey flex js-add-item">
                <div class="checkbox-right">
                    <input type="checkbox" id="addons" disabled>
                    <label for="addons"></label>
                </div>
                <div class="edit-field">
                    <div class="edit-element">
                        <input class="_dark" type="text" value="Добавить опцию">
                    </div>
                </div>
                <div class="edit-field" style="margin: auto 20px;">
                    <div class="price edit-element">
                        +<input type="text" value="0">
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<? /*<form method="post">
	<div class="modalRestoranChangeDishFormWrap">
					<div class="modalRestoranChangeDishFormBody">
						<div class="ChangeDishLeft">
							<div class="productCardChangeDishDesktop">
								<div class="productCardChangeDishDesktop_image" style="background: url('<?=CFile::GetPath($dish['DETAIL_PICTURE'])?>'); background-repeat: no-repeat; background-size: contain;">
								</div>
								<input type="text" class="productCardChangeDishDesktop_name" name="name" id="productCardAddNewChange" value="<?=$dish['NAME']?>"/>
								<label for="productCardChangeDishDesktop_name"><i class="fas fa-pencil-alt"></i></label>
								<textarea  class="productCardChangeDishDesktop_component" id="productCardChangeDishDesktop_component" name="two">
								<?=$dish['PROP']['CONSISTANCE']['VALUE']['TEXT']?>


								</textarea>
								<label class="compPencil" for="productCardChangeDishDesktop_component"><i class=" fas fa-pencil-alt"></i></label>
								<div class="productCardChangeDishDesktop_weightAndPrice">
									<input type="text" value="<?=$dish['PROP']['WEIGHT']['VALUE']?>" class="ChangeDishWeight" id="ChangeDishWeight" name="ChangeDishWeight">
									<label class="ChangeDishWeightPencil" for="ChangeDishWeight"><i class="fas fa-pencil-alt"></i></label>
									<input type="text" value="<?=$dish['PROP']['PRICE']['VALUE']?>" class="price" id="price" name="price">
									<label class="ChangeDishPricePencil" for="ChangeDishPrice"><i class="fas fa-pencil-alt"></i></label>
									<input type="hidden" name="product" value="<?=$dish['ID']?>" />
									<input type="hidden" name="section" value="<?=$dish['IBLOCK_SECTION_ID']?>" />
									<input type="hidden" name="action" value="upd" />
									<input type="hidden" name="placeID"  value="<?=$dish['PROP']['COMPANY']['VALUE']?>"/>
																	<div class="upimg" style="display: none;">
								<? $Res = $APPLICATION->IncludeComponent("bitrix:main.file.input", "drag_n_drop",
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
							</div>
						</div>
						<!--<div class="ChangeDishRight">
							<p class="viewOnMobile">Отображение на мобильных устройствах:</p>
							<div class="productCardChangeDishMobile">
								<div class="productCardChangeDishMobile_image" style="background: url('img/dishes_mobile.png'); background-repeat: no-repeat; background-size: contain;">
								</div>
								<div class="nameAndComponentWrap">
									<p class="productCardChangeDishMobile_name">Роллы "Дракон"</p>
									<p class="productCardChangeDishMobile_component">угорь, краб, масаго соус,<br> авокадо, огурец, унаги соус.</p>
								</div>
								<div class="weightAndPriceWrap">
									<p class="productCardChangeDishMobile_price">300р.</p>
									<p class="productCardChangeDishMobile_weight">300 гр</p>
								</div>
							</div>
							<p class="dishCategory"><span class="dishCategory_category">Категория:</span> <?=$sec_NAME?> (<a href="" class="dishCategory_change">изменить</a>)</p>
						</div>-->
					</div>
					<div class="btnRestoranModalWrap">
						<a href="" class="btnChangePhotoRestoranModal" onclick="addimg(); return false;">Изменить фото</a>
							<input type="submit" class="btnSaveRestoranModal" value="Сохранить"/>
						<a href="" class="btnCancelRestoranChangeDishModal">Отмена</a>
						<a href="?del=Y&product=<?=$dish['ID']?>&section=<?=$dish['IBLOCK_SECTION_ID']?>" class="btnDeleteDishRestoranModal"><span class="del">?</span>  	Удалить блюдо</a>
					</div>
					</form>*/ ?>
<script>

    function checkOldPrice() {
        let checkingPrice = $('.js-old-price').val();
        if (!checkingPrice) {
            $('.js-old-price-block').hide();
        } else {
            $('.js-old-price-block').show();
        }
    }

    $('.checkbox').click((e) => {
        const checkbox = e.currentTarget;
        const input = checkbox.querySelector('input');
        if(input.checked) {
            input.checked = false;
        } else {
            input.checked = true;
        }
    }); 

    // Клик по ссылке: Скидка на Cosget:
    $(".js-set-discount").click(function () {
        let priceVal = $(".js-price");
        let oldPrice = priceVal.val();

        priceVal.val('');
        $('.js-old-price').val(oldPrice);

        checkOldPrice();
    });

    // Фокусировка на инпут при клике на иконку "редактировать"
    $('.js-focus-sender').click(function () {
        $(this).find('.js-focus-receiver').focus();
    });

    $(document).ready(function () {
        checkOldPrice();
    });

    // End checbox

    //@todo Нужен шаблонизатор
    $('.js-add-item').on('click', function (ev) {
        ev.preventDefault();
        let list = $(this).parent('.js-items-list');
        let lastID = $(this).prev().data('id');
        lastID++;
        if (list.data('type') === 'basis') {
            $(this).before(
                '<div class="edit-container _margin flex" data-id="' + lastID + '">' +
                '    <div class="edit-field">' +
                '       <div class="button _dark edit-element">' +
                '           <input name="basisNames[]" type="text" value="Новая основа" onkeydown="size=value.length+5||10" onkeyup="onkeydown()" onkeypress="onkeydown()" onchange="onkeydown()">' +
                '       </div>' +
                '   </div>' +
                '   <div class="edit-field" style="margin: auto 20px">' +
                '       <div class="price edit-element">' +
                '           <input name="basisPrices[]" type="text" value="0">' +
                '       </div>' +
                '   </div>' +
                '   <a href="#" class="orange" style="font-size: 1.4rem; font-weight: 600; margin: auto 10px;">' +
                '       <i class="fa fa-trash js-del-item" style="margin-left: 10px;" aria-hidden="true"></i>' +
                '   </a>' +
                '</div>'
            );
        } else {
            $(this).before(
'            <div class="edit-container flex" data-id="' + lastID + '">' +
'                <div class="checkbox-right">'+
'                    <input type="checkbox" class="js-del-item" id="addons[]" checked>'+
'                    <label for="addons[]"></label>'+
'                </div>'+
'                <div class="edit-field edit-field-inline js-focus-sender">' +
'                    <div class="edit-element">' +
'                       <input class="js-focus-receiver" type="text" name="addonsNames[]" value="Новая опция" onkeydown="size=value.length+5||10" onkeyup="onkeydown()" onkeypress="onkeydown()" onchange="onkeydown()">'+
'                    </div>' +
'                </div>' +
'                <div class="edit-field" style="margin: auto 20px;">'+
'                    <div class="price edit-element">'+
'                        +<input name="addonsPrices[]" type="text" value="0">'+
'                    </div>'+
'                </div>'+
'            </div>'
            );
            /* @todo может, проще бы было склонировать
                let newEl = $(this).clone();
                newEl.removeClass('js-add-item');
                $(list).before(newEl);
            */
        }
    });

    $('.js-addons').delegate(".js-del-item", "click", function(e){
        $(this).parent().parent().remove();
    });

    $('.js-hide-addons').on('click', function (ev) {
        ev.preventDefault();
        let addonsBox = $('.js-addons');
        addonsBox.toggle();

        if (addonsBox.is(':visible')) {
            $(this).children('span').html('Убрать опции');
            $(this).children('input').val(0);
        } else {
            $(this).children('span').html('Добавить опции');
            $(this).children('input').val(1);
        }

    });
</script>