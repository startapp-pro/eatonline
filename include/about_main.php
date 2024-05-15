<?
/**
 * @var $APPLICATION
 */
$cityCode = "";
$domains = explode(".", $_SERVER["SERVER_NAME"]);
if (count($domains) > 2) {
	$cityCode = $domains[0];
}?><div class="seo-block">
    <?if ($cityCode == "sochi") {?>
        <h1>Единая служба заказа и доставки еды в Сочи</h1>
        <p>Быстрый темп современной жизни не оставляет времени на полноценные приемы пищи. Больше не нужно отказываться от вкусного удовольствия, ведь теперь сервис заказа и доставки еды EATonline.ru - это Ваш главный помощник в борьбе с голодом!
        В любом месте - на работе, дома, в гостях - Вы всегда можете сделать заказ бесплатной доставки вкусной еды из лучших <a href="/places/">заведений</a> Сочи.
        Намечается милый вечер вдвоем? Необходимо быстро перекусить на ходу? Большая компания друзей уже на пороге? Больше не нужно тратить время на приготовление еды! Оформите заказ на доставку на сайте EATonline.ru, через приложение в <a href="https://itunes.apple.com/us/app/eatonine/id982213880" target="_blank">AppStore</a> / <a href="https://play.google.com/store/apps/details?id=biz.ibschool.eatonl" target="_blank">PlayMarket</a> или по бесплатному номеру <a href="tel:88002009113">8 (800) 200 911 3</a>, и курьер с горячей и ароматной едой высшего качества не заставит себя ждать!
        Теперь самые известные <a href="/cafe">кафе</a> и <a href="/restaurant">рестораны</a> Сочи собраны в одной системе - находите свои любимые заведения или каждый день выбирайте для заказа что-то новое! Возможность бесплатной доставки блюд на дом - прекрасный бонус к вкуснейшим и аппетитным кулинарным изыскам!
        Команда EATonline.ru сделала навигацию по сайту максимально удобной - разделы <a href="/places/">"Заведения"</a> и "Блюда" и система поиска помогают не затеряться в таком разнообразии.
        Кроме того, Вы можете всегда следить за новостями, акциями и особыми предложениями кафе и ресторанов Сочи в разделе "Афиша" в приложении и мобильной версии сайта.

        </p>
        <h2><b>Доставка еды Краснодар — средние расценки в городе</b></h2>
        <p>
            <b>Стоимость доставки:</b> 0 руб.<br>
            <b>Доставка пиццы — минимальная цена:</b> от 400 руб.<br>
            <b>Доставка суши и роллов:</b> от 450 до 6000 руб.<br>
            <b>Срок доставки:</b> от 20 минут до 2,5 часов
        </p>
    <?} elseif ($cityCode == "krasnodar") {?>
        <h1>Единая служба заказа и доставки еды в Краснодаре</h1>
        <p>Проголодались? Сил стоять у плиты совсем не осталось? Для жителей Краснодара это больше не проблема, ведь служба заказа и бесплатной доставки готовой еды EATonline.ru собрала в одном месте лучшие предложения <a href="/cafe">кафе</a> и <a href="/restaurant">ресторанов</a> города. Теперь вкусная и ароматная еда - всего в паре кликов от Вас!
        Оригинальная система агрегатора EATonline.ru делает жизнь в большом городе проще, позволяя не отвлекаться на готовку или поход в кафе. Зачем тратить драгоценное время? Можно легко и быстро оформить заказ на доставку вкусной готовой еды на дом по бесплатному номеру <a href="tel:88002009113">8 (800) 200 911 3</a>, на сайте службы EATonline.ru или в мобильном приложении <a href="https://play.google.com/store/apps/details?id=biz.ibschool.eatonl" target="_blank">PlayMarket</a>/<a href="https://itunes.apple.com/us/app/eatonine/id982213880" target="_blank">AppStore</a>.
        Кроме всего, с EATonline.ru Вы всегда остаетесь в курсе свежих акций, вкусных предложений и интересных новостей от лучших <a href="/places/">заведений</a> Краснодара: следите за обновлениями в разделе "Афиша" в нашем приложении и мобильной версии сайта.

        Служба заказа и бесплатной доставки готовой еды на дом или в офис в Краснодаре - то еще один шаг на пути к по-настоящему комфортной жизни!
        </p>
        <h2><b>Доставка еды Краснодар — средние расценки в городе</b></h2>
        <p>
            <b>Стоимость доставки:</b> 0 руб.<br>
            <b>Доставка пиццы — минимальная цена:</b> от 300 руб.<br>
            <b>Доставка суши и роллов:</b> от 330 до 6000 руб.<br>
            <b>Срок доставки:</b> от 20 минут до 2,5 часов
        </p>
    <? } elseif ($cityCode == "anapa") {?>
        <? if (strpos($_SERVER['REQUEST_URI'], '/rolly')): ?>
            <h1>Доставка роллов в Анапе</h1>
            <p>Хотите заказать роллы в Анапе с доставкой на дом или в офис? Для этого существует наш сервис EATonline.ru, где собраны лучшие предложения от суши-баров и ресторанов города.</p>
            <h2><b>Чего изволите и куда пожелаете?</b></h2>
            <p>Спонтанное желание отведать популярнейшее блюдо японской кухни может возникнуть дома, на дружеской вечеринке и даже перед ланчем на работе. Набирая в поисковике «доставка роллы Анапа», вы попали на наш сайт, а это значит, что вам привезут еду по любому указанному адресу.<br>
            Более того, вам не нужно искать и сравнивать услуги разных заведений. Все они собраны на нашем сервисе, а меню непременно удовлетворит все ваши пожелания. Вы можете заказать:
                <li>знаменитую Филадельфию с копченым лососем, сливочным сыром и огурцом;</li>
                <li>не менее популярную Калифорнию с начинкой из краба, огурца и авокадо;</li>
                <li>хосомаки с креветкой, мидиями, чукой, лососем, крабами, угрем.</li>
            <p>Весь перечень разновидностей аппетитного японского блюда ждет вас в нашем каталоге. Закажите, оцените качество сервиса и еды, а когда снова захотите заказать роллы в Анапе, то непременно вернетесь на наш сайт. Для удобства рекомендуем скачать приложение.</p>
        <? elseif (strpos($_SERVER['REQUEST_URI'], '/shawarma')): ?>
            <h1>Доставка шаурмы в Анапе</h1>
            <p>Если вы уже пришли домой, но забыли купить по дороге любимое блюдо, к вашим услугам доставка шаурмы в Анапе. Мы предлагаем меню лучших кафе и фастфудов города. Выбирайте ближайшее заведение, заказывайте и не успеете оглянуться, как позвонит курьер.</p>
            <h2><b>Доставка шаурмы на дом и в офис</b></h2>
            <p>Называть блюдо можно по-разному, шаурма или шаверма — смысл от этого не меняется. В лаваш завернуты обжаренное на вертеле сочное мясо, хрустящая капуста, свежий огурец, душистый лук. Потрясающий вкус шавермы подчеркивают восточные специи и чесночный соус.
            Хотите сытно перекусить дома или на работе? Самое время заказать шаурму! Анапа — большой город, и мы приготовили для вас лучшие предложения из заведений в разных районах.<br>
            Это не только вкусно, но и:
                <li>сытно;</li>
                <li>удобно;</li>
                <li>недорого;</li>
                <li>аппетитно и в горячем, и в холодном виде.</li>
            <p>Приготовленную по всем правилам шаверму диетологи считают полезным блюдом благодаря сбалансированному сочетанию ингредиентов и щадящей термической обработке.<br>
                А еще это блюдо универсально, его обожают и взрослые, и дети. Доставка шаурмы в Анапе экономит время на походы к точкам продажи и на сравнение предложений из разных заведений. Заказывайте и наслаждайтесь свежеприготовленной шавермой, ведь для этого аппетитного блюда не надо искать особого повода.
            </p>
        <? elseif (strpos($_SERVER['REQUEST_URI'], '/sushi_bars')): ?>
        <?
            $APPLICATION->SetPageProperty("description", sprintf('Заказать еду в суши-барах города %s и Краснодарском крае с доставкой? Лучшие предложения Краснодарского края на eatonline.ru. Только вкусные и свежие блюда по доступным ценам',
                CCity::getInstance()->getCurrentCityName()
            ));
        ?>
            <h1>Доставка суши в Анапе</h1>
            <p>Хотите вкусно и сытно перекусить, но нет времени на готовку? Закажите суши в Анапе на сайте EATonline.ru. Мы предлагаем меню из лучших суши-баров и ресторанов города по самым доступным ценам.</p>
            <h2><b>Доставка суши на дом и в офис</b></h2>
            <p>Причина популярности деликатесного блюда вполне объяснима. Это гармоничное сочетание риса, разнообразных морепродуктов и овощей, низкая калорийность и красивая подача. Не только изысканный вкус, но и сам процесс дегустации суши приносит бесконечное удовольствие.</p>
            <p>Чтобы не тратить время на поиски ингредиентов и готовку, существует быстрая доставка суши. Анапа — большой город, а на нашем сайте вас ждет удобный и выгодный сервис:</p>
            <ul>
                <li>множество предложений от Sole Pizza, «ТОТО-суши», «Табара Гани» и других уважаемых заведений;</li>
                <li>солидный ассортимент: суши с креветками, угрем, лососем, тунцом, крабом и другими ингредиентами;</li>
                <li>актуальные цены и спецпредложения;</li>
                <li>доставка на дом и в офис;</li>
                <li>оплата наличными и картой.</li>
            </ul>
            <p>Разыгрался аппетит? Самое время заказать суши в Анапе, насладиться им в гордом одиночестве или в компании друзей. Выбирая наш сервис, вы экономите время на сравнение предложений по доставке качественной готовой еды.</p>
        <? elseif (strpos($_SERVER['REQUEST_URI'], '/pizza')): ?>
            <h1>Заказать пиццу в Анапе</h1>
            <p>Как вам Цезарь, Пеперони, Баварская пицца или 4 сыра? Если не пробовали, попробуйте непременно — так же, как другие виды самого популярного итальянского блюда. Ведь нет ничего проще, чем заказать пиццу в Анапе на сайте EATonline.ru. Перед вами самые соблазнительные предложения от лучших кафе и пиццерий города, выбирайте все, что понравится, и наслаждайтесь!</p>
            <h2><b>Доставка пиццы на дом и в офис</b></h2>
            <p>Лепешка с начинкой начинала свою историю как пища бедняков. Благодаря высокопоставленным лицам, таким как королева Италии Маргарита Савойская, пицца стала популярнейшим блюдом во всем мире.</p>
            <p>В наши дни роль пиццы бесценна. Она незаменима там, где надо вкусно и сытно накормить большую семью, компанию друзей или коллег. Ходить никуда не надо! Ведь существует доставка пиццы, Анапа предлагает множество вариантов подобной услуги. Ваш заказ привезут так быстро, что проголодаться не успеете.</p>
            <p>Обязательно попробуйте:</p>
            <ul>
                <li>несравненную Маргариту;</li>
                <li>Неаполитано и Баварскую;</li>
                <li>Болоньезе, Барбекю, Мясной Комбо;</li>
                <li>пиццу с морепродуктами, а также Кесадилью куриную и сырную.</li>
            </ul>
            <p>Конечно, итальянское блюдо можно приготовить самостоятельно. Но позвольте себе отдохнуть от готовки и заказать пиццу в Анапе от поваров-пиццайоло лучших в городе пиццерий и кафе. Выбирайте и заказывайте на сайте EATonline.ru.</p>
        <? elseif (strpos($_SERVER['REQUEST_URI'], '/shashlyk')): ?>
            <h1>Доставка шашлыка в Анапе</h1>
            <p>Что может быть лучше сочного ароматного шашлыка, особенно в компании лучших друзей? Приготовленное на огне мясо имеет неповторимый вкус и аромат — сочное, нежное, с дымком. Но возиться с мангалом хлопотно и долго, а время есть не всегда. Гораздо проще заказать шашлык в Анапе, выбрав себе вариант по вкусу. Мы предлагаем меню лучших кафе и ресторанов города с указанием цены и условий доставки.</p>
            <h2><b>Шашлык, овощи, запеченная на углях картошка</b></h2>
            <p>Закажите доставку шашлыков в Анапе, и через вскоре вы получите горячее вкусное блюдо. Но запеченное на углях мясо — это не обязательно свинина или курятина на шампуре. Рестораны и кафе города предлагают широчайший выбор вариантов.<br>
                Непременно попробуйте:
                <li>свиные и бараньи антрекоты;</li>
                <li>румяную сочную курочку гриль;</li>
                <li>люля куриные;</li>
                <li>запеченную на углях форель и семгу;</li>
                <li>рассыпчатую картошку с дымком;</li>
                <li>элитные стейки из мраморной говядины, запеченные на решетке;</li>
                <li>овощи, грибы гриль и многое другое.</li>
            <p>На нашем сайте есть варианты на любой вкус и кошелек. Воспользовавшись услугой доставки, вы оцените, как удобно заказать шашлык в Анапе. Не нужно просматривать десятки сайтов в поисках лучшего варианта — мы сделали это за вас!</p>
        <? else: ?>
            <h2 style="text-decoration: none; font-size: 16px"><b>Доставка еды в Анапе. О проекте.</b></h2>
            <h4>Суть проекта:</h4>
            <p>Добро пожаловать в наш агрегатор доставки из лучших ресторанов! Мы создали это удивительное пространство,
                чтобы вы могли насладиться изысканными блюдами прямо у себя дома. Нашей целью является объединение
                разнообразных кулинарных предложений в одном месте, чтобы каждый наш клиент мог найти идеальную опцию
                для своего вкуса.
            </p>
            <h4>Что можно заказать:</h4>
            <p>
                У нас вы найдете бесконечное разнообразие блюд – от классических изысков до экзотических деликатесов.
                Поджаристая пицца, свежие салаты с органическими ингредиентами, суши и роллы, аппетитные бургеры, и это
                далеко не всё! Независимо от вашего предпочтения, у нас есть именно то, что удовлетворит ваш аппетит.

            </p>
            <h4>Как это работает:</h4>
            <p>
                Заказывать у нас – легко! Вам потребуется всего несколько простых шагов: просмотрите меню разнообразных
                ресторанов, выберите блюда, которые вас заинтересовали, добавьте их в корзину, укажите адрес доставки, и
                вот – ваш заказ готов к отправке! Наша команда надежных курьеров оперативно доставит вам ваш выбор,
                чтобы вы могли наслаждаться блюдами в уютной обстановке своего дома.
            </p>
            <h4>Популярные блюда:</h4>
            <p>
                Среди наших клиентов особенно популярны паста "Карбонара" с ароматным беконом, роллы "Филадельфия" с
                нежным лососем, а также сочные стейки с гарниром на выбор. А доставка пиццы и суши - вообще в фаворе у
                наших клиентов! Каждый день мы наблюдаем, как наши клиенты выбирают эти и многие другие блюда, доверяя
                нам свои кулинарные настроения.

            </p>
            <p>Присоединяйтесь к нам и откройте для себя новый мир вкусов и удовольствий. Мы с гордостью предоставляем
                вам доступ к лучшим ресторанам города прямо на вашем столе!</p>
            <table>
                <tbody>
                <tr>
                    <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                    >&#128997; Стоимость доставки:
                    </td>
                    <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                    >
                        0 руб.
                    </td>
                </tr>
                <tr class="basic-table__row">
                    <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                    >&#128997; Доставка пиццы - минимальная цена заказа:
                    </td>
                    <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                    >
                        от 300 руб.
                    </td>
                </tr>
                <tr class="basic-table__row">
                    <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                    >&#128997; Доставка суши и роллов:
                    </td>
                    <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                    >
                        от 300 руб. до 6000 руб.
                    </td>
                </tr>
                <tr>
                    <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                    >&#128997; Срок доставки:
                    </td>
                    <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                    >
                        от 20 минут до 2,5 часов
                    </td>
                </tr>
                </tbody>
            </table>
        <? endif; ?>
    <? } elseif ($cityCode == "gelendzhik") {?>
        <h2>Единая служба заказа и доставки еды в Геленджике</h2>
        <p>Стоять с утра до вечера у плиты - это прошлый век! Служба заказа и доставки еды EATonline.ru уверенно занимает ведущие позиции в Геленджике и делает жизнь горожан комфортнее, ведь что может быть легче, чем заказать доставку горячей и вкусной еды на дом по бесплатному номеру <a href="tel:88002009113">8 (800) 200 911 3</a>, на официальном сайте или через приложения для <a href="https://play.google.com/store/apps/details?id=biz.ibschool.eatonl" target="_blank">Android</a>/<a href="https://itunes.apple.com/us/app/eatonine/id982213880" target="_blank">iOS</a>?
        Список <a href="/places/">заведений</a> Геленджика, меню которых представлено в нашем сервисе, постоянно пополняется, и за интересными новостями Вы можете следить на наших страницах в социальных сетях <a href="http://vk.com/eatonline" target="_blank">ВКонтакте</a>, <a href="https://www.facebook.com/eatonline.ru" target="_blank">Facebook</a> и <a href="http://instagram.com/eatonline.ru" target="_blank">Instagram</a>. Может, именно сегодня на сайте стали доступны для заказа блюда из меню Вашего любимого кафе? Проверьте!
        Внимательно изучите меню <a href="/cafe">кафе</a> и <a href="/restaurant">ресторанов</a> Геленджика или же сделайте спонтанный выбор и насладитесь оригинальным блюдом с быстрой доставкой на дом или в офис.
        И, конечно, не забывайте следить за обновлениями в разделе "Афиша" мобильной версии сайта и приложения, ведь там собраны свежие и горячие предложения и акции от заведений Геленджика.
        Служба заказа и доставки еды EATonline.ru - это отличный выбор для ланча на работе, ужина на дому или больших посиделок в любом другом месте. Почему бы не сделать заказ прямо сейчас?
        </p>
        <h2><b>Доставка еды Геленджик — средние расценки в городе</b></h2>
        <table>
            <tbody>
            <tr>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Стоимость доставки:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    0 руб.
                </td>
            </tr>
            <tr class="basic-table__row">
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Доставка пиццы - минимальная цена заказа:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 300 руб.
                </td>
            </tr>
            <tr class="basic-table__row">
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Доставка суши и роллов:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 300 руб. до 6000 руб.
                </td>
            </tr>
            <tr>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Срок доставки:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 20 минут до 2,5 часов
                </td>
            </tr>
            </tbody>
        </table>
    <? } elseif ($cityCode == "novorossiysk") {?>
        <h1>Единая служба заказа и доставки еды в Новороссийске</h1>
        <p>Новороссийск, встречай нового главного помощника в борьбе с голодом - службу заказа и бесплатной доставки еды на дом и в офис EATonline.ru!
        Объединяя в единую сеть меню и особые предложения самых популярных заведений города, EATonline.ru становится незаменимой службой для жителей Новороссийска. Сухие перекусы и длительное голодание больше не выход из ситуации, когда совсем нет времени готовить! Теперь можно просто сделать заказ на нашем сайте, в мобильном приложении для <a href="https://itunes.apple.com/us/app/eatonine/id982213880" target="_blank">iOS</a>/<a href="https://play.google.com/store/apps/details?id=biz.ibschool.eatonl" target="_blank">Android</a> или по бесплатному номеру <a href="tel:88002009113">8 (800) 200 911 3</a>, и курьеры доставят вкусную, ароматную и горячую еду Вам на дом или на рабочее место.
        Сайт EATonline.ru специально оборудован для максимального комфорта клиентов: Вы можете совершать поиск по блюдам и <a href="/places/">заведениям</a> или переходить в разделы, соответствующие Вашим сегодняшним вкусовым предпочтениям. А возможность бесплатной доставки еды прямиком на дом должна устранить все Ваши сомнения - сегодня выбор точно должен пасть на EATonline.ru!
        Не забывайте также следить за свежими акциями и интересными предложениями в разделе "Афиша" мобильной версии сайта и приложения. А интересные новости о <a href="/cafe">кафе</a> и <a href="/restaurant">ресторанах</a> Новороссийска всегда можно найти на официальных страницах Единой службы заказа и доставки еды в социальных сетях <a href="http://instagram.com/eatonline.ru" target="_blank">Instagram</a>, <a href="http://vk.com/eatonline" target="_blank">VKontakte</a> и <a href="https://www.facebook.com/eatonline.ru" target="_blank">Facebook</a>.
        Изучайте меню любимых заведений и скорее определяйтесь с заказом!
        </p>
        <h2><b>Доставка еды Новороссийск — средние расценки в городе</b></h2>
        <table>
            <tbody>
            <tr>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Стоимость доставки:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    0 руб.
                </td>
            </tr>
            <tr class="basic-table__row">
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Доставка пиццы - минимальная цена заказа:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 300 руб.
                </td>
            </tr>
            <tr class="basic-table__row">
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Доставка суши и роллов:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 300 руб. до 6000 руб.
                </td>
            </tr>
            <tr>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Срок доставки:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 20 минут до 2,5 часов
                </td>
            </tr>
            </tbody>
        </table>
    <? } elseif ($cityCode == "armavir") {?>
        <h1>Единая служба заказа и доставки готовой еды в Армавире</h1>
        <p>EATonline.ru - это настоящая новинка для Армавира, ведь только у нас вы можете найти лучшие предложения на доставку готовой еды на дом и в офис от популярных заведений города!
        Совершайте заказ на нашем сайте, по бесплатному номеру <a href="tel:88002009113">8 (800) 200 911 3</a> или в удобном приложении для <a href="https://itunes.apple.com/us/app/eatonine/id982213880" target="_blank">iOS</a>/<a href="https://play.google.com/store/apps/details?id=biz.ibschool.eatonl" target="_blank">Android</a> и наслаждайтесь своими любимыми блюдами из <a href="/cafe">кафе</a> и <a href="/restaurant">ресторанов</a> Армавира, даже не выходя из дома.
        Сервис доставки готовой еды EATonline.ru уверенно завоевывает сердца гурманов Армавира, занятых работников офисов и простых домоседов, потому что процесс оформления заказа у нас такой удобный! Воспользуйтесь поиском по блюдам и <a href="/places/">заведениям</a>, чтобы определиться с выбором заказа, наполняйте "корзину" и вкусная еда с доставкой на дом или на рабочее место будет всего в паре кликов от Вас.
        Не забывайте следить за обновлениями на наших официальных страницах в соц.сетях <a href="http://vk.com/eatonline" target="_blank">ВКонтакте</a>, <a href="https://www.facebook.com/eatonline.ru" target="_blank">Facebook</a> и <a href="http://instagram.com/eatonline.ru" target="_blank">Instagram</a>, а также проверять актуальные и аппетитные акции в разделе "Афиша" приложения и мобильной версии сайта.
        Зачем тратить время на готовку, если это дело можно предоставить опытным поварам кафе и ресторанов Армавира? Сделайте заказ на доставку готовой еды на дом или в офис и распоряжайтесь освободившимся временем так, как Вам этого действительно хочется.
        </p>
        <h2><b>Доставка еды Армавир — средние расценки в городе.</b></h2>
        <table>
            <tbody>
            <tr>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Стоимость доставки:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    0 руб.
                </td>
            </tr>
            <tr class="basic-table__row">
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Доставка пиццы - минимальная цена заказа:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 300 руб.
                </td>
            </tr>
            <tr class="basic-table__row">
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Доставка суши и роллов:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 300 руб. до 6000 руб.
                </td>
            </tr>
            <tr>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Срок доставки:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 20 минут до 2,5 часов
                </td>
            </tr>
            </tbody>
        </table>
    <? } elseif ($cityCode == "tuapse") {?>
        <h1 style="text-decoration: none; font-size: 14px">Самая быстрая служба доставки готовой еды в Туапсе!</h1>
        <h4>Суть проекта:</h4>
        <p>
            Добро пожаловать в мир удобной и быстрой доставки еды в Туапсе! Наш проект - это путь к вашим любимым блюдам
            из лучших ресторанов прямо к вам домой. Мы стремимся облегчить вам жизнь, предоставляя широкий выбор
            кулинарных удовольствий на вашем пороге.
        </p>
        <h4>Что можно заказать:</h4>
        <p>
            Мы гордимся разнообразием блюд, доступных для заказа. В нашем меню вы найдете идеальную пиццу, которая
            покорит ваш аппетит своими топингами и ароматом. А может быть, суши и роллы станут вашим выбором? Мы собрали
            лучшие предложения среди чебуреков и шаурмы, чтобы угодить всем гурманам.
        </p>

        <h4>Как это работает:</h4>
        <p>
            Заказывать у нас - это просто и удобно. Просто выберите блюда из нашего разнообразного меню, добавьте их в
            корзину и укажите адрес доставки. Наши опытные курьеры сделают всё, чтобы ваши блюда пришли к вам вовремя и
            в отличном состоянии. Мы гарантируем высокое качество и оперативность в каждом заказе.
        </p>
        <h4>Популярные блюда:</h4>
        <p>
            Наши клиенты часто выбирают пиццу с огромным ассортиментом начинок, суши и роллы с свежими ингредиентами, а
            также наши ароматные чебуреки и сочную шаурму. Эти блюда всегда на пике популярности, и мы гордимся
            предоставлением их вам.
        </p>
        <p>Присоединяйтесь к нам и наслаждайтесь лучшей доставкой еды в Туапсе! Мы созданы, чтобы удовлетворить ваши
            кулинарные желания, где бы вы ни находились.</p>
        <h2 style="text-decoration: none; font-size: 14px"><b>Доставка суши, роллов и пиццы в Туапсе - цены</b></h2>
        <table>
            <tbody>
            <tr>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Стоимость доставки:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    0 руб.
                </td>
            </tr>
            <tr class="basic-table__row">
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Доставка пиццы - минимальная цена заказа:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 300 руб.
                </td>
            </tr>
            <tr class="basic-table__row">
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Доставка суши и роллов:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 300 руб. до 6000 руб.
                </td>
            </tr>
            <tr>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Срок доставки:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 20 минут до 2,5 часов
                </td>
            </tr>
            </tbody>
        </table>
    <? } elseif ($cityCode == "temryuk") {?>
        <h1>Единая служба заказа и доставки еды в Темрюке</h1>
        <p><a href="/pizza">Пицца</a>...<a href="/rolly">Роллы</a>...<a href="/burgery">Бургеры</a>... Проголодались? Спешите заказать доставку еды из кафе и ресторанов Темрюка на EATonline.ru! Теперь лучшие предложения в Темрюке собраны в одном месте, и заказать любимые блюда на дом можно легко и быстро на сайте EATonline.ru, в мобильном приложении или по бесплатному номеру <a href="tel:88002009113">8-800-200-911-3</a>.
        Жителям Темрюка больше не нужно тратить драгоценное время на готовку каждый день. В любой экстренной голодной ситуации, спешите заказать доставку еды из кафе и ресторанов Темрюка на EATonline.ru! Не успели подготовиться к приходу гостей? Задержались на работе? Хочется порадовать близких вкусным ужином? Отличный повод заказать доставку еды на дом!
        Понятная и простая навигация по сайту делает процесс заказа доставки еды из кафе и ресторанов на дом еще проще! Загляните в разделы «Блюда» и «Заведения», чтобы изучить весь представленный на EATonline ассортимент, или просто воспользуйтесь окном поиска. Обо всех акциях и специальных предложениях вы всегда можете узнать на разделе «Афиша» в приложении для <a href="https://itunes.apple.com/us/app/eatonine/id982213880" target="_blank">iOS</a>/<a href="https://play.google.com/store/apps/details?id=biz.ibschool.eatonl" target="_blank">Android</a> или мобильной версии сайта, а также на наших страницах <a href="http://vk.com/eatonline" target="_blank">Вконтакте</a>, <a href="http://instagram.com/eatonline.ru" target="_blank">Instagram</a> и <a href="https://www.facebook.com/eatonline.ru" target="_blank">Facebook</a>.
        Почему бы не заказать доставку еды из любимых <a href="/cafe">кафе</a> и <a href="/restaurant">ресторанов</a> Темрюка на дом прямо сейчас?
        </p>
        <h2><b>Доставка еды Темрюк - стоимость</b></h2>
        <table>
            <tbody>
            <tr>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Стоимость доставки:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    0 руб.
                </td>
            </tr>
            <tr class="basic-table__row">
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Доставка пиццы - минимальная цена заказа:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 300 руб.
                </td>
            </tr>
            <tr class="basic-table__row">
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Доставка суши и роллов:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 300 руб. до 6000 руб.
                </td>
            </tr>
            <tr>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Срок доставки:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 20 минут до 2,5 часов
                </td>
            </tr>
            </tbody>
        </table>
    <? } elseif ($cityCode == "krymsk") {?>
        <h1>Единая служба заказа и доставки еды в Крымске. О проекте</h1>
        <h4>Суть проекта:</h4>
        <p>Добро пожаловать в нашу платформу для заказа еды из лучших ресторанов! Мы создали это уникальное
            пространство, чтобы вы могли насладиться изысканными блюдами у себя дома. Нашей целью является объединение
            разнообразных кулинарных предложений в одном месте, чтобы каждый наш клиент мог найти идеальное блюдо по
            своему вкусу.
        </p>
        <h4>Что можно заказать:</h4>
        <p>
            У нас вы найдете бесконечное разнообразие блюд – от классических деликатесов до экзотических кулинарных
            изысков. Поджаристая пицца, свежие салаты с использованием органических ингредиентов, суши и роллы,
            аппетитные бургеры и многое другое! Независимо от вашего вкуса, у нас есть именно то, что удовлетворит ваш
            аппетит.
        </p>
        <h4>Как это работает:</h4>
        <p>
            Заказать у нас легко и просто! Вам нужно выполнить всего несколько шагов: просмотреть меню различных
            ресторанов, выбрать блюда, которые вас заинтересовали, добавить их в корзину, указать адрес доставки, и ваш
            заказ готов к отправке! Наша команда надежных курьеров оперативно доставит вам ваш выбор, чтобы вы могли
            наслаждаться блюдами в уютной обстановке своего дома.
        </p>
        <h4>Популярные блюда:</h4>
        <p>
            Среди наших клиентов особенно популярны паста "Карбонара" с ароматным беконом, роллы "Филадельфия" с нежным
            лососем, а также сочные стейки с гарниром на выбор. А доставка пиццы и суши - вне конкуренции у наших
            клиентов! Каждый день мы видим, как наши клиенты выбирают эти и множество других блюд, доверяя нам свои
            кулинарные предпочтения.
        </p>
        <p>Присоединяйтесь к нам и откройте для себя новый мир вкусов и удовольствий. Мы с гордостью предоставляем вам
            доступ к лучшим ресторанам города прямо у вас дома!</p>
        <h2><b>Доставка еды Крымск - цены на пиццу и роллы</b></h2>
        <table>
            <tbody>
            <tr>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Стоимость доставки:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    0 руб.
                </td>
            </tr>
            <tr class="basic-table__row">
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Доставка пиццы - минимальная цена заказа:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 300 руб.
                </td>
            </tr>
            <tr class="basic-table__row">
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Доставка суши и роллов:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 300 руб. до 6000 руб.
                </td>
            </tr>
            <tr>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Срок доставки:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 20 минут до 2,5 часов
                </td>
            </tr>
            </tbody>
        </table>
    <? } elseif ($cityCode == "slavyansk") {?>
        <h1>Единая служба заказа и доставки еды в Славянске на Кубани</h1>
        <p>Голод подкрался незаметно? Совсем нет сил готовить? Доставка готовой еды от EATonline.ru добралась и в Славянск на Кубани! Больше не нужно часами стоять у плиты или тратить драгоценное время на походы по заведениям — EATonline все сделает за Вас!
        Славянск на Кубани идет в ногу со временем: заказать еду с доставкой из <a href="/cafe">кафе</a> и <a href="/restaurant">ресторанов</a> города теперь можно онлайн, через мобильное приложение на <a href="https://itunes.apple.com/us/app/eatonine/id982213880" target="_blank">iOS</a>/<a href="https://play.google.com/store/apps/details?id=biz.ibschool.eatonl" target="_blank">Android</a> или по бесплатному номеру <a href="tel:88002009113">8-800-200-911-3</a>. Изучите меню понравившегося места, определитесь с выбором на сегодня и предоставьте оставшиеся хлопоты службе доставки готовой еды EATonline.ru.
        Удобная навигация по сайту делает процесс заказа готовой еды еще приятнее! Найдите новые кафе и рестораны, используя раздел «Заведения», присмотрите что-то оригинальное, зайдя в меню «Блюда», и не забудьте проверить акции и специальные приложения на доставку готовой еды, заглянув в «Афишу» в приложении и с браузера мобильного. Кроме прочего, у нас действует поиск по блюдам и заведениям. Заказать еду с доставкой в Славянске на Кубани теперь проще простого!
        Информацию обо всех обновлениях, скидках и выгодных предложениях заведений Славянска на Кубани можно найти на наших страницах в социальных сетях <a href="http://vk.com/eatonline" target="_blank">ВКонтакте</a>, <a href="http://instagram.com/eatonline.ru" target="_blank">Instagram</a> и <a href="https://www.facebook.com/eatonline.ru" target="_blank">Facebook</a>. Подпишитесь и будьте всегда в курсе важных новостей!
        Не откладывайте удовольствие на потом - спешите заказать готовую еду с доставкой из кафе и ресторанов Славянска на Кубани уже сегодня!
        </p>
        <h2>Доставка еды Славянск на Кубани - средние цены</h2>
        <table>
            <tbody>
            <tr>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Стоимость доставки:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    0 руб.
                </td>
            </tr>
            <tr class="basic-table__row">
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Доставка пиццы - минимальная цена заказа:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 300 руб.
                </td>
            </tr>
            <tr class="basic-table__row">
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Доставка суши и роллов:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 300 руб. до 6000 руб.
                </td>
            </tr>
            <tr>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >&#128997; Срок доставки:
                </td>
                <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                >
                    от 20 минут до 2,5 часов
                </td>
            </tr>
            </tbody>
        </table>
    <? } else { ?>
        <? if (strpos($_SERVER['REQUEST_URI'], '/raki')): ?>
            <h1>Заказать раки в Анапе</h1>
            <p>Нет лучшей закуски к пиву, чем вареные раки. Это блюдо станет коронным на любом застолье. Заказать раки проще, чем ловить их или искать в магазинах, тем более что на сайте EATonline.ru представлены лучшие предложения от зарекомендовавших себя поставщиков.</p>
            <h2><b>Раки с доставкой на дом</b></h2>
            <p>Мясо раков — настоящий кладезь витаминов и минералов, среди которых такой важный для организма йод. Оно сытное и низкокалорийное, они полезно для всех, а особенно для детей, беременных женщин, спортсменов, пожилых людей.</p>
            <p>Вы в любой момент можете заказать раков, живых или вареных для приготовления самых разнообразных блюд:</p>
            <ul>
                <li>раковая уха и суп с коньяком;</li>
                <li>пироги и бутерброды;</li>
                <li>оливье и тартар;</li>
                <li>раки в белом вине;</li>
                <li>обжаренные в масле и т. д.</li>
            </ul>
            <p>Мясо вареных раков белое, нежное, но упругое, напоминающее креветочное, чуть сладковатое. Его часто едят соло, чтобы в полной мере прочувствовать отменный и вполне самодостаточный вкус. Заказать раков в проверенных заведений города вы можете с доставкой на удобное вам время, чтобы порадовать деликатесным блюдом себя, семью, друзей или гостей.</p>
        <? elseif (strpos($_SERVER['REQUEST_URI'], '/sushi_dostavka')): ?>
            <h1>Заказать суши с доставкой в Анапе</h1>
            <p>Суши — любимая всеми популярная еда, за которой необязательно ходить в кафе, ресторан или магазин. Очень удобно заказать суши с доставкой как самостоятельное блюдо или в дополнение к лапше-вок и роллам, чтобы в полной мере насладиться разнообразием японской кухни.</p>
            <h2><b>Доставка суши на дом и в офис</b></h2>
            <p>Морепродукты и рис — восхитительно вкусное, гармоничное и полезное сочетание. Все ингредиенты блюда низкокалорийные, но питательные, легко усваиваются, быстро дают чувство насыщения и не вредят фигуре. Не меньшее значение имеет эстетика еды, а в этом смысле суши нет конкурентов, они подаются очень красиво.</p>
            <p>Популярная услуга доставка суши — это отличная возможность порадовать себя или гостей различными видами традиционного японского блюда:</p>
            <ul>
                <li>с лососем, окунем, тунцом, угрем, креветкой, поджаренным на гриле мясом краба;</li>
                <li>суши сяке, унаги, чука и т. д.;</li>
                <li>с васаби, нори, авокадо, семенами кунжута и другими ингредиентами.</li>
            </ul>
            <p>
                Где бы ни застало вас желание отведать вкуснейшее блюдо, заказать суши можете домой и на работу, наслаждаться ими в компании или в гордом одиночестве.<br>
                Наш сервис создан для гурманов и поклонников экзотических блюд, для всех, кто любит вкусно и сытно поесть, у кого нет времени или желания готовить любимую еду. Внезапно нагрянули гости, намечаются дружеские посиделки или романтический вечер? Прекрасные поводы, чтобы заказать суши с доставкой прямо сейчас!
            </p>
        <? elseif (strpos($_SERVER['REQUEST_URI'], '/rolly')): ?>
                <h1>Заказать роллы с доставкой в Анапе</h1>
                <p>Заказать роллы с доставкой — значит сэкономить время на готовке и походе в офлайн-точки. Лучшие предложения от суши-баров и ресторанов ждут вас на сайте EATonline.ru.</p>
                <h2><b>Доставка роллов на дом и в офис</b></h2>
                <p>Роллы аппетитные и низкокалорийные, их готовят из самых разнообразных ингредиентов: морепродуктов, мяса, овощей, покрывают рисом и туго заворачивают в лист водорослей нори.<br>
                    Прекрасная возможность пообедать или поужинать любимым блюдом не выходя из дома или прямо на работе — это доставка роллов, причем самых популярных, таких как:
                </p>
                    <li>хосомаки с креветками, мидиями или огурцом;</li>
                    <li>знаменитые Калифорния и Филадельфия;</li>
                    <li>пикантные Гейша, Дракон, Аляска Грин;</li>
                    <li>постные и веган-роллы.</li>
                <p>Не нужно искать и сравнивать предложения из разных заведений, мы это уже сделали за вас. Поэтому заказать роллы с быстрой доставкой вы можете на самых выгодных условиях.<br>
                    Желаете перекусить на работе, ждете гостей или отдыхаете в гордом одиночестве? Блюда японской кухни уместны всегда и везде, они красиво смотрятся, их вкус великолепен, и вдвойне приятно, когда за ними не надо никуда ходить.
                </p>
        <? else: ?>
            <h2 style="text-decoration: none; font-size: 16px"><b>Доставка еды в Анапе. О проекте.</b></h2>
            <h4>Суть проекта:</h4>
            <p>Добро пожаловать в наш агрегатор доставки из лучших ресторанов! Мы создали это удивительное пространство,
                чтобы вы могли насладиться изысканными блюдами прямо у себя дома. Нашей целью является объединение
                разнообразных кулинарных предложений в одном месте, чтобы каждый наш клиент мог найти идеальную опцию
                для своего вкуса.
            </p>
            <h4>Что можно заказать:</h4>
            <p>
                У нас вы найдете бесконечное разнообразие блюд – от классических изысков до экзотических деликатесов.
                Поджаристая пицца, свежие салаты с органическими ингредиентами, суши и роллы, аппетитные бургеры, и это
                далеко не всё! Независимо от вашего предпочтения, у нас есть именно то, что удовлетворит ваш аппетит.
            </p>
            <h4>Как это работает:</h4>
            <p>
                Заказывать у нас – легко! Вам потребуется всего несколько простых шагов: просмотрите меню разнообразных
                ресторанов, выберите блюда, которые вас заинтересовали, добавьте их в корзину, укажите адрес доставки, и
                вот – ваш заказ готов к отправке! Наша команда надежных курьеров оперативно доставит вам ваш выбор,
                чтобы вы могли наслаждаться блюдами в уютной обстановке своего дома.
            </p>
            <h4>Популярные блюда:</h4>
            <p>
                Среди наших клиентов особенно популярны паста "Карбонара" с ароматным беконом, роллы "Филадельфия" с
                нежным лососем, а также сочные стейки с гарниром на выбор. А доставка пиццы и суши - вообще в фаворе у
                наших клиентов! Каждый день мы наблюдаем, как наши клиенты выбирают эти и многие другие блюда, доверяя
                нам свои кулинарные настроения.
            </p>
            <p>Присоединяйтесь к нам и откройте для себя новый мир вкусов и удовольствий. Мы с гордостью предоставляем
                вам доступ к лучшим ресторанам города прямо на вашем столе!</p>
            <table>
                <tbody>
                <tr>
                    <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                    >&#128997; Стоимость доставки:
                    </td>
                    <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                    >
                        0 руб.
                    </td>
                </tr>
                <tr class="basic-table__row">
                    <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                    >&#128997; Доставка пиццы - минимальная цена заказа:
                    </td>
                    <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                    >
                        от 300 руб.
                    </td>
                </tr>
                <tr class="basic-table__row">
                    <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                    >&#128997; Доставка суши и роллов:
                    </td>
                    <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                    >
                        от 300 руб. до 6000 руб.
                    </td>
                </tr>
                <tr>
                    <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                    >&#128997; Срок доставки:
                    </td>
                    <td class="padding-vert-medium padding-vert-mobile-small padding-right-large border-top-colorMinorGrayLighten text-size-4 text-nowrap"
                    >
                        от 20 минут до 2,5 часов
                    </td>
                </tr>
                </tbody>
            </table>
        <? endif; ?>
    <? } ?>
    <?
        $placeTypes = [
            'sushi_bars' => 'суши-барах',
            'cafe' => 'кафе',
            'pizzerias' => 'пиццериях',
            'restaurant' => 'ресторанах'
        ];
        foreach ($placeTypes as $placeTypeCode => $placeType) {
            if (strpos($_SERVER['REQUEST_URI'], $placeTypeCode)) {
                $APPLICATION->SetPageProperty("description", sprintf('Заказать еду в %s города %s и Краснодарском крае с доставкой? Лучшие предложения Краснодарского края на eatonline.ru. Только вкусные и свежие блюда по доступным ценам',
                    $placeType,
                    CCity::getInstance()->getCurrentCityName()
                ));
            }
        }
    ?>
