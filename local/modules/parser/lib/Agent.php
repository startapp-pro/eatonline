<?

namespace Parser\d7;

class Agent
{
    // для примера функция пишет в папку модуля время
    static public function superAgent()
    {
        if (is_dir($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/parser/"))
            file_put_contents($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/parser/superAgentLog.txt", date("Y-m-d H:i:s"), FILE_APPEND);
        elseif (is_dir($_SERVER["DOCUMENT_ROOT"] . "/local/modules/parser/"))
            file_put_contents($_SERVER["DOCUMENT_ROOT"] . "/local/modules/parser/superAgentLog.txt", date("Y-m-d H:i:s"), FILE_APPEND);
        // функция обязательно должна возвращать имя по которому вызывается, иначе битрикс её удаляет
        return "\Parser\d7\Agent::superAgent();";
    }
}