<?
/**
 * @global $APPLICATION
 */
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\HttpApplication;
use Bitrix\Main\Loader;
use Bitrix\Main\Config\Option;

Loc::loadMessages(__FILE__);

$request = HttpApplication::getInstance()->getContext()->getRequest();

$module_id = htmlspecialcharsbx($request["mid"] != "" ? $request["mid"] : $request["id"]);

$POST_RIGHT = $APPLICATION->GetGroupRight($module_id);

if ($POST_RIGHT < "S") {
    $APPLICATION->AuthForm(Loc::getMessage("ACCESS_DENIED"));
}

Loader::includeModule($module_id);

$property_enum = CIBlockElement::GetList(
    Array(),
    Array("IBLOCK_CODE"=>"PARSER"),
    false,
    Array(),
    Array(
        "ID",
        "IBLOCK_ID",
        "PROPERTY_PLACE",
        "PROPERTY_URL_MENU",
        "PROPERTY_MENU_CLASSES",
        "PROPERTY_LIST_CLASSES",
        "PROPERTY_AFTER_LIST_CLASSES",
        "PROPERTY_NAME_CLASSES",
        "PROPERTY_DESCRIPTION_CLASSES",
        "PROPERTY_AFTER_DESCRIPTION_CLASSES",
        "PROPERTY_IMAGE_CLASSES",
        "PROPERTY_PRICE_CLASSES",
        "PROPERTY_IMAGE_BACKGROUND",
        "PROPERTY_RESTAURANT_ADMIN"
    )
);

