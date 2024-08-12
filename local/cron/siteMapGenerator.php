<?

if (empty($_SERVER['DOCUMENT_ROOT'])) {
    $_SERVER['HTTP_HOST'] = CEnvironment::getParam('fullSiteLink');
    $_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../../');
}

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

//parse_str($argv[1], $params);
//$ratingValue = (int)$params['ratingValue'];

define('BX_BUFFER_USED', true);
define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('NO_AGENT_STATISTIC', true);
define('STOP_STATISTICS', true);
define('SITE_ID', 's1');

try {
    Bitrix\Main\Loader::includeModule('iblock');
} catch (Exception $e) {
    Logger::log('Unable to include iblock module');
    exit;
}

class SitemapGenerator
{
    private static $siteMapPath;
    public function __construct()
    {
        CModule::IncludeModule('iblock');
        self::$siteMapPath = $_SERVER['DOCUMENT_ROOT'] . '/sitemap/';
    }

    public function CreateSiteMap()
    {
        global $w3cDateTime;

        $dateTime = new DateTime();
        $w3cDateTime = $dateTime->format("Y-m-d\TH:i:s.z\Z");

        $this->CreatePagesFile();
        $this->CreateCitiesFiles();
        $this->CreateMainFile();

        echo 'sitemap successfully created' . PHP_EOL;
    }

    private function CreateMainFile()
    {
        $fileString = '<?xml version="1.0" encoding="UTF-8"?><sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        $dh = opendir(self::$siteMapPath);
        while (($file = readdir($dh)) !== false) {
            if ($file != '.' && $file != '..' && !is_dir(self::$siteMapPath.$file) && $file[0] != '.') {
                $fileString .= sprintf('<sitemap><loc>%s/sitemap/' . $file . '</loc></sitemap>', CEnvironment::getParam('fullSiteLink'));
            }
        }
        closedir($dh);

        $fileString .= '</sitemapindex>';
        $this->CreateXmlFile('sitemap.xml', $fileString, false);
    }

    private function CreatePagesFile()
    {
        $arPaths = [
            CEnvironment::getParam('fullSiteLink') . '',
            CEnvironment::getParam('fullSiteLink') . '/about',
            CEnvironment::getParam('fullSiteLink') . '/agreement',
            CEnvironment::getParam('fullSiteLink') . '/partner',
            CEnvironment::getParam('fullSiteLink') . '/static-pages/privacy-web.php',
        ];

        $fileString = $this->GenerateXmlString($arPaths);
        $this->CreateXmlFile('staticPages.xml', $fileString);
    }

    private function CreateCitiesFiles()
    {
        $arFilter = [
            'IBLOCK_ID' => CPlace::$iBlockId,
            'ACTIVE' => 'Y'
        ];

        $arSelect = [
            'ID',
            'CODE'
        ];

        $res = CIBlockSection::GetList(['SORT' => 'ASC'], $arFilter, false, $arSelect, false);
        while ($arRes = $res->Fetch()) {
            if (!empty($arRes['CODE'])) {
                $this->createCityFile($arRes['CODE']);
            }
        }
    }

    private function createCityFile($cityCode)
    {
        $arPaths = [];

        $arFilter = [
            'IBLOCK_ID' => CPlace::$iBlockId,
            'ACTIVE' => 'Y'
        ];

        $arSelect = [
            'ID',
            'CODE'
        ];

        // Обработка заведений
        $res = CIBlockElement::GetList(['SORT' => 'ASC'], $arFilter,false,false, $arSelect);
        while ($arRes = $res->Fetch()) {
            if (!empty($arRes['CODE'])) {
                $arPaths[] = sprintf('https://%s.%s/place/%s', $cityCode, CEnvironment::getParam('domainName'), $arRes['CODE']);
            }
        }

        $arFilter = [
            'IBLOCK_ID' => CDishes::$iBlockId,
            'ACTIVE' => 'Y'
        ];

        // Обработка сортировки по блюдам
        $res = CIBlockSection::GetList(['SORT' => 'ASC'], $arFilter,false, $arSelect);
        while ($arRes = $res->Fetch()) {
            if (!empty($arRes['CODE'])) {
                $arPaths[] = sprintf('https://%s.%s/dishes/%s', $cityCode, CEnvironment::getParam('domainName'), $arRes['CODE']);
            }
        }

        $fileString = $this->GenerateXmlString($arPaths);
        $this->CreateXmlFile($cityCode . '.xml', $fileString);
    }

    /**
     * Генерирует xml разметку
     * @param $arPaths
     * @return string
     */
    private function GenerateXmlString($arPaths)
    {
        global $w3cDateTime;
        $fileString = '';

        if (!empty($arPaths)) {
            $fileString = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

            foreach ($arPaths as $path) {
                $path .= $path != '' && strpos($path, '.php') === false ? '/' : '';
                $fileString .= '<url><loc>' . $path . '</loc><lastmod>' . $w3cDateTime . '</lastmod><changefreq>daily</changefreq><priority>0.75</priority></url>';
            }

            $fileString .= '</urlset>';
        }

        return $fileString;
    }

    private function CreateXmlFile($fileName, $fileString, $toSMDir = true)
    {
        if (strlen($fileString) > 0) {
            $fullPath = $_SERVER['DOCUMENT_ROOT'];
            if ($toSMDir) {
                $fullPath .= '/sitemap/';
            } else {
                $fullPath .= '/';
            }

            if(!file_exists($fullPath)) {
                touch($fullPath);
                chmod($fullPath, 0777);
            }

            $filePath = fopen($fullPath . $fileName, 'w+') or die('error' . PHP_EOL);
            fwrite($filePath, $fileString);
            fclose($filePath);
        }
    }
}

$event = new SitemapGenerator();
$event->CreateSiteMap();