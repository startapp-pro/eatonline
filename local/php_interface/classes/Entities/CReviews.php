<?php
/**
 * Class CReviews
 */

class CReviews extends CIBlockRepository
{
    /**
     * @var self
     */
    protected static $instance = null;

    /**
     * @var self
     */
    protected static $iBlockId = 15;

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

    /**
     * Добавляет отзыв
     * @param $userName
     * @param $placeID
     * @param $orderID
     * @param $rating
     * @param $text
     * @return mixed
     */
    public function addReview($userName, $placeID, $orderID, $rating, $text)
    {
        global $USER;
        return $this->addElement([
            'ACTIVE'            => 'Y',
            'NAME'              => $orderID, // Глупость! Переработать бы
            'IBLOCK_ID'         => self::$iBlockId,
            'DETAIL_TEXT'       => $text,
            'MODIFIED_BY'       => (int)$USER->GetID(),
            'PROPERTY_VALUES'   => [
                'REVIEW_PLACE'  => $placeID,
                'REVIEW_AUTHOR' => $userName,
                'REVIEW_RATE'   => $rating,
            ],
        ]);
    }
}