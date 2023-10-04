<?

$path = $_SERVER['DOCUMENT_ROOT'];
// Bootstrap
require_once __DIR__ . '/bootstrap.php';

ini_set('session.cookie_domain', '.' . CEnvironment::getParam('domainName'));

include_once($path."/func/system.php");
include_once($path."/func/notifications.php");
include_once($path."/func/city_functions.php");
include_once($path."/func/mobility.php");
include_once($path."/func/orders.php");
include_once($path."/func/places.php");
include_once($path."/func/dishes.php");
include_once($path."/func/adverts.php");
include_once($path."/func/auth.php");
include_once($path."/func/order_email.php");
include_once($path."/func/reviews.php");

AddEventHandler('sale', 'OnSalePayOrder', ['COrder', 'orderPayed']);
AddEventHandler('sale', 'OnSaleStatusOrderChange', ['COrder', 'orderStatusChangeNotify']);
AddEventHandler('sale', 'OnOrderAdd', ['COrder', 'sendMail']);

// @todo проверить
$GLOBALS["CURRENT_CITY"] = currentCity();