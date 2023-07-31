<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<h2><?=GetMessage("PLACES")?></h2>
<?if (!empty($arResult)) {?>
	<ul>
	<?foreach($arResult as $arItem) {
		if($arParams["MAX_LEVEL"] == 1 && $arItem["DEPTH_LEVEL"] > 1) {
			continue;
		}
		if ($arItem["SELECTED"]) {
			$GLOBALS["CURRENT_PLACE_TYPE"] = $arItem["TEXT"];
		}?>
		<li class="level-1"><a href="<?=$arItem["LINK"]?>"><?=$arItem["TEXT"]?></a></li>
	<?}?>
	</ul>
<?}?>

