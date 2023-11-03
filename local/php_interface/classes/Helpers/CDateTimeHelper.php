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

    /**
     * @var self
     */
    public static $monthNames = [
        1 =>  'января',
        2 =>  'февраля',
        3 =>  'марта',
        4 =>  'апреля',
        5 =>  'мая',
        6 =>  'июня',
        7 =>  'июля',
        8 =>  'августа',
        9 =>  'сентября',
        10 => 'октября',
        11 => 'ноября',
        12 => 'декабря',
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
     * Возвращает дату в формате "день-месяц"
     * @param $timestampX
     * @return string
     */
    public function getDateDD_MM($timestampX)
    {
        $day = ConvertDateTime($timestampX, "DD", "ru");
        $month = ConvertDateTime($timestampX, "MM", "ru");
        return sprintf('%s %s', $day, self::$monthNames[$month]);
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
        $week = [];
        foreach (self::$weekDays as $key => $weekDay) {
            $week[$key]['VALUE'] = '08:00-20:00';
            $week[$key]['DESCRIPTION'] = $weekDay;
        }
        return $week;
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