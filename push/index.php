<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("PUSH - рассылка");
$APPLICATION->SetAdditionalCSS("/push/styles.css");
//$APPLICATION->AddHeadScript("/push/scripts.js");
?>
<?
global $USER;
$groupID = 6;
if ($USER->IsAdmin() || in_array($groupID,$USER->GetUserGroupArray())) {
	//include ("ajax/push/send.php");
	//echo sendGoogleCloudNotification ("title", "text", "csNNav95kf0:APA91bELktavbl_5GflXBMEQXyS_k2uM2k_6VdAC_1owKJC4dBvFCsYZyzD-EFx83AoMiZyRSwpnM2eBhyX9fWJ1OPXJUJTukHKsfX15EcFoAqiWdacnGHwb1esgG9B_gOKPvPSc8v21");
	//echo sendApplePushNotification("title", "text", "62d10efa865d4d3ca932951cabe9793b003fc0a81662c3f2da673237f61100a6");

	$arFilter = Array("IBLOCK_ID"=>"13", "SECTION_ID"=>"170");
	$res = CIBlockElement::GetList(Array(), $arFilter, false, false, $arSelect);
	$androidTokens = Array();
	while($ob = $res->GetNextElement()) {
		$i++;
		$arFields = $ob->GetFields();
		$androidTokens[] = $arFields["DETAIL_TEXT"];
	}
	echo "Android устройств: ".count($androidTokens)."<br/>";


	$arFilter = Array("IBLOCK_ID"=>"13", "SECTION_ID"=>"169");
	$res = CIBlockElement::GetList(Array(), $arFilter, false, false, $arSelect);
	$iosTokens = Array();
	while($ob = $res->GetNextElement()) {
		$arFields = $ob->GetFields();
		$iosTokens[] = $arFields["DETAIL_TEXT"];
	}
	echo "iOS устройств: ".count($iosTokens);?>

	<form method="POST" action="" class="push-form">

		<label>Город:</label>
		<select name="city" onchange="">
			<option value="all" selected="selected">все</option>
			<option value="today">сегодня</option>
		</select>

		<label><input name="ios" type="checkbox" checked/> IOS</label>
		<label><input name="android" type="checkbox" checked/> Android</label>
		<input name="title" type="text" placeholder="Заголовок">
		<textarea class="form-control" rows="5" name="message" id="message" placeholder="Текст уведомления"></textarea>
		<button type="submit">Отправить</button>
	</form>

<?}?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>