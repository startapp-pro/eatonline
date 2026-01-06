<?
$MESS["R52_PWA_OPTIONS_TAB_NAME"] = "Настройки модуля для сайта ";
$MESS["R52_PWA_INSTRUCTIONS_TAB_NAME"] = "Инструкция по настройке и установке";

$MESS["R52_PWA_OPTIONS_MAIN"] = "Основные настройки:";
$MESS["R52_PWA_OPTIONS_WEBMANIFEST_SETTINGS"] = "Настройки файла webmanifest:";
$MESS["R52_PWA_OPTIONS_ADDITIONAL_SETTINGS"] = "Дополнительные настройки:";

$MESS["R52_PWA_OPTIONS_SWITCH_ON"] = "Включить:";
$MESS["R52_PWA_OPTIONS_WM_S_NAME"] = "Имя веб-приложения:";
$MESS["R52_PWA_OPTIONS_WM_S_SHORT_NAME"] = "Сокращённое имя веб-приложения:";
$MESS["R52_PWA_OPTIONS_WM_S_DESCRIPTION"] = "Описание веб-приложения:";
$MESS["R52_PWA_OPTIONS_WM_S_ICON"] = "Иконка веб-приложения";
$MESS["R52_PWA_OPTIONS_WM_S_ICON_DESC"] = "Рекомендуемый тип файла - <b>512x512 png</b>";
$MESS["R52_PWA_OPTIONS_WM_S_THEME_COLOR"] = "Фирменный цвет:";
$MESS["R52_PWA_OPTIONS_WM_S_BACKGROUND_COLOR"] = "Цвет фона:";
$MESS["R52_PWA_OPTIONS_OFFLINE_PAGE"] = "Ссылка на страницу r52-offline.html:";

$MESS["R52_PWA_OPTIONS_EDIT"] = "открыть";
$MESS["R52_PWA_OPTIONS_INPUT_APPLY"]   = "Применить";
$MESS["R52_PWA_OPTIONS_INPUT_DEFAULT"] = "По умолчанию";
$MESS["R52_PWA_OPTIONS_UP"] = "Наверх";

$MESS["R52_PWA_OPTIONS_NAME_DEF"] = "Подробное имя сайта";
$MESS["R52_PWA_OPTIONS_SHORT_NAME_DEF"] = "Сокращенное имя сайта";
$MESS["R52_PWA_OPTIONS_DESC_DEF"] = "Описание сайта";

$MESS["R52_PWA_OPTIONS_THIS_IS_PX"] = "Значение в <b>px</b>";

