<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

CModule::IncludeModule("iblock");
$obElement = CIBlockElement::GetByID($_REQUEST["ID"]);
if($arEl = $obElement->GetNext()) 
	$code = $arEl["CODE"];

header("Location: /".$code); 
?>
