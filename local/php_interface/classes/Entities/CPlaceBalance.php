<?php

use Bitrix\Main\SystemException;

/**
 * Класс для работы с балансом заведений
 * @todo Добавить статические методы для возмоности работы с одной записью
 * Class CPlaceBalance
 */
class CPlaceBalance extends CHLBlockRepository
{

    /**
     * @var self
     */
    protected static $instance = null;

    /**
     * @return CPlaceBalance|null
     * @throws SystemException
     */
    public static function getInstance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self(CEnvironment::getParam('balanceHLBlockID'));
        }

        return self::$instance;
    }

    /**
     * @param $arFields
     * @return bool
     * @throws Exception
     */
    public function addPlaceToBalanceList($arFields)
    {
        return $this->addElement($arFields) ? true : false;
    }

    public function checkPlaceID($placeID)
    {
        return array_key_exists($placeID, $this->mapping);
    }

    /**
     * @param $arFields
     * @throws Exception
     */
    public function updatePlaceBalance($arFields)
    {
        $placeID = $arFields['UF_PLACE_ID'];
        if ($this->checkPlaceID($placeID)) {
            $placeBalance = $this->_getPlaceBalance($placeID);
            $arFields['UF_PLACE_BALANCE'] += $placeBalance;
            $this->updateElement($this->_getPlaceBalanceID($placeID), $arFields);
        } else {
            $this->addPlaceToBalanceList($arFields);
        }
    }

    private function _getPlaceBalanceID($placeID)
    {
        return $this->mapping[$placeID]['ID'];
    }

    private function _getPlaceBalance($placeID)
    {
        return $this->mapping[$placeID]['UF_PLACE_BALANCE'];
    }

    public function onOrderAdded($orderID, $placeID)
    {
        // @todo функционал в init.php, реализовать по человески!
    }

    /**
     * @param $placeID
     * @param $sumValue
     * @throws SystemException
     */
    public function onReplenishmentBalance($placeID, $sumValue)
    {
        if (is_null(self::$instance)) {
            self::$instance = new self(CEnvironment::getParam('balanceHLBlockID'));
        }

        $arFields = [
            'UF_PLACE_ID' => $placeID,
            'UF_PLACE_BALANCE' => $sumValue
        ];

        self::$instance->updatePlaceBalance($arFields);
    }
}