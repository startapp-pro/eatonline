<?php


class HTMLParser extends CParser
{
    private $parsingEntity;
    private $placeData;
    private $arDishes;
    private $arCategories;
    private $dom;
    private $arResult;

    /**
     * CParser constructor.
     * @param $placeCode
     */
    public function __construct($placeCode = '')
    {
        parent::__construct();
        // Подготовка данных на стороне сервера
        $this->arCategories = CDishes::getInstance()->getSections();
        $this->parsingEntity = $this->getParsingEntityByCode($placeCode);
        $this->placeData = CPlaceHelper::getPlaceByName($this->parsingEntity['NAME']);
        $this->arDishes = CDishes::getInstance()->getDishesForPlaceBySections($this->placeData['ID']);
    }

    public function init()
    {
        $this->dom = phpQuery::newDocument($this->_getContents($this->parsingEntity['PROPERTIES']['URL']['VALUE'])); // $_SERVER['DOCUMENT_ROOT'] . '/test/foursons.pizza.html' // 'https://olymp-sochi.ru/'
        $parseSettings = $this->parsingEntity;

        if ($parseSettings['PROPERTIES']['GO_TO_CATEGORIES']['VALUE']) {

            $categories = $this->_findCategories($parseSettings['PROPERTIES']['RULE_MENU']['VALUE']); // '.categories ul li a'

            foreach ($categories as $category) {

                if ($category['link']) {

                    preg_match('/^(\bhttp[s]?\b\:\/\/.+)$/i', $category['link'], $linkMatches);
                    if ($linkMatches[1]) {
                        $categoryLink = $linkMatches[1];
                    } else {
                        if (strpos('/', $category['link']) == 0) {
                            $category['link'] = substr($category['link'],1);
                        }
                        $categoryLink = $this->parsingEntity['PROPERTIES']['URL']['VALUE'] . $category['link'];
                    }
                    // Категорию "все" пропускаем
                    if ($category['name'] == 'все') continue;

                    $this->dom = phpQuery::newDocument($this->_getContents($categoryLink));

                    $entry = $this->dom->find($parseSettings['PROPERTIES']['RULE_DISH']['VALUE']); // "div[itemtype='https://schema.org/Product']"
                    foreach ($entry as $i => $row) {
                        $ent = pq($row);

                        $newDish['NAME'] = self::convertString($ent->find($parseSettings['PROPERTIES']['RULE_DISH_NAME']['VALUE'])->text()); // "a[itemprop='name']"

                        if ($this->_checkDish($newDish['NAME'])) continue;

                        if ($parseSettings['PROPERTIES']['GO_TO_DISHES']['VALUE']) {
                            $itemLink = $ent->find($parseSettings['PROPERTIES']['RULE_DISH_LINK']['VALUE'])->attr('href'); // "a[itemprop='name']"
                            $dishEntry = phpQuery::newDocument($this->_getContents($itemLink));
                            $newDish = $this->_setDishFields($dishEntry);
                        } else {
                            $newDish = $this->_setDishFields($ent);
                        }

                        $this->arResult[$category['name']][] = $newDish;
                    }
                }
            }
        } else {
            $categoriesEntry = $this->dom->find($parseSettings['PROPERTIES']['RULE_CATEGORIES']['VALUE']);
            foreach ($categoriesEntry as $i => $row) {

                // Находим блоки с блюдами
                $dishesBlockEntry = pq($row);
                $dishesEntry = $dishesBlockEntry->find($parseSettings['PROPERTIES']['RULE_DISH']['VALUE']);

                // Находим названия категорий
                $categoryName = ucfirst(strtolower(trim(self::convertString($dishesBlockEntry->find($parseSettings['PROPERTIES']['RULE_MENU']['VALUE'])->text()))));

                // Категорию "все" пропускаем
                if ($categoryName == 'все') continue;

                // Проходим по блюдам, сохраняем
                foreach ($dishesEntry as $dishRow) {

                    $dishEntry = pq($dishRow);
                    $newDish = $this->_setDishFields($dishEntry);

                    if ($newDish) {

                        if ($this->_checkDish($newDish['NAME'])) continue;

                        $this->arResult[$categoryName][] = $newDish;
                    }
                }
            }
            // $this->deactivateElement($this->parsingEntity['ID']);
        }
    }

