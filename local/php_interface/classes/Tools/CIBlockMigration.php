<?php


abstract class CIBlockMigration implements \Eatonline\Interfaces\IBlockMigrationInterface
{
    /**
     * @var $IBlockID
     */
    protected $IBlockID;

    /**
     * CIBlockMigration constructor.
     * @param $IBlockID
     */
    public function __construct($IBlockID)
    {
        $this->IBlockID = $IBlockID;
    }
}