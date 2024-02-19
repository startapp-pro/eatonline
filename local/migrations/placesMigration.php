<?php

use Bitrix\Main\SystemException;
use Bitrix\Main\Type\Date as Date;

require_once('migrateHeader.php');

/**
 * Class fillPlacesBalanceMigration
 */
class placesMigration extends CIBlockMigration
{

    /**
     * @inheritDoc
     * @throws Exception
     */
    public function up()
    {
        $usersID = CGroup::GetGroupUser(CUserHelper::$groupsOfUsers['placeAdmin']);
        $placeAdmins = CUserHelper::getUsersByID($usersID);

        foreach ($placeAdmins as $user) {
            CPlace::getInstance()->updateElementProperties($user['UF_PLACE'], ['PLACE_ADMINS' => $user['ID']]);
            Logger::consoleLog(sprintf('for place ID: %s set admin with ID: %s', $user['UF_PLACE'], $user['ID']));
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

$migration = new placesMigration(CEnvironment::getParam('placesIBlockID'));

$migration->up();