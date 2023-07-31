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
     * @param array $fields
     *
     * @return mixed(bool|int)
     */
    public function addElement($fields);

    /**
     * Обновляет элемент
     * @param $id
     * @param $fields
     * @return mixed
     */
    public function updateElement($id, $fields);

    /**
     * Удаляет элемент
     *
     * @param int $id
     */
    public function deleteElement($id);
}