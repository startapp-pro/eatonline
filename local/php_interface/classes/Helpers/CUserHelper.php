<?php

use Bitrix\Main\ArgumentException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use Bitrix\Main\UserTable;

/**
 * Хелпер для работы с пользователями
 *
 * Class CUserHelper
 *
 * @author id1er <MMV.94@inbox.ru>
 */
class CUserHelper
{
    /**
     * @var self
     */
    protected static $instance = null;

    /**
     * Текущий пользователь
     * @var null
     */
    protected static $currentUserID = 0;

    /**
     * Данные пользователя
     * @var null
     */
    protected static $currentUserData = [];

    /**
     * Группы текущего пользователя
     * @var array
     */
    protected static $currentUserGroups = [];

    /**
     * Хранилище групп пользователей
     *
     * @var array
     */
    private static $groupsOfUsers = [
        'admin'                     => 1,
        'allUsers'                  => 2, // Все, в т.ч. неавторизованные
        'clients'                   => 5,
        'operator'                  => 6,
        'dishesEditor'              => 7,
        'placeAdmin'                => 8,
        'placeEditor'               => 10,
        'promoEditor'               => 11,
    ];

    /**
     * @return CUserHelper|null
     */
    public static function getInstance()
    {
        if (is_null(self::$instance)) {

            self::$instance = new self();

            if (empty($userID)) {

                global $USER;
                $userID = $USER->GetID();
            }

            $arGroups = CUser::GetUserGroup($userID);

            self::$currentUserID = $userID;
            self::$currentUserGroups = $arGroups;
        }

        return self::$instance;
    }

    public static function findUserByPhone($phone)
    {
        return UserTable::getList([
            'filter' => [
                'LOGIN' => $phone,
            ],
            'limit' => 1,
            'select' => ['*'],
        ])->fetch();
    }

    /**
     * Сохраняет ID чата Telegram для пользователя
     * @param $userID
     * @param $chatID
     * @return string
     */
    public static function saveUserChatID($userID, $chatID)
    {
        $user = new CUser;
        $fields = [
            'UF_TELEGRAM_CHAT_ID' => $chatID
        ];
        $user->Update($userID, $fields);
        return $user->LAST_ERROR;
    }

    /**
     * Получает пользователя по ID чата Telegram
     * @param $chatID
     * @return array|false
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public static function getUserByChatID($chatID)
    {
        return UserTable::getList(array(
            'filter' => array(
                '=UF_TELEGRAM_CHAT_ID' => $chatID,
            ),
            'limit' => 1,
            'select' => array('*', 'UF_TELEGRAM_CHAT_ID', 'UF_WAITING_ANSWER'),
        ))->fetch();
    }

    /**
     * Получает ID чата Telegram для пользователя $userID
     * @param $userID
     * @return false|mixed
     */
    public static function getUserChatID($userID)
    {
        $chatID = false;
        $arRes = CUser::GetList(
            $by,
            $desc,
            ['ID' => $userID],
            ['SELECT' => ['UF_TELEGRAM_CHAT_ID']]
        );
        if ($res = $arRes->Fetch()) {
            $chatID = $res['UF_TELEGRAM_CHAT_ID'];
        }
        return $chatID;
    }

    /**
     * Возвращает ID пользователя
     * @return bool
     */
    public function getUserID()
    {
        return self::$currentUserID;
    }

    /**
     * Возвращает данные пользователя
     * @param int $userID
     * @return mixed
     */
    public function getUserData($userID = 0)
    {
        if ($userID) {
            $rsUser = CUser::GetByID($userID);
            $arUser = $rsUser->Fetch();
            $arUser['GROUPS'] = CUser::GetUserGroup($userID);
            return $arUser;
        }
        if (empty(self::$currentUserData)) {
            $userID = empty($userID) ? self::getUserID() : $userID;
            $rsUser = CUser::GetByID($userID);
            self::$currentUserData = $rsUser->Fetch();
            self::$currentUserData['GROUPS'] = self::$currentUserGroups;
        }
        return self::$currentUserData;
    }

    public function getPlaceUsers($placeID)
    {
        $placeUsers = [];
        $filter = ['UF_PLACE' => $placeID,'ACTIVE'=>'Y'];
        $rsUsers = CUser::GetList(($by = 'NAME'), ($order = 'desc'), $filter);
        $i=0;

        while ($arUser = $rsUsers->Fetch()) {
            $rsUserus = CUser::GetByID($arUser['ID']);
            $arGroups = CUser::GetUserGroup($arUser['ID']);
            $placeUsers[$i] =  $rsUserus->Fetch();
            $placeUsers[$i]['GROUPS']=$arGroups;
            $i++;
        }
        return $placeUsers;
    }

    /**
     * Возвращает первое заведение пользователя
     * @deprecated
     * @param int $userID
     * @return mixed
     */
    public function getUserPlaceID($userID = 0)
    {
        return $this->getUserData($userID)['UF_PLACE'][0];
    }

    /**
     * Получает ID заведний пользователя
     * @param int $userID
     * @return mixed
     */
    public function getUserPlacesID($userID = 0)
    {
        return $this->getUserData($userID)['UF_PLACE'];
    }

    /**
     * Проверяет, является ли пользователь админом сайта
     * @return bool
     */
    public function isUserAdmin()
    {
        return in_array(self::$groupsOfUsers['admin'], self::$currentUserGroups);
    }

    /**
     * Проверяет, является ли пользователь администратором заведения
     * @param int $userID
     * @return bool
     */
    public function isUserPlaceAdmin($userID = 0)
    {
        $userGroups = $userID ? $this->getUserData($userID)['GROUPS'] : self::$currentUserGroups;
        return in_array(self::$groupsOfUsers['placeAdmin'], $userGroups);
    }

    /**
     * Проверяет, является ли пользователь редактором блюд
     * @return bool
     */
    public function isUserDishesEditor()
    {
        return in_array(self::$groupsOfUsers['dishesEditor'], self::$currentUserGroups);
    }

    /**
     * Проверяет, является ли пользователь оператором
     * @return bool
     */
    public function isUserOperator()
    {
        return in_array(self::$groupsOfUsers['operator'], self::$currentUserGroups);
    }

    /**
     * Проверяет, является ли пользователь редактором акций
     * @return bool
     */
    public function isUserPromoEditor()
    {
        return in_array(self::$groupsOfUsers['promoEditor'], self::$currentUserGroups);
    }

    /**
     * Проверяет, является ли пользователь клиентом
     * @return bool
     */
    public function isUserClient()
    {
        return in_array(self::$groupsOfUsers['clients'], self::$currentUserGroups);
    }

    /**
     * Проверяет, имеет ли пользователь право доступа в CRM
     * @return bool
     */
    public function checkCRMAccessPermission()
    {
        return $this->isUserAdmin() || $this->isUserPlaceAdmin() || $this->isUserOperator();
    }

    public function setBotCommand($userID, $command)
    {
        $user = new CUser;
        $user->Update($userID, ['UF_WAITING_ANSWER' => $command]);
    }

    /**
     * Получает пользователей по группам
     * @param $arGroups
     * @return array
     */
    public static function getUsersFromGroupsID($arGroups)
    {
        $arUsers = [];
        $filter = [
            'ACTIVE'              => 'Y',
            'GROUPS_ID'           => $arGroups
        ];
        $rsUsers = CUser::GetList(($by = 'ID'), ($order = 'desc'), $filter);
        while($enum_fields = $rsUsers->GetNext())
        {
            $arUsers[$enum_fields['ID']] = $enum_fields['LOGIN'];
        }
        return $arUsers;
    }
}
