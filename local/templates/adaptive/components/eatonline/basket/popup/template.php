<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
?>

<div class="popup-window corf-popup js-cart-popup js-cart-sidebar" id="corf-popup"
     data-min-order="<?= $arResult['PLACE']['PROPERTIES']['PLACE_MIN_ORDER']['VALUE'] ?>"
     data-current-order="<?= $arResult['ORDER_PRICE'] ?>"
     data-cart-place-id="<?= CCart::getInstance()->getCurrentPlaceID() ?>">
    <div class="popup__content">
        <div class="corf-head flex align-center justify-between">
            <span class="h2"><b>Корзина</b></span>
            <a href="#" class="clear-cart js-clear-cart">Очистить</a>
        </div>
        <div class="corf-inner-wrap">
            <? foreach ($arResult['ITEMS'] as $itemID => $item): ?>
                <div data-cart-id="<?= $item['ID'] ?>" class="corf-inner flex align-center justify-between js-cart-item">
                    <div class="corf-inner-info flex align-center">
                        <div class="corf-inner-img">
                            <? $picture = cropImage($item['DETAIL_PICTURE'], 70, 70) ?>
                            <img src="<?= $picture ?>" alt="<?= $item['NAME'] ?>">
                        </div>
                        <div class="corf-inner-descript">
                            <span class="corf-inner-title"><?= $item['NAME'] ?></span>
                            <div class="corf-inner-option flex">
                                <span class="corf-prod-price"><?= $item['CATALOG_PRICE_1'] ?> &#8381</span>
                                <span class="corf-prod-weight"><?= $item['CATALOG_WEIGHT'] ?> гр</span>
                            </div>
                        </div>
                    </div>
                    <div class="corf-num">
                        <div class="number">
                            <div class="min js-del"></div>
                            <input type="text" value="<?= $item['QUANTITY'] ?>" size="5">
                            <div class="max js-add"></div>
                        </div>
                    </div>
                </div>
            <? endforeach; ?>
        </div>
        <div class="popup-corf-total" data-min-order="<?= CCart::getInstance()->getCurrentPlaceMinOrder() ?>">
            <? /*
            <div class="delivery-row flex align-center">
						<span class="icon icon--sm">
							<svg>
								<use xlink:href="#icon-delivery"></use>
							</svg>
						</span>
                <p>Доставка 150 &#8381</p>
            </div>
            */ ?>
            <a href="<?= $arResult['NEED_TO_COMPLETE'] ? '#' : '/checkout/' ?>" class="sidebar-total-price flex align-center justify-between js-order-link<? if ($arResult['NEED_TO_COMPLETE']) echo ' inactive' ?>">
                <span class="stp-text">К оплате</span>
                <span class="total-price"><span class="js-order-total"><?= $arResult['ORDER_PRICE'] ?></span> рублей</span>
            </a>
        </div>
    </div>
</div>