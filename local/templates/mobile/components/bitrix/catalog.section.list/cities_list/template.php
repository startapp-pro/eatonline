<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$this->setFrameMode(true);
$curCity = currentCity();


$domains = explode(".", $_SERVER["SERVER_NAME"]);
if (count($domains) > 2) {
	$currentDomain = $domains[1].".".$domains[2];
} else {
	$currentDomain = $domains[0].".".$domains[1];
}
?>

<div class="list-block no-hairlines no-hairlines-between cities">
	<ul>
	<?foreach($arResult["SECTIONS"] as $arSection) {?>
		<?
		if (!$arSection["IBLOCK_SECTION_ID"]) {
	  		$citiesCodes[$arSection["ID"]] = $arSection["CODE"];
	  		$link = $arSection["CODE"].".".$currentDomain."/";
	  	} else {
	  		$link = $citiesCodes[$arSection["IBLOCK_SECTION_ID"]].".".$currentDomain."/"."?district=".$arSection["CODE"];
	  	}
		?>
		<li>
			<a href="http://<?=$link?>" class="item-link external<?echo ($arSection["DEPTH_LEVEL"] == 2) ? "" : " city"?>" data-id="<?=$arSection["ID"]?>" data-code="<?=$arSection["CODE"]?>">
				<div class="item-content">
					<?if ($arSection["ID"] == $curCity) {?>
					<div class="item-media">
						<img src="/include/img_mob/im_city.png" width="24">
					</div>
					<?}?>
					<div class="item-inner<?echo ($arSection["DEPTH_LEVEL"] == 2) ? " sublevel" : ""?>">
						<div class="item-title"><?=$arSection["NAME"]?></div>
					</div>
				</div>
			</a>
		</li>
	<?}?>
	</ul>
</div>