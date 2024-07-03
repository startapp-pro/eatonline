<?
/**
 * global $APPLICATION;
 */

use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\DB\SqlQueryException;
use Bitrix\Main\LoaderException;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Application;
use \Bitrix\Main\Entity\Base;
use \Bitrix\Main\Loader;
use \Bitrix\Main\EventManager;
use Bitrix\Main\ObjectException;
use Bitrix\Main\SystemException;
use Parser\d7\AuthorTable;
use Parser\d7\DataTable;

Loc::loadMessages(__FILE__);
class Parser extends CModule
{
    public  $MODULE_ID;
    public  $MODULE_VERSION;
    public  $MODULE_VERSION_DATE;
    public  $MODULE_NAME;
    public  $MODULE_DESCRIPTION;
    public  $PARTNER_NAME;
    public  $PARTNER_URI;
    public  $SHOW_SUPER_ADMIN_GROUP_RIGHTS;
    public  $MODULE_GROUP_RIGHTS;
    public  $errors;

    /**
     * Parser constructor.
     */
    function __construct()
    {
        $arModuleVersion = [];

        include_once(__DIR__ . '/version.php');

        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        $this->MODULE_ID = 'parser';
        $this->MODULE_NAME = 'Парсер';
        $this->MODULE_DESCRIPTION = 'Модуль для парсинга информации о заведениях';
        $this->PARTNER_NAME = 'Eatonline';
        $this->PARTNER_URI = 'https://eatonline.ru';
        $this->SHOW_SUPER_ADMIN_GROUP_RIGHTS = 'Y';
        $this->MODULE_GROUP_RIGHTS = 'Y';
    }

    /**
     * Установка модуля
     * @return bool|void
     * @throws LoaderException
     * @throws ObjectException
     * @throws ArgumentException
     * @throws SystemException
     */
    function DoInstall()
    {
        global $APPLICATION;
        ModuleManager::RegisterModule('parser');

//        $this->InstallDB();
//        $this->addData();
//        $this->InstallEvents();
        $this->InstallFiles();
//        $this->installAgents();
        $APPLICATION->includeAdminFile(
            Loc::getMessage('INSTALL_TITLE'),
            __DIR__ . '/installInfo.php'
        );
        return true;
    }

    /**
     * Удаление модуля
     * @return bool|void
     * @throws LoaderException
     * @throws ArgumentException
     * @throws ArgumentNullException
     * @throws SqlQueryException
     * @throws SystemException
     */
    function DoUninstall()
    {
        global $APPLICATION;
//         $this->UnInstallDB();
//         $this->UnInstallEvents();
         $this->UnInstallFiles();
//         $this->unInstallAgents();
         ModuleManager::UnRegisterModule('parser');
         $APPLICATION->includeAdminFile(
             Loc::getMessage('DEINSTALL_TITLE'),
             __DIR__ . '/deInstallInfo.php'
         );
        return true;
    }

    /**
     * Метод для создания БД
     * @return false|void
     * @throws ArgumentException
     * @throws LoaderException
     * @throws SystemException
     */
    function InstallDB()
    {
        // подключаем модуль для того что бы был видем класс ORM
        Loader::includeModule($this->MODULE_ID);
        // через класс Application получаем соединение по переданному параметру, параметр берем из ORM-сущности (он указывается, если необходим другой тип подключения, отличный от default), если тип подключения по умолчанию, то параметр можно не передавать. Далее по подключению вызываем метод isTableExists, в который передаем название таблицы полученное с помощью метода getDBTableName() класса Base
        if (!Application::getConnection(DataTable::getConnectionName())->isTableExists(Base::getInstance("\Parser\d7\DataTable")->getDBTableName())) {
            // eсли таблицы не существует, то создаем её по ORM сущности
            Base::getInstance("\Parser\d7\DataTable")->createDbTable();
        }
        if (!Application::getConnection(DataTable::getConnectionName())->isTableExists(Base::getInstance("\Parser\d7\AuthorTable")->getDBTableName())) {
            // eсли таблицы не существует, то создаем её по ORM сущности
            Base::getInstance("\Parser\d7\AuthorTable")->createDbTable();
        }
    }

    /**
     * Метод для удаления таблицы БД
     * @throws ArgumentException
     * @throws ArgumentNullException
     * @throws SqlQueryException
     * @throws LoaderException
     * @throws SystemException
     */
    function UnInstallDB()
    {
        // подключаем модуль для того что бы был видем класс ORM
        Loader::includeModule($this->MODULE_ID);
        // делаем запрос к бд на удаление таблицы, если она существует, по подключению к бд класса Application с параметром подключения ORM сущности
        Application::getConnection(DataTable::getConnectionName())->queryExecute('DROP TABLE IF EXISTS ' . Base::getInstance("\Parser\d7\DataTable")->getDBTableName());
        Application::getConnection(DataTable::getConnectionName())->queryExecute('DROP TABLE IF EXISTS ' . Base::getInstance("\Parser\d7\AuthorTable")->getDBTableName());
        // удаляем параметры модуля из базы данных битрикс
        Option::delete($this->MODULE_ID);
    }

