<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
header('Content-type: application/json; charset=utf-8');
CModule::IncludeModule("iblock");
CModule::IncludeModule("sale");

function addDishToOrder($dishID, $quantity)
{
    $arFilter = array("IBLOCK_ID" => 4, "ID" => $dishID);
    $res = CIBlockElement::GetList(array(), $arFilter);
    if ($ob = $res->GetNextElement()) {
        ;
        $dishFields = $ob->GetFields();
    }
    $weight = CCatalogProduct::GetByID($dishID);
    $price = CPrice::GetBasePrice($dishID);
    $dName = str_replace("&quot;", "\"", $dishFields["NAME"]);
    $arFields = array(
        "PRODUCT_ID" => $dishID,
        "PRICE" => $price["PRICE"],
        "CURRENCY" => "RUB",
        "WEIGHT" => $weight["WEIGHT"],
        "QUANTITY" => $quantity,
        "LID" => SITE_ID,
        "NAME" => $dName,
        "DETAIL_PAGE_URL" => $dishFields["DETAIL_PAGE_URL"],
        "MODULE" => "catalog"
    );
    CSaleBasket::Add($arFields);
    return intval($price["PRICE"]) * $quantity;
}

function setAddressToOrder($ORDER_ID, $addres)
{
    $arFields = array("ORDER_ID" => $ORDER_ID, "ORDER_PROPS_ID" => 7, "NAME" => win("Адрес доставки"), "CODE" => "ADDRESS", "VALUE" => win($addres));
    CSaleOrderPropsValue::Add($arFields);
}

function setPlaceToOrder($ORDER_ID, $place)
{
    $arFields = array("ORDER_ID" => $ORDER_ID, "ORDER_PROPS_ID" => 9, "NAME" => win("Заведение"), "CODE" => win("PLACE"), "VALUE" => $place);
    CSaleOrderPropsValue::Add($arFields);
}


