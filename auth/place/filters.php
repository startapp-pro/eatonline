<?
function datesFilter($placeName, $type, $days, $from, $for) {
$arFilter = false;	
	switch ($type){
	case "today":
		//echo "<h3>Сегодняшние заказы</h3>";
		$arFilter = Array(
			"PROPERTY_VAL_BY_CODE_PLACE" => $placeName,
			">=DATE_INSERT" => date("d.m.Y")
		);
		break;
	case "yesterday":
		//echo "<h3>Вчерашние заказы</h3>";
		$arFilter = Array(
			"PROPERTY_VAL_BY_CODE_PLACE" => $placeName,
			">=DATE_INSERT" => date("d.m.Y", strtotime("-1 day")),
			"<DATE_INSERT" => date("d.m.Y")
		);
		break;	
	case "week":
		//echo "<h3>Заказы за текущую неделю</h3>";
		$arFilter = Array(
			"PROPERTY_VAL_BY_CODE_PLACE" => $placeName,
			">=DATE_INSERT" => date("d.m.Y", strtotime("last Sunday"))
		);
		break;	
	case "week_ago":
		//echo "<h3>Заказы за прошлую неделю</h3>";			
		$arFilter = Array(
			"PROPERTY_VAL_BY_CODE_PLACE" => $placeName,
			">=DATE_INSERT" => date("d.m.Y", strtotime("last Monday -7 day")),
			"<DATE_INSERT" => date("d.m.Y", strtotime("last Monday"))
		);
		break;	
	case "month":	
		//echo "<h3>Заказы за текущий месяц</h3>";
		$arFilter = Array(
			"PROPERTY_VAL_BY_CODE_PLACE" => $placeName,
			">=DATE_INSERT" => date("01.m.Y")
		);
		break;	
	case "month_ago":	
		//echo "<h3>Заказы за прошлый месяц</h3>";	
		$arFilter = Array(
			"PROPERTY_VAL_BY_CODE_PLACE" => $placeName,
			">=DATE_INSERT" => date("01.m.Y", strtotime("-1 month")),
			"<DATE_INSERT" => date("01.m.Y")
		);
		
		break;	
	case "days":
		//echo "<h3>Заказы за последние ".$days." дней</h3>";
		$arFilter = Array(
			"PROPERTY_VAL_BY_CODE_PLACE" => $placeName,
			">=DATE_INSERT" => date("d.m.Y", strtotime("-".($days - 1)." day"))
		);
		break;	
	case "exact":
		//echo "<h3>Заказы ".$from."</h3>";
		$inDate = explode(".", $from);
		$after = mktime(0, 0, 0, $inDate[1], $inDate[0], $inDate[2]);
		
		$arFilter = Array(
			"PROPERTY_VAL_BY_CODE_PLACE" => $placeName,
			">=DATE_INSERT" => $from,
			"<DATE_INSERT" => date("d.m.Y", strtotime("+1 days", $after))
		);
		break;	
	case "after":
		//echo "<h3>Все заказы после ".$from."</h3>";
		$inDate = explode(".", $from);
		$after = mktime(0, 0, 0, $inDate[1], $inDate[0], $inDate[2]);
		$arFilter = Array(
			"PROPERTY_VAL_BY_CODE_PLACE" => $placeName,
			">=DATE_INSERT" => date("d.m.Y", strtotime("+1 days", $after))
		);
		break;	
	case "before":
		//echo "<h3>Все заказы до ".$for."</h3>";
		$arFilter = Array(
			"PROPERTY_VAL_BY_CODE_PLACE" => $placeName,
			"<=DATE_INSERT" => $for
		);
		break;	
	case "interval":
		//echo "<h3>Заказы с ".$from." по ".$for."</h3>";
		$inDate = explode(".", $for);
		$before = mktime(0, 0, 0, $inDate[1], $inDate[0], $inDate[2]);
		$arFilter  = Array(
			"PROPERTY_VAL_BY_CODE_PLACE" => $placeName,
			">=DATE_INSERT" => $from,
			"<DATE_INSERT" => date("d.m.Y", strtotime("+1 days", $before))
		);
		break;
	}

//dump($arFilter, false, true);	
	
return $arFilter;
}
	
?>