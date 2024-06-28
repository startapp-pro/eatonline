<?php

use Bitrix\Main\Context,
    Bitrix\Currency\CurrencyManager,
    Bitrix\Sale\Order,
    Bitrix\Sale\Basket,
    Bitrix\Sale\Delivery,
    Bitrix\Sale\PaySystem;

require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
require_once('migrateHeader.php');

function getPlace($orderId)
{
    $res = CIBlockElement::GetByID($orderId);
    if ($arRes = $res->GetNext())
        return $arRes['NAME'];
}

/**
 * Class addFailedOrders
 */
class addFailedOrders extends CIBlockMigration
{

    /**
     * @inheritDoc
     * @throws SystemException
     * @throws Exception
     */
    public function up()
    {
        CModule::IncludeModule('sale');
        Bitrix\Main\Loader::includeModule("catalog");
        global $USER;
        global $APPLICATION;

// Äîïóñòèì íåêîòîğûå ïîëÿ ïğèõîäèò â çàïğîñå
        $request = Context::getCurrent()->getRequest();
        $productId = 2328;
        $phone = '79220242417';
        $name = 'Àäìèíèñòğàòîğ';
        $comment = 'Âîñòòàíîâëåííûé çàêàç';

        $siteId = Context::getCurrent()->getSite();
        $currencyCode = CurrencyManager::getBaseCurrency();

// Ñîçäà¸ò íîâûé çàêàç
        $order = Order::create($siteId, $USER->isAuthorized() ? $USER->GetID() : 14);
        $order->setPersonTypeId(1);
        $order->setField('CURRENCY', $currencyCode);
        if ($comment) {
            $order->setField('USER_DESCRIPTION', $comment); // Óñòàíàâëèâàåì ïîëÿ êîììåíòàğèÿ ïîêóïàòåëÿ
        }

// Ñîçäà¸ì êîğçèíó ñ îäíèì òîâàğîì
        $basket = Basket::create($siteId);
        $item = $basket->createItem('catalog', $productId);
        $item->setFields(array(
            'QUANTITY' => 1,
            'CURRENCY' => $currencyCode,
            'PRICE' => 14,
            'LID' => $siteId,
            'PRODUCT_PROVIDER_CLASS' => '\CCatalogProductProvider',
        ));
        $order->setBasket($basket);

// Ñîçäà¸ì îäíó îòãğóçêó è óñòàíàâëèâàåì ñïîñîá äîñòàâêè - "Áåç äîñòàâêè" (îí ñëóæåáíûé)
        $shipmentCollection = $order->getShipmentCollection();
        $shipment = $shipmentCollection->createItem();
        $service = Delivery\Services\Manager::getById(Delivery\Services\EmptyDeliveryService::getEmptyDeliveryServiceId());
        $shipment->setFields(array(
            'DELIVERY_ID' => $service['ID'],
            'DELIVERY_NAME' => $service['NAME'],
        ));
        $shipmentItemCollection = $shipment->getShipmentItemCollection();
        $shipmentItem = $shipmentItemCollection->createItem($item);
        $shipmentItem->setQuantity($item->getQuantity());

// Ñîçäà¸ì îïëàòó ñî ñïîñîáîì #1
        $paymentCollection = $order->getPaymentCollection();
        $payment = $paymentCollection->createItem();
        $paySystemService = PaySystem\Manager::getObjectById(1);
        $payment->setFields(array(
            'PAY_SYSTEM_ID' => $paySystemService->getField("PAY_SYSTEM_ID"),
            'PAY_SYSTEM_NAME' => $paySystemService->getField("NAME"),
        ));

        $COOKIE_SOURCE = $APPLICATION->get_cookie("SOURCE");
        if ($_SESSION["SOURCE"]) {
            $source = $_SESSION["SOURCE"];
        } elseif ($COOKIE_SOURCE) {
            $source = $COOKIE_SOURCE;
            $APPLICATION->set_cookie("SOURCE", false, time() + 60 * 60 * 24 * 30 * 12 * 2, "", $_SERVER['HTTP_HOST']);
        }

        $arProps = [
            'CLIENT' => $name,
            'PHONE' => $phone,
            'PLACE' => getPlace(348),
            'PEOPLE_NUM' => 1,
            'ORDER_TYPE' => 1,
            'DEVICE' => 'mobile',
            'SOURCE' => $source
        ];

// Óñòàíàâëèâàåì ñâîéñòâà
        $propertyCollection = $order->getPropertyCollection();

        foreach ($propertyCollection as $propertyObj) {
            foreach ($arProps as $code => $value) {
                if ($propertyObj->getField('CODE') == $code) {
                    $propertyObj->setValue($value);
                }
            }
        }

// Ñîõğàíÿåì
        $order->doFinalAction(true);
        $result = $order->save();
        $orderId = $order->getId();

        /*
        $products = [
            [
                'PRODUCT_ID' => 81170, // 2328,
                'PRODUCT_PROVIDER_CLASS' => '\Bitrix\Catalog\Product\CatalogProvider',
                'NAME' => 'Òîâàğ 1',
                'PRICE' => 111,
                'CURRENCY' => 'RUB',
                'QUANTITY' => 1,
            ]
        ];
        $basket = Bitrix\Sale\Basket::create('s1');
        foreach ($products as $product)
        {
            $item = $basket->createItem("catalog", $product["PRODUCT_ID"]);
            $item->setFields($product);
        }
        $siteId = 's1'; // êîä ñàéòà
        $userId = 14; // ID ïîëüçîâàòåëÿ
        $order = \Bitrix\Sale\Order::create($siteId, $userId);
        $order->setPersonTypeId(1); // 1 - ID òèïà ïëàòåëüùèêà
        $order->setBasket($basket);
        $shipmentCollection = $order->getShipmentCollection();
        $shipment = $shipmentCollection->createItem(
            Bitrix\Sale\Delivery\Services\Manager::getObjectById(1) // 1 - ID ñëóæáû äîñòàâêè
        );
        $shipmentItemCollection = $shipment->getShipmentItemCollection();
        $deliveryData = [
            'DELIVERY_ID' => 1,
            'DELIVERY_NAME' => 'Äîñòàâêà',
            'ALLOW_DELIVERY' => 'Y',
            'PRICE_DELIVERY' => 555,
            'CUSTOM_PRICE_DELIVERY' => 'Y'
        ];
        $shipment->setFields($deliveryData);
        foreach ($basket as $basketItem)
        {
            $item = $shipmentItemCollection->createItem($basketItem);
            $item->setQuantity($basketItem->getQuantity());
        }
        $paymentCollection = $order->getPaymentCollection();
        $payment = $paymentCollection->createItem(
            Bitrix\Sale\PaySystem\Manager::getObjectById(1) // 1 - ID ïëàòåæíîé ñèñòåìû
        );
        $payment->setField("SUM", $order->getPrice());
        $payment->setField("CURRENCY", $order->getCurrency());
        //$payment->setField("PAID", 'Y');

        $ordersDate = '2015-10-06'; // ïğèøëà äàòà ñòğîêîé â êàêîì-òî ëåâîì ôîğìàòå
        $DATE_INSERT = date_create_from_format('Y-m-d', $ordersDate)->format('d.m.Y H:i:s'); // ïğåâğàùàåì â ôîğìàò ñàéòà

        $date = new \Bitrix\Main\Type\DateTime($DATE_INSERT); // ïğåîáğàçóåì äàòó

        $order->setField('DATE_INSERT', $date);

        $r = $order->save();

        $arFields = array(
            "ORDER_ID" => $order->getId(),
            "ORDER_PROPS_ID" =>11,
            "NAME" => "Òèï çàêàçà",
            "CODE" => "ORDER_TYPE",
            "VALUE" => 0
        );
        CSaleOrderPropsValue::Add($arFields);

        if (!$r->isSuccess())
        {
            var_dump($r->getErrorMessages());
        }
        /*
        global $USER;

        $orderFields = array(
            "LID" => SITE_ID,
            "PERSON_TYPE_ID" => 1,
            "PAYED" => "N",
            "CANCELED" => "N",
            "STATUS_ID" => "N",
            "PRICE" => 512,
            "CURRENCY" => "RUB",
            "USER_ID" => 14,
            "PAY_SYSTEM_ID" => 1,
            "PRICE_DELIVERY" => 0.00,
            "DISCOUNT_VALUE" => 0.00,
            "TAX_VALUE" => 0.00,
            "AFFILIATE_ID" => 1,
            "USER_DESCRIPTION" => '111',
            "ADDITIONAL_INFO" => '222'
        );

        $ORDER_ID = CSaleOrder::Add($orderFields);
*/
    }

    /**
     * @inheritDoc
     */
    public function down()
    {
        // TODO: Implement down() method.
    }
}

$migration = new addFailedOrders(CEnvironment::getParam('restaurantIBlockID'));

$migration->up();