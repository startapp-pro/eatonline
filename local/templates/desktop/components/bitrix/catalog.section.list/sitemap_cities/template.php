<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$this->setFrameMode(true);
$curCity = currentCity();
$curCityName = cityNameMob($curCity);

$domains = explode(".", $_SERVER["SERVER_NAME"]);
if (count($domains) > 2) {
	$currentDomain = $domains[1].".".$domains[2];
} else {
	$currentDomain = $domains[0].".".$domains[1];
}?>
<h2><?=GetMessage("CITIES")?></h2>
<ul>
  <?foreach($arResult["SECTIONS"] as $arSection) {
  	if (!$arSection["IBLOCK_SECTION_ID"]) {
  		$citiesCodes[$arSection["ID"]] = $arSection["CODE"];
  		$link = $arSection["CODE"].".".$currentDomain;
  	} else {
  		$link = $citiesCodes[$arSection["IBLOCK_SECTION_ID"]].".".$currentDomain."?district=".$arSection["CODE"];
  	}?>
  	<li class="<?echo ($arSection["DEPTH_LEVEL"] == 1) ? "level-1" : "level-2"?>">
  	  <?//dump($arSection);?>
  	  <a href="http://<?=$link?>"><?=$arSection["NAME"]?></a>
  	</li>
  <?}?>
</ul>
