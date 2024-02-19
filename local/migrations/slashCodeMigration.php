<?php

use Bitrix\Iblock\ElementTable;

require_once('migrateHeader.php');

/**
 * Class slashCodeMigration
 */
class slashCodeMigration extends CIBlockMigration
{

    /**
     * @inheritDoc
     * @throws Exception
     */
    public function up()
    {
        $entityClass = '\Bitrix\Iblock\Elements\ElementPlacesTable';

        $elementsCollection = $entityClass::getList([
            'filter' => ['IBLOCK_ID' => CPlace::$iBlockId],
            'select' => [
                'ID',
                'NAME',
                'CODE',
                'PLACE_ADRESS',
                'PLACE_ADMINS'
            ],
        ])->fetchAll();

        foreach ($elementsCollection as $elementObject) {
            if (strpos($elementObject['CODE'],'/') > 0) {
                $newCode = strtolower(CStringHelper::translit(trim($elementObject['NAME']) . '_' . trim($elementObject['IBLOCK_ELEMENTS_ELEMENT_PLACES_PLACE_ADRESS_VALUE'])));
                $el = new CIBlockElement;
                $arLoadProductArray = [
                    'CODE' => $newCode
                ];
                $el->Update($elementObject['ID'], $arLoadProductArray);
                Logger::consoleLog(sprintf('code %s has been changed to %s', $elementObject['CODE'], $newCode));
            }
        }
    }

    /**
     * @inheritDoc
     */
    public function down()
    {
        // TODO: Implement down() method.
    }
}

$migration = new slashCodeMigration(CEnvironment::getParam('placesIBlockID'));

$migration->up();