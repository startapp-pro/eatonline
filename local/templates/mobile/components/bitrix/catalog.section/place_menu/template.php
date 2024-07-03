<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$this->setFrameMode(true);
$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH."/js/place_menu.js");
$tablesNum = numberOfTables($_REQUEST["ID"]);

//$GLOBALS["placeClosed"] = true;

$currentBasket = currentBasketWithRecords();
$favouriteDishes = json_decode($_COOKIE["favourite_dishes"]);

if ($_COOKIE["OPEN_TYPE"]) {
	$openType = $_COOKIE["OPEN_TYPE"];
	unset($_COOKIE['OPEN_TYPE']);
    setcookie('OPEN_TYPE', '', time() - 3600, '/');
}

?>

<?
function printDishCell($dish, $currentBasket, $favouriteDishes) {

$dishActive = true;
$dishPassiveMessage = "";
$smImage = CFile::ResizeImageGet($dish["PICTURE"]["ID"], 
							Array('width'=>192, 'height'=>170), 
							BX_RESIZE_IMAGE_EXACT, true);?>

<li class="dish-block<?
	if ($dish['ID'] == $_REQUEST["dish"]) echo " pulsing";
	//if (!$dish['DELIVERY']) echo " no-d";
	//if (!$dish['TAKEAWAY']) echo " no-t";
	//if (!$dish['RESERVATION']) echo " no-r";
	?>">

	<a href="<?=$dish["PICTURE"]["SRC"]?>" class="dish-back">
		<div class="dish-image" style="background-image: url('<?=$smImage["src"]?>');"></div>
	</a>
	<div class="dish-info" data-description="<?=$dish["DETAIL_TEXT"]?>">
		<div class="title"><?=$dish["NAME"]?></div>			
		<div class="details"><?=$dish["DETAIL_TEXT"]?></div>
		<div class="weight"><?=$dish["WEIGHT"]?> <?=$dish["W_UNITS"]?></div>
		<div class="dweight"><?=$dish["DET_WEIGHT"]?></div>
		<div class="price"><?=$dish["PRICE"]." ".GetMessage("RUB")?></div>
		<div class="block-favourite<?if (in_array(intval($dish["ID"]), $favouriteDishes)) echo " active";?>" data-id="<?=$dish["ID"]?>"></div>
		<?if ($GLOBALS["placeClosed"]) {?>
			<button type="button" class="button button-fill button-raised color-gray closed"><?=GetMessage("DISH_PLACE_CLOSED")?></button>
		<?} else {?>
			<?$inBasket = false;
            foreach($currentBasket as $dishId => $record) {
                if($dishId == $dish["ID"]) {
                    $inBasket = true;
                    $amount = $record["QUANTITY"];
                    $recordID = $record["RECORD_ID"];
                }
            }?>
			<a href="#" class="button enabled at-basket button-fill button-raised<?echo ($inBasket) ? " in-basket" : ""?>" data-id="<?=$dish['ID'];?>" data-record="<?=$recordID?>">
				<span class="add"><?=GetMessage("DISH_AT_BASKET")?></span>
				<span class="minus">-</span>
				<span class="quantity"><span class="quantity-val"><?=$amount?></span> <?=GetMessage("SHT")?></span>
				<span class="plus">+</span>
			</a>
		<?}?>
	</div>	
</li>
<?}?>


<?
$allDishTypes = array();
$subtypeParents = array();
$dishTypes = CIBlockSection::GetList(Array("left_margin"=>"asc"), array('IBLOCK_ID' => 4), false, Array("UF_TYPE_ICON"));
while ($arSection = $dishTypes->Fetch()) {
	if ($arSection["DEPTH_LEVEL"] == 1) {
		$type = array("ID"=>$arSection["ID"], "NAME"=>$arSection["NAME"], "ICON"=>$arSection["UF_TYPE_ICON"], "EMPTY"=> true);
		$allDishTypes[$arSection["ID"]] = $type;
	} else {
		$subtype = array("ID"=>$arSection["ID"], "NAME"=>$arSection["NAME"], "EMPTY"=> true);
		$allDishTypes[$arSection["IBLOCK_SECTION_ID"]]["SUBTYPES"][$arSection["ID"]] = $subtype;
		$subtypeParents[$arSection["ID"]] = $arSection["IBLOCK_SECTION_ID"];
	}
}
?>

