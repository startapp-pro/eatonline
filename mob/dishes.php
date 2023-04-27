<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
setPageTitle("Блюда");
$APPLICATION->SetPageProperty("nav_title", "EATonline");
$APPLICATION->SetPageProperty("content_class", "dishes");
$APPLICATION->SetPageProperty("show_tabs", true);
$APPLICATION->SetPageProperty("current_tab", "dishes");
$APPLICATION->SetPageProperty("show_basket", true);
$APPLICATION->SetPageProperty("main_page", true);
$APPLICATION->SetPageProperty("data_page", "dishes");

CModule::IncludeModule("iblock");
$db_list = CIBlockSection::GetList(Array("sort"=>"asc"), Array("IBLOCK_ID" => 4, "!CODE" => false), false, Array("UF_DTYPE_CATEGORY", "UF_DTYPE_COL_ICON"));
$dishTypes = 0;
$goodsTypes = 0;

while($ar_result = $db_list->GetNext()) {
		
	if ($ar_result["IBLOCK_SECTION_ID"]) {
		$types[$ar_result["IBLOCK_SECTION_ID"]]["SUBTYPES"][] = array(
																  "TITLE" => $ar_result["NAME"],
																  "PATH" => "/".$ar_result["CODE"],
																);
	} else {
		if ($ar_result["UF_DTYPE_CATEGORY"] == 1) {
			$dishTypes++;
		} else {
			$goodsTypes++;
		}
		$types[$ar_result["ID"]] = array(
									"ID" => $ar_result["ID"],
									"TITLE" => $ar_result["NAME"],
									"PATH" => "/".$ar_result["CODE"],
									"TYPE" => $ar_result["UF_DTYPE_CATEGORY"],
									"IMAGE" => $ar_result["UF_DTYPE_COL_ICON"],
								  );
	}

}

if ($dishTypes > 0 && $goodsTypes > 0) {
	
	$tab1["title"] = "Блюда";
	$tab1["link"] = "tab-dishes";
	$tab2["title"] = "Товары";
	$tab2["link"] = "tab-goods";
	$APPLICATION->SetPageProperty("toolbar", Array($tab1, $tab2));
}

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_after.php");?>

<?function drawTypes($data, $type) {
	//dump($data);?>
	<div class="list-block types-list">
		<ul>
			<?foreach($data as $dishType) {
				
				//TODO $dishType["PATH"];
				
				if ($dishType["TYPE"] == $type && $dishType["IMAGE"]) {?>
				<li>
					<a href="<?=$dishType["PATH"]?>" class="item-link">
						<div class="item-content type">
							<div class="item-media">
								<?if ($dishType["IMAGE"]) {
								$coloredImage = CFile::ResizeImageGet($dishType["IMAGE"],
								Array('width'=>96, 'height'=>96), BX_RESIZE_IMAGE_EXACT, true);?>
								<img src="<?=$coloredImage["src"]?>">
								<?} else {?>
								<img src="/include/img_mob/dtype.jpg">
								<?}?>
							</div>
							<div class="item-inner">
								<div class="item-title"><?=$dishType["TITLE"]?></div>
							</div>
						</div>
					</a>
				</li>
					<?//foreach($dishType["SUBTYPES"] as $subType){?>
						<!--li>
							<a href="<?//=$subType["PATH"]?>" class="item-link">
								<div class="item-content subtype">
									<div class="item-inner">
										<div class="item-title"><?//=$subType["TITLE"]?></div>
									</div>
								</div>
							</a>
						</li-->
					<?//}?>
				<?}?>
			<?}?>
		</ul>
	</div>
<?}?>

<div class="tabs">
	<?if ($dishTypes > 0) {?>
	<div id="tab-dishes" class="tab active">
		<?drawTypes($types, "1");?>
	</div>
	<?}?>
	<?if ($goodsTypes > 0) {?>
	<div id="tab-goods" class="tab">
		<?drawTypes($types, "2");?>
	</div>
	<?}?>
</div>


<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>