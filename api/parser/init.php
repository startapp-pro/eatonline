<?

if (empty($_SERVER['DOCUMENT_ROOT'])) {
    $_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../../');
}

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';
/**
 * Парсинг SCV файлов. Пример запуска:
php api\parser\init.php was
 */

define('BX_BUFFER_USED', true);
define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('NO_AGENT_STATISTIC', true);
define('STOP_STATISTICS', true);
define('SITE_ID', 's1');

try {
    Bitrix\Main\Loader::includeModule('iblock');
} catch (Exception $e) {
    echo 'Unable to include iblock module';
    exit;
}

if ($argv[1]) {

    $fileDir = sprintf('%s/%s', $_SERVER['DOCUMENT_ROOT'], $argv[1]);

    if (file_exists($fileDir)) {

        $PARSER = new CSVParser($fileDir);
        $PARSER->initParsing();
        $PARSER->showTable();

    } else {
        echo 'Файл не найден!';
    }
} else {
    echo 'Не задан путь к файлу!';
}

$fileDir = sprintf('%s/local/parsedPlaces/%s.csv', $_SERVER['DOCUMENT_ROOT'], $fileName);