    public function getResult()
    {
        return $this->arResult;
    }

    public function saveItems($arItems)
    {
        foreach ($arItems as $categoryName => $categoryItems) {

            $categoryID = $this->_checkCategory($categoryName);
            if (!$categoryID && $categoryName) {
                $categoryID = $this->_addCategory($categoryName);
                Logger::print(sprintf('Раздел "%s" добавлен (ID: %s).', $categoryName, $categoryID));
            } else {
                Logger::print(sprintf('Для раздела "%s" найдено соответствие: (ID: %s, название: %s).', $categoryName, $categoryID, $this->arCategories[$categoryID]['NAME']));
            }

            foreach ($categoryItems as $arItem) {
                $arItem['IBLOCK_SECTION_ID'] = $categoryID;
                if (!$this->_checkDish($arItem['NAME'])) {
                    $this->_saveDish($arItem);
                    Logger::print(sprintf('Блюдо "%s" добавлено.', $arItem['NAME']));
                } else {
                    Logger::print(sprintf('Блюдо "%s" уже существует.', $arItem['NAME']));
                }
            }
        }
    }

    private function _getItemHTML($categoryName, $number, $arItem)
    {
        $itemHTML = '';
        foreach ($arItem as $field => $value) {
            $itemHTML .= "<td><input style=\"width: 100%\" name=\"dishes[$categoryName][$number][$field]\" value=\"$value\" /></td>";
        }
        return $itemHTML;
    }

    /**
     * Производит очистку заведения по параметрам
     * @param false $deleteCategories
     * @param false $deleteParams
     * @param false $deletePlace
     */
    public function clearPlace($deleteCategories = false, $deleteParams = false, $deletePlace = false)
    {
        $categoriesIDs = [];
        Logger::print('Начало очистки..');

        // Костыль для проверки ID заведения, на случай если оно не указано - могут удалиться все блюда (неплохо бы пофиксить).
        if ($this->placeData['ID']) {

            // Очистка блюд
            foreach ($this->arDishes as $categoryID => $dishes) {
                $categoriesIDs[] = $categoryID;
                foreach ($dishes as $dish) {
                    CDishes::getInstance()->deleteElement($dish['ID']);
                    Logger::print(sprintf('Блюдо %s (ID: %s) удалено.', $dish['NAME'], $dish['ID']));
                }
                Logger::print('Очистка блюд завершена.');
            }

            // Удаление пустого раздела (Если установлен флаг $deleteCategories = true)
            if ($deleteCategories) {
                foreach ($categoriesIDs as $categoryID) {
                    if ($elementsCount = CDishes::getInstance()->IBlockSectionGateway::GetSectionElementsCount($categoryID) <= 1) {
                        CDishes::getInstance()->deleteSection($categoryID);
                        Logger::print(sprintf(
                            'Раздел %s (ID: %s) удалён. (Количество элементов: %s)',
                            $this->arCategories[$categoryID]['NAME'],
                            $categoryID,
                            $elementsCount));
                    }
                }
                Logger::print('Очистка пустых разделов завершена.');
            }

            // Удаление параметров парсера для заведения из инфоблока
            if ($deleteParams) {
                $this->deleteElement($this->parsingEntity['ID']);
                Logger::print(sprintf('Параметры для заведения "%s" удалены (Заведение: %s)', $this->parsingEntity['ID'], $this->placeData['NAME']));
            }

            // Удаление заведения из инфоблока
            if ($deletePlace) {
                CPlace::getInstance()->deleteElement($this->placeData['ID']);
                Logger::print(sprintf('Заведение "%s" удалено', $this->placeData['NAME']));
            }
        }
    }

    public function deactivateElement($elementID)
    {
        $this->updateElement($elementID, ['ACTIVE' => 'N']);
    }

