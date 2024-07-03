<?
function sendFirebasePush($registatoin_ids, $notification) {
	$notification["sound"] = "default";
	$url = 'https://fcm.googleapis.com/fcm/send';
	$fields = array(
		'to' => $registatoin_ids,
		'notification' => $notification,
		'data' => $notification
	);
	$headers = array('Authorization:key=AAAATWuiK-M:APA91bGIcns7FxaeJPJTI7qC4A7TvWaN-_mKXGj-cdWrKtcAVDvt7alnEwcq5RyWx9RjDiet78SWEB7TbMmdzXoI8iFWD7rNXjsC0z-B65PlFpxKeSHLi19p3AGROdhqsymyrpIluSH7', 'Content-Type:application/json');
	// Open connection
	$ch = curl_init();
	// Set the url, number of POST vars, POST data
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_POST, true);
	curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	// Disabling SSL Certificate support temporarly
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
	$result = curl_exec($ch);
	if ($result === FALSE) {
	  die('Curl failed: ' . curl_error($ch));
	}
	curl_close($ch);
	//return $result;
}

function reserveSentSMS ($number, $text) {
	$text = iconv('UTF-8', 'WINDOWS-1251', $text);
	$u = 'http://smsc.ru/sys/send.php';
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_HEADER, 0);
	curl_setopt($ch, CURLOPT_TIMEOUT, 10);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS,
	'login='.urlencode('eatonline').'&psw='.urlencode('anapasms').'&phones='.$number.'&mes='.urlencode($text));
		curl_setopt($ch, CURLOPT_URL, $u);
		$u = trim(curl_exec($ch));
	curl_setopt($ch, CURLOPT_URL, $u);
	$u = trim(curl_exec($ch));
	curl_close($ch);
}


function sendPush($device, $title, $text, $token) {
	//writeToLog("sendPush", "device: ".$device." text: ".$text);
	$url = 'http://eatonline.ru/ajax/push/send.php';
	$fields = array(
		'device' => $device,
		'title' => $title,
		'text' => $text,
		'token' => $token
	);
	$postvars = http_build_query($fields);
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_POST, count($fields));
	curl_setopt($ch, CURLOPT_POSTFIELDS, $postvars);
	$result = curl_exec($ch);
	curl_close($ch);
}


function sendOrderToKenguru($orderPrice, $address, $clientName, $clientPhone, $placeID) {
	$orderPrice = 1200;
	if ($orderPrice < 500) {
		$orderPriceId = 5;
	} elseif ($orderPrice >= 500 && $orderPrice < 1500) {
		$orderPriceId = 6;
	} elseif ($orderPrice >= 1500 && $orderPrice < 3000) {
		$orderPriceId = 7;
	} else {
		$orderPriceId = 8;
	}

	$url = 'https://ks-kenguru.ru/ajax/add_order.php';
	$fields = array(
		'external' => 'true',
		'user' => $placeID,
		'address' => $address,
		'city' => 1,
		'order_price' => $orderPriceId,
		'client_name' => $clientName,
		'client_phone' => $clientPhone,
		'time_after' => 25
	);
	$postvars = http_build_query($fields);
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_HEADER, 0);
	curl_setopt($ch, CURLOPT_TIMEOUT, 10);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_POST, count($fields));
	curl_setopt($ch, CURLOPT_POSTFIELDS, $postvars);
	$result = curl_exec($ch);
	curl_close($ch);

}


function sendEmail($to, $subject, $body) {
	/*$eol="\n";
	$headers = 'From: EATonline <admin@eatonline.ru>'.$eol;
	$headers .= 'Reply-To: EATonline <admin@eatonline.ru>'.$eol;
	$headers .= 'Return-Path: EATonline <admin@eatonline.ru>'.$eol;
	$headers .= 'Errors-To: solyanic@rambler.ru'; */

	$headers = "MIME-Version: 1.0\r\n";
	$headers .= "Content-type: text/html; charset=utf-8\r\n";
	$headers .= "From: admin@eatonline.ru\r\n";
	return mail($to, $subject, $body, $headers);
}

function sendHtmlEmail($to, $subject, $body) {
	$headers = "From: admin@eatonline.ru\r\n";
	$headers .= "Reply-To: admin@eatonline.ru\r\n";
	$headers .= "CC: susan@example.com\r\n";
	$headers .= "MIME-Version: 1.0\r\n";
	$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
	return mail($to, $subject, $body, $headers);
}


function send_sms($to, $msg) {
	if (!checkForBan($to)) {
		if (COption::GetOptionString("askaron.settings", "UF_SMS_SERVICE") == "3") {
			$u = 'http://www.websms.ru/http_in6.asp';
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_HEADER, 0);
			curl_setopt($ch, CURLOPT_TIMEOUT, 10);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_POSTFIELDS, 'Http_username='.urlencode('eatonline').'&Http_password='.urlencode('anapasms').'&Phone_list='.$to.'&Message='.urlencode($msg));
			curl_setopt($ch, CURLOPT_URL, $u);
			$u = trim(curl_exec($ch));
			curl_close($ch);
			preg_match("/message_id\s*=\s*[0-9]+/i", $u, $arr_id );
			$id = preg_replace("/message_id\s*=\s*/i", "", @strval($arr_id[0]) );
			return $id;
		} elseif (COption::GetOptionString("askaron.settings", "UF_SMS_SERVICE") == "4") {
			reserveSentSMS($to, $msg);
			return 1;
		}
	}
}

