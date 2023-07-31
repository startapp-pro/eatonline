<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
//$this->setFrameMode(true);
?>

<?if ($arResult["SECTIONS_COUNT"] > 0) {?>

	<?foreach ($arResult['SECTIONS'] as $arSection)
	{
		
		dump($arSection);
		
		if ($arSection["UF_DTYPE_COL_ICON"]) { 
			$imageSRC = CFile::GetPath($arSection["UF_DTYPE_COL_ICON"]);
			?>
			<a href="?dtype=<?=$arSection["ID"]?>" class="dtype row">
				<div class="dtype_image" style="background-image: url('<? echo $imageSRC; ?>');"></div>
				<h2 class="dtype_name"><? echo $arSection['NAME']; ?></h2>
			</a>	
		<?
		}
	}
	unset($arSection);
	?>
<?}?>
