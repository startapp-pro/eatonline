<?php


class CReviews extends CIBlockRepository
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
            self::$iBlockId = CEnvironment::getParam('reviewsIBlockID');
        }

        return self::$instance;
    }

    /**
     * Возвращает отзывы по фильтру в виде массива restaurantID => reviews
     * @param array $arFilter
     * @return array
     */
    public function getReviews($arFilter = [])
    {
        $result = [];
        $arSelect = ['ID', 'IBLOCK_ID', 'NAME', 'DATE_ACTIVE_FROM', 'TIMESTAMP_X', 'DETAIL_PICTURE', 'PREVIEW_TEXT', 'PROPERTY_*'];

        $arFilter['IBLOCK_ID'] = self::$iBlockId;

        $dbResult = $this->IBlockElementGateway->GetList(Array(), $arFilter, false, false, $arSelect);

        while ($res = $dbResult->GetNextElement()) {

            $arFields = $res->GetFields();
            $arProps = $res->GetProperties();

            $item = $arFields;
            $item['PROPERTIES'] = $arProps;

            $restaurantID = $arProps['REVIEW_PLACE']['VALUE'];
            $result[$restaurantID][] = $arFields;
        }
        return $result;
    }
}