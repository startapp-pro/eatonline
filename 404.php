<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

/*if (isMobileDevice()) {
	echo $GLOBALS["CURRENT_CITY"];
	
	//header("Location: /"); 
	exit();
}*/
?>
<?setPageTitle(GetMessage("SITEMAP_TITLE"));
$curPage = substr($APPLICATION->GetCurPage(false), 1);;
$checkedPlace = CIBlockElement::GetList(Array(), Array('IBLOCK_ID'=> 5, 'ACTIVE'=>'Y', 'CODE' => $curPage), false, false, Array("IBLOCK_SECTION_ID"));

function getCitySectionByID($cityID) {
	$cityRs = CIBlockSection::GetList(
		array('SECTION'=>'ASC'),
		array('IBLOCK_ID' => 5, 'ID' => $cityID),
		false,
		Array(),
		false
	);
	if ($arCity = $cityRs->GetNext()) {
		return $arCity;
	}
}

if ($arPlace = $checkedPlace->GetNext()) {
	$arCity = getCitySectionByID($arPlace["IBLOCK_SECTION_ID"]);

	if ($arCity["IBLOCK_SECTION_ID"]) {
		$arParentCity = getCitySectionByID($arCity["IBLOCK_SECTION_ID"]);
		saveDistrict($arCity["CODE"]);
		saveCity($arParentCity["CODE"]);
		$url = $arParentCity["CODE"].".".SITE_SERVER_NAME.$APPLICATION->GetCurPage(false);
	} else {
		saveCity($arCity["CODE"]);
		$url = $arCity["CODE"].".".SITE_SERVER_NAME.$APPLICATION->GetCurPage(false);
	}

	//echo $url;
	header("Location: http://".$url);
	exit;
} else {?>
	<h1><?=GetMessage("SITEMAP");?></h1>
	<table class="sitemap">
		<tbody>
			<tr>
				<td>
					<?$APPLICATION->IncludeComponent(
						"bitrix:catalog.section.list", 
						"sitemap_cities", 
						array(
							"ADD_SECTIONS_CHAIN" => "N",
							"CACHE_GROUPS" => "N",
							"CACHE_TIME" => "36000000",
							"CACHE_TYPE" => "N",
							"COMPONENT_TEMPLATE" => "sitemap_cities",
							"COUNT_ELEMENTS" => "N",
							"IBLOCK_ID" => "5",
							"IBLOCK_TYPE" => "catalog",
							"SECTION_CODE" => "",
							"SECTION_FIELDS" => array(
								0 => "",
								1 => "",
							),
							"SECTION_ID" => "",
							"SECTION_URL" => "",
							"SECTION_USER_FIELDS" => array(
								0 => "",
								1 => "",
							),
							"SHOW_PARENT_NAME" => "Y",
							"TOP_DEPTH" => "2",
							"VIEW_MODE" => "LINE"
						),
						false
					);?>
				</td>
				<td>
					<?$APPLICATION->IncludeComponent(
				    	"bitrix:menu", 
				    	"sitemap_places", 
				    	array(
				    		"ALLOW_MULTI_SELECT" => "N",
				    		"CHILD_MENU_TYPE" => "left",
				    		"DELAY" => "N",
				    		"MAX_LEVEL" => "1",
				    		"MENU_CACHE_GET_VARS" => array(
				    		),
				    		"MENU_CACHE_TIME" => "3600",
				    		"MENU_CACHE_TYPE" => "N",
				    		"MENU_CACHE_USE_GROUPS" => "Y",
				    		"ROOT_MENU_TYPE" => "places",
				    		"USE_EXT" => "N",
				    		"COMPONENT_TEMPLATE" => "sitemap_places"
				    	),
				    	false
				    );?>
				</td>
	    		<td>
				    <h2><?=GetMessage("DISHES");?></h2>
				    <?CModule::IncludeModule("iblock");
					$db_list = CIBlockSection::GetList(Array("sort"=>"asc"), Array("IBLOCK_ID" => 4, "!CODE" => false), false, Array("UF_DTYPE_CATEGORY"));
					while($ar_result = $db_list->GetNext()) {
					  	if ($ar_result["IBLOCK_SECTION_ID"]) {
					    	$types[$ar_result["IBLOCK_SECTION_ID"]]["SUBTYPES"][] = array("TITLE" => $ar_result["NAME"], "PATH" => "/".$ar_result["CODE"]);
					  	} else {
					      	$types[$ar_result["ID"]] = array("TITLE" => $ar_result["NAME"], "PATH" => "/".$ar_result["CODE"]);    
					  	}	
					}
					//dump($types);
					?>
					<ul>
				  		<?foreach ($types as $type) {?>
				    		<li class="level-1"><a href="<?=$type["PATH"]?>"><?=$type["TITLE"]?></a></li>
				    		<?foreach ($type["SUBTYPES"] as $subtype) {?>
				       		<li class="level-2"><a href="<?=$subtype["PATH"]?>"><?=$subtype["TITLE"]?></a></li>
				      		<?}?>
				  		<?}?>
					</ul>
				</td>
			</tr>
		</tbody>
    </table>
<?}?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>