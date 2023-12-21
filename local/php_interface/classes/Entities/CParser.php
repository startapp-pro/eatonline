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
     * @param $arFilter
     * @return array
     */
    public function getElementsByFilter($arFilter = [])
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

            $item = $res->GetFields();
            $item['PROPERTIES'] = $res->GetProperties();

            $arResult[] = $item;
        }
        return $arResult;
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