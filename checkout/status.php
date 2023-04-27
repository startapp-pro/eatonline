<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH . '/js/status.js');
setPageTitle(GetMessage("STATUS_TITLE"));

if ($_REQUEST["number"]) {
	$status = getOrderStatus($_REQUEST["number"]);
}?>
<div class="status">
    <h2 class="status-question"><?=GetMessage("STATUS_WHAT");?></h2>
    <div class="status-test">
        <input type="text" placeholder="<?=GetMessage("STATUS_NUMBER");?>" value="<?=$_REQUEST["number"]?>">
        <button><span><?=GetMessage("STATUS_CHECK");?></span><img src="/include/img/indicator.gif" alt=""></button>
    </div>
    <div class="status-state">
        <?if ($status) {
            switch ($status) {
                case "P":
                    echo GetMessage("STATUS_ACCEPTED");
                    break;
                case "N":
                    echo GetMessage("STATUS_PROCESSING");
                    break;
                case "C":
                    echo GetMessage("STATUS_CANCELED");
                    break;
                case "S":
                    echo GetMessage("STATUS_NOT_FOUND");
                    break;
            }
        }?>
    </div>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>