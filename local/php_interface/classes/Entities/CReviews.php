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
        $arSelect = ['ID', 'IBLOCK_ID', 'NAME', 'CODE', 'DATE_ACTIVE_FROM', 'TIMESTAMP_X', 'DETAIL_PICTURE', 'PREVIEW_TEXT', 'PROPERTY_*'];

        $arFilter['IBLOCK_ID'] = self::$iBlockId;

        $dbResult = $this->IBlockElementGateway->GetList([], $arFilter, false, false, $arSelect);

        while ($res = $dbResult->GetNextElement()) {

            $arFields = $res->GetFields();
            $arProps = $res->GetProperties();

            $item = $arFields;
            $item['PROPERTIES'] = $arProps;

            $placeID = $arProps['REVIEW_PLACE']['VALUE'];
            $result[$placeID][] = $item;
        }
        return $result;
    }

    /**
     * Возвращает отзывы по фильтру в виде массива restaurantID => reviews
     * @param $placeID
     * @return array
     */
    public function getReviewsForPlace($placeID)
    {
        $result = [];
        $arSelect = ['ID', 'IBLOCK_ID', 'NAME', 'DATE_ACTIVE_FROM', 'TIMESTAMP_X', 'DETAIL_PICTURE', 'PREVIEW_TEXT', 'DETAIL_TEXT', 'PROPERTY_*'];

        $arFilter = [
            'IBLOCK_ID' => self::$iBlockId,
            'PROPERTY_REVIEW_PLACE' => $placeID,
            'ACTIVE' => 'Y'
            ];

        $dbResult = $this->IBlockElementGateway->GetList(['ID' => 'DESC'], $arFilter, false, false, $arSelect);

        while ($res = $dbResult->GetNextElement()) {

            $arFields = $res->GetFields();
            $arFields['PROPERTIES'] = $res->GetProperties();

            $result[] = $arFields;
        }
        return $result;
    }
}