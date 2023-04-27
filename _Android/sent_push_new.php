<?php

function sendGoogleCloudMessage( $data, $ids )
{

    $senderID = '332518271971';
    $apiKey = 'AAAATWuiK-M:APA91bFxqzUBRai7yq-bAg56DxmJKlFJuAvHqfs2pry8iVGURMB2a3iOp9-FDJYrfIuk63YReS1fifPNt_jd2N2XKn7lR-PvOlwGBXoRe6cU1CpJWmDq-O-_yeo7K_p1oWyRBTHPOxXH';
    $url = 'https://fcm.googleapis.com/fcm/send';
    $post = '{ "notification": {"title": "Title", "body": "Message"},
     "to" : "csNNav95kf0:APA91bELktavbl_5GflXBMEQXyS_k2uM2k_6VdAC_1owKJC4dBvFCsYZyzD-EFx83AoMiZyRSwpnM2eBhyX9fWJ1OPXJUJTukHKsfX15EcFoAqiWdacnGHwb1esgG9B_gOKPvPSc8v21"}';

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

    $result = curl_exec( $ch );

    if ( curl_errno( $ch ) )
    {
        echo 'GCM error: ' . curl_error( $ch );
    }

    curl_close( $ch );

    echo $result;
}


?>