switch ($_REQUEST["req"]) {
    case "create":
        if ($_REQUEST["hash"]) {
            $loginResult = loginByHash($_REQUEST["phone"], $_REQUEST["hash"]);
        }
        if (!$USER->IsAuthorized()) {
            die(json_encode(array("error" => "not authotized")));
        } else {
            CSaleBasket::DeleteAll(CSaleBasket::GetBasketUserID(), False);
            $orderPrice = 0;
            foreach ($_REQUEST['amounts'] as $dishId => $amount) { // from ios
                $orderPrice += addDishToOrder($dishId, $amount);
            }
            if ($_REQUEST["dishes"]) { // from android
                $dishIDs = explode("|", $_REQUEST["dishes"]);
		        $dishCounts = explode("|", $_REQUEST["counts"]);
                for ($i = 0; $i < count($dishIDs); $i++) {
                    $orderPrice += addDishToOrder($dishIDs[$i], $dishCounts[$i]);
                } 
            }

            $rawPhone = trimTelephone($USER->GetLogin());
            $formattedPhone = formatTelephone($rawPhone);
            $orderInfo = $_REQUEST["name"] . "|" . $formattedPhone . "|" . $_REQUEST["address"] . "|" . $_REQUEST["for_time"] . "|" . $_REQUEST["payment_type"];
            $comments = $_REQUEST['comments'];
            if ($_REQUEST['change_from']) {
                $comments = "сдача " . $_REQUEST['change_from'] . ", " . $comments;
            }

            $orderFields = array(
                "LID" => SITE_ID,
                "PERSON_TYPE_ID" => 1,
                "PAYED" => "N",
                "CANCELED" => "N",
                "STATUS_ID" => "N",
                "PRICE" => $orderPrice,
                "CURRENCY" => "RUB",
                "USER_ID" => $USER->GetID(),
                "PAY_SYSTEM_ID" => 1,
                "PRICE_DELIVERY" => 0.00,
                "DISCOUNT_VALUE" => 0.00,
                "TAX_VALUE" => 0.00,
                "AFFILIATE_ID" => $_REQUEST['type'],
                "USER_DESCRIPTION" => win($comments),
                "ADDITIONAL_INFO" => win($orderInfo),
                "COMMENTS" => $_REQUEST['firebase_token'],
            );

            $ORDER_ID = CSaleOrder::Add($orderFields);

            $arProps = [
                'CLIENT' => iconvStr($_REQUEST['name']),
                'PHONE' => $formattedPhone,
                'ADDRESS' => iconvStr($_REQUEST['address']),
                'PLACE' => getPlace($_REQUEST['place_id']),
                'PEOPLE_NUM' => $_REQUEST['persons'],
                'ORDER_TYPE' => $_REQUEST['type'],
                'FOR_TIME' => $_REQUEST['time'],
                'DEVICE' => $_REQUEST['device'],
            ];

            setProps($ORDER_ID, $arProps);

            CSaleBasket::OrderBasket($ORDER_ID, false, SITE_ID);
            $db_order = CSaleOrder::GetList(
                array("DATE_UPDATE" => "DESC"),
                array("ID" => $ORDER_ID)
            );

            if ($arOrder = $db_order->Fetch()) {
                require_once('send_to_whatsapp.php');

                // Отправка уведомления заведению
                sendToWhatsApp($ORDER_ID);

                // Отправка уведомления клиенту
                $title = CStringHelper::toUTF('Новый заказ');
                $message = CStringHelper::toUTF(sprintf('номер: %s', $ORDER_ID));
                $response = CCommunicator::sendFirebasePush($_REQUEST['firebase_token'], $title, $message);

                echo json_encode(array("order" => (int)$arOrder["ACCOUNT_NUMBER"]));
            } else {
                echo json_encode(array("error" => "no order"));
            }
        }
        break;
    case "list":
        if ($_REQUEST["hash"]) {
            $loginResult = loginByHash($_REQUEST["phone"], $_REQUEST["hash"]);
        }
        if (!$USER->IsAuthorized()) {
            die(json_encode(array("error" => "not authorized")));
        } else {
            $arFilter = array();
            $arFilter["USER_ID"] = $USER->GetID();
            $db_sales = CSaleOrder::GetList(array("ID" => "DESC"), $arFilter, false, array(/*'iNumPage' => 1, 'nPageSize' => 20*/), array());
            //$lastPage = $db_sales->NavPageNomer >= (int)$db_sales->NavPageCount;
            $orders = array();
            while ($ar_sales = $db_sales->Fetch()) {
                $order["id"] = (int)$ar_sales["ID"];
                $order["number"] = (int)$ar_sales["ACCOUNT_NUMBER"];
                $order["date"] = $ar_sales["DATE_INSERT"];
                $order["status_id"] = $ar_sales["STATUS_ID"];
                $order["review_id"] = 0;
                switch ($ar_sales["STATUS_ID"]) {
                    case "N":
                        $order["status"] = "processed";
                        break;
                    case "P":
                        $order["status"] = "accepted";
                        break;
                    case "F":
                        $order["status"] = "performed";
                        break;
                    case "C":
                        $order["status"] = "canceled";
                        break;
                    default:
                        $order["status"] = "processed";
                        break;
                }
                $order["price"] = (int)$ar_sales["PRICE"];
                $db_vals = CSaleOrderPropsValue::GetList(array(), array("ORDER_ID" => $order["id"]));
                while ($arVals = $db_vals->Fetch()) {
                    switch ($arVals["CODE"]) {
                        case "ADDRESS":
                            $order["address"] = utf($arVals["VALUE"]);
                            break;
                        case "PLACE":
                            $place_name = $arVals["VALUE"];
                            $order["place_name"] = utf($arVals["VALUE"]);
                            break;
                        case "PEOPLE_NUM":
                            $order["persons"] = (int)$arVals["VALUE"];
                            break;
                        case "ORDER_TYPE":
                            $order["type"] = (int)$arVals["VALUE"];
                            break;
                        case "FOR_TIME":
                            $order["for_time"] = $arVals["VALUE"];
                            break;
                        case "DEVICE":
                            $order["device"] = $arVals["VALUE"];
                            break;
                        case "REVIEW_ID":
                            $order["review_id"] = (int)$arVals["VALUE"];
                            break;
                    }
                }

                $placeRes = CIBlockElement::GetList(array(), array('IBLOCK_ID' => 5, 'NAME' => $place_name), false, false, array("ID"));
                if ($ar = $placeRes->GetNext()) {
                    $order["place"] = (int)$ar["ID"];
                }

                $order["dishes"] = array();
                $dbBasketItems = CSaleBasket::GetList(array(), array("ORDER_ID" => $order["id"]), false, false, array());
                while ($arItem = $dbBasketItems->Fetch()) {
                    $dish = array();
                    //dump($arItem);
                    $dish["id"] = (int)$arItem["PRODUCT_ID"];
                    $dish["amount"] = (int)substr($arItem["QUANTITY"], 0, -3);
                    $order["dishes"][] = $dish;
                }
                $orders[] = $order;
            }
            echo json_encode($orders);
        }
        break;
    case "status":
        $arFilter = array();
        $arFilter["ID"] = $_REQUEST['id'];
        $db_sales = CSaleOrder::GetList(array("ID" => "DESC"), $arFilter, false, array(), array());
        while ($ar_sales = $db_sales->Fetch()) {
            echo json_encode(array(
                "status" => $ar_sales["STATUS_ID"],
                "canceled" => $ar_sales["CANCELED"],
            ));
        }
        break;
    case "cancel":
        CModule::IncludeModule("sale");	
	    if (!CSaleOrder::StatusOrder((int)$_REQUEST['id'], "C")) {
            echo json_encode(array("error" => "failed"));
        } else {
	        COrder::userCancelOrderNotify($_REQUEST['id']);
            echo json_encode(array("succes" => "updated"));
        }
        break;
}

function setProps($orderId, $arProps)
{
    $order = \Bitrix\Sale\Order::load($orderId);

    $propertyCollection = $order->getPropertyCollection();
    foreach ($propertyCollection as $propertyObj) {
        foreach ($arProps as $code => $value) {
            if ($propertyObj->getField('CODE') == $code) {
                $propertyObj->setValue($value);
            }
        }
    }

    $order->save();
}

function getPlace($orderId)
{
    $res = CIBlockElement::GetByID($orderId);
    if ($arRes = $res->GetNext())
        return $arRes['NAME'];
}

function iconvStr($string)
{
    return iconv('UTF-8', 'WINDOWS-1251', $string);
}