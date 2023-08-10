<?php


class CMarker extends CIBlockRepository
{
    /**
     * @var self
     */
    protected static $instance = null;

    /**
     * @var int
     */
    public static $iBlockId = 11;

    /**
     * Стандартный набор полей для выборки
     * @var int
     */
    public static $defaultArSelect = [
        'ID', 'NAME', 'CODE'
    ];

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

    public function getElements(array $arFilter = [])
    {
        $arResult = [];
        $arFilter['IBLOCK_ID'] = self::$iBlockId;
        $dbResult = $this->getList(
            ['SORT' => 'ASC'],
            $arFilter,
            false,
            false,
            self::$defaultArSelect
        );

        while ($row = $dbResult->Fetch()) {
            $arResult[] = $row;
        }
        return $arResult;
    }

    public function getByID(int $itemID)
    {
        $arResult = [];
        $dbResult = $this->getElementByID($itemID);

        if ($res = $dbResult->GetNextElement()) {

            $arFields = $res->GetFields();
            $arProps = $res->GetProperties();

            $arResult = $arFields;
            $arResult['PROPERTIES'] = $arProps;
        }

        return $arResult;
    }

    public function getPlaceMarkerName(int $itemID)
    {
        $fields = $this->getByID($itemID);
        return $fields['NAME'];
    }
}