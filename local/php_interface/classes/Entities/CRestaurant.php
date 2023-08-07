<?php


class CRestaurant extends CIBlockRepository
{
    /**
     * @var self
     */
    protected static $instance = null;

    /**
     * @var self
     */
    protected static $iBlockId;

    /**
     * @return self
     */
    public static function getInstance()
    {
        if (is_null(self::$instance)) {

            self::$instance = new self();
            self::$iBlockId = CEnvironment::getParam('placesIBlockID');
        }

        return self::$instance;
    }

    /**
     * Получает ресторан по ID
     * @param $restaurantID
     * @return array
     */
    public function getRestaurant(int $restaurantID)
    {
        $arResult = [];

        $dbResult = $this->getElementByID($restaurantID);

        if ($res = $dbResult->GetNextElement()) {

            $arFields = $res->GetFields();
            $arProps = $res->GetProperties();

            $arResult = $arFields;
            $arResult['PROPERTIES'] = $arProps;
        }

        return $arResult;
    }

    /**
     * Получает ресторан для пользователя (если не указан - берет текущего)
     * @param int $userID
     * @return array
     */
    public function getRestaurantForUser($userID = 0)
    {
        $userData = CUserHelper::getInstance()->getUserData();
        $arResult = [];

        $arFilter['PROPERTY_PLACE_ADMIN_EMAIL'] = $userData['EMAIL'];

        $dbResult = $this->getList(['SORT' => 'ASC'], $arFilter);

        while($res = $dbResult->GetNextElement()) {
            $arFields = $res->GetFields();
            $arProps = $res->GetProperties();

            $arResult[$arFields['ID']] = $arFields;
            $arResult[$arFields['ID']]['PROPERTIES'] = $arProps;
        }

        return $arResult;
    }
}