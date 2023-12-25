<?php


class htmlParser extends CParser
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
        // Подготовка данных
        $this->arCategories = CDishes::getInstance()->getSections();
        $this->parsingEntity = $this->getParsingEntityByCode($placeCode);
        $this->placeData = CPlaceHelper::getPlaceByName($this->parsingEntity['NAME']);
        $this->arDishes = CDishes::getInstance()->getDishesForPlaceBySections($this->placeData['ID']);
        $this->dom = phpQuery::newDocument($this->_getContents($this->parsingEntity['PROPERTIES']['URL']['VALUE'])); // $_SERVER['DOCUMENT_ROOT'] . '/test/foursons.pizza.html' // 'https://olymp-sochi.ru/'
    }

    public function start()
    {
        $parseSettings = $this->parsingEntity;
        $categories = $this->_findCategories($parseSettings['PROPERTIES']['RULE_MENU']['VALUE']); // '.categories ul li a'

        if ($parseSettings['PROPERTIES']['GO_TO_CATEGORIES']['VALUE']) {
            foreach ($categories as $category) {

                // Категорию "все" пропускаем
                if (strtolower($category['name']) == 'все') continue;

                $categoryID = $this->_checkCategory($category['name']);
                if (!$categoryID && $category['name']) {
                    $this->_addCategory($category['name']);
                    Logger::log(sprintf('Category %s has been added%s', $categoryID, PHP_EOL), '/HTMLParser.log');
                }
                $this->dom = phpQuery::newDocument($this->_getContents($category['link']));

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
                        $newDish = $this->_setDishFields($this->dom);
                    }

                    $newDish['IBLOCK_SECTION_ID'] = $categoryID;
                    $this->arResult[$categoryID][] = $newDish;
                    $this->_saveDish($newDish);
                }
            }
        } else {
            $categoriesEntry = $this->dom->find($parseSettings['PROPERTIES']['RULE_CATEGORIES']['VALUE']);
            foreach ($categoriesEntry as $i => $row) {

                // Находим блоки с блюдами
                $dishesBlockEntry = pq($row);
                $dishesEntry = $dishesBlockEntry->find($parseSettings['PROPERTIES']['RULE_DISH']['VALUE']);

                // Находим названия категорий
                $categoryName = self::convertString($dishesBlockEntry->find($parseSettings['PROPERTIES']['RULE_MENU']['VALUE'])->text());

                // Категорию "все" пропускаем
                if (strtolower($categoryName) == 'все') continue;

                // Проверяем наличие категории в базе
                $categoryID = $this->_checkCategory($categoryName);
                if (!$categoryID && $categoryName && !$this->_haveHtml($categoryName) ) {
                    // Если нет - добавляем
                    $this->_addCategory($categoryName);
                    Logger::log(sprintf('Category %s has been added%s', $categoryID, PHP_EOL), '/HTMLParser.log');
                }

                // Проходим по блюдам, сохраняем
                foreach ($dishesEntry as $dishRow) {

                    $dishEntry = pq($dishRow);
                    $newDish = $this->_setDishFields($dishEntry);

                    if ($newDish) {

                        if ($this->_checkDish($newDish['NAME'])) continue;

                        $newDish['IBLOCK_SECTION_ID'] = $categoryID;
                        $this->arResult[$categoryID][] = $newDish;
                        $this->_saveDish($newDish);
                    }
                }
            }
            $this->deactivateElement($this->parsingEntity['ID']);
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

    public function showResult()
    {
        if ($this->arResult) {
            Logger::dump($this->arResult);
        } else {
            echo 'Finished without additions';
        }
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
        $arDish['DETAIL_PICTURE'] = $pictureBlock->attr('href');
        if (!$arDish['DETAIL_PICTURE']) $arDish['DETAIL_PICTURE'] = $pictureBlock->attr('src');
        if (!$arDish['DETAIL_PICTURE']) $arDish['DETAIL_PICTURE'] = $pictureBlock->attr('srcset');

        // Возвращаем только если выделилось имя и цена (Сущности могут оказаться без цены)
        if ($arDish['NAME'] && $arDish['PRICE']) {
            return $arDish;
        }
        return [];
    }

    private function _getPrice(phpQueryObject $priceEntry)
    {
        $price = self::convertString($priceEntry->text());

        // Обработка - если в строке есть посторонние символы
        preg_match('/.+?([0-9]+)\s?[руб]\.?.+?/i', $price,$matches);
        if ($matches[1]) {
            $price = $matches[1];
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
            $data[$i]['name'] = self::convertString($ent->text());
            $data[$i]['link'] = $ent->attr('href');
        }
        return $data;
    }

    private function _getContents($url)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_ENCODING, 'gzip');
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        $output = curl_exec($ch);
        curl_close($ch);
        return $output;
    }

    private function _addCategory($categoryName)
    {
        $categoryName = preg_replace('#\(.+\)#', '', $categoryName); // Убираем лишнее
        $categoryID = CDishes::getInstance()->addSection([
            'ACTIVE' => 'Y',
            'CODE' => CStringHelper::translit($categoryName),
            'IBLOCK_ID' => CDishes::$iBlockId,
            'NAME' => $categoryName
        ]);
        file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/HTMLParser.log', sprintf('Category %s has been added%s', $categoryID, PHP_EOL), FILE_APPEND);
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