<? require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_before.php';
/**
 * @var $APPLICATION
 * @var $ENTITY_ID
 * @var $FILE_NAME
 * @var $CITY_ID
 * @var $PLACE_MARKER
 * @var $DELETE_FILE
 * @var $DELETE_SECTIONS
 * @var $DELETE_ENTITY
 * @var $DELETE_PLACE
 * @var $CODE
 * @var $URL
 * @var $RULE_MENU
 * @var $RULE_DISH
 * @var $RULE_DISH_NAME
 * @var $RULE_DISH_PRICE
 * @var $RULE_DISH_WEIGHT
 * @var $RULE_DISH_DESCRIPTION
 * @var $RULE_DISH_PICTURE
 * @var $RULE_DISH_LINK
 * @var $GO_TO_CATEGORIES
 * @var $GO_TO_DISHES
 * @var $RULE_DISH_LINK
 * @var $RULE_CATEGORIES
 * @var $message
 * @var $start
 * @var $save
 * @var $back
 * @var $openPlaceParser
 * @var $startHTMLParse
 * @var $RESULT
 */
use \Bitrix\Main\Loader;
use Bitrix\Main\Application;

// Получение прав для проверки доступа к модулю
$POST_RIGHT = $APPLICATION->GetGroupRight('parser');

// если нет прав - отправим к форме авторизации с сообщением об ошибке
if ($POST_RIGHT == 'D') {
    $APPLICATION->AuthForm(GetMessage('ACCESS_DENIED'));
}

$APPLICATION->SetTitle('парсер');

IncludeModuleLangFile(__FILE__);

$aTabs = [
    [
        'TAB' => 'HTML парсер',
        'TITLE' => 'HTML парсер',
        'DIV' => 'edit1'
    ],
    [
        'TAB' => 'CSV Парсер',
        'TITLE' => 'CSV Парсер',
        'DIV' => 'edit2'
    ]
];

// отрисовываем форму, для этого создаем новый экземпляр класса CAdminTabControl, куда и передаём массив с настройками
$tabControl = new CAdminTabControl(
    'tabControl',
    $aTabs
);

// подключаем модуль для того что бы был видем класс ORM
Loader::includeModule('parser');

$request = Application::getInstance()->getContext()->getRequest();
$mess = $request->get('mess');

if (!$ENTITY_ID && $request->get('entityID')) {
    $ENTITY_ID = $request->get('entityID');
    $openPlaceParser = true;
}

// Сохранение параметров HTML-парсера
if ($save || $startHTMLParse) {
    CParser::getInstance()->updateElementProperties(
        $ENTITY_ID,
        [
            'URL' => $URL,
            'RULE_MENU' => $RULE_MENU,
            'RULE_DISH' => $RULE_DISH,
            'RULE_DISH_NAME' => $RULE_DISH_NAME,
            'RULE_DISH_PRICE' => $RULE_DISH_PRICE,
            'RULE_DISH_WEIGHT' => $RULE_DISH_WEIGHT,
            'RULE_DISH_DESCRIPTION' => $RULE_DISH_DESCRIPTION,
            'RULE_DISH_PICTURE' => $RULE_DISH_PICTURE,
            'GO_TO_CATEGORIES' => $GO_TO_CATEGORIES,
            'GO_TO_DISHES' => $GO_TO_DISHES,
            'RULE_DISH_LINK' => $RULE_DISH_LINK,
            'RULE_CATEGORIES' => $RULE_CATEGORIES,
        ]
    );

    // LocalRedirect("/bitrix/admin/parser.php?mess=ok&ENTITY_ID=" . $ENTITY_ID);
}

if (!empty($startHTMLParse)) {
    LocalRedirect(sprintf('%s/api/parser/index.php?entityID=%s', CEnvironment::getParam('fullSiteLink'), $ENTITY_ID));
} elseif (!empty($startCSVParse)) {
    LocalRedirect(sprintf(
            '%s/api/parser/index.php?fileName=%s&cityID=%s&placeMarker=%s&deleteFile=%s',
            CEnvironment::getParam('fullSiteLink'),
            $FILE_NAME,
            $CITY_ID,
            $PLACE_MARKER,
            $DELETE_FILE ? 'Y' : 'N'
        ));
}

$parsingEntities = CParser::getInstance()->getElementsByFilter(['ACTIVE' => 'Y']);

