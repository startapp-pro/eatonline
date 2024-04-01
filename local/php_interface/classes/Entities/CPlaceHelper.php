<?php


class CPlaceHelper
{
    /**
     * «аведение открыто?
     * @param $openHour
     * @param $closeHour
     * @param array $placeSchedule
     * @return bool
     */
    public static function isPlaceOpen($openHour, $closeHour, $placeSchedule = [])
    {
        $currentHour = date('G');

        // @todo ƒл€ заведений, у которых выставлено расписание
        if ($placeSchedule && count($placeSchedule) > 0) {
            
            $currentDay = date('N');
            // [$currentDay - 1] потому что date(N) возвращает текущий день, а в расписании отсчет с 0
            $placeScheduleToday = $placeSchedule[$currentDay - 1];

            if ($placeScheduleToday !== 'N') {
                preg_match("/^([0-9]{2}):([0-9]{2})-([0-9]{2}):([0-9]{2})/", $placeScheduleToday, $matches);
                $openHour = (int)$matches[1];
                $closeHour = (int)$matches[3];
            } else {
                return $isPlaceOpen = false;
            }
        }

        if ($openHour < $closeHour) { // закрытие до полуночи
            $isPlaceOpen = ($openHour <= $currentHour) && ($currentHour < $closeHour);
        } elseif ($openHour > $closeHour) { // закрытие после полуночи
            $isPlaceOpen = ($openHour <= $currentHour) || ($currentHour < $closeHour);
        } else { // работает круглосуточно
            $isPlaceOpen = true;
        }

        return $isPlaceOpen;
    }

    /**
     * «аведение закрыто?
     * @param $openHour
     * @param $closeHour
     * @return bool
     */
    public static function isPlaceClosed($openHour, $closeHour, $placeSchedule = [])
    {
        return !self::isPlaceOpen($openHour, $closeHour, $placeSchedule);
    }

    public static function getPlaceByID($placeID)
    {
        $placeRes = CIBlockElement::GetList(
            [],
            ['IBLOCK_ID' => CEnvironment::getParam('placesIBlockID'), 'ID' => $placeID],
            false,
            false,
            [
                'ID',
                'NAME',
                'CODE',
                'PROPERTY_PLACE_COMINGSOON',
                'PROPERTY_PLACE_OPEN_HOUR',
                'PROPERTY_PLACE_CLOSE_HOUR',
                'PROPERTY_PLACE_WORK_TIME',
                'PROPERTY_PLACE_DELIVERY',
                'PROPERTY_PLACE_MIN_ORDER',
                'PROPERTY_PLACE_ZONES_SID',
                'PROPERTY_PLACE_DELIVERY_PRICE',
                'PROPERTY_PLACE_FREE_DELIVERY_FROM',
                'PROPERTY_PLACE_ACQUIRING',
                'PROPERTY_PLACE_CASH',
                'PROPERTY_PLACE_COURIER_CARD',
                'PROPERTY_PLACE_SBER_ONLINE',
                'PROPERTY_PLACE_ADMIN_PHONES',
                'PROPERTY_PLACE_ADMIN_WHATSAPP',
                'PROPERTY_PLACE_COURIER_PHONE',
                'PROPERTY_PLACE_ADMIN_EMAIL',
                'PROPERTY_PLACE_MIDNIGHT_PHONE'
            ]);
        $placeFields = $placeRes->GetNext();
        return $placeFields;
    }

    /**
     * @param $placeName
     * @return array
     * @deprecated у заведений могут быть одинаковые имена, что может вызвать пербои при работе с данным методом
     */
    public static function getPlaceByName($placeName)
    {
        $placeRes = CIBlockElement::GetList(
            [],
            ['IBLOCK_ID' => CEnvironment::getParam('placesIBlockID'), 'NAME' => $placeName],
            false,
            false,
            [
                'ID',
                'CODE',
                'NAME',
                'PROPERTY_PLACE_ADMINS',
                'PROPERTY_PLACE_ADMIN_WHATSAPP',
                'PROPERTY_PLACE_CONTACT_PHONE',
                'PROPERTY_PLACE_ADMIN_PHONES',
                'PROPERTY_PLACE_COURIER_PHONE',
                'PROPERTY_PLACE_DOP_PHONES',
            ]);
        $placeFields = $placeRes->GetNext();
        return $placeFields;
    }

    /**
     * ” заведеи€ есть акции?
     * @return false
     */
    public static function isPlaceHavePromo()
    {
        return false;
    }
}