<?

function delayForRepeats($repeats) {
	if ($repeats < 4) {
		$delay = 30;
	} elseif ($repeats == 4) {
		$delay = 300;
	} else {
		$delay = 86400;
	}
	return $delay;
} 

function checkResendTime($phone) {
	
	$sessionKey = (string)$phone."_CODE";

	if (!$_SESSION[$sessionKey]) {
		$sessionArr["CODE"] = rand(1000, 9999);
		$sessionArr["LAST_SEND_TIME"] = time();
		$sessionArr["REPEATS"] = 1;
		$_SESSION[$sessionKey] = $sessionArr;

		$resendTime = delayForRepeats($sessionArr["REPEATS"]);		
		return $resendTime;
	} else {
		$resendTime = $_SESSION[$sessionKey]["LAST_SEND_TIME"] - time() + delayForRepeats($_SESSION[$sessionKey]["REPEATS"]);
		
		/*if ($resendTime < 1) {
			$sessionArr["LAST_SEND_TIME"] = time();
			$sessionArr["REPEATS"] = $_SESSION[$sessionKey]["REPEATS"] + 1;

			if (!$_SESSION[$sessionKey]["CODE"]) {
				$sessionArr["CODE"] = rand(1000, 9999);
			} else {
				$sessionArr["CODE"] = $_SESSION[$sessionKey]["CODE"];
			}

			$_SESSION[$sessionKey] = $sessionArr;

			if ($_REQUEST['debug'] == "true") {
				writeToLog("sent_code for:".$_REQUEST['phone'], $sessionArr["CODE"]);
			} else {
				$smstext = "Ваш проверочный код: ".$sessionArr["CODE"];
				send_sms($_REQUEST['phone'], $smstext);
			}

			$resendTime = delayForRepeats($sessionArr["REPEATS"]);
		}*/
		return $resendTime;
	}
	
}

?>