$aTabs = [
    [
        // значение будет вставленно во все элементы вкладки для идентификации (используется для javascript)
        "DIV" => "edit1",
        // название вкладки в табах
        "TAB" => "Настройки парсера",
        // заголовок и всплывающее сообщение вкладки
        "TITLE" => "Настройки парсера",
        // массив с опциями секции
        "OPTIONS" => [
            [
                "imageBackground",
                Loc::getMessage("PARSER_OPTIONS_IMAGE_BACKGROUND"),
                "N",
                array("checkbox")
            ],
            [
                "placeName",
                Loc::getMessage("PARSER_OPTIONS_PLACE_NAME"),
                1,
                array("selectbox", $arPlaces)
            ],
            [
                "url",
                Loc::getMessage("PARSER_OPTIONS_URL"),
                $url,
                array("text")
            ],
            [
                "blockMenu",
                Loc::getMessage("PARSER_OPTIONS_BLOCK_MENU"),
                "",
                array("text")
            ],
            [
                "blockProduct",
                Loc::getMessage("PARSER_OPTIONS_BLOCK_PRODUCT"),
                "",
                array("text")
            ],
            [
                "afterBlockProduct",
                Loc::getMessage("PARSER_OPTIONS_AFTER_BLOCK_PRODUCT"),
                "",
                array("text")
            ],
            [
                "nameProduct",
                Loc::getMessage("PARSER_OPTIONS_NAME_PRODUCT"),
                "",
                array("text")
            ],
            [
                "descProduct",
                Loc::getMessage("PARSER_OPTIONS_DESC_PRODUCT"),
                "",
                array("text")
            ],
            [
                "afterDescProduct",
                Loc::getMessage("PARSER_OPTIONS_AFTER_DESC_PRODUCT"),
                "",
                array("text")
            ],
            [
                "imageProduct",
                Loc::getMessage("PARSER_OPTIONS_IMG_PRODUCT"),
                "",
                array("text")
            ],
            [
                "priceProduct",
                Loc::getMessage("PARSER_OPTIONS_PRICE_PRODUCT"),
                "",
                array("text")
            ],
            [
                "placeAdmin",
                Loc::getMessage("PARSER_OPTIONS_PLACE_ADMIN"),
                "",
                array("selectbox", CUserHelper::getUsersFromGroupsID([1, 8, 10])) // Админы сайта, админы заведений, редакторы заведений
            ]
        ]
    ],
    array(
        // значение будет вставленно во все элементы вкладки для идентификации (используется для javascript)
        "DIV"   => "edit2",
        // название вкладки в табах из основного языкового файла битрикс
        "TAB" => Loc::getMessage("MAIN_TAB_RIGHTS"),
        // заголовок и всплывающее сообщение вкладки из основного языкового файла битрикс
        "TITLE" => Loc::getMessage("MAIN_TAB_TITLE_RIGHTS")
    )
];
// проверяем текущий POST запрос и сохраняем выбранные пользователем настройки
if ($request->isPost() && check_bitrix_sessid()) {
    // цикл по вкладкам
    foreach ($aTabs as $aTab) {
        // цикл по заполненым пользователем данным
        foreach ($aTab["OPTIONS"] as $arOption) {
            // если это название секции, переходим к следующий итерации цикла
            if (!is_array($arOption)) {
                continue;
            }
            // проверяем POST запрос, если инициатором выступила кнопка с name="Update" сохраняем введенные настройки в базу данных
            if ($request["Update"]) {
                // получаем в переменную $optionValue введенные пользователем данные
                $optionValue = $request->getPost($arOption[0]);
                // метод getPost() не работает с input типа checkbox, для работы сделал этот костыль
                if ($arOption[0] == "parser_checkbox") {
                    if ($optionValue == "") {
                        $optionValue = "N";
                    }
                }
                // устанавливаем выбранные значения параметров и сохраняем в базу данных, хранить можем только текст, значит если приходит массив, то разбиваем его через запятую, если не массив сохраняем как есть
                Option::set($module_id, $arOption[0], is_array($optionValue) ? implode(",", $optionValue) : $optionValue);
            }
            // проверяем POST запрос, если инициатором выступила кнопка с name="default" сохраняем дефолтные настройки в базу данных
            if ($request["default"]) {
                // устанавливаем дефолтные значения параметров и сохраняем в базу данных
                Option::set($module_id, $arOption[0], $arOption[2]);
            }
        }
    }
}
// отрисовываем форму, для этого создаем новый экземпляр класса CAdminTabControl, куда и передаём массив с настройками
$tabControl = new CAdminTabControl(
    "tabControl",
    $aTabs
);
// отображаем заголовки закладок
$tabControl->Begin();
?>
    <form action="<? echo ($APPLICATION->GetCurPage()); ?>?mid=<? echo ($module_id); ?>&lang=<? echo (LANG); ?>" method="post">
        <? foreach ($aTabs as $aTab) {
            if ($aTab["OPTIONS"]) {
                // завершает предыдущую закладку, если она есть, начинает следующую
                $tabControl->BeginNextTab();
                // отрисовываем форму из массива
                __AdmSettingsDrawList($module_id, $aTab["OPTIONS"]);
            }
        }
        // завершает предыдущую закладку, если она есть, начинает следующую
        $tabControl->BeginNextTab();
        // выводим форму управления правами в настройках текущего модуля
        require_once $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/admin/group_rights.php";
        // подключаем кнопки отправки формы
        $tabControl->Buttons();
        // выводим скрытый input с идентификатором сессии
        echo (bitrix_sessid_post());
        // выводим стандартные кнопки отправки формы
        ?>
        <input class="adm-btn-save" type="submit" name="Update" value="Применить" />
        <input type="submit" name="default" value="По умолчанию" />
    </form>
<?
// обозначаем конец отрисовки формы
$tabControl->End();
// // пример получения значения из настроек модуля конкретного поля
// $op = \Bitrix\Main\Config\Option::get(
//     // ID модуля, обязательный параметр
//     "parser",
//     // имя параметра, обязательный параметр
//     "parser_multiselectbox",
//     // возвращается значение по умолчанию, если значение не задано
//     "",
//     // ID сайта, если значение параметра различно для разных сайтов
//     false
// );
// // пример получения значения из настроек модуля всех полей
// $op = \Bitrix\Main\Config\Option::getForModule("parser");
// остальные команды https://dev.1c-bitrix.ru/api_d7/bitrix/main/config/option/index.php