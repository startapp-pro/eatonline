<?

namespace Parser\d7;

use \Bitrix\Main\Entity\Event;

class Events
{
    // для примера выводит поля при каком-либо действии (в регистраторе задано перед добавлением)
    static public function eventHandler(Event $event)
    {
        $fields = $event->getParameter("fields");
        echo "<pre>";
        echo "Обработчик события";
        var_dump($fields);
        echo "</pre>";
    }
}