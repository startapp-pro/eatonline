<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$rsUser = CUser::GetByID($USER->GetID());
$arUser = $rsUser->Fetch();
$APPLICATION->SetTitle($arUser["WORK_COMPANY"]." - заказы заведения");
?>
<div class="orders">
	<div class="orders-top">
        <span class="orders-top__place"><?=$arUser["WORK_COMPANY"]?></span>
        <span class="orders-top__desc"> заказы заведения</span>
    </div>

	<form method="POST" action="" class="orders-form">
		<?$APPLICATION->IncludeComponent("bitrix:main.calendar.interval", "odrers_date_select", Array(
		"COMPONENT_TEMPLATE" => ".default",
			"FORM_NAME" => "interval",	// »м¤ формы
			"INPUT_NAME_DAYS" => "intervalDays",	// »м¤ пол¤ дней
			"INPUT_NAME_FROM" => "intervalFrom",	// »м¤ первого пол¤ интервала
			"INPUT_NAME_TO" => "intervalFor",	// »м¤ второго пол¤ интервала
			"INPUT_VALUE_DAYS" => "",	// «начение пол¤ дней
			"INPUT_VALUE_FROM" => "",	// «начение первого пол¤ интервала
			"INPUT_VALUE_TO" => "",	// «начение второго пол¤ интервала
			"SELECT_NAME" => "intervalSelect",	// »м¤ выпадающего списка
			"SELECT_VALUE" => "",	// «начение выпадающего списка
		),
		false
	);?>
	</form>
	 
	<?
	include ("filters.php");
	$arFilter = datesFilter($arUser["WORK_COMPANY"], 
							$_REQUEST["intervalSelect"], 
							$_REQUEST["intervalDays"], 
							$_REQUEST["intervalFrom"], 
							$_REQUEST["intervalFor"]);			
	//dump($arFilter, false, true);						
				
	$db_sales = CSaleOrder::GetList(array("DATE_INSERT" => "ASC"), $arFilter, false, false, array());		

	if ($arFilter && $db_sales) {?>	

	<table class="orders-table">
		<thead>
            <tr>
                <th>Номер заказа</th>
                <th>Дата / время</th>
                <th>Статус</th>
                <th>Содержимое заказа</th>
                <th>Стоимость</th>
            </tr>
        </thead>
		<tbody>
			<?$count = 0;
			$summPrice = 0;
			while ($ar_sales = $db_sales->Fetch()) {
				//dump($ar_sales);
				$count++;
				$summPrice += $ar_sales["PRICE"];

				switch ($ar_sales["STATUS_ID"]) {
					case "P":
						$status = "Отправлен";
						break;
					case "F":
						$status = "Принят";
						break;	
					case "C":
						$status = "Отменен";
						break;
					case "N":
						$status = "Оформлен, ожидает обработки";
						break;
					default:
						$status = "Не известен";
						break;
				}
			?>
			<tr>
                <td><?=$ar_sales["ACCOUNT_NUMBER"]?></td>
                <td><?=$ar_sales["DATE_INSERT_FORMAT"]?></td>
                <td><?=$status?></td>
                <td>
                    <ul>
                    	<?
                    	$dbBasketItems = CSaleBasket::GetList(
						array("NAME" => "ASC"),
						array("ORDER_ID" => $ar_sales["ID"]),
						false,
						false,
						array("NAME", "QUANTITY", "PRICE"));

                    	while ($arItem = $dbBasketItems->Fetch()) {?>
                        <li>
                            <span><?=$arItem["NAME"]?></span>
                            <span>х <?=substr($arItem["QUANTITY"], 0, -3)?></span>
                            <span><?=substr($arItem["PRICE"], 0, -5)."р."?></span>
                        </li>
                        <?}?>
                    </ul>
                </td>
                <td><?=$ar_sales["PRICE"]."р."?></td>
            </tr>
       		<?}?>
		</tbody>
		<tfoot>
            <tr>
                <td colspan="4">
                    <span>Всего заказов: </span>
                    <span><?=$count?></span>
                    <span>Итого:</span>
                </td>
                <td><?=$summPrice."р."?></td>
            </tr>
        </tfoot>
	</table>	
	<?}?>
</div>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>