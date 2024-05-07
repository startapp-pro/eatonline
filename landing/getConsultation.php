<?
parse_str($_REQUEST['fields'], $fields);

foreach ($fields as $key => $field) {
    if ($key == 'phone' || $key == 'email') continue;
    $fields[$key] = trim(filter_var($field, FILTER_SANITIZE_STRING));
}

$result = mail(
    'mmv.94@inbox.ru', // boost@bk.ru
    'Новая заявка',
    sprintf(
        "Имя: %s\n
Номер телефона: %s\n
Электронная почта: %s\n
Бюджет: %s\n
Сайт: %s\n
Текст: %s\n",
        $fields['firstname'] ? iconv('UTF-8', 'WINDOWS-1251', $fields['firstname']) : 'не указано',
        $fields['phone'] ? $fields['phone'] : 'не указан',
        $fields['email'] ? $fields['email'] : 'не указана',
        $fields['budget'] ? iconv('UTF-8', 'WINDOWS-1251', $fields['budget']) : 'не указан',
        $fields['site'] ? $fields['site'] : 'не указан',
        $fields['text'] ? iconv('UTF-8', 'WINDOWS-1251', $fields['text']) : 'не указан'
    ));

echo $result;