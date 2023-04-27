<?


function replace_unicode_escape_sequence($match) {
    return mb_convert_encoding(pack('H*', $match[1]), 'UTF-8', 'UCS-2BE');
}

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


function sendGoogleCloudNotification ($title, $text, $token) {

    $senderID = '332518271971';
    $apiKey = 'AAAATWuiK-M:APA91bFxqzUBRai7yq-bAg56DxmJKlFJuAvHqfs2pry8iVGURMB2a3iOp9-FDJYrfIuk63YReS1fifPNt_jd2N2XKn7lR-PvOlwGBXoRe6cU1CpJWmDq-O-_yeo7K_p1oWyRBTHPOxXH';
    $url = 'https://fcm.googleapis.com/fcm/send';
    $post = '{ "notification": {"title": "'.$title.'", "body": "'.$text.'"}, "to" : "'.$token.'"}';

    $headers = array( 
                        'Authorization: key=' . $apiKey,
                        'Content-Type:application/json',
                        'Sender: id=' . $senderID
                    );

    $ch = curl_init();
    curl_setopt( $ch, CURLOPT_URL, $url );
    curl_setopt( $ch, CURLOPT_POST, true );
    curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers );
    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
    curl_setopt( $ch, CURLOPT_SSL_VERIFYHOST, 0 );
    curl_setopt( $ch, CURLOPT_SSL_VERIFYPEER, false );
    curl_setopt( $ch, CURLOPT_POSTFIELDS, $post );
    $result = json_decode(curl_exec($ch));
    if ( curl_errno( $ch ) ) {
        //echo 'GCM error: ' . curl_error( $ch );
    }
    curl_close( $ch );
	//dump($result);	
    return $result->success;
}

if ($_REQUEST["device"] == "ios") {
	$result = sendApplePushNotification($_REQUEST["title"], $_REQUEST["text"], $_REQUEST["token"]);
	echo $result;
} elseif ($_REQUEST["device"] == "android") {
	$result = sendGoogleCloudNotification($_REQUEST["title"], $_REQUEST["text"], $_REQUEST["token"]);
	echo $result;
}

?>