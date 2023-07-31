<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<a class="main-nav__button" href="/places/"><?=GetMessage("PLACES")?><?drawSVG("menu_expand_arrow.svg")?></a>

<? var_dump($arResult);?>
<?if (!empty($arResult)) {?>
	<ul class="main-nav-submenu">
	<?foreach($arResult as $arItem) {
		if($arParams["MAX_LEVEL"] == 1 && $arItem["DEPTH_LEVEL"] > 1) {
			continue;
		}
		if ($arItem["SELECTED"]) {
			$GLOBALS["CURRENT_PLACE_TYPE"] = $arItem["TEXT"];
		}?>
			<li><a href="<?=$arItem["LINK"]?>"<?echo ($arItem["SELECTED"]) ? "class=\"selected\"":""?>><?=$arItem["TEXT"]?></a></li>
	<?}?>
	</ul>
<?}?>
