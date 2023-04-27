<?php

// вернуть размеры фрейма для схемы указанного заведения
function svgFrameSizes($place_tid){
  $sizes = array(
    'height' => 760,
    'width' => 1040,
    'left' => 0,
    'top' => 0,
  );
  
  switch ($place_tid) {
	
	case "355": // mabi
		$sizes['height'] = 700;
		$sizes['width'] = 1030;
		$sizes['top'] = -10;
		break;
	
	case "356": // ковчег
		$sizes['height'] = 780;
		$sizes['width'] = 990;
		$sizes['top'] = 0;
		break;
	
	case "320": // 27 причал
		$sizes['height'] = 780;
		$sizes['width'] = 760;
		$sizes['left'] = -195;
		break;
		
	case "358": // три кита
		$sizes['height'] = 600;
		$sizes['width'] = 760;
		$sizes['top'] = 20;
		break;	
		
	case "353": // freesia
		$sizes['height'] = 710;
		$sizes['width'] = 730;
		$sizes['top'] = 0;
		$sizes['left'] = 30;
		break;	
		
	case "362": // али-баба
		$sizes['height'] = 720;
		$sizes['width'] = 810;
		$sizes['top'] = 0;
		break;		
		
	case "357": // облака
		$sizes['height'] = 700;
		$sizes['width'] = 780;
		$sizes['top'] = 50;
		$sizes['left'] = 0;
		break;
		
	case "359": // яем
		$sizes['height'] = 720;
		$sizes['width'] = 770;
		$sizes['top'] = 0;
		break;	
	
	case "352": // терраса
		$sizes['height'] = 650;
		$sizes['width'] = 770;
		$sizes['top'] = 0;
		break;
	
	case "342": // ti amo
		$sizes['height'] = 700;
		$sizes['width'] = 1020;
		$sizes['top'] = 160;
		break;	
		
	case "319": // giani
		$sizes['height'] = 760;
		$sizes['width'] = 860;
		break;	
		
	case "324": // grill house
		$sizes['height'] = 760;
		$sizes['width'] = 800;
		break;	
		
	case "341": // montekki
		$sizes['height'] = 780;
		$sizes['width'] = 880;
		$sizes['top'] = 0;
		$sizes['left'] = 0;
		break;	
	
	case "349": // парк отель
		$sizes['height'] = 740;
		$sizes['width'] = 820;
		$sizes['top'] = -20;
		break;	
		
	case "323": // del mar
		$sizes['height'] = 760;
		$sizes['width'] = 1040;
		$sizes['top'] = 30;
		break;	
		
	case "322": // chillout
		$sizes['height'] = 720;
		$sizes['width'] = 780;
		$sizes['top'] = -20;
		break;	
	case "347": // нева
		$sizes['width'] = 740;
		break;	
	}
  
  return $sizes;	
}
//---------------------------------------


?>