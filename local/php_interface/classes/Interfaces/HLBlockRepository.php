<?php


namespace Eatonline\Interfaces;

/**
 * Интерфейс репозитория сущностей HLBlock
 * Interface HLBlockRepository
 * @author id1er <MMV.94@inbox.ru>
 * @package Eatonline\Interfaces
 */
interface HLBlockRepository
{
    /**
     * Возвращает ID HL Блока
     *
     * @return int
     */
    public function getHLBlockID();

    /**
     * Добавляет элемент
     *
     * @param array $arFields
     *
     * @return mixed(bool|int)
     */
    public function addElement(array $arFields);

    /**
     * Обновляет элемент
     * @param $id
     * @param $arFields
     * @return mixed
     */
    public function updateElement($id, $arFields);

    /**
     * Удаляет элемент
     *
     * @param int $elementID
     */
    public function deleteElement(int $elementID);
}