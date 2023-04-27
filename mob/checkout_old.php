<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$orderProperties = currentBasketProperties();

$currentService = $_COOKIE["place".$orderProperties["place"]."_service"];
if (!$currentService) {
	$currentService = "delivery";
}
switch ($currentService){
	case "delivery":
		$serviceTitle = "доставка";
		$timeLabel = "Доставить к";
		$timeHint = "ближайшему времени";
		break;
	case "takeaway":
		$serviceTitle = "на вынос";
		$timeLabel = "Заберу в";
		$timeHint = "ближайшее время";
		break;
	case "reservation":
		$serviceTitle = "бронирование";
		$timeLabel = "Подать к";
		$timeHint = "ближайшему времени";
		break;
}
setPageTitle("Оформить заказ");
$APPLICATION->SetPageProperty("nav_title", "Оформить заказ - ".$serviceTitle);
$APPLICATION->SetPageProperty("data_page", "checkout");
$APPLICATION->SetPageProperty("content_class", "checkout");

$curCity = cityNameMob($GLOBALS["CURRENT_CITY"]);

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_after.php");?>

<?
$cityID = $GLOBALS["CURRENT_CITY"];
$res = CIBlockSection::GetByID($cityID);
if($ar_res = $res->GetNext()) {
	$areas = explode('<br />', str_replace("\n", "", $ar_res["DESCRIPTION"]));
	
	$areaField = iconv('UTF-8', 'WINDOWS-1251', $_COOKIE["checkout_area_".$cityID]);
	if (!$areaField) {
		$areaField = $areas[0];
	}
	
	$areasString = "[";
	foreach($areas as $area) {
		$areasString .= '"'.$area.'", ';
	}
	$areasString = substr($areasString,0,-2);
	$areasString .= "]";
}

