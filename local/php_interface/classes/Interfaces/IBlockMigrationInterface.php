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
     */
    public function __construct();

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