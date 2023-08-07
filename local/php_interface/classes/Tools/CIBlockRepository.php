<?php

use Eatonline\Interfaces\ObjectRepositoryInterface;

/**
 * Класс для работы с репозиториями
 *
 * Class CIBlockRepository
 *
 * @author id1er <MMV.94@inbox.ru>
 */
abstract class CIBlockRepository implements ObjectRepositoryInterface
{
    /**
     * @var int
     */
    protected static $iBlockId;

    /**
     * @var CIBlockElement
     */
    protected $IBlockElementGateway;

    /**
     * @var CIBlockSection
     */
    protected $IBlockSectionGateway;

    /**
     * CIBlockRepository constructor.
     */
    public function __construct()
    {
        $this->IBlockElementGateway = new CIBlockElement;
        $this->IBlockSectionGateway = new CIBlockSection;
    }

    /**
     * @return int
     */
    public static function getIBlockID()
    {
        return self::$iBlockId;
    }

    /**
     * @param int $elementID
     *
     * @return CIBlockResult
     */
    public function getElementByID(int $elementID)
    {
        return $this->IBlockElementGateway->GetByID($elementID);
    }

    /**
     * Получает набор элементов
     *
     * @param array $arOrder
     * @param array $arFilter
     * @param bool $arGroupBy
     * @param bool $arNavStartParams
     * @param array $arSelectFields
     *
     * @return CIBlockResult|int
     */
    public function getList($arOrder = array("SORT" => "ASC"), $arFilter = [], $arGroupBy = false, $arNavStartParams = false, $arSelectFields = [])
    {
        return $this->IBlockElementGateway->GetList($arOrder, $arFilter, $arGroupBy, $arNavStartParams, $arSelectFields);
    }

    /**
     * Получает набор разделов
     *
     * @param array $arOrder
     * @param array $arFilter
     * @param bool $arGroupBy
     * @param bool $arNavStartParams
     * @param array $arSelectFields
     *
     * @return CIBlockResult|int
     */
    public function getSectionsList($arOrder = array("SORT" => "ASC"), $arFilter = [], $arGroupBy = false, $arSelectFields = [], $arNavStartParams = false)
    {
        return $this->IBlockSectionGateway->GetList($arOrder, $arFilter,  $arGroupBy, $arSelectFields, $arNavStartParams);
    }

    /**
     * @param array $arFields
     * @return mixed bool|int
     */
    public function addSection(array $arFields)
    {
        return $this->IBlockSectionGateway->add($arFields);
    }

    /**
     * @param $id
     * @param $arSectionFields
     * @return bool
     */
    public function updateSection($id, $arSectionFields)
    {
        return $this->IBlockSectionGateway->update($id, $arSectionFields);
    }

    /**
     * @param int $sectionID
     */
    public function deleteSection(int $sectionID)
    {
        $this->IBlockSectionGateway->delete($sectionID);
    }

    /**
     * @param array $arFields
     * @return mixed bool|int
     */
    public function addElement(array $arFields)
    {
        return $this->IBlockElementGateway->add($arFields);
    }

    /**
     * @param int $elementID
     */
    public function deleteElement(int $elementID)
    {
        $this->IBlockElementGateway->delete($elementID);
    }

    /**
     * Обновляет свойства элемента
     *
     * @param $elementID
     * @param $fields
     */
    public function updateElementProperties($elementID, $fields)
    {
        $this->IBlockElementGateway->SetPropertyValuesEx(
            $elementID,
            self::getIBlockID(),
            $fields
        );
    }

    /**
     * Обновляет элемент
     *
     * @param $elementID
     * @param $fields
     */
    public function updateElement($elementID, $fields)
    {
        $this->IBlockElementGateway->Update(
            $elementID,
            $fields
        );
    }

    /**
     * Получает список разделов
     *
     * @param int $ID
     * @return array
     */
    public function getSectionByID(int $ID)
    {
        $arResult = [];

        $dbResult = $this->IBlockSectionGateway->GetByID($ID);

        if ($res = $dbResult->GetNextElement()) {

            $arFields = $res->GetFields();

            $arResult = $arFields;
        }

        return $arResult;
    }
}
