<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
/**
 * @var $USER
 */

require_once '../vendor/autoload.php';

$client = new Google_Client();

//$client->setAuthConfig('./relax-net-56e47708f31b.json'); // путь до ключа
$client->setAuthConfig('./taxieconom-aa2c551c0113.json'); // путь до ключа
$client->addScope('https://www.googleapis.com/auth/indexing');
$client->setUseBatch(true);

$service = new \Google_Service_Indexing($client);
$batch = $service->createBatch();

$httpClient = $client->authorize();

$fileName = sprintf('%s/%s', $_SERVER['DOCUMENT_ROOT'], '/include/taxi.csv');
$row_number = 0;
$file_out = file($fileName);

$i = 0;
foreach ($file_out as $url) {

    if (!empty($url) || ++$i <= 200) {
        $postBody = new \Google_Service_Indexing_UrlNotification();
        $postBody->setType('URL_UPDATED');
        $postBody->setUrl($url);
        $batch ->add($service->urlNotifications->publish($postBody));
    } else {
        break;
    }
}

$results = $batch->execute();

foreach ($results as $result) {
    Logger::dump($result, false);
}

    file_put_contents(sprintf('%s/%s', $_SERVER['DOCUMENT_ROOT'], '/include/out.csv'), $file_out);

//file_put_contents("rob.txt", $file_out[$row_number], FILE_APPEND);
//
//echo "$file_out[$row_number]";
//unset($file_out[$row_number]);
//

//
//if ($handle = fopen($fileName, 'r')) {
//    while ($data = fgetcsv($handle, 1000, ';')) {
//        CFG::dump($data);
//    }
//    fclose($handle);
//}