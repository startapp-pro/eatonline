<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Bitrix\Main\HttpApplication;
use Bitrix\Main\Loader;
use Bitrix\Main\Config\Option;

$cacheArr = array(
    'staticCacheName' => Option::get("r52.pwa", "static_cache_name"),
    'assetsURLs' => array(
        '/r52-pwa/pwa-offline/offline.html',
    ),
);

echo json_encode($cacheArr);
?>