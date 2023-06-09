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