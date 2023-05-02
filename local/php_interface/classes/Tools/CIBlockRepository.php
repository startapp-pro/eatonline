<?php

use Eatonline\Interfaces\ObjectRepositoryInterface;

/**
 * Класс для работы с репозиториями
 *
 * Class CRestaurant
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
     * @var \CIBlockElement
     */
    protected $IBlockElementGateway;

    /**
     * @var \CIBlockSection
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
     * @return \CIBlockResult
     */
    public function getElementByID($elementID)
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
     * @param array $arSectionFields
     * @return mixed bool|int
     */
    public function addSection($arSectionFields)
    {
        return $this->IBlockSectionGateway->add($arSectionFields);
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
     * @param string $sectionID
     */
    public function deleteSection($sectionID)
    {
        $this->IBlockSectionGateway->delete($sectionID);
    }

    /**
     * @param array $fields
     * @return mixed bool|int
     */
    public function addElement($fields) 
    {
        return $this->IBlockElementGateway->add($fields);
    }
    
    /**
     * @param string $elementID
     */
    public function deleteElement($elementID)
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
     * @param array $arFilter
     * @return array
     */
    public function getSectionsList($arFilter = [])
    {
        $arResult = [];
        $arSelect = [];
        $arOrder = Array("SORT"=>"ASC");

        $dbResult = $this->IBlockSectionGateway->GetList(
            $arOrder,
            $arFilter,
            false,
            $arSelect,
            false
        );

        $i = 0;
        while ($res = $dbResult->GetNextElement()) {

            $arFields = $res->GetFields();
            $arProps = $res->GetProperties();

            $arResult[$i] = $arFields;
            $arResult[$i]['PROP'] = $arProps;

            $i++;
        }

        return $arResult;
    }

    /**
     * Получает список разделов
     *
     * @param int $ID
     * @return array
     */
    public function getSectionByID($ID)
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
