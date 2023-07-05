<?php

/**
 * Инициализатор конфигурации
 */
CEnvironment::setConfiguration(
	[
	    // General
        'siteLink'                      => 'https://eatonline.ru/',

        // Debug Variables
        'UserDebug'                     => 1,
        'testPlace'                     => 348,
        'testDish'                      => 2328,

        // TinkoffMerchant
        'tinkoffTerminal'               => '1680158171009DEMO',
        'tinkoffTerminalKey'            => '8xapswsfwkr6uthno',

        // IBlocks
        'dishesIBlockID'                => 4, // Блюда, товары
        'restaurantIBlockID'            => 5, // Заведения
        'cuisineIBlockID'               => 8, // Кухни
        'tablesIBlockID'                => 10, // Столики
        'markersIBlockID'               => 11, // Маркеры
        'blacklistIBlockID'             => 12, // Черный список клиентов
        'pushClientsIBlockID'           => 13, // PUSH - клиенты
        'reviewsIBlockID'               => 15, // Отзывы

        'placePropertyID'               => 9, // ID свойства PLACE в корзине

        // HLBlocks
        'balanceHLBlockID'              => 1,
        'depositsHLBlockID'             => 2,

        // OrdersStatuses
        'accepted'                => 59, // Принят
        'waiting'                 => 60, // Ожидает выполнения
        'processing'              => 61, // Выполняется
        'ready'                   => 62, // Готов
        'canceled'                => 63, // Отменен
        'issued'                  => 64, // Выдан
        'dontIssued'              => 65, // Не выдан
        'delivered'               => 150, // Не выдан

        // Trimmed names of dishes categories
        'trimmedDishesCatNames' => [
            'Первые блюда' => 'Первые',
            'Вторые блюда' => 'Вторые',
            'Фаст-фуд' => 'Фаст-фуд',
            'Японская кухня' => 'Японская',
            'Пицца' => 'Пицца',
            'Шашлык, гриль' => 'Шашлык',
            'Салаты' => 'Салаты',
            'Выпечка' => 'Выпечка',
            'Десерты' => 'Десерты',
            'Напитки' => 'Напитки',
            'Питьевая вода' => 'Вода',
            'Вок блюда' => 'Вок',
        ],

        // CRM
        'desktopAdminTabs' => [
            0 => ['accepted'],
            1 => ['waiting', 'processing'],
            2 => ['ready'],
            3 => ['delivered']
        ],

        'desktopTabNames' => [
            'Принятые заказы',
            'Заказы в приготовлении',
            'Готовые заказы',
            'Доставляемые заказы',
        ],

        'mobileTabNames' => [
            'Принятые',
            'Готовятся',
            'Готовы',
            'Доставляются'
        ],
    ]
);

include_once 'eatonline_override.php';
