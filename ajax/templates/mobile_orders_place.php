<?function printMobilePlaceOrders($orders) {?>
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
					<div class="item-title"><?="<b>".$order["NUMBER"]."</b> - ".win($order["TYPE"])?></div>
					<div class="item-date"><?=$order["DATE"]?></div>
				</div>
			</div>
		</a>
		<div class="accordion-item-content order-info">
			<div class="content-block">
				<div class="list-block no-hairlines no-hairlines-between">
					<ul>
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
						<?if ($order["FOR_TIME"]) {?>
						<li class="item-content">
							<div class="item-inner">
								<div class="item-title">К этому времени</div>
								<div class="item-after"><?=$order["FOR_TIME"]?></div>
							</div>
						</li>
						<?}?>
						<li class="item-content">
							<div class="item-inner">
								<div class="item-title">Количество человек</div>
								<div class="item-after"><?=$order["PERSONS"]?></div>
							</div>
						</li>
						<li class="item-content">
							<div class="item-inner">
								<div class="item-title">Стоимость заказа</div>
								<div class="item-after"><b><?=$order["PRICE"]?> р.</b></div>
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