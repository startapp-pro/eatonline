<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("");?>
<?$GLOBALS["DTYPE_ID"] = $_REQUEST["dtype"];
$soon = iconv('UTF-8', 'WINDOWS-1251', "да");
$arrFilter = array('!PROPERTY_67_VALUE' => $soon);?>
<?$APPLICATION->IncludeComponent("bitrix:news.list", "dtype_places_list", Array(
	"ACTIVE_DATE_FORMAT" => "d.m.Y",	// Ôîðìàò ïîêàçà äàòû
		"ADD_SECTIONS_CHAIN" => "N",	// Âêëþ÷àòü ðàçäåë â öåïî÷êó íàâèãàöèè
		"AJAX_MODE" => "N",	// Âêëþ÷èòü ðåæèì AJAX
		"AJAX_OPTION_ADDITIONAL" => "",	// Äîïîëíèòåëüíûé èäåíòèôèêàòîð
		"AJAX_OPTION_HISTORY" => "N",	// Âêëþ÷èòü ýìóëÿöèþ íàâèãàöèè áðàóçåðà
		"AJAX_OPTION_JUMP" => "N",	// Âêëþ÷èòü ïðîêðóòêó ê íà÷àëó êîìïîíåíòà
		"AJAX_OPTION_STYLE" => "N",	// Âêëþ÷èòü ïîäãðóçêó ñòèëåé
		"CACHE_FILTER" => "N",	// Êåøèðîâàòü ïðè óñòàíîâëåííîì ôèëüòðå
		"CACHE_GROUPS" => "N",	// Ó÷èòûâàòü ïðàâà äîñòóïà
		"CACHE_TIME" => "36000000",	// Âðåìÿ êåøèðîâàíèÿ (ñåê.)
		"CACHE_TYPE" => "N",	// Òèï êåøèðîâàíèÿ
		"CHECK_DATES" => "Y",	// Ïîêàçûâàòü òîëüêî àêòèâíûå íà äàííûé ìîìåíò ýëåìåíòû
		"DETAIL_URL" => "",	// URL ñòðàíèöû äåòàëüíîãî ïðîñìîòðà (ïî óìîë÷àíèþ - èç íàñòðîåê èíôîáëîêà)
		"DISPLAY_BOTTOM_PAGER" => "N",	// Âûâîäèòü ïîä ñïèñêîì
		"DISPLAY_DATE" => "N",	// Âûâîäèòü äàòó ýëåìåíòà
		"DISPLAY_NAME" => "N",	// Âûâîäèòü íàçâàíèå ýëåìåíòà
		"DISPLAY_PICTURE" => "N",	// Âûâîäèòü èçîáðàæåíèå äëÿ àíîíñà
		"DISPLAY_PREVIEW_TEXT" => "N",	// Âûâîäèòü òåêñò àíîíñà
		"DISPLAY_TOP_PAGER" => "N",	// Âûâîäèòü íàä ñïèñêîì
		"FIELD_CODE" => array(	// Ïîëÿ
			0 => "NAME",
			1 => "",
		),
		"FILTER_NAME" => "arrFilter",	// Ôèëüòð
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",	// Ñêðûâàòü ññûëêó, åñëè íåò äåòàëüíîãî îïèñàíèÿ
		"IBLOCK_ID" => "5",	// Êîä èíôîðìàöèîííîãî áëîêà
		"IBLOCK_TYPE" => "catalog",	// Òèï èíôîðìàöèîííîãî áëîêà (èñïîëüçóåòñÿ òîëüêî äëÿ ïðîâåðêè)
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",	// Âêëþ÷àòü èíôîáëîê â öåïî÷êó íàâèãàöèè
		"INCLUDE_SUBSECTIONS" => "N",	// Ïîêàçûâàòü ýëåìåíòû ïîäðàçäåëîâ ðàçäåëà
		"MESSAGE_404" => "",	// Ñîîáùåíèå äëÿ ïîêàçà (ïî óìîë÷àíèþ èç êîìïîíåíòà)
		"NEWS_COUNT" => "100",	// Êîëè÷åñòâî íîâîñòåé íà ñòðàíèöå
		"PAGER_BASE_LINK_ENABLE" => "N",	// Âêëþ÷èòü îáðàáîòêó ññûëîê
		"PAGER_DESC_NUMBERING" => "N",	// Èñïîëüçîâàòü îáðàòíóþ íàâèãàöèþ
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",	// Âðåìÿ êåøèðîâàíèÿ ñòðàíèö äëÿ îáðàòíîé íàâèãàöèè
		"PAGER_SHOW_ALL" => "N",	// Ïîêàçûâàòü ññûëêó "Âñå"
		"PAGER_SHOW_ALWAYS" => "N",	// Âûâîäèòü âñåãäà
		"PAGER_TEMPLATE" => ".default",	// Øàáëîí ïîñòðàíè÷íîé íàâèãàöèè
		"PAGER_TITLE" => "",	// Íàçâàíèå êàòåãîðèé
		"PARENT_SECTION" => currentCity(),	// ID ðàçäåëà
		"PARENT_SECTION_CODE" => "",	// Êîä ðàçäåëà
		"PREVIEW_TRUNCATE_LEN" => "",	// Ìàêñèìàëüíàÿ äëèíà àíîíñà äëÿ âûâîäà (òîëüêî äëÿ òèïà òåêñò)
		"PROPERTY_CODE" => array(	// Ñâîéñòâà
			0 => "PLACE_TYPE",
			1 => "PLACE_ADRESS",
			2 => "PLACE_MIN_ORDER",
			3 => "PLACE_FREE_DELIVERY_FROM",
			4 => "PLACE_DELIVERY_PRICE",
			5 => "PLACE_WORK_TIME_TEXT",
			6 => "PLACE_CLOSE_HOUR",
			7 => "PLACE_OPEN_HOUR",
			8 => "PLACE_OUTPUTS",
			9 => "PLACE_ACQUIRING",
			10 => "PLACE_DELIVERY_INFO",
			11 => "PLACE_RESERVATION",
			12 => "PLACE_DELIVERY",
			13 => "PLACE_TAKEAWAY",
			14 => "PLACE_INTERRIORS",
			15 => "PLACE_ZONES_INFO",
			16 => "PLACE_COURIER_CARD",
			17 => "PLACE_SBER_ONLINE",
		),
		"SET_BROWSER_TITLE" => "N",	// Óñòàíàâëèâàòü çàãîëîâîê îêíà áðàóçåðà
		"SET_LAST_MODIFIED" => "N",	// Óñòàíàâëèâàòü â çàãîëîâêàõ îòâåòà âðåìÿ ìîäèôèêàöèè ñòðàíèöû
		"SET_META_DESCRIPTION" => "N",	// Óñòàíàâëèâàòü îïèñàíèå ñòðàíèöû
		"SET_META_KEYWORDS" => "N",	// Óñòàíàâëèâàòü êëþ÷åâûå ñëîâà ñòðàíèöû
		"SET_STATUS_404" => "N",	// Óñòàíàâëèâàòü ñòàòóñ 404
		"SET_TITLE" => "N",	// Óñòàíàâëèâàòü çàãîëîâîê ñòðàíèöû
		"SHOW_404" => "N",	// Ïîêàç ñïåöèàëüíîé ñòðàíèöû
		"SORT_BY1" => "RAND",	// Ïîëå äëÿ ïåðâîé ñîðòèðîâêè íîâîñòåé
		"SORT_BY2" => "",	// Ïîëå äëÿ âòîðîé ñîðòèðîâêè íîâîñòåé
		"SORT_ORDER1" => "DESC",	// Íàïðàâëåíèå äëÿ ïåðâîé ñîðòèðîâêè íîâîñòåé
		"SORT_ORDER2" => "ASC",	// Íàïðàâëåíèå äëÿ âòîðîé ñîðòèðîâêè íîâîñòåé
	),
	false
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>