    /**
     * Получает сущность по коду
     * @param $entityCode
     * @return array
     */
    public function getParsingEntityByCode($entityCode)
    {
        $arResult = [];
        $arFilter['IBLOCK_ID'] = self::$iBlockId;
        $arFilter['CODE'] = $entityCode;

        $dbResult = $this->getList(['SORT' => 'ASC'], $arFilter);

        while($res = $dbResult->GetNextElement()) {

            $arFields = $res->GetFields();
            $arProps = $res->GetProperties();

            $arResult = $arFields;
            $arResult['PROPERTIES'] = $arProps;
        }

        return $arResult;
    }

    /**
     * Считывает страницу сайта
     * @var $link
     * @return false|string
     */
    public static function getContent($link)
    {
        if (strpos($link, 'http') > 0) {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $link);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($ch, CURLOPT_ENCODING, 'WIN-1251');
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

            $content = curl_exec($ch); // self::convertString();
            curl_close($ch);

        } else {
            $content = self::_parseFromFile($link);
        }
        return $content;
    }

    public static function convertString($string)
    {
        return iconv('utf-8//IGNORE', 'windows-1251//IGNORE', $string);
    }

    /**
     * Выводит редактируемую таблицу с результатами парсинга
     */
    public function printResult()
    {
        $strItems = '<form action="/bitrix/admin/parser.php" method="post"><table>';

        foreach ($this->arResult as $categoryName => $arCategoryItems) {
            $strItems .= "<tr><td colspan=\"7\" style='text-align:center;'>$categoryName</td>";
            $strItems .= '<tr>
                        <td>№</td>
                        <td>Название</td>
                        <td>Цена</td>
                        <td>Вес (объем/количество)</td>
                        <td>Ед. измерения (если пусто - граммы!)</td>
                        <td>Описание</td>
                        <td>Ссылка на картинку</td>
            ';
            foreach ($arCategoryItems as $number => $arCategoryItem) {
                $strItems .= "<tr><td>$number</td>" . $this->_getItemHTML($categoryName, $number, $arCategoryItem);
            }
        }
        $strItems .= sprintf('<input type="hidden" name="ENTITY_ID" value="%s" />', $this->parsingEntity['ID']);
        $strItems .= '<input type="submit" name="RESULT" value="Сохранить" /></table></form>';
        echo $strItems;
    }

    /**
     * Проверяет наличие блюда
     * @param $dishName
     * @return bool
     */
    private function _checkDish($dishName)
    {
        // Проверка блюда на существование
        foreach ($this->arDishes as $categoryDishes) {
            foreach ($categoryDishes as $arDish) {
                if ($arDish['NAME'] == $dishName) return true; // CDishes::getInstance()->deleteElement($arDish['ID'])
            }
        }
        return false;
    }

    private function _haveHtml($string)
    {
        if ( $string != strip_tags($string) )
        {
            return true;
        }
        return false;
    }

    /**
     * Сохраняет блюдо
     * @param $arDish
     */
    private function _saveDish($arDish)
    {
        $arProps = [
            'DISH_PLACE'         => $this->placeData['ID'],
            'DISH_BY_UNITS'      => $arDish['MEASURE'], // Вес у других единицах
            //'DISH_BY_WEIGHT'   => $data['MEASURE'], // На развес
            //'DISH_DET_WEIGHT'  => $data['MEASURE'],// Расшифровка веса
        ];

        $arFields = [
            'ACTIVE'            => 'Y',
            'NAME'              => $arDish['NAME'],
            'CODE'              => Cutil::translit($arDish['NAME'], 'ru', ['replace_space' => '-', 'replace_other' => '-']),
            'IBLOCK_ID'         => CDishes::$iBlockId,
            'DETAIL_TEXT'       => $arDish['DETAIL_TEXT'],
            'IBLOCK_SECTION_ID' => (int)$arDish['IBLOCK_SECTION_ID'],
            'PROPERTY_VALUES'   => $arProps
        ];

        if ($arDish['DETAIL_PICTURE']) {
            $arFields['DETAIL_PICTURE'] = CFile::MakeFileArray($arDish['DETAIL_PICTURE']);
        }

        if ($itemID = CDishes::getInstance()->addElement($arFields)) {
            $arFieldsProduct = [
                'ID' => $itemID,
                'WEIGHT' => (int)$arDish['WEIGHT'],
                'MEASURE' => CDishes::$measures[$arDish['MEASURE']],
                'AVAILABLE' => 'Y'
            ];
            if (Bitrix\Catalog\Model\Product::add($arFieldsProduct)) {
                $arFieldsPrice = [
                    'PRODUCT_ID' => $itemID,
                    'CATALOG_GROUP_ID' => 1,
                    'PRICE' => (double)$arDish['PRICE'],
                    'CURRENCY' => 'RUB'
                ];
                Bitrix\Catalog\Model\Price::add($arFieldsPrice);
                Logger::log(sprintf('Dish %s has been added successfully%s', $itemID, PHP_EOL), '/HTMLParser.log');
            } else {
                Logger::log(sprintf('Dish %s has been added with errors%s', $itemID, PHP_EOL), '/HTMLParser.log');
            }
        } else {
            Logger::log(CDishes::getInstance()->IBlockElementGateway->LAST_ERROR . PHP_EOL, '/HTMLParser.log');
        }
    }

    /**
     * Формирует поля блюда
     * @param phpQueryObject $dishEntry
     * @return array
     */
    private function _setDishFields(phpQueryObject $dishEntry)
    {
        $arrWeight = $this->_getWeight($dishEntry->find($this->parsingEntity['PROPERTIES']['RULE_DISH_WEIGHT']['VALUE']));
        $arDish = [
            'NAME' => self::convertString(trim($dishEntry->find($this->parsingEntity['PROPERTIES']['RULE_DISH_NAME']['VALUE'])->text())),
            'PRICE' => $this->_getPrice($dishEntry->find($this->parsingEntity['PROPERTIES']['RULE_DISH_PRICE']['VALUE'])), // 'div.price'
            'WEIGHT' => $arrWeight['weight'], // 'div.weight'
            'MEASURE' => $arrWeight['measure'],
            'DETAIL_TEXT' => self::convertString(trim($dishEntry->find($this->parsingEntity['PROPERTIES']['RULE_DISH_DESCRIPTION']['VALUE'])->text())),
        ];

        // Пробуем извлечь ссылку на картинку
        $pictureBlock = $dishEntry->find($this->parsingEntity['PROPERTIES']['RULE_DISH_PICTURE']['VALUE']);

        $arDish['DETAIL_PICTURE'] = $this->_tryToFindImageLink($pictureBlock);

        // Возвращаем только если выделилось имя и цена (Сущности могут оказаться без цены)
        if ($arDish['NAME'] && $arDish['PRICE']) {
            return $arDish;
        }
        return [];
    }

    /**
     * Пробует найти в атрибутах $html ссылку на изображение
     * @param phpQueryObject $html
     * @return false|mixed
     */
    private function _tryToFindImageLink(phpQueryObject $html)
    {
        $supposedImageLinks = [
            0 => $html->attr('data-src'),
            1 => $html->attr('src'),
            2 => $html->attr('srcset'),
            3 => $html->attr('href'),
            4 => $html->html()
        ];

        foreach ($supposedImageLinks as $number => $data) {

            if ($data) {
                if ($number == 4) {
                    preg_match('/\burl\b\((.+)\)/i', $data, $urlMatches);
                    $data = $urlMatches[1];
                }

                // По необходимости преобразовываем относительную ссылку в абсолютную
                if (strpos($data, 'http') < 0) {
                    // Возможно, нужно убрать слеш в начале
                    if (strpos('/', $data) == 0) {
                        $data = substr($data,1);
                    }
                    $data = $this->parsingEntity['PROPERTIES']['URL']['VALUE'] . $data;
                } else {
                    // Это сделано специально для надмозга, который придумал сделать ссылки на картинки в таком виде:
                    // /_ipx/q_50/https://smartomato.ams3.cdn.digitaloceanspaces.com/uploads/media/photo/1783217/5adf4d06-8765-4cfc-8736-9578cb2786d7.webp
                    preg_match('/^.*?(\bhttp[s]?\b:\/\/.+?)$/i', $data, $matches);
                    $data = $matches[1];
                }

                if ($this->_checkAccess($data)) {
                    return $data;
                }
            }
        }
        return false; // @todo Можно вставить дефолтную картинку
    }

    /**
     * Проверяет доступность ссылки
     * @param $url
     * @return bool
     */
    private function _checkAccess($url)
    {
        $urlHeaders = @get_headers($url);
        return strpos($urlHeaders[0], '200') ? true : false;
    }

    private function _getPrice(phpQueryObject $priceEntry)
    {
        $price = self::convertString($priceEntry->text());

        // Обработка - если в строке есть посторонние символы
        preg_match('/.+?([0-9]+)\s?[руб]\.?.+?/xi', $price,$matches);
        if ($matches[1]) {
            $price = $matches[1];
        } else {
            preg_match('/([0-9]+)/i', $price, $matches);
            if ($matches[1]) {
                $price = $matches[1];
            }
        }
        return preg_replace("/[^,.0-9]/", '', $price);
    }

    /**
     * Проверяет вес и единициы измерения
     * @todo реализовно на коленке, как-нибудь бы прибраться
     * @param phpQueryObject $weightEntry
     * @return array
     */
    private function _getWeight(phpQueryObject $weightEntry)
    {
        $weight = self::convertString($weightEntry->text());

        // Обработка - если в строке есть посторонние символы
        preg_match('/.*?([0-9]+)\s?([г])\.?.*?/i', $weight,$matches);
        if ($matches[2]) {
            return [
                'weight' => $matches[1] // в граммах
            ];
        }
        preg_match('/.*?([0-9]+)\s?([штк])\.?.*?/i', $weight,$matches);
        if ($matches[2]) {
            return [
                'weight' => $matches[1],
                'measure' => 40 // ID свойства unit - в штуках
            ];
        }
        preg_match('/.*?([0-9]+)\s?([уп])\.?.*?/i', $weight,$matches);
        if ($matches[2]) {
            return [
                'weight' => $matches[1],
                'measure' => 41 // ID свойства pack - в успаковках
            ];
        }
        preg_match('/.*?(\d+\.?\d*|\.\d+)\s?([мл])\.?.*?/i', $weight,$matches);
        if ($matches[2]) {
            if (strtolower($matches[2]) == 'л') {
                $matches[1] = (int)$matches[1] * 100; // Если объем в литрах - переводим в миллилитры
            }
            return [
                'weight' => $matches[1],
                'measure' => 47 // ID свойства ml - в миллилитрах
            ];
        }
        return [
            'weight' => preg_replace("/[^,.0-9]/", '', $weight),
        ];
    }

    private function _findCategories($rule)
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

    private function _addCategory($categoryName)
    {
        $categoryName = preg_replace('#\(.+\)#', '', $categoryName); // Убираем лишнее
        return CDishes::getInstance()->addSection([
            'ACTIVE' => 'Y',
            'CODE' => CStringHelper::translit($categoryName),
            'IBLOCK_ID' => CDishes::$iBlockId,
            'NAME' => $categoryName
        ]);
    }

    /**
     * Ищет категорию блюд
     * @param $categoryName
     * @return false|mixed
     */
    private function _checkCategory($categoryName)
    {
        $categoryName = strtolower($categoryName);
        foreach ($this->arCategories as $arCategory) {
            $arCategory['NAME'] = strtolower($arCategory['NAME']);
            similar_text($categoryName, $arCategory['NAME'], $percent);
            if (
                $percent > 75 ||
                $arCategory['NAME'] == $categoryName ||
                strpos($arCategory['NAME'], $categoryName) !== false ||
                strpos($categoryName, $arCategory['NAME']) !== false
            ) {
                return $arCategory['ID'];
            }
        }
        return false;
    }

    private static function _parseFromFile($file)
    {
        return self::convertString(file_get_contents($file));
    }
}