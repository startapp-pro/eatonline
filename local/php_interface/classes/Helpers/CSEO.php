<?php

/**
 * Класс для формирования SEO информации страниц
 * Class CSEO
 */
class CSEO
{
    /**
     * Возвращает meta-заголовок страницы, если для этой ссылки он задан в $titlesForLinks
     * @return false|string
     */
    public static function checkTitleForCurrentLink()
    {
        $url = sprintf('%s%s', $_SERVER['HTTP_HOST'], $_SERVER['REQUEST_URI']);
        foreach (self::$titlesForLinks as $link => $title) {
            if (strpos($link, $url) !== false) return $title;
        }
        return false;
    }
    /**
     * Возвращает meta-описание страницы, если для этой ссылки он задан в $titlesForLinks
     * @return false|string
     */
    public static function checkDescriptionForCurrentLink()
    {
        $url = sprintf('%s%s', $_SERVER['HTTP_HOST'], $_SERVER['REQUEST_URI']);
        foreach (self::$descriptionsForLinks as $link => $description) {
            if (strpos($link, $url) !== false) return $description;
        }
        return false;
    }

    /**
     * Заголовки для разделов блюд
     * @var string[]
     */
    private static $titlesForLinks = [
        'https://eatonline.ru/' => 'Доставка еды в Анапе от 30 минут - пицца, суши, бургеры | EatOnline',
        'https://eatonline.ru/dishes/pasta/' => 'Заказать пасту в Анапе - Доставка от 30 минут | EatOnline',
        'https://eatonline.ru/dishes/dostavka_supov/' => 'Доставка супов в Анапе - Заказать онлайн | EatOnline',
        'https://eatonline.ru/dishes/bizness_lunch/' => 'Бизнес ланч с доставкой в Анапе - Заказать онлайн | EatOnline',
        'https://eatonline.ru/dishes/pitevaya_voda/' => 'Заказать питьевую воду с доставкой в Анапе | EatOnline',
        'https://eatonline.ru/dishes/napitki/' => 'Доставка напитков в Анапе - Онлайн заказ | EatOnline',
        'https://eatonline.ru/dishes/salaty/' => 'Заказать салаты с доставкой в Анапе | EatOnline',
        'https://eatonline.ru/dishes/breakfasts/' => 'Завтраки с доставкой в Анапе - Онлайн заказ | EatOnline',
        'https://eatonline.ru/dishes/gril/' => 'Доставка гриль в Анапе - Заказать онлайн | EatOnline',
        'https://eatonline.ru/dishes/wok_blyuda/' => 'Wok блюда с доставкой в Анапе - Онлайн заказ | EatOnline',
        'https://eatonline.ru/dishes/semifinished/' => 'Заказать полуфабрикаты в Анапе - Доставка от 30 минут | EatOnline',
        'https://eatonline.ru/dishes/sousy/' => 'Соусы с доставкой в Анапе - Заказать онлайн | EatOnline',
        'https://eatonline.ru/dishes/raki/' => 'Доставка раков в Анапе - Заказать онлайн | EatOnline',
        'https://eatonline.ru/dishes/sushi_rolly/' => 'Суши роллы с доставкой в Анапе - Заказать онлайн | EatOnline',
        'https://eatonline.ru/dishes/fastfood/' => 'Быстрое питание с доставкой в Анапе | EatOnline',
        'https://eatonline.ru/dishes/shashlyk/' => 'Шашлык с доставкой в Анапе - Заказать онлайн | EatOnline',
        'https://eatonline.ru/dishes/dostavka_obedov/' => 'Доставка обедов в Анапе - Онлайн заказ | EatOnline',
        'https://eatonline.ru/dishes/pizza/' => 'Заказать пиццу с доставкой в Анапе | EatOnline',
        'https://eatonline.ru/dishes/vypechka/' => 'Выпечка с доставкой в Анапе - Заказать онлайн | EatOnline',
        'https://eatonline.ru/dishes/deserty/' => 'Десерты с доставкой в Анапе - Онлайн заказ | EatOnline',
        'https://eatonline.ru/dishes/sidedish/' => 'Гарниры с доставкой в Анапе - Заказать онлайн | EatOnline',
        'https://eatonline.ru/dishes/postnoe_menu/' => 'Постное меню с доставкой в Анапе - Заказать онлайн | EatOnline',
        'https://eatonline.ru/dishes/snacks/' => 'Закуски с доставкой в Анапе - Онлайн заказ | EatOnline',

        'https://gelendzhik.eatonline.ru/' => 'Доставка еды в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/pasta/' => 'Доставка пасты в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/deserty/' => 'Доставка десертов в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/shashlyk/' => 'Доставка шашлыка в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/fastfood/' => 'Доставка фаст-фуда в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/vypechka/' => 'Доставка выпечки в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/snacks/' => 'Доставка закусок в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/dostavka_supov/' => 'Доставка супов в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/sidedish/' => 'Доставка гарниров в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/breakfasts/' => 'Доставка завтраков в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/postnoe_menu/' => 'Доставка постного меню в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/sousy/' => 'Доставка соусов в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/sushi_rolly/' => 'Доставка суши роллов в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/semifinished/' => 'Доставка полуфабрикатов в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/gril/' => 'Доставка блюд с гриля в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/wok_blyuda/' => 'Доставка блюд вок в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/pizza/' => 'Доставка пиццы в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/pitevaya_voda/' => 'Доставка питьевой воды в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/salaty/' => 'Доставка салатов в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/napitki/' => 'Доставка напитков в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/bizness_lunch/' => 'Доставка бизнес ланчей в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/raki/' => 'Доставка раков в Геленджике | EatOnline.ru',
        'https://gelendzhik.eatonline.ru/dishes/dostavka_obedov/' => 'Доставка обедов в Геленджике | EatOnline.ru',

        'https://tuapse.eatonline.ru/' => 'Доставка еды в Туапсе: быстрая и вкусная пицца, суши, бургеры с доставкой',
        'https://tuapse.eatonline.ru/dishes/bizness_lunch/' => 'Бизнес ланч в Туапсе: разнообразное меню и выгодные предложения с доставкой',
        'https://tuapse.eatonline.ru/dishes/sushi_rolly/' => 'Суши роллы в Туапсе: свежие ингредиенты и яркие вкусы с доставкой',
        'https://tuapse.eatonline.ru/dishes/salaty/' => 'Салаты в Туапсе: легкие и освежающие сочетания вкусов с доставкой',
        'https://tuapse.eatonline.ru/dishes/gril/' => 'Гриль в Туапсе: сочные мясные блюда на открытом огне с доставкой',
        'https://tuapse.eatonline.ru/dishes/vypechka/' => 'Выпечка в Туапсе: ароматные десерты и выпечка свежего приготовления с доставкой',
        'https://tuapse.eatonline.ru/dishes/fastfood/' => 'Фастфуд в Туапсе: быстрые и сытные блюда на любой вкус с доставкой',
        'https://tuapse.eatonline.ru/dishes/pizza/' => 'Пицца в Туапсе: идеальное сочетание теста, соусов и начинок с доставкой',
        'https://tuapse.eatonline.ru/dishes/sidedish/' => 'Гарниры в Туапсе: дополнение к основным блюдам для настоящего гурмана с доставкой',
        'https://tuapse.eatonline.ru/dishes/raki/' => 'Раки в Туапсе: деликатесы из морских глубин с доставкой',
        'https://tuapse.eatonline.ru/dishes/napitki/' => 'Напитки в Туапсе: прохладные и освежающие напитки любимых брендов с доставкой',
        'https://tuapse.eatonline.ru/dishes/sousy/' => 'Соусы в Туапсе: ароматные добавки к вашим любимым блюдам с доставкой',
        'https://tuapse.eatonline.ru/dishes/semifinished/' => 'Полуфабрикаты в Туапсе: удобные решения для быстрого приготовления с доставкой',
        'https://tuapse.eatonline.ru/dishes/breakfasts/' => 'Завтраки в Туапсе: энергичное начало дня с разнообразными вариантами меню с доставкой',
        'https://tuapse.eatonline.ru/dishes/shashlyk/' => 'Шашлык в Туапсе: ароматные мясные блюда с неповторимым вкусом с доставкой',
        'https://tuapse.eatonline.ru/dishes/deserty/' => 'Десерты в Туапсе: сладкие угощения для настоящих гурманов с доставкой',
        'https://tuapse.eatonline.ru/dishes/pasta/' => 'Паста в Туапсе: итальянские лакомства с разнообразными соусами с доставкой',
        'https://tuapse.eatonline.ru/dishes/dostavka_supov/' => 'Доставка супов в Туапсе: согревающие и насыщенные блюда на любой вкус с доставкой',
        'https://tuapse.eatonline.ru/dishes/postnoe_menu/' => 'Постное меню в Туапсе: легкие и вкусные блюда для здорового питания с доставкой',
        'https://tuapse.eatonline.ru/dishes/wok_blyuda/' => 'Wok блюда в Туапсе: восточные вкусы и ароматы с доставкой',
        'https://tuapse.eatonline.ru/dishes/dostavka_obedov/' => 'Доставка обедов в Туапсе: сытные и разнообразные комбинации блюд с доставкой',
        'https://tuapse.eatonline.ru/dishes/pitevaya_voda/' => 'Питьевая вода в Туапсе: свежесть и чистота в каждой бутылке с доставкой',
        'https://tuapse.eatonline.ru/dishes/snacks/' => 'Закуски в Туапсе: идеальное дополнение к вашему обеду или ужину с доставкой',

        'link' => 'title',
    ];

