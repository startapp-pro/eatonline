<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$this->setFrameMode(true);
$curCity = currentCity();
$curCityName = cityNameMob($curCity);


$domains = explode(".", $_SERVER["SERVER_NAME"]);
if (count($domains) > 2) {
	$currentDomain = $domains[1].".".$domains[2];
} else {
	$currentDomain = $domains[0].".".$domains[1];
}

?>

<li class="main-nav-city">
	<a class="main-nav__button" href="/"><?=$curCityName["parent"]?><?drawSVG("menu_expand_arrow.svg")?></a>
	<span class="main-nav-city__district"><?=$curCityName["child"]?></span>
	<ul class="main-nav-submenu">
	  <?foreach($arResult["SECTIONS"] as $arSection) {
	  	if (!$arSection["IBLOCK_SECTION_ID"]) {
	  		$citiesCodes[$arSection["ID"]] = $arSection["CODE"];
	  		$link = $arSection["CODE"].".".$currentDomain;
	  	} else {
	  		$link = $citiesCodes[$arSection["IBLOCK_SECTION_ID"]].".".$currentDomain."?district=".$arSection["CODE"];
	  	}?>
	  	<li class="<?echo ($arSection["DEPTH_LEVEL"] == 1) ? "main-nav-submenu__city" : ""?>">
	  	  <?//dump($arSection);?>
	  	  <a href="http://<?=$link?>"<?echo ($arSection["ID"] == $curCity) ? " class=\"main-nav-submenu__selected\"" : ""?>z><?=$arSection["NAME"]?></a>
	  	</li>
	  <?}?>
	</ul>
</li>
