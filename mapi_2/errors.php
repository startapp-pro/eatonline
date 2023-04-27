<?
if ($_REQUEST['device'] == 'android'){
	$f= fopen("android_error_log.txt", "a");
		$error = "=============================\r\n";
		$error .= "Time: ".date("l dS of F Y H:i:s")."\r\n";
		$error .= "Error: ".$_REQUEST['text']."\r\n";
		//$error .= "Type of error: ".$_REQUEST['TypeOfError']."\r\n";
		//$error .= "Stack: ".$_REQUEST['Stack']."\r\n";
		fputs($f, $error);
	fclose($f);
	die ('{"status":"ok"}');
}

if ($_REQUEST['device'] == 'ios'){
	$f= fopen("ios_error_log.txt", "a");
		$error = "=============================\r\n";
		$error .= "Time: ".date("l dS of F Y H:i:s")."\r\n";
		$error .= "Error: ".$_REQUEST['text']."\r\n";
		$error .= "OS version: ".$_REQUEST['version']."\r\n";
		fputs($f, $error);
	fclose($f);
	die ('{"result":"written"}');
}?>