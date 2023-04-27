<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
setPageTitle("Что с моим заказом?");
$APPLICATION->SetPageProperty("nav_title", "Что с моим заказом?");
$APPLICATION->SetPageProperty("background_image", true);
$APPLICATION->SetPageProperty("data_page", "status");
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_after.php");?>

<div class="content-block">
	<img class="logo" src="/include/img_mob/logo.png">
	<?$statusTitle = "";
	if ($_REQUEST["order"]) {
		$strSql = "SELECT STATUS_ID FROM b_sale_order WHERE ACCOUNT_NUMBER = ".htmlspecialcharsbx($_REQUEST["order"]);
		$res = $DB->Query($strSql);
		$arElement = $res->GetNext();
		if ($arElement["STATUS_ID"] == "F") {
			$arElement["STATUS_ID"] = "P";	
		}
		switch ($arElement["STATUS_ID"]){
			case "N":
			$statusTitle = "обрабатывается";
			$statusClass = "processed";
			break;
			case "P":
			$statusTitle = "принят";
			$statusClass = "accepted";
			break;
			case "C":
			$statusTitle = "отменен";
			$statusClass = "canceled";
			break;
			default:
			$statusTitle = "не найден";
			$statusClass = "notfound";
			break;
		}?>
		<div class="text-center tagline">Спасибо,<br/> Ваш заказ <?=$statusTitle?></div>
	<?} else {?>
		<div class="text-center tagline">Единая служба заказа и доставки еды,<br/> бронирования мест в кафе и ресторанах</div>
	<?}?>
</div>

<form id="status-check-form" name="feedback" action="#" method="POST" enctype="multipart/form-data">
	<div class="list-block no-hairlines inputs-list">
		<ul>
			<li class="align-top">
				<div class="item-content">
					<div class="item-inner">
						<div class="item-input item-input-field">
							<input id="inputNumber" type="number" name="number" min="1" max="99999" placeholder="Номер заказа" required="" aria-required="true" class="error" aria-invalid="true" aria-describedby="number-error" value=<?=htmlspecialcharsbx($_REQUEST["order"])?>>
						</div>
					</div>
				</div>
			</li>
		</ul>
	</div>
	<div class="content-block text-center">Статус заказа: <span id="status-value" class="<?=$statusClass?>"><?=$statusTitle?></span></div>
	<div class="content-block">
		<button type="submit" id="statusCheckSubmit" class="button button-big button-block button-fill">Проверить</button>
	</div>
</form>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>