$MESS["R52_PWA_INSTRUCTIONS_HTML"] = '
    <section class="r52-pwa-instructions"> 
        <nav class="r52-pwa-instructions__nav">
            <h2 id="toTop" class="r52-pwa-instructions__title r52-pwa-instructions__title--h2">Навигация по файлу:</h2>

            <h4 class="r52-pwa-instructions__title r52-pwa-instructions__title--h4">ЭТАП 1. НАСТРОЙКА МОДУЛЯ</h4>
            <p><a href="#instructions-1-1">1.1 ЗАПОЛНИТЕ ОБЛАСТЬ "НАСТРОЙКИ ФАЙЛА WEBMANIFEST"</a></p>
            <p><a href="#instructions-1-1-1">Имя веб-приложения</a></p>
            <p><a href="#instructions-1-1-2">Сокращённое имя веб-приложения</a></p>
            <p><a href="#instructions-1-1-3">Описание веб-приложения</a></p>
            <p><a href="#instructions-1-1-4">Иконка веб-приложения</a></p>
            <p><a href="#instructions-1-1-5">Фирменный цвет</a></p>
            <p><a href="#instructions-1-1-6">Цвет фона</a></p>
            <p><a href="#instructions-1-2">1.2 ОТРЕДАКТИРУЙТЕ ФАЙЛ R52-OFFLINE.HTML</a></p>
            <p><a href="#instructions-1-4">1.3 ВКЛЮЧИТЕ МОДУЛЬ, ПРИМЕНИТЕ НАСТРОЙКИ</a></p>
            
            <h4 class="r52-pwa-instructions__title r52-pwa-instructions__title--h4">ЭТАП 2. УСТАНОВКА PWA НА УСТРОЙСТВО</h4>
            <p><a href="#instructions-2-1">2.1 CHROME ТЕЛЕФОН</a></p><p><a href="#instructions-2-2">2.2 IOS ТЕЛЕФОН</a></p>
            <p><a href="#instructions-2-3">2.3 CHROME ПК</a></p><p><a href="#instructions-2-4">2.4 EDGE ПК</a></p>
            <p><a href="#instructions-2-5">2.5 ЯНДЕКС ПК</a></p>

            <h4 class="r52-pwa-instructions__title r52-pwa-instructions__title--h4"><a href="#instructions-3">3. Дополнительные возможности модуля</a></h4>
            <p><a href="#instructions-3-1">3.1 Компонент "Кнопка установки PWA"</a></p>

            <h4 class="r52-pwa-instructions__title r52-pwa-instructions__title--h4"><a href="#instructions-4">4. Технические требования</a></h4>
        </nav>
            
        <h2 class="r52-pwa-instructions__title r52-pwa-instructions__title--h2">Этап 1. Настройка модуля</h2>

        <h3 id="instructions-1-1" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">1.1 Заполните область "Настройки файла webmanifest"</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>На вкладке <b>"Настройки модуля"</b>, заполните область <b>"Настройки файла webmanifest"</b>. Webmanifest задаёт основные настройки вашего веб-приложения.</p>
            <ol>
                <li id="instructions-1-1-1">
                    <b>Имя веб-приложения:</b>
                    <p>Опция, задаёт имя вашего веб-приложения, отображается в момент установки веб-приложения</p>
                    <img src="/bitrix/images/r52.pwa/option-name.webp" alt="">
                </li>

                <li id="instructions-1-1-2">
                    <b>Сокращённое имя веб-приложения:</b>
                    <p>Опция, задаёт сокращённое имя вашего веб-приложения, отображается там, где не помещается полное имя веб-приложения</p>
                </li>
                <li id="instructions-1-1-3">
                    <b>Описание веб-приложения:</b>
                    <p>Опция, задаёт описание для вашего веб-приложения. В некоторых браузерах отображается в момент установки веб-приложения</p>
                </li>
                <li id="instructions-1-1-4">
                    <b>Иконка веб-приложения:</b>
                    <p>Опция, задаёт иконку для вашего веб-приложения</p>
                    
                    <img src="/bitrix/images/r52.pwa/option-icon.webp" alt="">
                    
                    <p>Для добавления иконки, нажмите кнопку с троеточием</p>
                    
                    <img src="/bitrix/images/r52.pwa/option-icon-1.webp" alt="">
                    
                    <p>Затем, вы можете выбрать иконку из структуры сайта (если она была загружена заранее)</p>
                    
                    <img src="/bitrix/images/r52.pwa/option-icon-2.webp" alt="">
                    
                    <p>Или загрузить иконку со своего пк. Для этого нажмите <br> <b>"Загрузить файл"</b>. Выберите раздел, в который будет загружена иконка (обычно папка upload в корне сайта)</p>
                    
                    <img src="/bitrix/images/r52.pwa/option-icon-3.webp" alt="">
                    
                    <p>Нажмите кнопку <b>"Choose File" (выберите файл)</b></p>
                    
                    <img src="/bitrix/images/r52.pwa/option-icon-4.webp" alt="">
                    
                    <p>В открывшемся менеджере файлов, выберите иконку.<br>Нажмите <b>"Открыть"</b></p>
                    
                    <img src="/bitrix/images/r52.pwa/option-icon-5.webp" alt="">
                    
                    <p>Нажмите <b>"Загрузить"</b></p>
                    
                    <img src="/bitrix/images/r52.pwa/option-icon-6.webp" alt="">
                </li>
                <li id="instructions-1-1-5">
                    <b>Фирменный цвет:</b>
                    <p>Опция, задаёт цвет верхней панели браузера</p>
                    
                    <img src="/bitrix/images/r52.pwa/option-theme-color.webp" alt="">
                </li>
                <li id="instructions-1-1-6">
                    <b>Цвет фона:</b>
                    <p>Опция, задаёт цвет фона экрана загрузки веб-приложения, в момент запуска веб-приложения на устройстве пользователя</p>
                    
                    <img src="/bitrix/images/r52.pwa/option-bg-color.webp" alt="">
                </li>
            </ol>
        </div>
        
        <h3 id="instructions-1-2" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">1.2 Отредактируйте файл r52-offline.html</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>В файле <b>r52-offline.html</b> хранится контактная информация, которая отображается, когда пользователь пытается зайти на<br>ваш ресурс без интернета</p>
            <p>Для редактирования страницы <b>r52-offline.html</b>, в административной части перейдите по пути <b>Контент/Структура сайта/Файлы и папки/</b>, затем найдите файл <b>r52-offline.html</b></p>

            <p>Отредактируйте файл в соответствие со своими потребностями</p>

            <img src="/bitrix/images/r52.pwa/offline-2.webp" alt="">

            <p>После редактирования, не забудьте <b>Сохранить</b> файл</p>

            <img src="/bitrix/images/r52.pwa/offline-3.webp" alt="">
        </div>
                
        <h3 id="instructions-1-4" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">1.3 Включите модуль, примените настройки</h3>
        <div class="r52-pwa-instructions__text-flow">
            <img src="/bitrix/images/r52.pwa/set-on-apply.webp" alt="">
        </div>
        
        <h2 class="r52-pwa-instructions__title r52-pwa-instructions__title--h2">Этап 2. Установка PWA на устройство</h2>
        
        <h3 id="instructions-2-1" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">2.1 Chrome телефон</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>Из публичной части сайта запустите установку через настройки браузера, как показано на изображении ниже</p>

            <img src="/bitrix/images/r52.pwa/install-chrome-1.webp" alt="">

            <p>После, появится диалоговое окно, нажмите <b>Установить</b></p>

            <img src="/bitrix/images/r52.pwa/install-chrome-2.webp" alt="">

            <p>Веб-приложение установлено!) Запустите приложение с домашнего экрана устройства.</p>
        </div>
        
        <h3 id="instructions-2-2" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">2.2 IOS телефон</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>1. В списке «Мои команды» в приложении «Быстрые команды» на устройстве iOS или iPadOS коснитесь на быстрой команде, чтобы открыть ее, затем коснитесь, чтобы открыть экран «Подробнее».</p>
            <p>2. Коснитесь «Добавить на экран "Домой"».</p>
            <p>3. Коснитесь «Добавить». Быстрая команда будет добавлена на экран «Домой».</p>
            <p><a href="https://support.apple.com/ru-ru/guide/shortcuts/apd735880972/ios" target="_blank" rel="noopener noreferrer">Подробное описание установки на ios</a></p>
        </div>
        
        <h3 id="instructions-2-3" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">2.3 Chrome ПК</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>Из публичной части сайта запустите установку веб-приложения, через кнопку установки в адресной строке, справа.</p>

            <img src="/bitrix/images/r52.pwa/install-chrome-pc-1.webp" alt="">

            <p>Или запустите установку через настройки браузера, как<br>показано на изображении ниже</p>

            <img src="/bitrix/images/r52.pwa/install-chrome-pc-2.webp" alt="">

            <p>После, появится диалоговое окно, нажмите <b>"Установить"</b></p>

            <img src="/bitrix/images/r52.pwa/install-chrome-pc-3.webp" alt="">

            <p>Веб-приложение установлено!) Запустите приложение<br>на рабочем столе устройства.</p>
        </div>
        
        <h3 id="instructions-2-4" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">2.4 Edge ПК</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>Из публичной части сайта запустите установку веб-приложения, через кнопку установки в адресной строке, справа.</p>

            <img src="/bitrix/images/r52.pwa/install-edge-pc-1.webp" alt="">

            <p>Или запустите установку через настройки браузера, как показано на изображении ниже</p>

            <img src="/bitrix/images/r52.pwa/install-edge-pc-2.webp" alt="">

            <p>После, появится диалоговое окно, нажмите <b>"Установить"</b></p>

            <img src="/bitrix/images/r52.pwa/install-edge-pc-3.webp" alt="">

            <p>Веб-приложение установлено!) Запустите приложение на рабочем столе устройства.</p>
        </div>
        
        <h3 id="instructions-2-5" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">2.5 Яндекс ПК</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>Из публичной части сайта запустите установку веб-приложения, через кнопку установки в адресной строке, справа</p>

            <img src="/bitrix/images/r52.pwa/install-yandex-pc-1.webp" alt="">

            <p>После, появится диалоговое окно, выберите тип запуска веб-приложения</p>

            <img src="/bitrix/images/r52.pwa/install-yandex-pc-2.webp" alt="">

            <p>Веб-приложение установлено!) Запустите приложение на рабочем столе устройства.</p>
        </div>
        
        <h2 id="instructions-3" class="r52-pwa-instructions__title r52-pwa-instructions__title--h2">3. Дополнительные возможности модуля</h2>
        <div class="r52-pwa-instructions__text-flow">
            <p>Вместе с модулем в комплекте устанавливаются несколько компонентов. Компонент <b>"Кнопка установки PWA"</b> и компонент <b>"Блок подписки пользователя"</b></p>

            <p>Для размещения компонента на странице сайта:</p>
            <ol>
                <li>Залогиньтесь как администратор</li>
                <li>Перейдите на страницу на которой необходимо разместить компонент</li>
                <li>
                    На панели администрирования нажмите <b>Изменить страницу</b>
                    <img src="/bitrix/images/r52.pwa/edit-page.webp" alt="">
                </li>
                <li>
                    В окне редактирования страницы, раскройте окно с компонентами, если оно не раскрыто
                    <img src="/bitrix/images/r52.pwa/open-components.webp" alt="">
                    <img src="/bitrix/images/r52.pwa/opened-components.webp" alt="">
                </li>
                <li>
                    Нажмите на <b>R52 PWA-компоненты</b>
                    <img src="/bitrix/images/r52.pwa/r52-pwa-components.webp" alt="">
                </li>
                <li>
                    Выберите необходимый компонент
                    <img src="/bitrix/images/r52.pwa/r52-pwa-components-choose-one.webp" alt="">
                </li>
                <li>
                    Сохраните изменения
                    <img src="/bitrix/images/r52.pwa/edit-page-save-page.webp" alt="">
                </li>
            </ol>
        </div>

        <h3 id="instructions-3-1" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">3.1 Компонент "Кнопка установки PWA"</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>Компонент добавляет на страницу сайта кнопку, установить как PWA</p>
            <img src="/bitrix/images/r52.pwa/r52-install-btn.webp" alt="">
            <p>Когда пользователь нажимает кнопку, запускается процесс установки сайта как PWA</p>
        </div>

        <h3 id="instructions-4" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">4. Технические требования</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>Работает только на сайтах с https <br> <a href="https://developer.mozilla.org/ru/docs/Web/Manifest#%D0%BF%D0%BE%D0%B4%D0%B4%D0%B5%D1%80%D0%B6%D0%BA%D0%B0_%D0%B1%D1%80%D0%B0%D1%83%D0%B7%D0%B5%D1%80%D0%B0%D0%BC%D0%B8" target="_blank" rel="noopener noreferrer">Ознакомьтесь с поддержкой pwa браузерами</a></p>
        </div>
    </section>';
?>