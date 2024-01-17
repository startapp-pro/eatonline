<?php


class CParser extends CIBlockRepository
{

    protected static $instance = null;

    /**
     * @var int
     */
    public static $iBlockId = 16;

    public static function getInstance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Получает сущности по фильтру
     * @param array $arFilter
     * @param $by
     * @return array
     */
    public function getElementsByFilter($arFilter = [], $by = '')
    {
        $arResult = [];
        $arFilter['IBLOCK_ID'] = self::$iBlockId;

        $dbResult = $this->getList(['SORT' => 'ASC'], $arFilter);

        while($res = $dbResult->GetNextElement()) {

            $arFields = $res->GetFields();
            $arProps = $res->GetProperties();

            // Если указано поле для сортировки
            if ($by) {
                $arResult[$arFields[$by]][$arFields['ID']] = $arFields;
                $arResult[$arFields[$by]][$arFields['ID']]['PROPERTIES'] = $arProps;
            } else {
                $arResult[$arFields['ID']] = $arFields;
                $arResult[$arFields['ID']]['PROPERTIES'] = $arProps;
            }
        }

        return $arResult;
    }

    /**
     * Получает разделы
     * @param array $arFilter
     * @return array
     */
    public function getCities($arFilter = [])
    {
        $arResult = [];
        $arFilter['IBLOCK_ID'] = self::$iBlockId;

        $dbResult = $this->getSectionsList(['SORT' => 'ASC'], $arFilter);
        while ($res = $dbResult->GetNextElement()) {
            $arFields = $res->GetFields();
            $arResult[$arFields['ID']] = $arFields;
        }
        return $arResult;
    }

    /**
     * Получает ID раздела по названию
     * @param $name
     * @return mixed
     */
    public function getSectionIDByName($name)
    {
        $arFilter['IBLOCK_ID'] = self::$iBlockId;
        $arFilter['NAME'] = $name;

        $dbResult = $this->getSectionsList(['SORT' => 'ASC'], $arFilter);
        while ($res = $dbResult->GetNextElement()) {
            $arFields = $res->GetFields();
        }
        return $arFields['ID'];
    }

    /**
     * @param $entityID
     * @return array
     */
    public function getParsingEntityByID($entityID)
    {
        $arResult = [];
        $arFilter['IBLOCK_ID'] = self::$iBlockId;
        $arFilter['ID'] = $entityID;

        $dbResult = $this->getElementByID($entityID);

        if($res = $dbResult->GetNextElement()) {

            $arFields = $res->GetFields();
            $arProps = $res->GetProperties();

            $arResult = $arFields;
            $arResult['PROPERTIES'] = $arProps;
        }

        return $arResult;
    }

    /**
     * Добавляет сущность с полями $arFields
     * @param $arFields
     * @return mixed
     */
    public function addPlaceParsingOption($arFields)
    {
        return $this->addElement($arFields);
    }
}