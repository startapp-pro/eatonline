<?
function allActions() {
	CModule::IncludeModule("iblock");
	global $DB;
	$strSql = "SELECT * FROM b_iblock_element WHERE IBLOCK_ID=8";	
	$res = $DB->Query($strSql);
	$actions = array();
	while($arElement = $res->GetNext()) {
		if ($arElement["ACTIVE"] == "Y") {
			
			$plSql = "SELECT * FROM b_iblock_element_property WHERE IBLOCK_ELEMENT_ID = ".$arElement['ID'];	
			$acRes = $DB->Query($plSql);
			while($arProperties = $acRes->GetNext()) {
				switch ($arProperties['IBLOCK_PROPERTY_ID']){
					case "68":
						$actionType = $arProperties['VALUE'];
					break;
					case "69":
						$actionPlace = $arProperties['VALUE'];
					break;
				}
			}
			$actions[$actionPlace]["type"] = $actionType;
			$actions[$actionPlace]["pic"] = $arElement["DETAIL_PICTURE"];
			$actions[$actionPlace]["place"] = $actionPlace;
			
			$obElement = CIBlockElement::GetByID($actionPlace);
			if($arEl = $obElement->GetNext()) 
				$actions[$actionPlace]["place_code"] = $arEl["CODE"];
		}
	}
	return $actions;
}

function checkBanners () {
	$today = date("d.m.Y");
	CModule::IncludeModule("iblock");
	$res = CIBlockElement::GetList(Array(), Array('IBLOCK_ID'=> 14, 'ACTIVE'=>'Y'), false, false, Array("ID", "PROPERTY_BANNER_PLACE", "PROPERTY_SHOW_DAYS", "DETAIL_PICTURE"));
	$banner = false;
	while($ob = $res->GetNextElement()) {
		$bannerFields = $ob->GetFields();

		if ($today == $bannerFields["PROPERTY_SHOW_DAYS_VALUE"]) {
	 
			$placeRes = CIBlockElement::GetByID($bannerFields["PROPERTY_BANNER_PLACE_VALUE"]);
			if($ar_res = $placeRes->GetNext()) { 
				if ($ar_res["IBLOCK_SECTION_ID"] == currentCity()) {
					$banner["ID"] = $bannerFields["ID"];
					$banner["LINK"] = "/".$ar_res["CODE"];
					$banner["IMG"] = CFile::GetPath($bannerFields["DETAIL_PICTURE"]);
				}

			}
			continue;
		}
		
	}
	if ($banner) {?>
	<script type="text/javascript">
		$(document).ready(function() {
			setTimeout(function() { 
				var cookieBanner = $.cookie('bk_banner<?=$banner["ID"]?>_showed');		
				if (!cookieBanner) {
					$.magnificPopup.open({
						items: {
							src: $('<div><a href="<?=$banner["LINK"]?>"><img src="<?=$banner["IMG"]?>"></a></div>'),
						},
						type: 'inline'
					});
					$.cookie('bk_banner<?=$banner["ID"]?>_showed', 'yes', {expires: 43200, path: '/' });
				}
			}, 2000);
		});
	</script>
	<?}
}


?>