    /**
     * Описания для разделов блюд
     * @var string[]
     */
    private static $descriptionsForLinks = [
        'https://eatonline.ru/' => 'Онлайн заказ доставки еды в Анапе ? Широкий ассортимент блюд: суши, роллы, пицца, бургеры, пироги, шашлыки и многое другое!',
        'https://eatonline.ru/dishes/pasta/' => 'Заказывайте пасту онлайн в Анапе ? Вкусные и разнообразные виды пасты для истинных гурманов!',
        'https://eatonline.ru/dishes/dostavka_supov/' => 'Доставка супов в Анапе ? Вкусные и сытные супы в удобной упаковке для вашего комфорта!',
        'https://eatonline.ru/dishes/bizness_lunch/' => 'Бизнес-ланчи на вынос в Анапе ? Быстрая и вкусная еда для деловых встреч или обедов в офисе!',
        'https://eatonline.ru/dishes/pitevaya_voda/' => 'Закажите воду для вашего стола в Анапе ? Чистая и свежая вода для вашего здоровья и комфорта!',
        'https://eatonline.ru/dishes/napitki/' => 'Широкий выбор напитков для заказа в Анапе ? Газированные, безалкогольные и другие напитки для вашего удовольствия!',
        'https://eatonline.ru/dishes/salaty/' => 'Свежие и вкусные салаты на заказ в Анапе ? Разнообразные варианты для здорового и вкусного перекуса!',
        'https://eatonline.ru/dishes/breakfasts/' => 'Завтраки на заказ в Анапе ? Начните день сытным и вкусным завтраком без лишних хлопот!',
        'https://eatonline.ru/dishes/gril/' => 'Гриль-меню для тех, кто ценит вкус и аромат мяса в Анапе ? Мясные блюда с характерным вкусом жареного на открытом огне!',
        'https://eatonline.ru/dishes/wok_blyuda/' => 'Вок-блюда на заказ в Анапе ? Оригинальные и вкусные блюда, приготовленные по традиционным рецептам!',
        'https://eatonline.ru/dishes/semifinished/' => 'Полуфабрикаты для вашего удобства в Анапе ? Готовые к приготовлению продукты для быстрого и вкусного ужина!',
        'https://eatonline.ru/dishes/sousy/' => 'Разнообразные соусы для вашего удовольствия в Анапе ? Подчеркните вкус блюд разнообразными соусами по вашему выбору!',
        'https://eatonline.ru/dishes/raki/' => 'Самые вкусные раки на заказ в Анапе ? Насладитесь изысканным вкусом морской деликатеса!',
        'https://eatonline.ru/dishes/sushi_rolly/' => 'Заказать суши и роллы в Анапе онлайн ? Разнообразные предложения для любителей японской кухни!',
        'https://eatonline.ru/dishes/fastfood/' => 'Фаст-фуд на заказ в Анапе ? Горячие и аппетитные блюда для быстрого перекуса или перекуса в дорогу!',
        'https://eatonline.ru/dishes/shashlyk/' => 'Шашлыки на заказ в Анапе ? Сочные и ароматные шашлыки для настоящих ценителей мяса!',
        'https://eatonline.ru/dishes/dostavka_obedov/' => 'Доставка обедов в Анапе ? Полноценные и сытные обеды для вашего комфорта!',
        'https://eatonline.ru/dishes/pizza/' => 'Заказать пиццу в Анапе онлайн ? Изысканные и сочные пиццы с разнообразными начинками!',
        'https://eatonline.ru/dishes/vypechka/' => 'Выпечка на заказ в Анапе ? Ароматные и свежие выпечка для приятного утреннего завтрака или перекуса!',
        'https://eatonline.ru/dishes/deserty/' => 'Десерты для вашего удовольствия в Анапе ? Сладкие угощения для любителей десертов!',
        'https://eatonline.ru/dishes/sidedish/' => 'Гарниры на заказ в Анапе ? Разнообразные гарниры для сбалансированных обедов и ужинов!',
        'https://eatonline.ru/dishes/postnoe_menu/' => 'Постное меню на заказ в Анапе ? Вегетарианские и постные блюда для здорового питания!',
        'https://eatonline.ru/dishes/snacks/' => 'Закуски для компании или перекуса в Анапе ? Разнообразные закуски для вашего удовольствия!',

        'https://gelendzhik.eatonline.ru/' => 'Заказать доставку еды в Геленджике онлайн ?? Суши и роллы, пицца и бургеры, пироги, шашлыки и другая готовая еда.',
        'https://gelendzhik.eatonline.ru/dishes/pasta/' => 'Заказать доставку пасты в Геленджике онлайн ?? Суши и роллы, пицца и бургеры, пироги, шашлыки и другая готовая еда.',
        'https://gelendzhik.eatonline.ru/dishes/deserty/' => 'Заказать доставку десертов в Геленджике онлайн ?? Суши и роллы, пицца и бургеры, пироги, шашлыки и другая готовая еда.',
        'https://gelendzhik.eatonline.ru/dishes/shashlyk/' => 'Заказать шашлык в Геленджике онлайн ?? Суши и роллы, пицца и бургеры, пироги, шашлыки и другая готовая еда.',
        'https://gelendzhik.eatonline.ru/dishes/fastfood/' => 'Заказать фастфуд в Геленджике онлайн ?? Суши и роллы, пицца и бургеры, пироги, шашлыки и другая готовая еда.',
        'https://gelendzhik.eatonline.ru/dishes/vypechka/' => 'Заказать выпечку в Геленджике онлайн ?? Суши и роллы, пицца и бургеры, пироги, шашлыки и другая готовая еда.',
        'https://gelendzhik.eatonline.ru/dishes/snacks/' => 'Заказать закуски в Геленджике онлайн ?? Суши и роллы, пицца и бургеры, пироги, шашлыки и другая готовая еда.',
        'https://gelendzhik.eatonline.ru/dishes/dostavka_supov/' => 'Заказать доставку супов в Геленджике онлайн ?? Суши и роллы, пицца и бургеры, пироги, шашлыки и другая готовая еда.',
        'https://gelendzhik.eatonline.ru/dishes/sidedish/' => 'Заказать разнообразные гарниры онлайн в Геленджике. Выбирайте из пиццы, суши, бургеров, пирогов и шашлыков.',
        'https://gelendzhik.eatonline.ru/dishes/breakfasts/' => 'Насытные завтраки на заказ в Геленджике. Сделайте заказ онлайн и наслаждайтесь вкусом суши, роллов, пиццы и бургеров.',
        'https://gelendzhik.eatonline.ru/dishes/postnoe_menu/' => 'Постное меню для заказа в Геленджике. Разнообразие блюд суши, роллы, пицца, бургеры, пироги, шашлыки и другая готовая еда.',
        'https://gelendzhik.eatonline.ru/dishes/sousy/' => 'Разнообразные соусы для заказа в Геленджике онлайн. Выбирайте суши, роллы, пицца, бургеры и другие блюда.',
        'https://gelendzhik.eatonline.ru/dishes/sushi_rolly/' => 'Изысканные суши и роллы на заказ в Геленджике. Насладитесь разнообразием пиццы, бургеров и других блюд.',
        'https://gelendzhik.eatonline.ru/dishes/semifinished/' => 'Готовые полуфабрикаты для заказа в Геленджике. Приготовьте суши, роллы, пиццу, бургеры и другие блюда быстро и вкусно.',
        'https://gelendzhik.eatonline.ru/dishes/gril/' => 'Широкий выбор гриль-блюд на заказ в Геленджике. Попробуйте разные варианты пиццы, суши, бургеров и других угощений.',
        'https://gelendzhik.eatonline.ru/dishes/wok_blyuda/' => 'Вкусные вок-блюда на заказ в Геленджике. Полюбуйтесь ассортиментом суши, роллов, пиццы, бургеров и других лакомств.',
        'https://gelendzhik.eatonline.ru/dishes/pizza/' => 'Идеальная пицца на заказ в Геленджике. Освежите себя суши, роллами, бургерами и другой изысканной едой.',
        'https://gelendzhik.eatonline.ru/dishes/pitevaya_voda/' => 'Разнообразные напитки для заказа в Геленджике. Дополните ваш заказ суши, роллов, пиццы и бургеров вкусными напитками.',
        'https://gelendzhik.eatonline.ru/dishes/salaty/' => 'Свежие и сочные салаты на заказ в Геленджике. Разнообразие суши, роллов, пиццы, бургеров и других лакомств ждет вас.',
        'https://gelendzhik.eatonline.ru/dishes/napitki/' => 'Широкий выбор напитков для заказа в Геленджике. Насладитесь разнообразием суши, роллов, пиццы, бургеров и других блюд.',
        'https://gelendzhik.eatonline.ru/dishes/bizness_lunch/' => 'Бизнес-ланчи на заказ в Геленджике. Насытитесь суши, роллами, пиццей, бургерами, пирогами и другими лакомствами.',
        'https://gelendzhik.eatonline.ru/dishes/raki/' => 'Разнообразные раки для заказа в Геленджике. Попробуйте суши, роллы, пиццу, бургеры и другие блюда вместе с раками.',
        'https://gelendzhik.eatonline.ru/dishes/dostavka_obedov/' => 'Доставка обедов в Геленджике от 30 минут. Насладитесь различными блюдами суши, роллы, пицца, бургеры и другая готовая еда.',

        'https://tuapse.eatonline.ru/' => 'Онлайн заказ доставки еды в Туапсе: разнообразие блюд от суши и роллов до пирогов и шашлыков',
        'https://tuapse.eatonline.ru/dishes/bizness_lunch/' => 'Бизнес ланч с доставкой в Туапсе: быстрое и вкусное питание для успешного рабочего дня',
        'https://tuapse.eatonline.ru/dishes/sushi_rolly/' => 'Суши и роллы с доставкой в Туапсе: свежие и качественные японские деликатесы',
        'https://tuapse.eatonline.ru/dishes/salaty/' => 'Салаты с доставкой в Туапсе: легкие и вкусные опции для здорового ужина или обеда',
        'https://tuapse.eatonline.ru/dishes/gril/' => 'Гриль с доставкой в Туапсе: ароматные блюда с мясом и овощами, готовые к немедленному употреблению',
        'https://tuapse.eatonline.ru/dishes/vypechka/' => 'Выпечка с доставкой в Туапсе: свежие пироги, торты и другие сладости для сладкого перекуса',
        'https://tuapse.eatonline.ru/dishes/fastfood/' => 'Фастфуд с доставкой в Туапсе: быстрые и вкусные варианты для перекуса или перекуса на ходу',
        'https://tuapse.eatonline.ru/dishes/pizza/' => 'Пицца с доставкой в Туапсе: аппетитные и сочные итальянские пироги для любителей пиццы',
        'https://tuapse.eatonline.ru/dishes/sidedish/' => 'Гарниры с доставкой в Туапсе: разнообразные дополнения к основным блюдам для полного насыщения',
        'https://tuapse.eatonline.ru/dishes/raki/' => 'Раки с доставкой в Туапсе: свежие и вкусные морские деликатесы для ценителей морепродуктов',
        'https://tuapse.eatonline.ru/dishes/napitki/' => 'Напитки с доставкой в Туапсе: освежающие напитки для утоления жажды и наслаждения вкусом',
        'https://tuapse.eatonline.ru/dishes/sousy/' => 'Соусы с доставкой в Туапсе: разнообразные соусы для добавления вкуса и аромата к вашим блюдам',
        'https://tuapse.eatonline.ru/dishes/semifinished/' => 'Полуфабрикаты с доставкой в Туапсе: быстрые и удобные варианты для приготовления домашних блюд без лишних хлопот',
        'https://tuapse.eatonline.ru/dishes/breakfasts/' => 'Завтраки с доставкой в Туапсе: разнообразные и питательные завтраки для энергичного начала дня',
        'https://tuapse.eatonline.ru/dishes/shashlyk/' => 'Шашлык с доставкой в Туапсе: сочные и ароматные мясные блюда, готовые к употреблению',
        'https://tuapse.eatonline.ru/dishes/deserty/' => 'Десерты с доставкой в Туапсе: сладкие угощения для наслаждения после еды или в качестве угощения',
        'https://tuapse.eatonline.ru/dishes/pasta/' => 'Паста с доставкой в Туапсе: аппетитные и итальянские пасты, приготовленные с особым вниманием к деталям',
        'https://tuapse.eatonline.ru/dishes/dostavka_supov/' => 'Доставка супов в Туапсе: теплые и утоляющие супы для уюта и наслаждения вкусом домашней еды',
        'https://tuapse.eatonline.ru/dishes/postnoe_menu/' => 'Постное меню с доставкой в Туапсе: легкие и полезные блюда для тех, кто следит за питанием',
        'https://tuapse.eatonline.ru/dishes/wok_blyuda/' => 'Блюда вок с доставкой в Туапсе: азиатские блюда приготовленные по особым рецептам для настоящих гурманов',
        'https://tuapse.eatonline.ru/dishes/dostavka_obedov/' => 'Доставка обедов в Туапсе: полноценные обеды с разнообразными вариантами для утоления голода',
        'https://tuapse.eatonline.ru/dishes/pitevaya_voda/' => 'Питьевая вода с доставкой в Туапсе: чистая и освежающая вода для утоления жажды и поддержания здоровья',
        'https://tuapse.eatonline.ru/dishes/snacks/' => 'Закуски с доставкой в Туапсе: сытные и вкусные закуски для полноценных перекусов или угощения на вечеринках.',
    ];
}