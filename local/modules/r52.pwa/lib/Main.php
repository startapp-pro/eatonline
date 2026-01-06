<?
namespace R52\pwa;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Page\Asset;

class Main{
    static function appendScriptsToPage() {
        if (!defined("ADMIN_SECTION") && $ADMIN_SECTION !== true) {

            $module_id = pathinfo(dirname(__DIR__))["basename"];
            $switch_on = Option::get($module_id, "switch_on_" . SITE_ID, "N");
            
            if ($switch_on === "Y") {
                Asset::getInstance()->addString("<meta name='apple-mobile-web-app-capable' content='yes' />");
                Asset::getInstance()->addString("<meta name='theme-color' content='". Option::get($module_id, "theme_color_" . SITE_ID) ."'/>");
                Asset::getInstance()->addString("<link rel='apple-touch-icon' href='".SITE_DIR."r52-pwa_".SITE_ID."/icon-512x512.png'>");
                Asset::getInstance()->addString("<link href='".SITE_DIR."site".SITE_ID.".webmanifest' rel='manifest' crossorigin='use-credentials'>");
                Asset::getInstance()->addJs(SITE_DIR . "r52-sw-index.js");
            }
        }
        
        return false;
    }
}
?>