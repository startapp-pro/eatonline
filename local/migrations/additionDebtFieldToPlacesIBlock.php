<?php
/**
 * @todo не используется
 * Добавляет в ИБ Заведения свойство "Задолженность"
 */

require_once('migrateHeader.php');

/**
 * Class additionDebtFieldToPlacesIBlock
 */
class additionDebtFieldToPlacesIBlock extends CIBlockMigration
{
    private $arFields = [
        'NAME' => 'Баланс',
        'CODE' => 'PLACE_BALANCE',
        'ACTIVE' => 'Y',
        'SORT' => '500',
        'PROPERTY_TYPE' => 'N'
    ];

    /**
     * @inheritDoc
     */
    public function up()
    {
        try {

            $this->arFields['IBLOCK_ID'] = $this->IBlockID;

            $ibp = new CIBlockProperty;
            $ibp->Add($this->arFields);

            print_r(sprintf('Property %s created successfully', $this->arFields['CODE']));

        } catch (Exception $exception) {
            print_r(sprintf('ERROR: %s', $exception->getMessage()));
        }
    }

    public function down()
    {
        $FIELD_CODE = 123;

        try {
            $migrationCancel = CIBlockProperty::Delete($FIELD_CODE);

            if ($migrationCancel) {
                print_r(sprintf('Property %s deleted successfully', $this->arFields['CODE']));
            } else {
                print_r(sprintf('Property %s has not been found', $this->arFields['CODE']));
            }

        } catch (Exception $exception) {
            print_r(sprintf('ERROR: %s', $exception->getMessage()));
        }
    }
}

$migration = new additionDebtFieldToPlacesIBlock(CEnvironment::getParam('restaurantIBlockID'));

$migration->up();