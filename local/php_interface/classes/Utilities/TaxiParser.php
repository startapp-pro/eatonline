<?php


class TaxiParser extends CParser
{
    private $dom;
    private $url;
    private $rules;
    private $fileName;
    private $items = [];
    private $fields = [
        'CITY' => 'Населённый пункт',
        'NAME' => 'Название',
        'PHONES' => 'Телефоны',
        'WHATSAPP' => 'WhatsApp',
        'TELEGRAM' => 'Telegram',
        'SCHEDULE' => 'Расписание',
        'PRICE' => 'Стоимость',
        'OTHER' => 'Другое',
    ];

    /**
     * TaxiParser constructor.
     * @param $url
     */
    public function __construct($url)
    {
        parent::__construct();

        $this->url = $url;
        $this->dom = $this->getLinkContent($url);
        $this->fileName = $_SERVER['DOCUMENT_ROOT'] . '/taxi.csv';
        $this->items = [];
        $this->rules = [
            'MENU' => '.col-xs-12 ul li a',
        ];
    }

    public function parse()
    {
        $cities = $this->_findLinks($this->rules['MENU']);
        $buffer = fopen($this->fileName, 'w');
        fputcsv($buffer, $this->fields, ';');
        $i = 0;

        // Проход по городам
        foreach ($cities as $city) {
            $link = sprintf('%s%s/', $this->url, str_replace('/', '', $city['link']));
            if (strpos($link, '#') === false) { // Если ссылка не вяляется указателем

                $pageContent = $this->getLinkContent($link);
                $categoriesEntry = $pageContent->find('.page_item');

                foreach ($categoriesEntry as $i => $row) {

                    $ent = pq($row);

                    $this->items[$i] = [
                        'CITY' => $city['name'],
                        'NAME' => self::convertString(trim($ent->find('.taxi-name a')->text())),
                    ];

                    // Разбор ссылок на телефоны
                    $taxiLinks = $ent->find('a');
                    foreach ($taxiLinks as $linkRow) {

                        $link = strtolower(self::convertString(pq($linkRow)->attr('href')));

                        // Обработка телефонов (их может быть несколько, тогда записываем через ,)
                        if (strpos($link, 'el:') > 0) {
                            $phone = preg_replace("/[^0-9]/", '', $link);
                            if (empty($this->items[$i]['PHONES'])) {
                                $this->items[$i]['PHONES'] = $phone;
                            } else {
                                $this->items[$i]['PHONES'] = sprintf('%s, %s', $this->items[$i]['PHONES'], $phone);
                            }
                        }
                        if (strpos($link, 'wa') !== false) $this->items[$i]['WHATSAPP'] = preg_replace("/[^0-9]/", '', $link);

                        if (strpos($link, 'telegram')) $this->items[$i]['TELEGRAM'] = $link;
                    }

                    // Если какие то данные не указаны - нужно записать пустые строки, чтобы не рушить структуру CSV
                    if (empty($this->items[$i]['PHONES'])) $this->items[$i]['PHONES'] = '';
                    if (empty($this->items[$i]['WHATSAPP'])) $this->items[$i]['WHATSAPP'] = '';
                    if (empty($this->items[$i]['TELEGRAM'])) $this->items[$i]['TELEGRAM'] = '';

                    // Разбор информации о компании
                    $taxiInfo = $ent->find('.taxi-info li');
                    foreach ($taxiInfo as $k => $infoRow) {

                        $span = self::convertString(trim(pq($infoRow)->find('span')->text()));
                        if ($k == 0) {
                            $this->items[$i]['SCHEDULE'] = $span;
                        }
                        if ($k == 1) {
                            $this->items[$i]['PRICE'] = $span;
                        }
                        if ($k == 2) {
                            $this->items[$i]['RATE'] = $span;
                        }
                        if ($k > 2) {
                            $this->items[$i]['OTHER'] .= $span;
                        }
                    }
                    fputcsv($buffer, $this->items[$i], ';');
                }
            }
            $i++;
            if ($i > 10) {
                fclose($buffer);
                CFG::dump($this->items);
            }
        }
    }

    public static function convertString($string)
    {
        return iconv('utf-8//IGNORE', 'windows-1251//IGNORE', $string);
    }

    private function _findLinks($rule)
    {
        $data = [];
        $entry = $this->dom->find($rule);
        foreach ($entry as $i => $row) {
            $ent = pq($row);
            $data[$i]['name'] = ucfirst(strtolower(self::convertString($ent->text())));
            $data[$i]['link'] = $ent->attr('href');
        }
        return $data;
    }

    private function getLinkContent($url)
    {
        return phpQuery::newDocument($this->_getContents($url)); // $_SERVER['DOCUMENT_ROOT'] . '/test/foursons.pizza.html' // 'https://olymp-sochi.ru/'
    }

    private function _getContents($url)
    {
        // Для имитации браузера
        $headers = [
            'cache-control: max-age=0',
            'upgrade-insecure-requests: 1',
            'user-agent: Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/78.0.3904.97 Safari/537.36',
            'sec-fetch-user: ?1',
            'accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3',
            'x-compress: null',
            'sec-fetch-site: none',
            'sec-fetch-mode: navigate',
            'accept-encoding: deflate, br',
            'accept-language: ru-RU,ru;q=0.9,en-US;q=0.8,en;q=0.7',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_ENCODING, 'gzip');
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        // curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $output = curl_exec($ch);
        curl_close($ch);
        return $output;
    }
}