<?foreach($arResult["ITEMS"] as $arElement) {  // заполнение блюдами
	$weightUnits = GetMessage("GRAM");
	if ($arElement["PROPERTIES"]["DISH_BY_UNITS"]["VALUE"]) $weightUnits = $arElement["PROPERTIES"]["DISH_BY_UNITS"]["VALUE"];
	$dish = array("ID"=>$arElement["ID"], 
				"NAME"=>$arElement["NAME"], 
		 "DETAIL_TEXT"=>$arElement["DETAIL_TEXT"], 
			  "WEIGHT"=>$arElement["CATALOG_WEIGHT"], 
			 "W_UNITS"=>$weightUnits, 
		  "DET_WEIGHT"=>$arElement["PROPERTIES"]["DISH_DET_WEIGHT"]["VALUE"], 
			   "PRICE"=>$arElement["PRICES"]["BASE"]["VALUE"], 
			 "PICTURE"=>$arElement["DETAIL_PICTURE"],
			 "ADD_URL"=>$arElement["ADD_URL"]);
	
	if ($allDishTypes[$arElement["IBLOCK_SECTION_ID"]]) { // если блюдо не в подтипе, а в типе
		$allDishTypes[$arElement["IBLOCK_SECTION_ID"]]["DISHES"][] = $dish;
		$allDishTypes[$arElement["IBLOCK_SECTION_ID"]]["EMPTY"] = false;
	} else {	// если блюдо в подтипе
		$parentID = $subtypeParents[$arElement["IBLOCK_SECTION_ID"]];
		$allDishTypes[$parentID]["SUBTYPES"][$arElement["IBLOCK_SECTION_ID"]]["DISHES"][] = $dish;
		$allDishTypes[$parentID]["SUBTYPES"][$arElement["IBLOCK_SECTION_ID"]]["EMPTY"] = false;
		$allDishTypes[$parentID]["EMPTY"] = false;
	}
}
?>

<?$typeActive = true;
foreach($allDishTypes as $type) { // создание заголовков типов и удаление лишних
	if ($GLOBALS["startType"]) {
		$typeActive = false;
		if ($type["ID"] == $GLOBALS["startType"]) $typeActive = true;
	}
	if ($_GET["mtype"]) {
		$typeActive = false;
		if ($type["ID"] == $_GET["mtype"]) $typeActive = true;
	}

	if (!$type["EMPTY"]) {
		foreach($type["SUBTYPES"] as $subtype){
			if ($subtype["EMPTY"]) 
				unset($allDishTypes[$type["ID"]]["SUBTYPES"][$subtype["ID"]]);
		}
		$typeActive = false;
	} else {
		unset($allDishTypes[$type["ID"]]);
	}
}?>

<?//dump($allDishTypes)?>

<div class="list-block accordion-list<?if ($GLOBALS["placeClosed"]) echo " place-closed"?>">
	<ul id="place-menu" class="<?=$GLOBALS["activeService"]?>">
	<?foreach($allDishTypes as $type) {
		$icon = CFile::ResizeImageGet($type["ICON"], 
			Array('width'=>48, 'height'=>48), 
			BX_RESIZE_IMAGE_EXACT, true);
		?>
		
		<li class="accordion-item<?if ($openType == $type["ID"]) echo " accordion-item-expanded scroll-to-me";?>">
			<a href="#" class="item-link">
				<div class="item-content">
					<div class="item-media">
						<img src="<?=$icon['src']?>" width="24">
					</div>
					<div class="item-inner type">
						<div class="item-title"><?=$type["NAME"]?></div>
					</div>
				</div>
			</a>
			<div class="accordion-item-content">

				<?if ($type["SUBTYPES"]) {?>
				<div class="list-block accordion-list">
					<ul>
						<?foreach($type["SUBTYPES"] as $subtype){?>
						<li class="accordion-item">
							<a href="#" class="item-link">
								<div class="item-content">
									<div class="item-inner subtype">
										<div class="item-title type"><?=$subtype["NAME"]?></div>
									</div>
								</div>
							</a>
							<div class="accordion-item-content">
								<div class="list-block dishes-list">
									<ul>
									<?foreach($subtype["DISHES"] as $dish){?>
										<?printDishCell($dish, $currentBasket, $favouriteDishes);?>
									<?}?>
									</ul>
								</div>
							</div>
						</li>
						<?}?>
					</ul>
				</div>
				<?} else {?>
				<div class="list-block dishes-list">
					<ul>
					<?foreach($type["DISHES"] as $dish){?>
						<?printDishCell($dish, $currentBasket, $favouriteDishes);?>
					<?}?>
					</ul>
				</div>
				<?}?>
			</div>
		</li>
		
	<?}?>
	</ul>
</div>