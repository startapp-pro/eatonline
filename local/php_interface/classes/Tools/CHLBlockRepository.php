<?php

use Bitrix\Highloadblock as HLBlock;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\ORM\Data\AddResult;
use Bitrix\Main\ORM\Data\DeleteResult;
use Bitrix\Main\SystemException;
use Eatonline\Interfaces\HLBlockRepository;


abstract class CHLBlockRepository implements HLBlockRepository
{
    /**
     * @var int
     */
    protected $HLBlockID;

    /**
     * @var HLBlock\HighloadBlockTable
     */
    protected $HLBlockGateway;

    /**
     * @var
     */
    protected $entityDataClass;

    protected $mapping;

    /**
     * CHLBlockRepository constructor.
     * @param $HLBlockID
     * @throws SystemException
     */
    public function __construct($HLBlockID)
    {
        CModule::IncludeModule('highloadblock');
        $this->HLBlockID = $HLBlockID;
        $entity = HLBlock\HighloadBlockTable::compileEntity($this->HLBlockID);
        $this->entityDataClass = $entity->getDataClass();
        $this->mapping = $this->getElements(); // чтобы каждый раз не кидаться запросами, сразу выбираем элементы
    }

    /**
     * @inheritDoc
     */
    public function getHLBlockID()
    {
        return $this->HLBlockID;
    }

    /**
     * @param array $arFields
     * @return AddResult|mixed
     * @throws Exception
     */
    public function addElement(array $arFields)
    {
        $dataClass = $this->entityDataClass;
        return $dataClass::add($arFields);
    }

    /**
     * @param $id
     * @param $data
     * @return mixed|void
     * @throws Exception
     */
    public function updateElement($id, $data)
    {
        $dataClass = $this->entityDataClass;
        return $dataClass::update($id, $data);
    }

    /**
     * Удаляет элемент
     * @param int $elementID
     * @return DeleteResult
     * @throws Exception
     */
    public function deleteElement(int $elementID)
    {
        $dataClass = $this->entityDataClass;
        return $dataClass::Delete($elementID);
    }

    /**
     * @param array $arFilter
     * @return array|false
     * @throws SystemException
     * @throws ArgumentException
     * @throws ObjectPropertyException
     */
    public function getElements($arFilter = [])
    {
        $arResult = [];

        $dataClass = $this->entityDataClass;
        $rsData = $dataClass::getList([
            "select" => ['*'],
            "order" => ["ID" => "ASC"],
            "filter" => $arFilter
        ]);

        while($arData = $rsData->Fetch()) {
            $arResult[$arData['UF_PLACE_ID']] = $arData;
        }

        return $arResult;
    }

    public function getElementByID($ID)
    {
        $arResult = [];

        $dataClass = $this->entityDataClass;
        $rsData = $dataClass::getList([
            "select" => ['*'],
            "order" => ["ID" => "ASC"],
            "filter" => ['ID' => $ID]
        ]);

        while($arData = $rsData->Fetch()) {
            $arResult = $arData;
        }

        return $arResult;
    }
}