</div>
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [
            {
                "@type": "Question",
                "name": "Доставка еды - цены и условия",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "&lt;table&gt;&lt;tbody&gt;&lt;tr&gt;&lt;td&gt;&lt;strong&gt;? Стоимость доставки::&lt;/strong&gt;&lt;/td&gt;&lt;td&gt;от 0 до 300 ?&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;td&gt;&lt;strong&gt;? Доставка пиццы - минимальная цена заказа::&lt;/strong&gt;&lt;/td&gt;&lt;td&gt;от 300 руб.&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;td&gt;&lt;strong&gt;? Доставка суши и роллов:&lt;/strong&gt;&lt;/td&gt;&lt;td&gt;от 300 руб. до 6000 руб.&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;td&gt;&lt;strong&gt;? Срок доставки:&lt;/strong&gt;&lt;/td&gt;&lt;td&gt;	от 20 минут до 2,5 часов&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;td&gt;&lt;strong&gt;"
                }
            },
            {
                "@type": "Question",
                "name": "Как оформить доставку еды домой?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Вы можете оформить доставку еды домой несколькими способами. Первый способ - воспользоваться приложением доставки еды на своем смартфоне. Скачайте приложение, выберите ресторан или кафе, меню и блюда, которые вас интересуют, и оформите заказ. Второй способ - сделать заказ через веб-сайт выбранного ресторана или доставки еды."
                }
            },
            {
                "@type": "Question",
                "name": "Как в МФК Деньги сразу узнать долг по текущему займу",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Вы можете узнать статус вашего заказа онлайн. Если вы оформили заказ через приложение или веб-сайт Eatonline.ru, вы можете отслеживать его статус в вашем личном кабинете. Там будет информация о том, когда заказ был принят, в какой стадии находится и когда он будет доставлен"
                }
            },
            {
                "@type": "Question",
                "name": "Могу ли я отменить заказ на доставку еды после его оформления?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Да, вы можете отменить заказ на доставку еды, но это зависит от политики конкретного ресторана или службы доставки. Обычно у вас есть некоторое время после оформления заказа, чтобы его отменить без штрафов. Однако, если заказ уже в процессе приготовления или доставки, возможно, потребуется оплатить часть заказа или полную стоимость."
                }
            },
            {
                "@type": "Question",
                "name": "Какие способы оплаты доступны при заказе доставки еды?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Способы оплаты при заказе доставки еды могут различаться в зависимости от ресторана или службы доставки. Обычно доступны следующие способы оплаты: оплата наличными курьеру при получении заказа, оплата банковской картой онлайн при оформлении заказа или курьеру с использованием платежного терминала-кассы."
                }
            },
            {
                "@type": "Question",
                "name": "Как долго обычно занимает доставка еды домой?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Время доставки еды зависит от многих факторов, включая удаленность ресторана от вашего местоположения, время суток, загруженность службы доставки и другие обстоятельства. Обычно доставка занимает от 30 минут до часа. Вы можете уточнить ориентировочное время доставки при оформлении заказа и отслеживать его статус."
                }
            }
        ]
    }
</script>