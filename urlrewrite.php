<?require($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');

$arUrlRewrite = array(
    array(
        'CONDITION' => "#^/places/([a-z0-9-_]+)/?(.+)#",
        'RULE' => 'placeType=$1',
        'PATH' => '/places/index.php',
        'ID' => 'news.detail'
    ),
    array(
        'CONDITION' => "#^/place/([a-z0-9-_]+)/?(.+)#",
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
        'CONDITION' => "#^/dish/([a-z0-9-_]+)/?(.+)#",
        'RULE' => 'dishCode=$1',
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
