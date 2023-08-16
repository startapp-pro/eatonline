<?php


class CDateTimeHelper
{
    /**
     * @var self
     */
    protected static $instance = null;
    /**
     * @var self
     */
    public static $weekDays = [
        0 => 'пн.',
        1 => 'вт.',
        2 => 'ср.',
        3 => 'чт.',
        4 => 'пт.',
        5 => 'сб.',
        6 => 'вс.'
    ];

    public $currentDate;

    public function __construct()
    {
        $this->currentDate = date('m-d-Y');
    }

    /**
     * @return CDateTimeHelper|null
     */
    public static function getInstance()
    {
        if (is_null(self::$instance)) {

            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Возвращает разницу между текущим временем и временем заказа в секундах
     *
     * @param $orderTime
     * @return int
     */
    public static function getOrderTimeDifference($orderTime) {
        $start = strtotime($orderTime);
        $end = strtotime('now');
        return $end - $start;
    }

    /**
     * Возвращает разницу между текущим временем и временем заказа DateTime объектом
     *
     * @param $orderTime
     *
     * @return mixed string|DateInterval
     *
     * @throws Exception
     */
    public static function getOrderTimeDifferenceObject($orderTime) {
        try {
            $upTime = new DateTime($orderTime);
            $downTime = new DateTime();
            return $downTime->diff($upTime);
        } catch (Exception $exception) {
            // @todo сделать запись в лог
            return $exception->getMessage();
        }
    }

    /**
     * Формирует неделю
     *
     * @return mixed string|DateInterval
     */
    public static function getDefaultWeekArray() {
        return [
            'пн.' => '09:00-21:00',
            'вт.' => '09:00-21:00',
            'ср.' => '09:00-21:00',
            'чт.' => '09:00-21:00',
            'пт.' => '09:00-21:00',
            'сб.' => 'N',
            'вс.' => 'N'
        ];
    }

    public static function getWeekDay($key)
    {
        return self::$weekDays[$key];
    }

    public static function getCurrentWeekDay()
    {
        return date('N');
    }

    public function currentHour()
    {

    }

    public function getTimeToEndOfDay()
    {
        $dates = explode("-", date("m-d-Y"));
        $then = mktime(0, 0, 0, $dates[0], $dates[1] + 1, $dates[2]);
        $now = time();
        $how = $then - $now;
        $hours = floor($how / 3600);
        $mins = floor(($how - ($hours * 3600)) / 60);
        $sec = $how - ($hours * 3600 + $mins * 60);
        return "$hours:$mins:$sec";
    }

    public static function getHoursToEndOfDay()
    {
        $dates = explode("-", date("m-d-Y"));
        $then = mktime(0, 0, 0, $dates[0], $dates[1] + 1, $dates[2]);
        $now = time();
        $how = $then - $now;
        $hours = floor($how / 3600);
        return $hours;
    }
}