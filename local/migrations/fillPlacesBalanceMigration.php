<?php

use Bitrix\Main\SystemException;
use Bitrix\Main\Type\Date as Date;

require_once('migrateHeader.php');

/**
 * Class fillPlacesBalanceMigration
 */
class fillPlacesBalanceMigration extends CIBlockMigration
{

    /**
     * @inheritDoc
     * @throws SystemException
     * @throws Exception
     */
    public function up()
    {
        CModule::IncludeModule('sale');

        $datetime = new DateTime();
        $datetime->setDate(2023, 4, 1);
        $datetime->setTime(0, 0, 0);

        $BitrixDateTime = Date::createFromPhp($datetime);

        $arFilter = ['>=DATE_INSERT' => $BitrixDateTime];

        $db_sales = CSaleOrder::GetList(array("ID" => "DESC"), $arFilter, false, false, array());

        while ($ar_sales = $db_sales->Fetch()) {

            $order["ID"] = $ar_sales["ID"];
            $order["PRICE"] = $ar_sales["PRICE"];
            $order["DATE_INSERT"] = $ar_sales["DATE_INSERT"];

            $db_vals = CSaleOrderPropsValue::GetList(
                array(),
                array(
                    "ORDER_ID" => $order["ID"],
                    //"ORDER_PROPS_ID" => $PROPS_ID
                )
            );

            while ($arVals = $db_vals->Fetch()) {
                switch ($arVals["CODE"]) {
                    case "PLACE":
                        $order["PLACE"] = $arVals["VALUE"];
                    break;
                }
            }

            $dbPlaces = CIBlockElement::GetList(array(), array('IBLOCK_ID' => 5, 'NAME' => $order['PLACE']), false, false, ['ID', 'NAME']);
            while ($arPlaces = $dbPlaces->GetNext()) {
                $order['PLACE_ID'] = $arPlaces['ID'];
            }

            $allOrders[$order['PLACE_ID']][] = $order;
        }

        $placeBalance = new CPlaceBalance(CEnvironment::getParam('balanceHLBlockID'));

        foreach ($allOrders as $placeID => $placeOrders) {

            foreach ($placeOrders as $placeOrder) {
                $allOrders[$placeID]['BALANCE'] += $placeOrder['PRICE'] * 0.1;
            }
            $placesIDs[$placeID] = $allOrders[$placeID]['BALANCE'];

            $arFields = [
                "UF_PLACE_ID" => $placeID,
                "UF_PLACE_BALANCE" => -$allOrders[$placeID]['BALANCE']
            ];

            if (!$placeBalance->updatePlaceBalance($arFields)) {
                CEnvironment::dump($placeBalance, false);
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

$migration = new fillPlacesBalanceMigration(CEnvironment::getParam('restaurantIBlockID'));

$migration->up();