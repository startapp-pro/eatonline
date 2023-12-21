<?

namespace Parser\d7;

use \Parser\d7\DataTable;
use \Bitrix\Main\Entity\Event;

class Main
{
    // метод для получения строки из таблицы базы данных
    public static function get()
    {
        $result = DataTable::getList(
            array(
                'select' => ['*']
            )
        );

        $row = $result->fetch();

        print "<pre>";
        print_r($row);
        print "</pre>";

        return $row;
    }

    /**
     *
     * @return array
     */
    public static function getPlaces()
    {
        // if (class_exists('CPlace', false)) { }
        return \CPlace::getInstance()->getPlaces();
    }
}