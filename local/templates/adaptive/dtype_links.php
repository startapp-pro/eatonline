<?
CModule::IncludeModule("iblock");
$db_list = CIBlockSection::GetList(Array("sort"=>"asc"), Array("IBLOCK_ID" => 4, "!CODE" => false/*, "UF_DTYPE_CATEGORY" => "1"*/), false, Array("UF_DTYPE_CATEGORY"));

while($ar_result = $db_list->GetNext()) {
  
  if ($ar_result["IBLOCK_SECTION_ID"]) {
    $types[$ar_result["IBLOCK_SECTION_ID"]]["SUBTYPES"][] = array(
                                                              "TITLE" => $ar_result["NAME"],
                                                              "PATH" => "/".$ar_result["CODE"],
                                                            );
  } else {

    //if ($ar_result["UF_DTYPE_CATEGORY"] == 1) { // dishes
      $types[$ar_result["ID"]] = array(
                                "TITLE" => $ar_result["NAME"],
                                "PATH" => "/".$ar_result["CODE"],
                              );
    /*} else { // goods
      $goods[] = array(
                    "TITLE" => $ar_result["NAME"],
                    "PATH" => "/".$ar_result["CODE"],
                  );
    } */
    
  }
}
/*$types[] = array(
              "TITLE" => GetMessage("GOODS"),
              "PATH" => "/",
              "SUBTYPES" => $goods,
            );*/
?>
<li class="main-nav-dish">
    <a class="main-nav__button"><?=GetMessage("DISHES")?><?drawSVG("menu_expand_arrow.svg")?></a>
  <ul class="main-nav-submenu">
  <?foreach ($types as $type) {?>
    <li class="main-nav-submenu__dishtype"><a<?if ($APPLICATION->GetCurPage(false) == $type["PATH"]) echo " class=\"current\"";?> href="<?=$type["PATH"]?>"><?=$type["TITLE"]?></a></li>
      <?foreach ($type["SUBTYPES"] as $subtype) {?>
        <li><a<?if ($APPLICATION->GetCurPage(false) == $subtype["PATH"]) echo " class=\"current\"";?> href="<?=$subtype["PATH"]?>"><?=$subtype["TITLE"]?></a></li>
      <?}?>
  <?}?>
  </ul>
</li>