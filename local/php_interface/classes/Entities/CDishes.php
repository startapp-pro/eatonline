<?php


class CDishes extends CIBlockRepository
{
    /**
     * @var self
     */
    protected static $instance = null;

    /**
     * @var int
     */
    public static $iBlockId;

    /**
     * @return self
     */
    public static function getInstance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
            self::$iBlockId = CEnvironment::getParam('dishesIBlockID');
        }

        return self::$instance;
    }
}