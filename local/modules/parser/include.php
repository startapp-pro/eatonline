<?
Bitrix\Main\Loader::registerAutoloadClasses(
// имя модуля
    "parser",
    array(
        // ключ - имя класса с простанством имен, значение - путь относительно корня сайта к файлу
        "parser\\d7\\Main" => "lib/Main.php",
        // файл инклудится за счет правильных имен, иначе будет ошибка при установке и удаленни модуля
        //"Parser\\d7\\DataTable" => "lib/data.php",
    )
);