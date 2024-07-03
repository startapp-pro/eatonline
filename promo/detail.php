<? require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
/**
 * @var $APPLICATION
 * @var $USER
 */
?>
    <div class='container'>
    <?
    $APPLICATION->IncludeComponent(
        'bitrix:news.detail',
        'promo',
        [
            'IBLOCK_ID' => CPromo::$iBlockId,
            'IBLOCK_TYPE' => 'news',
            'ELEMENT_CODE' => $_REQUEST['itemCode'],
            'CACHE_TYPE' => 'A',
            'CACHE_TIME' => '36000000',
            'CACHE_FILTER' => 'N',
            'CACHE_GROUPS' => 'Y',
            'FIELD_CODE' => [
                0 => 'CODE',
                1 => 'NAME',
                2 => 'PREVIEW_PICTURE',
                3 => 'DETAIL_PICTURE',
                4 => 'ACTIVE_TO',
            ],
            'PROPERTY_CODE' => [
                'BANNER_TYPE',
                'BANNER_PLACE',
                'BANNER_ON_MAIN',
            ],
        ]
    );
    ?>
    </div>
<? require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'); ?>