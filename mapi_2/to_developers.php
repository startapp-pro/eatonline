<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
$text = "Отправитель: ". $_REQUEST['contact'];
$text.= "\n\nСообщение: ".$_REQUEST['text'];

echo "{\"result\": \"";
if ($_REQUEST['text']) {
	if (mail('solyanic@rambler.ru', 'Сообщение из приложения EATonline для '.$_REQUEST['device'], $text, "Content-type: text/plain; charset=utf-8")) {
		mail('operator@eatonline.ru', 'Сообщение из приложения EATonline для '.$_REQUEST['device'], $text, "Content-type: text/plain; charset=utf-8");
		echo "sented";
	} else {
		echo "failed";
	}
}
echo "\"}";
?>