<?php


namespace Eatonline\Interfaces;

/**
 * Интерфейс репозитория объектов
 * @todo нужно так же добавить getByID, getList
 *
 * Interface ObjectRepositoryInterface
 *
 * @author id1er <MMV.94@inbox.ru>
 *
 * @package Cosget\Data\Interfaces;
 */
interface ObjectRepositoryInterface
{
	/**
	 * Возвращает ID инфоблока
	 *
	 * @return int
	 */
	public static function getIBlockID();

    /**
     * Добавляет раздел
     *
     * @param array $arFields
     *
     * @return mixed
     */
	public function addSection(array $arFields);

    /**
     * Удаляет раздел
     *
     * @param int $sectionID
     *
     * @return mixed
     */
	public function deleteSection(int $sectionID);

    /**
     * Добавляет элемент
     *
     * @param array $arFields
     *
     * @return mixed(bool|int)
     */
	public function addElement(array $arFields);

    /**
     * Удаляет элемент
     *
     * @param int $elementID
     */
    public function deleteElement(int $elementID);
}
