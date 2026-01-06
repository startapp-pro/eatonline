<?php
$arUrlRewrite=array (
  11 => 
  array (
    'CONDITION' => '#^/crm/([a-z0-9-_]+)/?([a-z0-9-_]+)?/?(.+)#',
    'RULE' => 'place=$1&componentCode=$2',
    'PATH' => '/crm/index.php',
    'SORT' => 100,
  ),
  2 => 
  array (
    'CONDITION' => '#^/dishes/([a-zA-Z0-9-_]+)/?(.+)#',
    'RULE' => 'dishType=$1',
    'PATH' => '/index.php',
    'SORT' => 100,
  ),
  0 => 
  array (
    'CONDITION' => '#^/places/([a-z0-9-_]+)/?(.+)#',
    'RULE' => 'placeType=$1',
    'PATH' => '/index.php',
    'ID' => 'news.detail',
    'SORT' => 100,
  ),
  18 => 
  array (
    'CONDITION' => '#^\\/?\\/mobileapp/jn\\/(.*)\\/.*#',
    'RULE' => 'componentName=$1',
    'ID' => NULL,
    'PATH' => '/bitrix/services/mobileapp/jn.php',
    'SORT' => 100,
  ),
  5 => 
  array (
    'CONDITION' => '#^/search/([a-z0-9-_]+)/?(.+)#',
    'RULE' => 'searchPlace=$1',
    'PATH' => '/index.php',
    'SORT' => 100,
  ),
  4 => 
  array (
    'CONDITION' => '#^/status/([a-z0-9-_]+)/?(.+)#',
    'RULE' => 'orderNumber=$1',
    'PATH' => '/status/index.php',
    'SORT' => 100,
  ),
  1 => 
  array (
    'CONDITION' => '#^/place/([a-z0-9-_]+)/?(.+)#',
    'RULE' => 'placeCode=$1',
    'PATH' => '/places/index.php',
    'ID' => 'news.detail',
    'SORT' => 100,
  ),
  3 => 
  array (
    'CONDITION' => '#^/dish/([a-z0-9-_]+)/?(.+)#',
    'RULE' => 'dishCode=$1',
    'PATH' => '/index.php',
    'SORT' => 100,
  ),
  12 => 
  array (
    'CONDITION' => '#^/mob/([a-z0-9-_]+)/?(.+)#',
    'RULE' => 'placeCode=$1',
    'PATH' => '/mob/place.php',
    'SORT' => 100,
  ),
  13 => 
  array (
    'CONDITION' => '#^/api/telegram/?(.+)#',
    'PATH' => '/api/telegram/index.php',
    'SORT' => 100,
  ),
  16 => 
  array (
    'CONDITION' => '#^/promo/?(.+)/?(.+)#',
    'PATH' => '/promo/detail.php',
    'RULE' => 'itemCode=$1',
    'SORT' => 100,
  ),
  14 => 
  array (
    'CONDITION' => '#^/api/order/?(.+)/#',
    'PATH' => '/api/order.php',
    'RULE' => 'query=$1',
    'SORT' => 100,
  ),
  17 => 
  array (
    'CONDITION' => '#^/dev/?([0-9]+)?/#',
    'RULE' => 'param=$1',
    'PATH' => '/crm/dev.php',
    'SORT' => 100,
  ),
  15 => 
  array (
    'CONDITION' => '#^/lk/?(.+)/?(.+)#',
    'PATH' => '/lk/index.php',
    'RULE' => 'page=$1',
    'SORT' => 100,
  ),
  7 => 
  array (
    'CONDITION' => '#^/agreement#',
    'RULE' => '',
    'PATH' => '/static_pages/agreement.php',
    'SORT' => 100,
  ),
  8 => 
  array (
    'CONDITION' => '#^/partners#',
    'RULE' => '',
    'PATH' => '/static_pages/partners.php',
    'SORT' => 100,
  ),
  9 => 
  array (
    'CONDITION' => '#^/delivery#',
    'RULE' => '',
    'PATH' => '/static_pages/delivery.php',
    'SORT' => 100,
  ),
  10 => 
  array (
    'CONDITION' => '#^/cashback#',
    'RULE' => '',
    'PATH' => '/static_pages/cashback.php',
    'SORT' => 100,
  ),
  6 => 
  array (
    'CONDITION' => '#^/about#',
    'RULE' => '',
    'PATH' => '/static_pages/about.php',
    'SORT' => 100,
  ),
);
