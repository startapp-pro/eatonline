<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("тестовая");
set_time_limit(1000);

?>

<?
global $USER;
$groupID = 6;

if ($USER->IsAdmin() || in_array($groupID,$USER->GetUserGroupArray())) {
?>

<?
$arFilter = Array("IBLOCK_ID"=>"13", "SECTION_ID"=>"169");
$res = CIBlockElement::GetList(Array(), $arFilter, false, false, $arSelect);

$iosTokens = Array();


while($ob = $res->GetNextElement()) {
	$arFields = $ob->GetFields();
	$iosTokens[] = $arFields["DETAIL_TEXT"];
}

/*for ($i = 0; $i < 2; $i++) {
	$iosTokens[] = "12345";
}
$iosTokens[] = "8a1392c047de5c1a2bfa73885e4a2917a2f48e0934ab790c0cc5c383782a675a";*/

echo "IOS устройств: ".count($iosTokens)."<br/>";


if (isset($_POST['message'])) {
	$message = iconv ('WINDOWS-1251', 'utf8', htmlspecialcharsbx($_POST['message']));
	include ("sent.php");
	
	$result = 0;
	foreach($iosTokens as $token) {
		$result = send_ios_push($message, $token);
		if ($result == 83)
			echo $token." - Отправлено<br/>";
		if ($result == 80)
			echo $token." - Отключил<br/>";
		if ($result == 54)
			echo $token." - Отсутствует<br/>";
	}
}
?>
	<form method="POST" action="">
		<textarea class="form-control" rows="5" name="message" id="message" placeholder="текст уведомления" style="min-width: 800px; min-height: 300px; display: block;  margin-bottom: 15px;"></textarea>
		<button type="submit">Отправить</button>
	</form>

<?}?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>