if ($ENTITY_ID) {
    $selectedEntity = CParser::getInstance()->getParsingEntityByID($ENTITY_ID);
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_after.php';

// Если пришёл результат работы парсера - сохраняем данные
if ($res = $request->get('RESULT') && $arDishes = $request->get('dishes')) {
    $PARSER = new HTMLParser($selectedEntity['CODE']);
    $PARSER->saveItems($arDishes);
    CAdminMessage::ShowMessage(['MESSAGE' => 'Блюда заведения обновлены успешно', 'TYPE' => 'OK']);
}

if ($action = $request->get('clearPlace') && $ENTITY_ID) {
    $PARSER = new HTMLParser($selectedEntity['CODE']);
    $PARSER->clearPlace($DELETE_SECTIONS, $DELETE_ENTITY, $DELETE_PLACE);
    CAdminMessage::ShowMessage(['MESSAGE' => 'Очистка блюд заведения завершена', 'TYPE' => 'OK']);
}

if ($mess == 'ok') {
    CAdminMessage::ShowMessage(['MESSAGE' => 'Параметры сохранены', 'TYPE' => 'OK']);
}

if ($message) {
    echo $message->Show();
}
?>
<form method="POST" action="<?= $APPLICATION->GetCurPage() ?>" enctype="multipart/form-data" name="post_form">
<?
echo bitrix_sessid_post();

$tabControl->Begin();
$tabControl->BeginNextTab();
$arFieldTypes = [
    'S' => 'text',
    'L' => 'checkbox',
    'C' => ''
];
$fileList = glob(sprintf('%s/local/parsedPlaces/*.csv', $_SERVER['DOCUMENT_ROOT']));
$citiesList = CCity::getInstance()->getCityList();

$placeMarkers = CMarker::getInstance()->getElements();
?>
    <tr class="heading">
        <td colspan="2">Выбор заведения</td>
    </tr>
    <tr>
        <td><label for="site">Выберите заведение: </label></td>
        <td>
            <select id="site" name="ENTITY_ID">
                <? foreach ($parsingEntities as $parsingEntity):  ?>
                <option value="<?= $parsingEntity['ID'] ?>" <?= $ENTITY_ID == $parsingEntity['ID'] ? 'selected' : '' ?>><?= $parsingEntity['NAME'] ?></option>
                <? if ($ENTITY_ID == $parsingEntity['ID'])  ?>
                <? endforeach; ?>
            </select>
        </td>
    </tr>
    <tr>
        <td>Окрыть настройки заведения: </td>
        <td><input type="submit" name="openPlaceParser" value="Показать настройки" /></td>
    </tr>
    <? if ($selectedEntity):  ?>
    <tr class="heading">
        <td colspan="2">Параметры HTML парсера</td>
    </tr>
    <tr>
        <td>Код заведения: </td>
        <td><input type="text" name="CODE" value="<?= $selectedEntity['CODE'] ?>" disabled /></td>
    </tr>
    <? foreach ($selectedEntity['PROPERTIES'] as $PROPERTY): ?>
    <? if ($PROPERTY['CODE'] == 'PLACE_ADMIN' || $PROPERTY['CODE'] == 'PLACE') continue ?>
        <tr>
            <td><?= $PROPERTY['NAME'] ?>: </td>
            <td><input type="<?= $arFieldTypes[$PROPERTY['PROPERTY_TYPE']] ?>" name="<?= $PROPERTY['CODE'] ?>" value="<?= $PROPERTY['PROPERTY_TYPE'] == 'L' ? $PROPERTY['VALUE_ENUM_ID'] : $PROPERTY['VALUE'] ?>" <? if ($PROPERTY['PROPERTY_TYPE'] == 'L' && $PROPERTY['VALUE']) echo 'checked' ?> /></td>
        </tr>
    <? endforeach;?>
    <tr>
        <td>
            <input class="adm-btn-save" type="submit" name="startHTMLParse" value="Старт!" />
        </td>
        <td>
            <input type="submit" name="save" value="Сохранить параметры" />
        </td>
    </tr>
    <tr class="heading">
        <td colspan="2">Удаление информации о заведении</td>
    </tr>
    <tr>
        <td><label for="deleteSections">Удалять пустые разделы:</label></td>
        <td>
            <input id="delSections" class="adm-designed-checkbox-label" type="checkbox" name="DELETE_SECTIONS" />
        </td>
    </tr>
    <tr>
        <td><label for="deleteParams">Удалить параметры:</label></td>
        <td>
            <input id="deleteParams" class="adm-designed-checkbox-label" type="checkbox" name="DELETE_ENTITY" />
        </td>
    </tr>
    <tr>
        <td><label for="deletePlace">Удалить заведение:</label></td>
        <td>
            <input id="deletePlace" class="adm-designed-checkbox-label" type="checkbox" name="DELETE_PLACE" />
        </td>
    </tr>
    <tr>
        <td>Запуск: </td>
        <td>
            <input type="submit" name="clearPlace" value="X" />
        </td>
    </tr>
    <? endif; ?>
    <?
    $tabControl->EndTab();
    $tabControl->BeginNextTab();
    ?>
    <tr class="heading">
        <td colspan="2">Параметры CSV парсера</td>
    </tr>
    <tr>
        <td>Директория для хранения файлов: </td>
        <td><input type="text" name="CODE" value="/local/parsedPlaces/" disabled /></td>
    </tr>
    <tr>
        <td><label for="file">Выберите файл: </label></td>
        <td>
            <select id="file" name="FILE_NAME">
                <? foreach ($fileList as $fileDir):  ?>
                    <? $fileInfo = pathinfo($fileDir); ?>
                    <option value="<?= $fileInfo['filename'] ?>"><?= $fileInfo['filename'] ?></option>
                <? endforeach; ?>
            </select>
        </td>
    </tr>
    <tr>
        <td><label for="city">Выберите город: </label></td>
        <td>
            <select id="city" name="CITY_ID">
                <? foreach ($citiesList as $city):  ?>
                    <option value="<?= $city['ID'] ?>"><?= $city['NAME'] ?></option>
                <? endforeach; ?>
            </select>
        </td>
    </tr>
    <tr>
        <td><label for="placeType">Выберите тип маркера на карте: </label></td>
        <td>
            <select id="placeType" name="PLACE_MARKER">
                <? foreach ($placeMarkers as $placeMarker): ?>
                    <option value="<?= $placeMarker['ID'] ?>" <? if ($placeMarker['ID'] == CSVParser::$placeMarkerID) echo 'selected' ?>><?= $placeMarker['NAME'] ?></option>
                <? endforeach; ?>
            </select>
        </td>
    </tr>
    <tr>
        <td><label for="delFile">Удалить файл после обработки: </label></td>
        <td>
            <input id="delFile" class="adm-designed-checkbox-label" type="checkbox" name="DELETE_FILE" />
        </td>
    </tr>
    <tr>
        <td>
        </td>
        <td>
            <input class="adm-btn-save" type="submit" name="startCSVParse" value="Старт!" />
        </td>
    </tr>
<? $tabControl->Buttons(); ?>
<? $tabControl->End();?>
<? require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_admin.php'; ?>