    /**
     * Метод для регистрации обработчиков событий
     * @return bool|void
     */
    function InstallEvents()
    {
        EventManager::getInstance()->registerEventHandler(
            $this->MODULE_ID,
            "OnSomeEvent",
            $this->MODULE_ID,
            "\Parser\d7\Main",
            'get'
        );
        EventManager::getInstance()->registerEventHandler(
            $this->MODULE_ID,
            "\Parser\d7\Data::OnBeforeUpdate",
            $this->MODULE_ID,
            "\Parser\d7\Events",
            'eventHandler'
        );

        return true;
    }

    /**
     * Метод для удаления обработчика событий
     * @return bool|void
     */
    function UnInstallEvents()
    {
        EventManager::getInstance()->unRegisterEventHandler(
            $this->MODULE_ID,
            "OnSomeEvent",
            $this->MODULE_ID,
            "\Parser\d7\Main",
            'get'
        );
        EventManager::getInstance()->unRegisterEventHandler(
            $this->MODULE_ID,
            "\Parser\d7\Data::OnBeforeUpdate",
            $this->MODULE_ID,
            "\Parser\d7\Events",
            'eventHandler'
        );
        return true;
    }

    /**
     * Метод для копирования файлов модуля при установке
     * @return bool|void
     */
    function InstallFiles()
    {
        // скопируем файлы на страницы админки из папки в битрикс, копирует одноименные файлы из одной директории в другую директорию
        CopyDirFiles(
            __DIR__ . "/admin",
            $_SERVER["DOCUMENT_ROOT"] . "/bitrix/admin",
            true, // перезаписывает файлы
            true  // копирует рекурсивно
        );
        // скопируем компоненты из папки в битрикс, копирует одноименные файлы из одной директории в другую директорию
        CopyDirFiles(
            __DIR__ . "/components",
            $_SERVER["DOCUMENT_ROOT"] . "/bitrix/components",
            true, // перезаписывает файлы
            true  // копирует рекурсивно
        );
        // копируем файлы страниц, копирует одноименные файлы из одной директории в другую директорию
        CopyDirFiles(
            __DIR__ . '/files',
            $_SERVER["DOCUMENT_ROOT"] . '/',
            true, // перезаписывает файлы
            true  // копирует рекурсивно
        );
        return true;
    }

    /**
     * Метод для удаления файлов модуля при удалении модуля
     * @return bool|void
     */
    function UnInstallFiles()
    {
        // удалим файлы из папки в битрикс на страницы админки, удаляет одноименные файлы из одной директории, которые были найдены в другой директории, функция не работает рекурсивно
        DeleteDirFiles(
            __DIR__ . "/admin",
            $_SERVER["DOCUMENT_ROOT"] . "/bitrix/admin"
        );
        // удалим компонент из папки в битрикс
        if (is_dir($_SERVER["DOCUMENT_ROOT"] . "/bitrix/components/" . $this->MODULE_ID)) {
            // удаляет папка из указанной директории, функция работает рекурсивно
            DeleteDirFilesEx(
                "/bitrix/components/" . $this->MODULE_ID
            );
        }
        // удалим файлы страниц, удаляет одноименные файлы из одной директории, которые были найдены в другой директории, функция не работает рекурсивно
        DeleteDirFiles(
            __DIR__ . "/files",
            $_SERVER["DOCUMENT_ROOT"] . "/"
        );
        return true;
    }

    /**
     * Заполнение таблиц тестовыми данными
     * @return bool
     * @throws LoaderException
     * @throws ObjectException
     */
    function addData()
    {
        Loader::includeModule($this->MODULE_ID);

        DataTable::add(
            array(
                "ACTIVE" => "N",
                "SITE" => '["s1"]',
                "LINK" => " ",
                "LINK_PICTURE" => "/bitrix/components/Parser/popup.baner/templates/.default/img/banner.jpg",
                "ALT_PICTURE" => " ",
                "EXCEPTIONS" => " ",
                "DATE" => new \Bitrix\Main\Type\DateTime(date("d.m.Y H:i:s")),
                "TARGET" =>  "self",
                "AUTHOR_ID" =>  "1",
            )
        );

        AuthorTable::add(
            array(
                "NAME" => "Михаил",
                "LAST_NAME" => "М",
            )
        );

        return true;
    }

    /**
     * Метод для установки агентов
     */
    function installAgents()
    {
        CAgent::AddAgent(
            "\Parser\d7\Agent::superAgent();",
            $this->MODULE_ID,
            // период, нужен для агентов, которые должны выполняться точно в срок. Если агент пропустил запуск, то он сделает его столько раз, сколько он пропустил. Если значение N, то агент после первого запуска будет запускаться с заданным интервалам (необязательный, по умолчанию N)
            "N",
            // интервал в секундах (необязательный, по умолчанию 86400 (сутки))
            120,
            // дата первой проверки (необязательный, по умолчанию текущее время)
            "",
            // активность агента (необязательный, по умолчанию Y)
            "Y",
            // дата первого запуска (необязательный, по умолчанию текущее время)
            "",
            // сортировка (влияет на порядок выполнения агентов (очередность), для тех, которые запускаются в одно время) (необязательный, по умолчанию 100)
            100
        );
    }

    /**
     * Метод для удаления агентов
     */
    function unInstallAgents()
    {
        CAgent::RemoveModuleAgents($this->MODULE_ID);
    }
}