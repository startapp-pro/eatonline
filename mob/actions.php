<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
setPageTitle("Афиша");
$APPLICATION->SetPageProperty("nav_title", "EATonline");
$APPLICATION->SetPageProperty("content_class", "actions");
$APPLICATION->SetPageProperty("show_tabs", true);
$APPLICATION->SetPageProperty("current_tab", "actions");
$APPLICATION->SetPageProperty("show_basket", true);
$APPLICATION->SetPageProperty("main_page", true);
$APPLICATION->SetPageProperty("data_page", "actions");
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_after.php");?>

<?foreach($GLOBALS["all_actions"] as $action) {	
	$picture = cropImage($action["pic"], 400, 1000, true);
	switch ($action["type"]){
		case "33":
			$actionType = "action";
			break;
		case "34":
			$actionType = "sale";
			break;
		case "62":
			$actionType = "news";
			break;
	}?>
	<a href="/<?=$action["place_code"]?>" class="content-block">
		<img class="img-responsive lazy lazy-fadein" data-src="<?=$picture?>"/>
		<div class="actions-marker <?=$actionType?>"></div>
	</a>
<?}?>


<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>