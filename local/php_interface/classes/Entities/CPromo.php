<?php


class CPromo extends CIBlockRepository
{
    /**
     * @var self
     */
    protected static $instance = null;

    /**
     * @var int
     */
    public static $iBlockId = 8;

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

    public function getPromoForPlace($placeID)
    {
        $arResult = [];
        $arFilter['IBLOCK_ID'] = self::$iBlockId;
        // $arFilter['ACTIVE'] = 'Y';
        $arFilter['PROPERTY_BANNER_PLACE_VALUE'] = (int)$placeID;
        $dbResult = $this->IBlockElementGateway->GetList(['SORT' => 'ASC'], $arFilter, false, false);

        $i = 0;
        while ($res = $dbResult->GetNextElement()) {

            $arFields = $res->GetFields();
            $arProps = $res->GetProperties();

            $arResult[$i] = $arFields;
            $arResult[$i]['PROPERTIES'] = $arProps;

        }
        return $arResult;
    }
}