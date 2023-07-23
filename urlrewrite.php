<?require($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');

$arUrlRewrite = array(
    array(
        'CONDITION' => "#^/places/([a-z0-9-_]+)/?(.+)#",
        'RULE' => 'placeCode=$1',
        'PATH' => '/places/index.php',
        'ID' => 'news.detail'
    ),
    array(
        'CONDITION' => "#^/dishes/([a-z0-9-_]+)/?(.+)#",
        'RULE' => 'dishType=$1',
        'PATH' => '/index.php'
    ),
    array(
        'CONDITION' => '#^/status/([a-z0-9-_]+)/?(.+)#',
        'RULE' => 'orderNumber=$1',
        'PATH' => '/status/index.php',
    ),
    array(
        'CONDITION' => '#^/search/([a-z0-9-_]+)/?(.+)#',
        'RULE' => 'searchPlace=$1',
        'PATH' => '/index.php',
    ),
    array(
        'CONDITION' => '#^/about#',
        'RULE' => '',
        'PATH' => '/static_pages/about.php',
    ),
    array(
        'CONDITION' => '#^/agreement#',
        'RULE' => '',
        'PATH' => '/static_pages/agreement.php',
    ),
    array(
        'CONDITION' => '#^/partners#',
        'RULE' => '',
        'PATH' => '/static_pages/partners.php',
    ),
    array(
        'CONDITION' => '#^/delivery#',
        'RULE' => '',
        'PATH' => '/static_pages/delivery.php',
    ),
    array(
        'CONDITION' => '#^/cashback#',
        'RULE' => '',
        'PATH' => '/static_pages/cashback.php',
    ),
);

// @todo Барахло оставлено в угоду индескации
CModule::IncludeModule("iblock");
$basePlaces = CIBlockElement::GetList(Array(), Array('IBLOCK_ID'=> 5, 'ACTIVE'=>'Y', 'SECTION_ID'=>$GLOBALS["CURRENT_CITY"]), false, false, Array("ID", "CODE"));
$placeURLs = Array();
while($place = $basePlaces->GetNextElement()) {
    $arrFields = $place->GetFields();
    $placeURLs[] = array(
        "CONDITION" => "#^/".$arrFields["CODE"]."#",
        "RULE" => "placeCode=".$arrFields["CODE"],
        'PATH' => '/places/index.php',
        'ID' => 'news.detail'
    );
}

$db_list = CIBlockSection::GetList(Array("sort"=>"asc"), Array("IBLOCK_ID" => 4, "!CODE" => false), true);
$dtypeURLs = Array();
while($ar_result = $db_list->GetNext()) {
    $dtypeURLs[] = array(
        "CONDITION" => "#^/".$ar_result["CODE"]."#",
        "RULE" => sprintf('dishType=%s&dishTypeID=%s',$ar_result['CODE'], $ar_result['ID']),
        "PATH" => "/dishes/index.php",
    );
}

$property_enums = CIBlockPropertyEnum::GetList(Array("SORT"=>"ASC"), Array("IBLOCK_ID"=>5, "CODE"=>"PLACE_TYPE"));
$placeTypeURLs = Array();
while($enum_fields = $property_enums->GetNext()) {
    $placeTypeURLs[] = array(
        "CONDITION" => "#^/".$enum_fields["XML_ID"]."#",
        "RULE" => "placeType=".$enum_fields["ID"],
        "PATH" => "/index.php",
    );
}

$arUrlRewrite = array_merge($arUrlRewrite, $placeURLs);
$arUrlRewrite = array_merge($arUrlRewrite, $placeTypeURLs);
$arUrlRewrite = array_merge($arUrlRewrite, $dtypeURLs);
