<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
/**
 * @var $APPLICATION
 */
CHTTP::SetStatus("404 Not Found");
@define("ERROR_404", "Y");

$APPLICATION->SetTitle("Страница не найдена");
$APPLICATION->SetPageProperty("keywords", "Страница не найдена");
$APPLICATION->SetPageProperty("description", "Страница не найдена");

$allPlacesByCities = CPlace::getInstance()->getPlaces();
CArrayHelper::resortArrayByField($allPlacesByCities, 'IBLOCK_SECTION_ID');
array_keys($allPlacesByCities);
?>
<div class="container">
    <h1 class="h1">Страница не найдена!</h1>
    <div class="total-count grey"><span class="hide-on-mobile"><?= GetMessage("SITEMAP"); ?></span></div>
    <div class="sitemap flex">
        <div>
            <? $APPLICATION->IncludeComponent(
                "bitrix:catalog.section.list",
                "sitemap_cities",
                array(
                    "ADD_SECTIONS_CHAIN" => "N",
                    "CACHE_GROUPS" => "N",
                    "CACHE_TIME" => "36000000",
                    "CACHE_TYPE" => "N",
                    "COMPONENT_TEMPLATE" => "sitemap_cities",
                    "COUNT_ELEMENTS" => "N",
                    "IBLOCK_ID" => "5",
                    "IBLOCK_TYPE" => "catalog",
                    "SECTION_CODE" => "",
                    "SECTION_FIELDS" => array(
                        0 => "",
                        1 => "",
                    ),
                    "SECTION_ID" => "",
                    "SECTION_URL" => "",
                    "SECTION_USER_FIELDS" => array(
                        0 => "",
                        1 => "",
                    ),
                    "SHOW_PARENT_NAME" => "Y",
                    "TOP_DEPTH" => "2",
                    "VIEW_MODE" => "LINE"
                ),
                false
            ); ?>
        </div>
        <div>
            <h2>Заведения</h2>
            <? foreach ($allPlacesByCities as $cityID => $cityPlaces): ?>
                <ul>
                    <? // Тут можно вывести заголовками города ?>
                    <? foreach ($cityPlaces as $place): ?>
                        <li>
                            <a href="<?= sprintf('%s/places/%s/', CEnvironment::getParam('fullSiteLink'), $place['CODE']) ?>"><?=$place["NAME"]?></a>
                        </li>
                    <? endforeach;?>
                </ul>
            <? endforeach;?>
        </div>
        <div>
            <h2><?= GetMessage("DISHES"); ?></h2>
            <? CModule::IncludeModule("iblock");
            $db_list = CIBlockSection::GetList(array("sort" => "asc"), array("IBLOCK_ID" => 4, "!CODE" => false), false, array("UF_DTYPE_CATEGORY"));
            while ($ar_result = $db_list->GetNext()) {
                if ($ar_result["IBLOCK_SECTION_ID"]) {
                    $types[$ar_result["IBLOCK_SECTION_ID"]]["SUBTYPES"][] = array("TITLE" => $ar_result["NAME"], "PATH" => "/" . $ar_result["CODE"]);
                } else {
                    $types[$ar_result["ID"]] = array("TITLE" => $ar_result["NAME"], "PATH" => "/" . $ar_result["CODE"]);
                }
            }
            ?>
            <ul>
                <? foreach ($types as $type) : ?>
                    <li class="level-1"><a href="<?= $type["PATH"] ?>"><?= $type["TITLE"] ?></a></li>
                    <? foreach ($type["SUBTYPES"] as $subtype) : ?>
                        <li class="level-2"><a href="<?= $subtype["PATH"] ?>"><?= $subtype["TITLE"] ?></a></li>
                    <? endforeach; ?>
                <? endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>