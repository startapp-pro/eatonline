<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');
$text = "Отправитель: ". $_REQUEST['contact'];
$text.= "<br/><br/>Сообщение: ".$_REQUEST['text'];
$result = false;
if ($_REQUEST['text']) {
	sendEmail('eatonlain@mail.ru', 'Сообщение из приложения EATonline для '.$_REQUEST['device'], $text);
	sendEmail('eatonline.anapa@yandex.ru', 'Сообщение из приложения EATonline для '.$_REQUEST['device'], $text);
	$result = sendEmail('solyanic@rambler.ru', 'Сообщение из приложения EATonline для '.$_REQUEST['device'], $text);
}
if ($result === true) {
	echo json_encode(Array("result" => "success"));
} else {
	echo json_encode(Array("result" => "failed"));
}
?>