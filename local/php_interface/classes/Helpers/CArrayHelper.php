<?php


class CArrayHelper
{
    /**
     * Применяет сортировку массива $array по полю $fieldName
     * @param $array
     * @param $fieldName
     */
    public static function resortArrayByField(&$array, $fieldName)
    {
        foreach ($array as $key => $item) {
            $array[$item[$fieldName]][] = $item;
            unset($array[$key]);
        }
    }

    /**
     * Применяет сортировку массива $array по полю $fieldName
     * @param $orders
     */
    public static function resortArrayByDates(&$orders)
    {
        foreach ($orders as $key => $order) {

            $date = strtotime($order['DATE_INSERT']);
            $date2 = date('d.m', $date);
            $date3 = date('m.Y', $date);

            if (COrder::$orderStatuses[$order['STATUS_ID']] == 'finished' || COrder::$orderStatuses[$order['STATUS_ID']] == 'dontIssued') {

                $orders['BY_DAYS'][$date2][] = $order;
                $orders['BY_MONTHS'][$date3][] = $order;
            }

            unset($orders[$key]);
        }
    }

    /**
     * Сдвигает в начало массива $array - элемент с ID $elementID
     *
     * @param $array
     * @param $elementID
     */
    public static function makePriorityElement(&$array, $elementID)
    {
        $priorityCategory = $array[$elementID];
        unset($array[$elementID]);
        $array = array_reverse($array, true);
        $array[$elementID] = $priorityCategory;
        $array = array_reverse($array, true);
    }
}