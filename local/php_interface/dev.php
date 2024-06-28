<?

define('BX_BUFFER_USED', true);
define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('NO_AGENT_STATISTIC', true);
define('STOP_STATISTICS', true);
define('SITE_ID', 's1');

if (empty($_SERVER['DOCUMENT_ROOT'])) {
    $_SERVER['HTTP_HOST'] = 'http://eatonline.local/';
    $_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../../');
}

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

while (ob_get_level()) {
    ob_end_flush();
}

try {
    Bitrix\Main\Loader::includeModule('iblock');
} catch (Exception $e) {
    echo 'Unable to include iblock module';
    exit;
}

/**
 *
 * Class dev
 */
class DEV
{

    private const SPEC_SYMBOLS = ['[', ']', '(', ')', '/', '\\', ',', '.', '?', '!', '#', '$', '%', '*', '&'];

    /**
     * @param $someShit
     */
    public function someShit($someShit)
    {
        try {

            echo sprintf('Vanya: %s%s', $someShit, PHP_EOL);

        } catch (Exception $exception) {
            print_r(sprintf('ERROR: %s', $exception->getMessage()));
        }
    }

    public static function changePlacesCodes($sectionID)
    {
        $places = CPlace::getInstance()->getPlaces(
            [
                'SECTION_ID' => $sectionID
            ]);
        foreach ($places as $place) {

            $code = str_replace(['_', '__', '--', ' '], '-', $place['CODE']);
            $code = str_replace(self::SPEC_SYMBOLS, '', $code);

            if ($place['CODE'] !== $code) {
                CPlace::getInstance()->updateElement($place['ID'], ['CODE' => $code]);
                Logger::print(sprintf('%s (SECTION_ID: %s) changed to %s%s', $place['CODE'], $place['IBLOCK_SECTION_ID'], $code, PHP_EOL));
            }
        }
        Logger::print('Finished');
    }
}

$dev = new DEV();
$dev->someShit($argv[1]);