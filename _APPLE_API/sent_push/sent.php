<?

function replace_unicode_escape_sequence($match) {
    return mb_convert_encoding(pack('H*', $match[1]), 'UTF-8', 'UCS-2BE');
}

function send_ios_push($message, $device_token) {
	
    $sound = 'default';
    $development = false;
    $payload = array();
    $payload["aps"] = array('alert' => $message, 'sound' => $sound);
    $payload = json_encode($payload);
    $payload = preg_replace_callback('/\\\\u([0-9a-f]{4})/i', 'replace_unicode_escape_sequence', $payload);
 
    $apns_url = NULL;
    $apns_cert = NULL;
    $apns_port = 2195;
 
    if($development) {
        $apns_url = 'gateway.sandbox.push.apple.com';
        $apns_cert = 'eo-dev.pem';
    } else {
        $apns_url = 'gateway.push.apple.com';
        $apns_cert = 'pushcert.pem';
    }
 
    if (file_exists($apns_cert)) {
		//echo("<br/>cert file exists<br/>");
	} else {
		//echo("<br/>cert file not exists<br/>");
	}
       
    $result = 0;
    $stream_context = stream_context_create();
    stream_context_set_option($stream_context, 'ssl', 'local_cert', $apns_cert);
    stream_context_set_option($stream_context, 'ssl', 'passphrase', 'anapa2015');
 
    $apns = stream_socket_client('ssl://' . $apns_url . ':' . $apns_port, $error, $error_string, 2, STREAM_CLIENT_CONNECT, $stream_context);

	$apns_message = chr(0) . chr(0) . chr(32) . pack('H*', str_replace(' ', '', $device_token)) . chr(0) . chr(strlen($payload)) . $payload;
	
	$result = fwrite($apns, $apns_message, strlen($apns_message));
	echo $result.",";

    socket_close($apns);
    fclose($apns);
    return $result;
  }

?>