function send_sms_redsms($to, $msg) {
	if (!checkForBan($to)) {
		$login = 'eatonline';
		$ts = 'ts-value-' . time();
		$api_key = 'sCSHtfxIZcGyxmFZTlXwIzPx';
		$secret = md5($ts . $api_key);


		$ch = curl_init();

		curl_setopt($ch, CURLOPT_URL, 'https://cp.redsms.ru/api/message');
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
		    'login: ' . $login,
		    'ts: ' . $ts,
		    'secret: ' . $secret,
		    'Content-type: application/json'
		]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
		    'route' => 'sms',
		    'from' => 'eatonline',
		    'to' => '+'.$to,
		    'text' => $msg
		]));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

		$response = curl_exec($ch);
		$info = curl_getinfo($ch);

		curl_close($ch);

		$response_data = json_decode($response);
	//	 print_r($info['http_code']);
	//	 print_r($response_data);
	}
}

function send_sms_aero($to, $msg)
{
    if (!checkForBan($to)) {
        if (COption::GetOptionString("askaron.settings", "UF_SMS_SERVICE") == "3") {
            include_once $_SERVER["DOCUMENT_ROOT"] . '/local/php_interface/include/SmsaeroApiV2.class.php';
            $smsaero_api = new SmsaeroApiV2('1relax@bk.ru', 'VZoQSjkq5sxq5NFx96yaYbkVy3U6', 'eatonline');
            $smsaero_api->send($to, $msg, 'DIRECT');
            return 123;
        } elseif (COption::GetOptionString("askaron.settings", "UF_SMS_SERVICE") == "4") {
            send_sms_aero($to, $msg);
            return 1;
        }
    }
}


function send_cheap_sms($to, $msg) {
	$u = 'http://www.websms.ru/http_in6.asp';
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_HEADER, 0);
	curl_setopt($ch, CURLOPT_TIMEOUT, 10);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS,
	'Http_username='.urlencode('eatonline2').'&Http_password='.urlencode('anapasms').'&Phone_list='.$to.'&Message='.urlencode($msg));
	curl_setopt($ch, CURLOPT_URL, $u);
	$u = trim(curl_exec($ch));
	curl_close($ch);
	preg_match("/message_id\s*=\s*[0-9]+/i", $u, $arr_id );
	$id = preg_replace("/message_id\s*=\s*/i", "", @strval($arr_id[0]) );
	return $id;
}


function sendVoiceMessage($to, $msg) {
	$u = 'https://cab.websms.ru//http_in5.asp';
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_HEADER, 0);
	curl_setopt($ch, CURLOPT_TIMEOUT, 10);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS,
	'http_username='.urlencode('eatonline').'&http_password='.urlencode('anapasms').'&phone_list='.$to.'&message='.urlencode($msg).'&mode=voice&fromPhone=79180401843');
	curl_setopt($ch, CURLOPT_URL, $u);
	$u = trim(curl_exec($ch));
	curl_close($ch);
	preg_match("/packet_id\s*=\s*[0-9]+/i", $u, $arr_id );
	$id = preg_replace("/packet_id\s*=\s*/i", "", @strval($arr_id[0]) );
	return $id;
}

function sendVoiceCodeRedSms($to, $code) {
	$login = 'eatonline';
	$ts = 'ts-value-' . time();
	$api_key = 'sCSHtfxIZcGyxmFZTlXwIzPx';
	$secret = md5($ts . $api_key);

	$ch = curl_init();

	curl_setopt($ch, CURLOPT_URL, 'https://cp.redsms.ru/api/message');
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_HTTPHEADER, [
	    'login: ' . $login,
	    'ts: ' . $ts,
	    'secret: ' . $secret,
	    'Content-type: application/json'
	]);
	curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
	    'route' => 'fcall',
	    'to' => '+'.$to,
	    'text' => $code
	]));
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

	$response = curl_exec($ch);
	$info = curl_getinfo($ch);

	curl_close($ch);

	$response_data = json_decode($response);
	 //print_r($info['http_code']);
	 //print_r($response_data);
}

function sendVoiceMessageRedSms($to, $msg) {
	$login = 'eatonline';
	$ts = 'ts-value-' . time();
	$api_key = 'sCSHtfxIZcGyxmFZTlXwIzPx';
	$secret = md5($ts . $api_key);

	$ch = curl_init();

	curl_setopt($ch, CURLOPT_URL, 'https://cp.redsms.ru/api/message');
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_HTTPHEADER, [
	    'login: ' . $login,
	    'ts: ' . $ts,
	    'secret: ' . $secret,
	    'Content-type: application/json'
	]);
	curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
	    'route' => 'voice',
	    'from' => '79587091516',
	    'to' => '+'.$to,
	    'text' => $msg
	]));
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

	$response = curl_exec($ch);
	$info = curl_getinfo($ch);

	curl_close($ch);

	$response_data = json_decode($response);
	// print_r($info['http_code']);
	// print_r($response_data);
}


function getMessageDeliveryStatusDescription($statusId) {
	switch ($statusId) {
	case 6:
		return "äîñòàâëåíî";
	default:
		return "íå èçâåñòåí";
	}
}


function getMessageDeliveryStatus($packetId) {
	$u = 'https://cab.websms.ru/http_out5.asp';
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_HEADER, 0);
	curl_setopt($ch, CURLOPT_TIMEOUT, 10);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS,
	'http_username='.urlencode('eatonline').'&http_password='.urlencode('anapasms').'&packet_id='.$packetId);
	curl_setopt($ch, CURLOPT_URL, $u);
	$u = trim(curl_exec($ch));
	curl_close($ch);
	preg_match("/result_id\s*=\s*[0-9]+/i", $u, $arr_id );
	$resultId = preg_replace("/result_id\s*=\s*/i", "", @strval($arr_id[0]) );
	return $resultId;
}



?>