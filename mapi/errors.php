<?
if ($_REQUEST['device'] == 'android'){
	$f= fopen("android_error_log.txt", "a");
		$error = "=============================\r\n";
		$error .= "Time: ".date("l dS of F Y H:i:s")."\r\n";
		$error .= "Type of error: ".$_GET['TypeOfError']."\r\n";
		$error .= "Text of error: ".$_GET['TextOfError']."\r\n";
		$error .= "Stack: ".$_GET['Stack']."\r\n";
		$error .= "User: ".iconv ('utf8', 'CP1251', $_GET['User'])."\r\n";
		fputs($f, $error);
	fclose($f);
	die ('{"status":"ok"}');
}
?>