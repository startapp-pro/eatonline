<?function getOrderEmailHtml($orderId) {
if (CModule::IncludeModule('sale')) {

$arOrder = CSaleOrder::GetByID($orderId);
$client_name = ucwords($arOrder["USER_NAME"]);
$number = $arOrder["ACCOUNT_NUMBER"];
$comment = $arOrder["USER_DESCRIPTION"];
$summary = $arOrder["PRICE"];
$client_name = getOrderPropValue($orderId, 1);
$client_phone = getOrderPropValue($orderId, 3);
$for_time = getOrderPropValue($orderId, 12);
$type = getOrderPropValue($orderId, 11) == "0" ? "доставка" : "на вынос";
$address = getOrderPropValue($orderId, 7);
$items = getOrderItems($orderId);

$operatorPhone = "+".getOperatorPhone();
$adminPhone = "+".getAdminPhone();
$year = date("Y");

$html = <<<HERE
<table style="font-family: 'Avenir Next', 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif; width: 100% !important; height: 100%; background: #efefef; margin: 0; padding: 0; font-size: 16px; line-height: 1.65;">
    <tr>
        <td style="display: block !important; clear: both !important; margin: 0 auto !important; max-width: 580px !important;">
            <table style="width: 100% !important; border-collapse: collapse;">
                <tr>
                    <td style="padding: 20px 35px; background-image: -webkit-linear-gradient(top, #e74c3c, #cb4335); background-image: linear-gradient(to bottom, #e74c3c, #cb4335);">
                        <h1 style="font-size: 32px; margin: 0; line-height: 1.25; color: white;">EATonline</h1>
						<h6 style="font-size: 12px; margin: 0; line-height: 1.25; color: white;">Единая служба заказа и доставки еды в кафе и ресторанах</h6>
                    </td>
                </tr>
                <tr>
                    <td style="background: white; padding: 30px 35px;">
                        <h2 style="font-size: 28px; margin-bottom: 20px; margin-top: 0; line-height: 1.25;">Заказ №$number - $type</h2>
						<table style="width: 100% !important; border-collapse: collapse; font-size: 14px; color: #727272;">
HERE;
							foreach($items as $item) {
								$html .= '<tr style="border-bottom: 1px solid #dcdcdc;">';
								$html .= '<td><p style="margin: 5px 0;">'.$item["NAME"].'</p></td>';
								$html .= '<td><p style="margin: 5px 0; width: 40px; text-align: center;">x '.(int)$item["QUANTITY"].'</p></td>';
								$html .= '<td style="width: 55px;"><p style="margin: 5px 0; text-align: right;">'.(int)$item["PRICE"].' р.</p></td>';
								$html .= '</tr>';
							}
$html .= <<<HERE
							<tr>
								<td><p></p></td>
								<td><p></p></td>
								<td style="width: 55px;"><p style="margin: 5px 0; text-align: right; font-weight: bold;	">$summary р.</p></td>
							</tr>
                        </table>
						<p></p>
						<p><b>Адрес доставки:</b> $address</p>
						<p><b>Телефон клиента:</b> <a href="tel:$client_phone" style="color: #e74c3c; text-decoration: none;">$client_phone</a> ($client_name)</p>
						<br/>
						<p><b>К этому времени:</b> $for_time</p>
						<p><b>Комментарии:</b> $comment</p>
						<br/>
                        <table style="width: 100% !important; border-collapse: collapse;">
                            <tr>
                                <td align="center">
									<a href="https://eatonline.ru/orders/accept.php?order=$number&accept=true" style="text-decoration: none; display: inline-block; color: white; background: #e74c3c; border: solid #e74c3c; border-width: 10px 20px 8px; font-weight: bold; border-radius: 4px; margin-bottom: 20px;">Принять заказ</a>
                                </td>
                            </tr>
							<tr>
                                <td align="center">
									<a href="https://eatonline.ru/orders/accept.php?order=$number&accept=false" style="text-decoration: none; display: inline-block; color: white; background: #acacac; border: solid #acacac; border-width: 10px 20px 8px; font-weight: bold; border-radius: 4px; margin-bottom: 20px;">Отменить заказ</a>
                                </td>
                            </tr>
                        </table>
						<p></p>
                        <p style="font-size: 14px; color: #727272; margin: 5px 0;">Оператор EATonline: <a href="tel:$operatorPhone" style="color: #e74c3c; text-decoration: none;">$operatorPhone</a></p>
                        <p style="font-size: 14px; color: #727272; margin: 5px 0;">По вопросам качества и сотрудничества: <a href="tel:$adminPhone" style="color: #e74c3c; text-decoration: none;">$adminPhone</a></p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td style="display: block !important; clear: both !important; margin: 0 auto !important; max-width: 580px !important;">
            <table style="width: 100% !important; border-collapse: collapse;">
                <tr>
                    <td style="background: none; color: #888; text-align: center; font-size: 14px;" align="center">
                        <p style="margin-bottom: 0;">ООО "МБШ" © 2014 - $year | <a href="https://eatonline.ru/" target="_blank" style="color: #888; text-decoration: none; font-weight: bold;">EATonline.ru</a></p>
                        <p style="margin-top: 0;"><a href="mailto:admin@eatonline.ru" style="color: #888; text-decoration: none; font-weight: bold;">admin@eatonline.ru</a></p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
HERE;
return $html;
}
}?>