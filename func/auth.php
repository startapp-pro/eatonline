<?
function delayForRepeatCode($repeats) {
	if ($repeats < 4) {
		$delay = 30;
	} elseif ($repeats == 4) {
		$delay = 300;
	} else {
		$delay = 86400;
	}
	return $delay;
} 

function sentCheckingCode ($phone, $debug = false, $sms = false) {
	$phone = (string)trimTelephone($phone);
	$sessionKey = getSessionHash();//$phone."_CODE";
	
	if (!$_SESSION[$sessionKey]) {
		$sessionArr["CODE"] = rand(1000, 9999);
		$sessionArr["CODE_STR"] = $sessionArr["CODE"]." ";
		$sessionArr["CODE_STR"] = $sessionArr["CODE_STR"][0].' '.$sessionArr["CODE_STR"][1].' '.$sessionArr["CODE_STR"][2].' '.$sessionArr["CODE_STR"][3];
		$sessionArr["LAST_SEND_TIME".($sms ? "_SMS": "")] = time();
		$sessionArr["REPEATS"] = 1;
		$_SESSION[$sessionKey] = $sessionArr;

		if ($debug) {
			writeToLog("sent_code for:".$phone, $sessionArr["CODE"]);
		} else {
			if ($sms) {
				$smstext = "Ваш код авторизации: ".$sessionArr["CODE"].". EatOnline.ru";
				send_sms_redsms($phone, $smstext);
			}
			else {
				sendVoiceCodeRedSms($phone, $sessionArr["CODE"]);
			}
		}

		$resendTime = delayForRepeatCode($sessionArr["REPEATS"]);
	} else {
		$resendTime = $_SESSION[$sessionKey]["LAST_SEND_TIME".($sms ? "_SMS": "")] - time() + delayForRepeatCode($_SESSION[$sessionKey]["REPEATS"]);
		if ($resendTime < 1) {
			$sessionArr["LAST_SEND_TIME".($sms ? "_SMS": "")] = time();
			$sessionArr["REPEATS"] = $_SESSION[$sessionKey]["REPEATS"] + 1;

			if (!$_SESSION[$sessionKey]["CODE"]) {
				$sessionArr["CODE"] = rand(1000, 9999);
			} else {
				$sessionArr["CODE"] = $_SESSION[$sessionKey]["CODE"];
			}
			$sessionArr["CODE_STR"] = $sessionArr["CODE"]." ";
			$sessionArr["CODE_STR"] = $sessionArr["CODE_STR"][0].' '.$sessionArr["CODE_STR"][1].' '.$sessionArr["CODE_STR"][2].' '.$sessionArr["CODE_STR"][3];

			$_SESSION[$sessionKey] = $sessionArr;

			if ($debug) {
				writeToLog("sent_code for:".$phone, $sessionArr["CODE"]);
			} else {
				if ($sms) {
					$smstext = "Ваш код авторизации: ".$sessionArr["CODE"].". EatOnline.ru";
					send_sms_redsms($phone, $smstext);
				}
				else {
					sendVoiceCodeRedSms($phone, $sessionArr["CODE"]);
				}
			}

			$resendTime = delayForRepeatCode($sessionArr["REPEATS"]);
		}
	}
	$result["resend_delay"] = delayForRepeatCode($_SESSION[$sessionKey]["REPEATS"]);
	$result["resend_current"] = delayForRepeatCode($_SESSION[$sessionKey]["REPEATS"]) - $resendTime;
	if ($debug) {
		$result["code"] = $sessionArr["CODE"]." - ".$sessionKey;
	}
	
	return $result;
}

function checkCode ($phone, $code) {
	//$phone = (string)trimTelephone($phone);
	$sessionKey = getSessionHash();//$phone."_CODE";
	$savedCode = $_SESSION[$sessionKey]["CODE"];
	
	//echo "sessionKey: ".$sessionKey;
	//echo " | savedCode: ".$savedCode;
	//echo " | code: ".$code;

	if (intval($code) === intval($savedCode)) {
		$_SESSION[$sessionKey] = false;
		$userCreateResult = createUser($phone, win("Клиент"));
		$rsUser = CUser::GetByLogin($phone);
		if($arUser = $rsUser->Fetch()) {
			$userID = $arUser["ID"];
			global $USER;
			$result["authorise"] = $USER->Authorize($userID, true);
			$result["hash"] = base64_encode($userID);//$USER->GetSessionHash();
			$result["userId"] = $userID;
			$result["email"] = $USER->GetEmail();
			$result["userName"] = utf($arUser["NAME"]);//$USER->GetFirstName();
			$result["login"] = $USER->GetLogin();

			//var_dump($USER->GetSessionHash());
		}
		$result["result"] = $userCreateResult;
	} else {
		$result["error"] = $sessionKey." - ".$savedCode;
	}
	return $result;
}

function loginByHash($phone, $hash) {
	//$phone = (string)trimTelephone($phone);
	global $USER;
	$userID = base64_decode($hash);
	return $USER->Authorize($userID, true);
	//return $USER->LoginByHash($phone, $hash);	
}

function udateProfile($hash, $name, $email) {
	$userID = base64_decode($hash);
	$user = new CUser;
	$fields = Array(
		"NAME" => $name,
		"EMAIL" => $email
	);
	$user->Update($userID, $fields);
}


?>