<?php

use Bitrix\Highloadblock as HLBlock;

require_once('migrateHeader.php');

/**
 * Äîáàâëÿåò HLblock "Ïîïîëíåíèÿ"
 * Class addBalanceHLBlock
 */
class addDepositsHLBlock extends CIBlockMigration
{

    /**
     * @inheritDoc
     */
    public function up()
    {
        try {

            $arLangs = Array(
                'ru' => 'Ïîïîëíåíèÿ',
                'en' => 'Deposits'
            );

            $result = HLBlock\HighloadBlockTable::add(array(
                'NAME' => 'DEPOSITS',
                'TABLE_NAME' => 'places_deposits',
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
                print_r(sprintf('Ñîçäàí íîâûé Highload block, ID = %s', $id));
            } else {
                $errors = $result->getErrorMessages();
                var_dump($errors);
                die();
            }

            $HLBlockID = 'HLBLOCK_'.$id;

            $arFields = Array(
                'UF_PLACE_ID'=>Array(
                    'ENTITY_ID' => $HLBlockID,
                    'FIELD_NAME' => 'UF_PLACE_ID',
                    'USER_TYPE_ID' => 'iblock_element',
                    'LINK_IBLOCK_ID' => CEnvironment::getParam('restaurantIBlockID'),
                    'EDIT_IN_LIST' => 'N',
                    'EDIT_FORM_LABEL' => Array('ru'=>'ID çàâåäåíèÿ', 'en'=>'Place ID'),
                    'LIST_COLUMN_LABEL' => Array('ru'=>'ID çàâåäåíèÿ', 'en'=>'Place ID'),
                    'LIST_FILTER_LABEL' => Array('ru'=>'ID çàâåäåíèÿ', 'en'=>'Place ID'),
                    'ERROR_MESSAGE' => Array('ru'=>'', 'en'=>''),
                    'HELP_MESSAGE' => Array('ru'=>'', 'en'=>''),
                ),
                'UF_DEPOSIT_DATE'=>Array(
                    'ENTITY_ID' => $HLBlockID,
                    'FIELD_NAME' => 'UF_DEPOSIT_DATE',
                    'USER_TYPE_ID' => 'datetime',
                    'EDIT_IN_LIST' => 'N',
                    'EDIT_FORM_LABEL' => Array('ru'=>'Äàòà ïîïîëíåíèÿ', 'en'=>'Deposit date'),
                    'LIST_COLUMN_LABEL' => Array('ru'=>'Äàòà ïîïîëíåíèÿ', 'en'=>'Deposit date'),
                    'LIST_FILTER_LABEL' => Array('ru'=>'Äàòà ïîïîëíåíèÿ', 'en'=>'Deposit date'),
                    'ERROR_MESSAGE' => Array('ru'=>'', 'en'=>''),
                    'HELP_MESSAGE' => Array('ru'=>'', 'en'=>''),
                ),
                'UF_DEPOSIT_AMOUNT'=>Array(
                    'ENTITY_ID' => $HLBlockID,
                    'FIELD_NAME' => 'UF_DEPOSIT_AMOUNT',
                    'USER_TYPE_ID' => 'double',
                    'EDIT_IN_LIST' => 'N',
                    "EDIT_FORM_LABEL" => Array('ru'=>'Ñóììà', 'en'=>'amount'),
                    "LIST_COLUMN_LABEL" => Array('ru'=>'Ñóììà', 'en'=>'amount'),
                    "LIST_FILTER_LABEL" => Array('ru'=>'Ñóììà', 'en'=>'amount'),
                    "ERROR_MESSAGE" => Array('ru'=>'', 'en'=>''),
                    "HELP_MESSAGE" => Array('ru'=>'', 'en'=>''),
                ),
                'UF_USER_ID'=>Array(
                    'ENTITY_ID' => $HLBlockID,
                    'FIELD_NAME' => 'UF_USER_ID',
                    'USER_TYPE_ID' => 'userid',
                    'EDIT_IN_LIST' => 'N',
                    "EDIT_FORM_LABEL" => Array('ru'=>'Ïîëüçîâàòåëü', 'en'=>'amount'),
                    "LIST_COLUMN_LABEL" => Array('ru'=>'Ïîëüçîâàòåëü', 'en'=>'amount'),
                    "LIST_FILTER_LABEL" => Array('ru'=>'Ïîëüçîâàòåëü', 'en'=>'amount'),
                    "ERROR_MESSAGE" => Array('ru'=>'', 'en'=>''),
                    "HELP_MESSAGE" => Array('ru'=>'', 'en'=>''),
                ),
                'UF_PAID'=>Array(
                    'ENTITY_ID' => $HLBlockID,
                    'FIELD_NAME' => 'UF_PAID',
                    'USER_TYPE_ID' => 'boolean',
                    'EDIT_IN_LIST' => 'N',
                    "EDIT_FORM_LABEL" => Array('ru'=>'Îïëà÷åíî', 'en'=>'paid'),
                    "LIST_COLUMN_LABEL" => Array('ru'=>'Îïëà÷åíî', 'en'=>'paid'),
                    "LIST_FILTER_LABEL" => Array('ru'=>'Îïëà÷åíî', 'en'=>'paid'),
                    "ERROR_MESSAGE" => Array('ru'=>'', 'en'=>''),
                    "HELP_MESSAGE" => Array('ru'=>'', 'en'=>''),
                ),
                'UF_INVOICE_ID'=>Array(
                    'ENTITY_ID' => $HLBlockID,
                    'FIELD_NAME' => 'UF_INVOICE_ID',
                    'USER_TYPE_ID' => 'boolean',
                    'EDIT_IN_LIST' => 'N',
                    "EDIT_FORM_LABEL" => Array('ru'=>'ID ïëàòåæà', 'en'=>'Invoice ID'),
                    "LIST_COLUMN_LABEL" => Array('ru'=>'ID ïëàòåæà', 'en'=>'Invoice ID'),
                    "LIST_FILTER_LABEL" => Array('ru'=>'ID ïëàòåæà', 'en'=>'Invoice ID'),
                    "ERROR_MESSAGE" => Array('ru'=>'', 'en'=>''),
                    "HELP_MESSAGE" => Array('ru'=>'', 'en'=>''),
                )
            );

            foreach($arFields as $arField){
                $obUserField  = new CUserTypeEntity;
                $ID = $obUserField->Add($arField);

                if ($ID) {
                    print_r(sprintf('Ñîçäàíî íîâîå ïîëå %s', $ID));
                } else {
                    print_r(sprintf('Îøèáêà ñîçäàíèÿ ïîëÿ %s', $ID));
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

$migration = new addDepositsHLBlock(CEnvironment::getParam('restaurantIBlockID'));

$migration->up();