if ($orderProperties["place"]) {
	
	/*$res = CIBlockElement::GetProperty(5, $orderProperties["place"], false, false, array("CODE" => "PLACE_ZONES_SID"));
	if ($ob = $res->GetNext()) {  
		$sid = $ob["VALUE"]; 
	}
	
	$res = CIBlockElement::GetProperty(5, $orderProperties["place"], false, false, array("CODE" => "PLACE_DELIVERY_PRICE"));
	if ($ob = $res->GetNext()) {  
		$deliveryPrice = $ob["VALUE"]; 
	}
	$res = CIBlockElement::GetProperty(5, $orderProperties["place"], false, false, array("CODE" => "PLACE_FREE_DELIVERY_FROM"));
	if ($ob = $res->GetNext()) {  
		$freeFrom = $ob["VALUE"]; 
	}*/
	
	$placeRes = CIBlockElement::GetList(Array(), Array("IBLOCK_ID" => 5, "ID" => $orderProperties["place"]), false, false, Array("NAME", "PROPERTY_PLACE_ZONES_SID", "PROPERTY_PLACE_FREE_DELIVERY_FROM", "PROPERTY_PLACE_DELIVERY_PRICE", "PROPERTY_PLACE_COURIER_CARD", "PROPERTY_PLACE_SBER_ONLINE"));
	if ($ob = $placeRes->GetNext()){
		$sid = $ob["PROPERTY_PLACE_ZONES_SID_VALUE"];
		$deliveryPrice = round($ob["PROPERTY_PLACE_DELIVERY_PRICE_VALUE"]);
		$freeFrom = round($ob["PROPERTY_PLACE_FREE_DELIVERY_FROM_VALUE"]);
		$paymentTerminal = $ob["PROPERTY_PLACE_COURIER_CARD_VALUE"];
		$paymentSber = $ob["PROPERTY_PLACE_SBER_ONLINE_VALUE"];
	}
	
	
	if ($deliveryPrice > 0) {
		$dPriceLabel = "от ".$deliveryPrice." р.";
	} else { 
		$dPriceLabel = "БЕСПЛАТНО";
		if ($freeFrom) {
			$dPriceLabel .= " от ".$freeFrom." р.";
		}
	}
	
	if ($_COOKIE["checkout_zone"] && $_COOKIE["checkout_zone"] != "null") {
		$dPriceLabel =  iconv('UTF-8', 'WINDOWS-1251', $_COOKIE["checkout_zone"]);
	}
?>

<div class="checkout-block <?=$currentService?>" data-areas='<?=$areasString?>' data-city="<?=$curCity["parent"]?>" data-city-id="<?=$cityID?>">
	<form id="checkout-form" name="checkout" action="#" method="POST" enctype="multipart/form-data">
		
		<div class="section-contacts">
			<div class="content-block-title">Контактные данные</div>
			<div class="list-block">
				<ul>
					<li class="align-top">
						<div class="item-content">
							<div class="item-inner">
								<div class="item-title label">Ваше имя *</div>
								<div class="item-input item-input-field">
									<input id="name-field" type="text" name="name" required="" aria-required="true" value="<?=iconv('UTF-8', 'WINDOWS-1251', $_COOKIE["checkout_name"])?>">
								</div>
							</div>
						</div>
						<div class="item-content">
							<div class="item-inner">
								<div class="item-title label">Номер телефона *</div>
								<div class="item-input item-input-field">
									<input id="phone-field" type="text" name="phone" required="" aria-required="true" value="<?=$_COOKIE["checkout_phone"]?>">
								</div>
							</div>
						</div>
					</li>
				</ul>
			</div>
		</div>
		
		<?if ($currentService == "delivery") {?>
		<div class="section-address">
			<div class="content-block-title">Адрес доставки</div>
			<div class="list-block">
				<ul>
					<li class="align-top">
						<div class="item-content">
							<div class="item-inner">
								<div class="item-input">
									<input type="text" id="city-picker" placeholder="Нас. пункт" readonly value="<?=$areaField?>"/>
								</div>
							</div>
						</div>
						<div class="item-content">
							<div class="row">
								<div class="item-inner">
									<div class="item-input item-input-field">
										<input id="street-field" type="text" name="street" placeholder="Улица" value="<?=iconv('UTF-8', 'WINDOWS-1251', $_COOKIE["checkout_street_".$cityID])?>">
									</div>
								</div>
							</div>
						</div>
						<div class="item-content">
							<div class="row">
								<div class="col-33">
									<div class="item-inner">
										<div class="item-input item-input-field">
											<input id="house-field" type="text" name="house" placeholder="Дом" value="<?=iconv('UTF-8', 'WINDOWS-1251', $_COOKIE["checkout_house_".$cityID])?>">
										</div>
									</div>
								</div>
								<div class="col-33">
									<div class="item-inner">
										<div class="item-input item-input-field">
											<input id="entrance-field" type="number" name="entrance" placeholder="Подъезд" value="<?=iconv('UTF-8', 'WINDOWS-1251', $_COOKIE["checkout_entrance_".$cityID])?>">
										</div>
									</div>
								</div>
								<div class="col-33">
									<div class="item-inner">
										<div class="item-input item-input-field">
											<input id="floor-field" type="number" name="floor" placeholder="Этаж" value="<?=iconv('UTF-8', 'WINDOWS-1251', $_COOKIE["checkout_floor_".$cityID])?>">
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="item-content">
							<div class="row">
								<div class="col-50">
									<div class="item-inner">
										<div class="item-input item-input-field">
											<input id="room-field" type="number" name="room" placeholder="Квартира" value="<?=iconv('UTF-8', 'WINDOWS-1251', $_COOKIE["checkout_room_".$cityID])?>">
										</div>
									</div>
								</div>
								<div class="col-50">
									<div class="item-inner">
										<div class="item-input item-input-field">
											<input id="intercom-field" type="number" name="intercom" placeholder="Домофон" value="<?=iconv('UTF-8', 'WINDOWS-1251', $_COOKIE["checkout_intercom_".$cityID])?>">
										</div>
									</div>
								</div>
							</div>
						</div>
					</li>
				</ul>
			</div>
		</div>
		<?}?>
		
		<?if ($currentService == "delivery") {?>
		<div class="section-payment">
			<div class="content-block-title">Оплата</div>
			<div class="list-block">
				<ul>
					<li>
						<label class="label-radio item-content">
							<input type="radio" id="cache_payment" name="paymemt" value="0" checked>
							<span class="item-media">
								<i class="icon icon-form-radio"></i>
							</span>
							<span class="item-inner">
								<span class="item-title">Наличными</span>
							</span>
						</label>
					</li>
					<?if ($paymentTerminal) {?>
					<li>
						<label class="label-radio item-content">
							<input type="radio" id="courier_payment" name="paymemt" value="1">
							<span class="item-media">
								<i class="icon icon-form-radio"></i>
							</span>
							<span class="item-inner">
								<span class="item-title">Картой курьеру</span>
							</span>
						</label>
					</li>
					<?}?>	
					<?if ($paymentSber) {?>
					<li>
						<label class="label-radio item-content">
							<input type="radio" id="sber_payment" name="paymemt" value="2">
							<span class="item-media">
								<i class="icon icon-form-radio"></i>
							</span>
							<span class="item-inner">
								<span class="item-title">Сбербанк онлайн</span>
							</span>
						</label>
					</li>
					<?}?>
				</ul>
			</div>
		</div>
		<?}?>
		
		<div class="section-time">
			<div class="content-block-title">Время</div>
			<div class="list-block">
				<ul>
					<li class="align-top">
						<div class="item-content">
							<div class="item-media"><?=$timeLabel?>: </div>
							<div class="item-inner">
								<div class="item-input">
									<input type="text" id="time-picker" placeholder="<?=$timeHint?>" readonly />
								</div>
							</div>
						</div>
					</li>
				</ul>
			</div>
		</div>
		
		<div class="section-additional">
			<div class="content-block-title">Дополнительно</div>
			<div class="list-block">
				<ul>
					<li class="align-top">
						<div class="item-content">
							<div class="item-media">Количество персон: </div>
							<div class="item-inner">
								<div class="item-input">
									<input type="text" id="persons-picker" readonly value="1" />
								</div>
							</div>
						</div>
						<?if ($currentService == "delivery") {?>
						<div class="item-content">
							<div class="item-media">Сдача: </div>
							<div class="item-inner">
								<div class="item-input">
									<input type="text" id="change-picker" placeholder="не требуется" readonly />
								</div>
							</div>
						</div>
						<?}?>
						<div class="item-content">
							<div class="item-inner">
								<div class="item-input item-input-field">
									<textarea id="comments-field" placeholder="Комментарии" class="resizable" name="comments" style="height: 37px;"></textarea>
								</div>
							</div>
						</div>
					</li>
				</ul>
			</div>
		</div>
		
	</form>

	<div class="list-block order-info">
		<ul>
			<li>
				<div class="item-content">
					<div class="item-inner">
						<div class="item-title">Стоимость заказа:</div>
						<div class="item-after sum"><?=(int)$orderProperties["total_price"]?> р.</div>
					</div>
				</div>
				
				<?if ($currentService == "delivery") {?>
				<div class="item-content">
					<div class="item-inner">
						<div class="item-title">Стоимость доставки: <?=$dPriceLabel;?></div>
						<div class="item-after">
							<button type="button" class="button color-red open-popup" data-sid="<?=$sid?>" data-popup=".popup-zones">Зоны доставки</button>
						</div>
					</div>
				</div>
				<?}?>

				<?global $USER;
				$noCheck = ($USER->IsAdmin() || in_array(6, $USER->GetUserGroupArray()) || in_array(5, $USER->GetUserGroupArray()));
				//dump($noCheck);
				?>
				
				<?if (!$noCheck) {?>
				<label class="label-checkbox item-content">
					<input id="agreement-checkbox" type="checkbox" name="checkbox" value="books">
					<span class="item-media">
						<i class="icon icon-form-checkbox"></i>
					</span>
					<span class="item-inner">
						<span class="item-title">Согласен с условиями <a href='/agreement' target='_blank'>пользовательского соглашения</a>.</span>
					</span>
				</label>
				<div class="item-content checkout-button disabled">
					<div class="item-inner">
						<a href="#" id="order-submit" class="button button-fill button-raised" data-service="<?=$currentService?>">Заказать</a>
					</div>
				</div>
				<?} else {?>
				<div class="item-content checkout-button">
					<div class="item-inner">
						<a href="#" id="order-submit" class="button button-fill button-raised no-check" data-service="<?=$currentService?>">Заказать</a>
					</div>
				</div>
				<?}?>
				
			</li>
		</ul>
	</div>

</div>
<?} else {?>
<div id="checkout-no-order">Ваша корзина пуста</div>
<?}?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>