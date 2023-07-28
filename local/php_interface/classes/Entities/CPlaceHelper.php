<?php


class CPlaceHelper
{
    /**
     * Заведение открыто?
     * @param $openHour
     * @param $closeHour
     * @return bool
     */
    public static function isPlaceOpen($openHour, $closeHour)
    {
        $curHour = date("G");

        if ($openHour < $closeHour) { // закрытие до полуночи
            $isPlaceOpen = ($openHour <= $curHour) && ($curHour < $closeHour);
        } elseif ($openHour > $closeHour) { // закрытие после полуночи
            $isPlaceOpen = ($openHour <= $curHour) || ($curHour < $closeHour);
        } else { // работает круглосуточно
            $isPlaceOpen = true;
        }
        return $isPlaceOpen;
    }

    /**
     * Заведение закрыто?
     * @param $openHour
     * @param $closeHour
     * @return bool
     */
    public static function isPlaceClosed($openHour, $closeHour)
    {
        return !self::isPlaceOpen($openHour, $closeHour);
    }

    public static function getPlaceByID($placeID)
    {
        $placeRes = CIBlockElement::GetList(
            [],
            ['IBLOCK_ID' => CEnvironment::getParam('restaurantIBlockID'), 'ID' => $placeID],
            false,
            false,
            [
                'ID',
                'NAME',
                'CODE',
                'PROPERTY_PLACE_OPEN_HOUR',
                'PROPERTY_PLACE_CLOSE_HOUR',
                'PROPERTY_PLACE_DELIVERY',
                'PROPERTY_PLACE_MIN_ORDER',
                'PROPERTY_PLACE_ZONES_SID',
                'PROPERTY_PLACE_DELIVERY_PRICE',
                'PROPERTY_PLACE_FREE_DELIVERY_FROM',
                'PROPERTY_PLACE_ACQUIRING',
                'PROPERTY_PLACE_CASH',
                'PROPERTY_PLACE_COURIER_CARD',
                'PROPERTY_PLACE_SBER_ONLINE'
            ]);
        $placeFields = $placeRes->GetNext();
        return $placeFields;
    }

    /**
     * @param $placeName
     * @return array
     */
    public static function getPlaceByName($placeName)
    {
        $placeRes = CIBlockElement::GetList(
            [],
            ['IBLOCK_ID' => CEnvironment::getParam('restaurantIBlockID'), 'NAME' => $placeName],
            false,
            false,
            [
                'ID',
                'CODE',
                'PROPERTY_PLACE_ADMIN_PHONES',
                'PROPERTY_PLACE_COURIER_PHONE',
                'PROPERTY_PLACE_DOP_PHONES',
            ]);
        $placeFields = $placeRes->GetNext();
        return $placeFields;
    }

    /**
     * У заведеия есть акции?
     * @return false
     */
    public static function isPlaceHavePromo()
    {
        return false;
    }
}