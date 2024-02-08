<? require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

/**
 * @global $APPLICATION CMain
 *  @global $USER CUser
 */

use Bitrix\Main\Application;

define('STOP_STATISTICS', true);
define('NO_AGENT_CHECK', true);

if(!CModule::IncludeModule('iblock')) {
    die();
}

$request = Application::getInstance()->getContext()->getRequest();
$response = [];

/**
 * Добавление отзыва
 */
if ($request->get('sendFeedback')) {

    $result = CReviews::getInstance()->addReview(
        iconv('WINDOWS-1251', 'UTF-8', $request->get('userName')),
        $request->get('placeID'),
        $request->get('orderID'),
        $request->get('feedbackRating'),
        iconv('WINDOWS-1251', 'UTF-8', $request->get('feedbackText'))
    );

    if ($result) {
        $response['success'] = true;
    } else {
        $response['error'] = '002'; // ошибка добавления
    }

    if (empty($response)) {
        $response['error'] = '001'; // команда не найдена
    }

    echo json_encode($response);
}

if ($request->get('action') == 'sendFeedback') {

    $phone = $request->get('phone');
    $text = trim(CStringHelper::toWin($request->get('text')));
    $text = preg_replace('/[^a-zA-Zа-яА-Я0-9\s\p{P}]/', '', $text);

    if (CStringHelper::isPhoneValid($phone)) {
        if ($text) {
            CCommunicator::sendEmail(CEnvironment::getParam('adminEmail'), 'Новое обращение в техподдержку eatonline', $text);
            $response['success'] = 'Y';
        } else {
            $response['error'] = 'Не заполнен текст обращения!';
        }
    } else {
        $response['error'] = 'Неправльно введён номер телефона!';
    }
}