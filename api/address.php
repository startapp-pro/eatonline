<?//require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php"); 
header('Content-type: application/json; charset=utf-8');

function suggest($path, $data) {
	$options = array(
		'http' => array(
			'method'  => 'POST',
			'header'  => array(
				'Content-type: application/json',
				'Authorization: Token ' . '3b71f6d406803975ef442fadd0caf8a4fba6b1f7',
				),
			'content' => json_encode($data),
		),
	);
	$context = stream_context_create($options);
	$result = file_get_contents($path, false, $context);
	return $result;
}  

switch ($_REQUEST["req"]){
	case "kladr":
		if (!empty($_REQUEST["city"])) {
		$data = array(
			'query' => $_REQUEST["city"],
			'count' => 1,
			'geoLocation' => true,
			'bounds' => "city-settlement"
		);
			$result = json_decode(suggest('https://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/address', $data));
			if ($_REQUEST["debug"]) {
				echo json_encode(Array("result" => $result->suggestions[0]));
			} else {
				echo json_encode(Array("result" => $result->suggestions[0]->data->city_kladr_id));
			}
		} else {
			echo json_encode(Array("result" => "failed"));
		}
		break;
	case "suggest":
		//if (!empty($_REQUEST["city"])) {
			$kladr = "2300000000000";
			if (!empty($_REQUEST["kladr"])) {
				$kladr = $_REQUEST["kladr"];
			}
			$data = array(
				'count' => 5,
				'geoLocation' => true,
				'locations' => array('kladr_id' => $kladr),
				'query' => $_REQUEST["address"],
				'restrict_value' => true
			);
			
			echo suggest('https://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/address', $data);
		//} else {
			//echo json_encode(Array("result" => "failed"));
		//}
		break;
		
	case "geolocate":
		if (!empty($_REQUEST["lat"]) && !empty($_REQUEST["lon"])) {
			$data = array(
			'lat' => $_REQUEST["lat"],
			'lon' => $_REQUEST["lon"]
			);
			echo suggest('https://suggestions.dadata.ru/suggestions/api/4_1/rs/geolocate/address', $data);
		} else {
			echo json_encode(Array("result" => "failed"));
		}
		break;
}

?>