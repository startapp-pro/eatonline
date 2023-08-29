<?php


class CPlace extends CIBlockRepository
{
    /**
     * @var self
     */
    protected static $instance = null;

    /**
     * @var self
     */
    public static $iBlockId = 5;

    /**
     * @return self
     */
    public static function getInstance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * @param int $placeID
     * @return array
     */
    public function getPlaceByID(int $placeID)
    {
        $arResult = [];
        $dbResult = $this->getElementByID($placeID);

        if ($res = $dbResult->GetNextElement()) {

            $arFields = $res->GetFields();
            $arProps = $res->GetProperties();

            $arResult = $arFields;
            $arResult['PROPERTIES'] = $arProps;
        }

        return $arResult;
    }

    public function getPlaces($arFilter = [])
    {
        $arResult = [];
        $arFilter['IBLOCK_ID'] = self::$iBlockId;

        $dbResult = $this->getList(['SORT' => 'ASC'], $arFilter);

        while($res = $dbResult->GetNextElement()) {

            $arFields = $res->GetFields();
            $arProps = $res->GetProperties();

            $arResult[$arFields['ID']] = $arFields;
            $arResult[$arFields['ID']]['PROPERTIES'] = $arProps;
        }

        return $arResult;
    }

    /**
     * ѕолучает координаты заведений
     * @todo дергает у всех заведений, надо бы оптимизировать
     * @return array
     */
    public function getPlacesCoordinates()
    {
        $arCities = [];
        $dbCities = CIBlockSection::GetList([], ['IBLOCK_ID' => self::$iBlockId], false, ['UF_CITY_COORDINATES']);

        while ($arSection = $dbCities->Fetch()) {
            $arCities[$arSection['ID']]['NAME'] = $arSection['NAME'];
            $mapCoordinates = explode(',', $arSection['UF_CITY_COORDINATES']);
            if (count($mapCoordinates) == 3) {
                $arCities[$arSection['ID']]['LAT'] = $mapCoordinates[0];
                $arCities[$arSection['ID']]['LON'] = $mapCoordinates[1];
                $arCities[$arSection['ID']]['ZOOM'] = $mapCoordinates[2];
            }
        }
        return $arCities;
    }

    public static function getResponsibleUsers($placeID)
    {
        $arSpecUser = [];

        $filter = Array(
            "UF_PLACE" => $placeID,
            'ACTIVE' => 'Y'
        );

        $rsUsers = CUser::GetList(($by = "NAME"), ($order = "desc"), $filter);

        while ($arResponsibleUser = $rsUsers->Fetch()) {
            $arSpecUser[] = $arResponsibleUser;
        }

        return $arSpecUser;
    }
}