<?php

$tokens = array( 
'f6RbEDlCF9I:APA91bH8YfPv_0Pu6WKz7XIWJS20YbTH0Msqm524p5Gb93rt8Pcj07W3Ni35N1TLOTk2p222vFUDbIRz1DfyfSpSnNtnPyuv-jt6vDS6YAcmvghPGeuflq-Cz49qapYX63ZlaBH7y5TL'
 );

sendGoogleCloudMessage(319, 'Тестовый пуш', $tokens);
//sendGoogleCloudMessage(0, 'Тестовый пуш', $tokens);

function sendGoogleCloudMessage( $place, $mes, $ids )
{
    $apiKey = 'AIzaSyBybPL5LJTAE2oMUP8nV98ZjyR6avCnW28';
    $url = 'https://android.googleapis.com/gcm/send';

    $data = array( 
	'message' => $mes,
	'place' => $place
	);

    $post = array(
                    'registration_ids'  => $ids,
                    'data'              => $data,
                    );

    $headers = array( 
                        'Authorization: key=' . $apiKey,
                        'Content-Type: application/json'
                    );

    $ch = curl_init();

    curl_setopt( $ch, CURLOPT_URL, $url );
    curl_setopt( $ch, CURLOPT_POST, true );
    curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers );
    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
    curl_setopt( $ch, CURLOPT_POSTFIELDS, json_encode( $post ) );

    $result = curl_exec( $ch );

    if ( curl_errno( $ch ) )
    {
        echo 'GCM error: ' . curl_error( $ch );
    }

    curl_close( $ch );

    echo $result;
}


?>
