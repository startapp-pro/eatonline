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
	 * @param string $name
	 *
	 * @return mixed
	 */
	public function addSection($name);

	/**
	 * Удаляет раздел
	 *
	 * @param int $sectionID
	 *
	 * @return mixed
	 */
	public function deleteSection($sectionID);
	
	/**
	 * Добавляет элемент
	 *
	 * @param array $fields
	 *
	 * @return mixed(bool|int)
	 */
	public function addElement($fields);

	/**
	 * Удаляет элемент
	 *
	 * @param int $elementID
	 */
    public function deleteElement($elementID);
}
