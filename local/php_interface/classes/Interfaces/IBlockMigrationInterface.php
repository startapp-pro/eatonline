<?php


namespace Eatonline\Interfaces;

/**
 * Интерфейс миграции БД
 * Interface IBlockMigrationInterface
 * @package Eatonline\Interfaces
 */
interface IBlockMigrationInterface
{
    /**
     * IBlockMigrationInterface constructor.
     * @param $IBlockID
     */
    public function __construct($IBlockID);

    /**
     * Применение миграции
     * @return bool
     */
    public function up();

    /**
     * Откат миграции
     * @return bool
     */
    public function down();
}