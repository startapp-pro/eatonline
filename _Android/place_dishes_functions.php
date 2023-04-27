<?php

// вернуть стоимость блюда по его ID
function dishPrice($product_tid){
  $query = "SELECT PRICE FROM b_catalog_price WHERE PRODUCT_ID = ".$product_tid;
  $result = mysql_query($query);
  $price = mysql_fetch_row($result);

  return substr($price[0],0,-3);	
}

// вернуть вес блюда по его ID
function dishWeight($product_tid){
  $query = "SELECT WEIGHT FROM b_catalog_product WHERE ID = ".$product_tid;
  $result = mysql_query($query);
  $weight = mysql_fetch_row($result);
  return $weight[0];
}

?>