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
     * Обновляет баланс заведения
     * @param $placeID
     * @param $placeBalance
     * @param false $overwriteFlag
     * @return bool|mixed|void
     * @throws Exception
     */
    public function updatePlaceBalance($placeID, $placeBalance, $overwriteFlag = false)
    {
        $arFields = [
            'UF_PLACE_ID' => $placeID,
            'UF_PLACE_BALANCE' => $placeBalance
        ];
        if ($this->checkPlaceID($placeID)) {
            if (!$overwriteFlag) {
                $currentPlaceBalance = $this->getPlaceBalance($placeID);
                $arFields['UF_PLACE_BALANCE'] += $currentPlaceBalance;
            }
            return $this->updateElement($this->getPlaceBalanceID($placeID), $arFields);
        } else {
            return $this->addPlaceToBalanceList($arFields);
        }
    }

    public function getPlaceBalanceID($placeID)
    {
        return $this->mapping[$placeID]['ID'];
    }

    public function getPlaceBalance($placeID, $fromBaseFlag = false)
    {
        if ($fromBaseFlag) {
            $placeBalance = $this->getElements([
                'UF_PLACE_ID' => $placeID
            ]);
            return (double)$placeBalance[$placeID]['UF_PLACE_BALANCE'];
        }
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

        self::$instance->updatePlaceBalance($placeID, $sumValue);
    }
}