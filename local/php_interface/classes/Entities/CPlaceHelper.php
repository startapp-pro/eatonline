<?php


class CPlaceHelper
{
    static $isPlaceOpen = NULL;

    /**
     * Заведение открыто?
     * @param $openHour
     * @param $closeHour
     * @return bool
     */
    public static function isPlaceOpen($openHour, $closeHour)
    {
        if (is_null(self::$isPlaceOpen)) {
            $curHour = date("G");
            if ($openHour < $closeHour) { // закрытие до полуночи
                self::$isPlaceOpen = ($openHour <= $curHour) && ($curHour < $closeHour);
            } elseif ($openHour > $closeHour) { // закрытие после полуночи
                self::$isPlaceOpen = ($openHour <= $curHour) || ($curHour < $closeHour);
            } else { // работает круглосуточно
                self::$isPlaceOpen = true;
            }
        }
        return self::$isPlaceOpen;
    }

    public static function getPlaceByID($placeID)
    {
        $placeRes = CIBlockElement::GetList(
            [],
            ['IBLOCK_ID' => CEnvironment::getParam('restaurantIBlockID'), 'ID' => $placeID],
            false,
            false,
            ['ID', 'NAME', 'PROPERTY_PLACE_DELIVERY', 'PROPERTY_PLACE_MIN_ORDER', 'PROPERTY_PLACE_ZONES_SID', 'PROPERTY_PLACE_DELIVERY_PRICE', 'PROPERTY_PLACE_FREE_DELIVERY_FROM']);
        $placeFields = $placeRes->GetNext();
        return $placeFields;
    }

    public static function isPlaceClosed($openHour, $closeHour)
    {
        return !self::isPlaceOpen($openHour, $closeHour);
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