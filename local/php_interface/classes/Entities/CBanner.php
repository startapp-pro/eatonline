<?php

use Bitrix\Iblock\ElementTable;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;


class CBanner extends CIBlockRepository
{
    /**
     * @var self
     */
    protected static $instance = null;

    /**
     * @var int
     */
    public static $iBlockId = 14;

    /**
     * @return self
     */
    public static function getInstance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * @param $arFilter
     * @param $arSelect
     * @param $count
     * @return array
     */
    public function getBannersByFilter($arFilter = [], $arSelect = [], $count = 0)
    {
        $arResult = [];
        $arFilter['IBLOCK_ID'] = self::$iBlockId;
        $arSelect = $arSelect ? $arSelect : ['*'];
        $limit = $count ? ['nTopCount' => $count] : false;

        try {
            $arResult = ElementTable::getList([
                'order' => ['RAND' => 'ASC'],
                'select' => $arSelect,
                'filter' => $arFilter,
                'limit' => $limit
            ])->fetchAll();
        } catch (ObjectPropertyException $e) {
            Logger::log($e->getMessage());
        } catch (ArgumentException $e) {
            Logger::log($e->getMessage());
        } catch (SystemException $e) {
            Logger::log($e->getMessage());
        }

        return $arResult;
    }

    /**
     * Выбирает случайный баннер из активных (включая ограничение по DATE_ACTIVE_TO)
     * @param $cityID
     * @return array
     */
    public function getRandomBannerForCity($cityID)
    {
        $arResult = [];
        $arFilter['IBLOCK_ID'] = self::$iBlockId;
        $arFilter = [
            'IBLOCK_ID' => self::$iBlockId,
            'PROPERTY_BANNER_CITY' => $cityID,
            '<=DATE_ACTIVE_TO' => date('m.d.Y H:i:s'),
            'ACTIVE' => 'Y',
        ];

        $dbResult = $this->getList(
            ['RAND' => 'ASC'],
            $arFilter,
            false,
            ['nTopCount' => 1]
        );

        if ($arItem = $dbResult->GetNextElement()) {
            $arResult = $arItem->GetFields();
            $arResult['PROPERTIES'] = $arItem->GetProperties();
        }

        return $arResult;
    }

    public function getBannersForCity($cityID)
    {
        return $this->getBannersByFilter();
    }

    public function getActiveBanners()
    {
        return $this->getBannersByFilter(['ACTIVE' => 'Y']);
    }
}