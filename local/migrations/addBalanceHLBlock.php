<?php

use Bitrix\Highloadblock as HLBlock;

require_once('migrateHeader.php');

/**
 * Добавляет HLblock "Баланс заведений"
 * Class addBalanceHLBlock
 */
class addBalanceHLBlock extends CIBlockMigration
{

    /**
     * @inheritDoc
     */
    public function up()
    {
        try {

            $arLangs = Array(
                'ru' => 'Баланс заведений',
                'en' => 'places balance'
            );

            $result = HLBlock\HighloadBlockTable::add(array(
                'NAME' => 'BALANCE',
                'TABLE_NAME' => 'places_balance',
            ));

            if ($result->isSuccess()) {
                $id = $result->getId();
                foreach($arLangs as $lang_key => $lang_val){
                    HLBlock\HighloadBlockLangTable::add(array(
                        'ID' => $id,
                        'LID' => $lang_key,
                        'NAME' => $lang_val
                    ));
                }
                print_r(sprintf('Создан новый Highload block, ID = %s', $id));
            } else {
                $errors = $result->getErrorMessages();
                var_dump($errors);
                die();
            }

            $HLBlockID = 'HLBLOCK_'.$id;

            $arFields = Array(
                'UF_CART_ID'=>Array(
                    'ENTITY_ID' => $HLBlockID,
                    'FIELD_NAME' => 'UF_PLACE_ID',
                    'USER_TYPE_ID' => 'iblock_element',
                    'LINK_IBLOCK_ID' => CEnvironment::getParam('restaurantIBlockID'),
                    'EDIT_IN_LIST' => 'Y',
                    'EDIT_FORM_LABEL' => Array('ru'=>'ID заведения', 'en'=>'Place ID'),
                    'LIST_COLUMN_LABEL' => Array('ru'=>'ID заведения', 'en'=>'Place ID'),
                    'LIST_FILTER_LABEL' => Array('ru'=>'ИID заведения', 'en'=>'Place ID'),
                    'ERROR_MESSAGE' => Array('ru'=>'', 'en'=>''),
                    'HELP_MESSAGE' => Array('ru'=>'', 'en'=>''),
                ),
                'UF_ADDED'=>Array(
                    'ENTITY_ID' => $HLBlockID,
                    'FIELD_NAME' => 'UF_PLACE_BALANCE',
                    'USER_TYPE_ID' => 'double',
                    'EDIT_IN_LIST' => 'N',
                    "EDIT_FORM_LABEL" => Array('ru'=>'Баланс заведения', 'en'=>'Place balance'),
                    "LIST_COLUMN_LABEL" => Array('ru'=>'Баланс заведения', 'en'=>'Place balance'),
                    "LIST_FILTER_LABEL" => Array('ru'=>'Баланс заведения', 'en'=>'Place balance'),
                    "ERROR_MESSAGE" => Array('ru'=>'', 'en'=>''),
                    "HELP_MESSAGE" => Array('ru'=>'', 'en'=>''),
                )
            );

            foreach($arFields as $arField){
                $obUserField  = new CUserTypeEntity;
                $ID = $obUserField->Add($arField);

                if ($ID) {
                    print_r(sprintf('Создано новое поле %s', $ID));
                } else {
                    print_r(sprintf('Ошибка создания поля %s', $ID));
                }
            }

        } catch (Exception $exception) {
            print_r(sprintf('ERROR: %s', $exception->getMessage()));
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

$migration = new addBalanceHLBlock(CEnvironment::getParam('restaurantIBlockID'));

$migration->up();