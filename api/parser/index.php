<? require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
/**
 * Шлюз для парсинга (CSV, HTML)
 * /api/parser/index.php?fileName=Eisk_Sushi&savePlaces=Y&cityID=456
 * @global $USER
 */

use Bitrix\Main\Application;

$request = Application::getInstance()->getContext()->getRequest();
?>
<style type="text/css">
    body {
        background: #232529;
    }
    table {
        width: 100%;
        border: 1px solid #399;
        border-spacing: 7px 5px;
    }
    td {
        background: #79553d ;
        border: 1px solid #333;
        padding: 5px;
    }
</style>
<a href="<?= sprintf('%s/bitrix/admin/parser.php', CEnvironment::getParam('fullSiteLink')) ?>">вернуться</a>

<?
if ($fileName = $request->get('fileName')) {

    $fileDir = sprintf('%s/local/parsedPlaces/%s.csv', $_SERVER['DOCUMENT_ROOT'], $fileName);

    if ($fileName && file_exists($fileDir)) {

        $PARSER = new CSVParser($fileDir);
        $weekDays = array_flip(CDateTimeHelper::$weekDays);

        if ($cityID = $request->get('cityID')) {

            if ($placeType = $request->get('placeMarker')) {
                $PARSER->changePlaceType($placeType);
            }
            $PARSER->initParsing($cityID);
            $PARSER->showTable();
            if ($request->get('deleteFile') == 'Y') $PARSER->deleteFile();

        } else {
            Logger::dump('Отсутствует параметр: идентификатор города');
        }
    } else {
        echo sprintf('<span style="color: #FFF">Файл с именем "%s" не найден!</span>', $fileName);
    }
} elseif ($entityID = $request->get('entityID')) {

    $HTMLParser = new HTMLParser();
    $parsingEntity = $HTMLParser->getParsingEntityByID($entityID);

    if ($entityID && $parsingEntity && $USER->isAdmin()) {

        $PARSER = new HTMLParser($parsingEntity['CODE']);
        $PARSER->start();
        $PARSER->showResult();
    } else {
        echo 'Настройки парсера не найдены!';
    }
}

?>

