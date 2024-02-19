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
        $arPlaces = ElementTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'IBLOCK_SECTION_ID'],
            'filter' => ['IBLOCK_ID' => CPlace::$iBlockId]
        ])->fetchAll();

        foreach ($arPlaces as $place) {
            if (strpos($place['CODE'],'/') > 0) {
                $newCode = strtolower(CStringHelper::translit(trim($place['NAME'])));
                $el = new CIBlockElement;
                $arLoadProductArray = [
                    'CODE' => $newCode
                ];
                $el->Update($place['ID'], $arLoadProductArray);
                Logger::consoleLog(sprintf('code %s has been changed to %s', $place['CODE'], $newCode));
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