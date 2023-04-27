<?php

function sendGoogleCloudMessage( $data, $ids )
{

    $apiKey = 'AIzaSyBybPL5LJTAE2oMUP8nV98ZjyR6avCnW28';
    $url = 'https://android.googleapis.com/gcm/send';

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


$data = array( 'message' => "test");
$tokens = array( 
'c1uTY015_FE:APA91bG2xgyxWncN4tmgCHTRmt7hWQaMMQTjmfNEyzg9tjvHAS01aLv8GT4w79yMSEOBH7wJzB8XsTgoe-LD4Ko1B-TlSwF0H2LN8ZaLuBVMUf__ASNjIQTqzmEmFfy-czJQ2l2sQqu3'
 );

sendGoogleCloudMessage( $data, $tokens );


?>
