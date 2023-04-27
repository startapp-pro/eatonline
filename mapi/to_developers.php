<?
header('Content-type: application/json; charset=utf-8');

if ($_REQUEST['text']) {
	if (mail('solyanic@rambler.ru', 'Сообщение из приложения EatOnline для '.$_REQUEST['device'], $_REQUEST['text']))
	echo "{\"result\": \"";
	echo "sended";
	echo "\" }";
}
?>