<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("PUSH - рассылка");
$APPLICATION->SetAdditionalCSS("/push/styles.css");
//$APPLICATION->AddHeadScript("/push/scripts.js");

function sendApplePushNotification ($title, $text, $token) {

    $sound = 'default';
    $development = false;
    $payload = array();
    $payload["aps"] = array('alert' => array('title' => $title, 'body' => $text)/*, 'sound' => $sound*/);
    $payload = json_encode($payload);
    $payload = preg_replace_callback('/\\\\u([0-9a-f]{4})/i', 'replace_unicode_escape_sequence', $payload);
    $apns_url = 'gateway.push.apple.com'; // 'gateway.sandbox.push.apple.com';
    $apns_cert = 'pushcert.pem'; // 'eo-dev.pem';
    $apns_port = 2195;
  
    if (file_exists($apns_cert)) {
    	$result = 0;
	    $stream_context = stream_context_create();
	    stream_context_set_option($stream_context, 'ssl', 'local_cert', $apns_cert);
	    stream_context_set_option($stream_context, 'ssl', 'passphrase', 'anapa2015');
	    $apns = stream_socket_client('ssl://' . $apns_url . ':' . $apns_port, $error, $error_string, 2, STREAM_CLIENT_CONNECT, $stream_context);
		$apns_message = chr(0) . chr(0) . chr(32) . pack('H*', str_replace(' ', '', $token)) . chr(0) . chr(strlen($payload)) . $payload;
		$result = fwrite($apns, $apns_message, strlen($apns_message));
	    socket_close($apns);
	    fclose($apns);
	    return $result;
	} else {
		return "no certificate";
	}
}

?>
<?
global $USER;
$groupID = 6;
//if ($USER->IsAdmin() || in_array($groupID,$USER->GetUserGroupArray())) {
	//include ("ajax/push/send.php");
	//echo sendGoogleCloudNotification ("title", "text", "csNNav95kf0:APA91bELktavbl_5GflXBMEQXyS_k2uM2k_6VdAC_1owKJC4dBvFCsYZyzD-EFx83AoMiZyRSwpnM2eBhyX9fWJ1OPXJUJTukHKsfX15EcFoAqiWdacnGHwb1esgG9B_gOKPvPSc8v21");
	echo sendApplePushNotification("title", "text", "fn-EebMx-03OtE3NWNBvsy:APA91bEJl7lyH2EDsuj4ORbSrwPFPTqi31nwkmWiR9_Ryq_UFvrFTuFXkdXTySvqxbep0ZS7rA_17UUm5k-zC7i_6VkwymIzi8htAZnuz9VWJGI0hW21k6wV2BiPP-_vdKbutBoi_S7Z");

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

<?//}?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>