<?function printMobileOperatorOrders($orders) {?>
	<?foreach($orders as $order) {?>			
	<li class="accordion-item">
		<a href="#" class="item-link">
			<div class="item-content">
				<div class="item-media status <?=$order["STATUS"]?>">
					<?if ($order["DEVICE"] == "ios") {?>
					<i class="material-icons">info</i>
					<?} elseif ($order["DEVICE"] == "android") {?>
					<i class="material-icons">android</i>
					<?} elseif ($order["DEVICE"] == "mobile") {?>
					<i class="material-icons">smartphone</i>
					<?} else {?>
					<i class="material-icons">computer</i>
					<?}?>
				</div>
				<div class="item-inner line">
					<div class="item-title"><?="<b>".$order["NUMBER"]."</b> - ".$order["PLACE"]?></div>
					<div class="item-date"><?=$order["DATE"]?></div>
				</div>
			</div>
		</a>
		<div class="accordion-item-content order-info">
			<div class="content-block">
				<div class="list-block no-hairlines no-hairlines-between">
					<ul>
						<?if ($order["STATUS"] == "accepted") {?>
						<label class="label-checkbox item-content">
							<input class="check-status" type="checkbox" name="checkbox">
							<span class="item-media">
								<i class="icon icon-form-checkbox"></i>
							</span>
							<span class="item-inner">
								<span class="item-title">Выполняется</span>
							</span>
							<div class="item-after"><a href="#" class="button button-fill performed" data-order="<?=$order["NUMBER"]?>" disabled>изменить</a></div>
						</label>
						<?} elseif ($order["STATUS"] != "canceled") {?>
						<label class="label-checkbox item-content">
							<input class="check-status" type="checkbox" name="checkbox">
							<span class="item-media">
								<i class="icon icon-form-checkbox"></i>
							</span>
							<span class="item-inner">
								<span class="item-title">Отменен</span>
							</span>
							<div class="item-after"><a href="#" class="button button-fill cancel" data-order="<?=$order["NUMBER"]?>" disabled>изменить</a></div>
						</label>
						<?}?>
						<li class="item-content">
							<div class="item-inner">
								<div class="item-title">Тип заказа</div>
								<div class="item-after"><?=win($order["TYPE"])?></div>
							</div>
						</li>
						<li class="item-content">
							<div class="item-inner">
								<div class="item-title">Стоимость</div>
								<div class="item-after"><?=$order["PRICE"]?> р.</div>
							</div>
						</li>
						<li class="item-content">
							<div class="item-inner">
								<div class="item-title">Телефон заведения</div>
								<a href="tel:<?=$order["PLACE_PHONE"]?>" class="item-after external phone"><?=win($order["PLACE_PHONE"])?></a>
							</div>
						</li>
						<?if ($order["PLACE_WHATSAPP"]) { ?>
						<li class="item-content">
							<div class="item-inner">
								<div class="item-title">WhatsApp</div>
								<a href="https://wa.me/<?=$order["PLACE_WHATSAPP"]?>" class="item-after external phone">+<?=win($order["PLACE_WHATSAPP"])?></a>
							</div>
						</li>
						<?}?>
						
						<?//dump($order["PLACE_DOP_PHONES"], false, true);?>
						<?if ($order["PLACE_DOP_PHONES"]) { ?>
						<li class="item-content">
							<div class="item-inner">
								<div class="item-title">Доп. телефоны</div>
								<div class="item-after">
								<?$phones = explode("\n", $order["PLACE_DOP_PHONES"]);
								foreach($phones as $phoneString) {
									$phoneInfo = explode("|", $phoneString);
									$phone = formatTelephone($phoneInfo[0]);?>
									<a href="tel:<?=$phone?>" class="item-after external phone" style="display: table !important;">
										<?=$phone?>
										<?if (!is_null($phoneInfo[1])) {
											echo " - ".$phoneInfo[1];
										}?>
									</a></br>
								<?}?>
								</div>
							</div>
						</li>
						<?}?>
						
						<li class="item-content">
							<div class="item-inner">
								<div class="item-title">Доставка: <b><?echo ($order["PLACE_DELIVERY"]) ? $order["PLACE_DELIVERY"] : "своя";?></b></div>
								<button type="button" class="button button-fill color-red open-popup" data-sid="<?=$order["PLACE_ZONES"]?>" data-popup=".popup-zones">Зоны</button>
							</div>
						</li>
						
						<li class="item-content separator-top">
							<div class="item-inner">
								<div class="item-title">Имя клиента</div>
								<div class="item-after"><?=$order["NAME"]?></div>
							</div>
						</li>
						<li class="item-content">
							<div class="item-inner">
								<div class="item-title">Телефон клиента</div>
								<a href="tel:<?=$order["PHONE"]?>" class="item-after external phone"><?=$order["PHONE"]?></a>
							</div>
						</li>
						<li class="item-content address">
							<div class="item-inner">
								<div class="item-title">Адрес</div>
								<div class="item-after address"><?=$order["ADDRESS"]?></div>
							</div>
						</li>
						<li class="item-content">
							<div class="item-inner">
								<div class="item-title">К этому времени</div>
								<div class="item-after"><?=$order["FOR_TIME"]?></div>
							</div>
						</li>
						<li class="item-content">
							<div class="item-inner">
								<div class="item-title">Количество человек</div>
								<div class="item-after"><?=$order["PERSONS"]?></div>
							</div>
						</li>
					</ul>
				</div>
				<div class="list-block no-hairlines no-hairlines-between positions">
					<ul>
					<?foreach($order["DISHES"] as $dish) {?>	
						<li class="item-content">
							<div class="item-inner">
								<div class="item-title"><?=$dish["NAME"]?></div>
								<div class="item-after">
									<div class="price"><?=$dish["PRICE"]?> р.</div>
									<div class="count">x <?=$dish["QUANTITY"]?></div>
								</div>
							</div>
						</li>
					<?}?>
					</ul>
				</div>
			</div>
		</div>								
	</li>
	<?}?>
<?}?>