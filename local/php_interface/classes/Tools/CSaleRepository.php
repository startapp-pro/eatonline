<?php

class CSaleRepository
{
    /**
     * @var CSaleOrder
     */
    protected $SaleOrderGateway;

    public function __construct()
    {
        CModule::IncludeModule('sale');
        $this->SaleOrderGateway = new CSaleOrder;
    }

    /**
     * @param int $elementID
     *
     * @return CIBlockResult
     */
    public function getElementByID(int $elementID)
    {
        return $this->SaleOrderGateway->GetByID($elementID);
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
        return $this->SaleOrderGateway->GetList($arOrder, $arFilter, $arGroupBy, $arNavStartParams, $arSelectFields);
    }

    /**
     * @param array $fields
     * @return mixed bool|int
     */
    public function addElement(array $fields)
    {
        return $this->SaleOrderGateway->add($fields);
    }

    /**
     * @param string $elementID
     */
    public function deleteElement(string $elementID)
    {
        $this->SaleOrderGateway->delete($elementID);
    }

    /**
     * Обновляет элемент
     *
     * @param $elementID
     * @param $fields
     */
    public function updateElement($elementID, $fields)
    {
        $this->SaleOrderGateway->Update(
            $elementID,
            $fields
        );
    }
}