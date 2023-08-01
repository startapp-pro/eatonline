<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
setPageTitle("Авторизация");
$APPLICATION->SetPageProperty("nav_title", "Авторизация");
$APPLICATION->SetPageProperty("background_image", true);
$APPLICATION->SetPageProperty("data_page", "authorise");

$placeLink = $_REQUEST['place'];

if (!$placeLink) {
    $tabs = Array();
    $tab1["title"] = "Клиент";
    $tab1["link"] = "tab-client";
    $tab1["active"] = is_null($_REQUEST["courier"]);
    $tabs[] = $tab1;
}

$tab2["title"] = "Ресторатор";
$tab2["link"] = "tab-place";
$tab2["active"] = !is_null($_REQUEST["courier"]);
$tabs[] = $tab2;

$APPLICATION->SetPageProperty("toolbar", $tabs);

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_after.php");
?>

<div class="content-block">
	<img class="logo" src="/include/img_mob/logo.png">
	<div class="text-center tagline">Единая служба заказа и доставки еды,<br/> бронирования мест в кафе и ресторанах</div>
</div>

<div class="tabs">
	<div id="tab-client" class="tab<?= $placeLink ? '' : ' active' ?>">
		<form id="form-login-client">
			<div class="list-block no-hairlines">
				<ul>
					<li>
						<div class="item-content phone">
							<div class="item-media">
								<i class="material-icons">phone_android</i>
							</div>
							<div class="item-inner">
								<div class="item-input">
									<input id="phone-field" type="tel" class="phone-field" name="phone" placeholder="Телефон" required />
								</div>
								<div class="item-text input-error"></div>
							</div>
						</div>
					</li>
				</ul>
				<!--a href="forgot-password.html">Забыли пароль?</a-->
			</div>
			<div class="content-block">
				<button type="submit" class="button client-sign-in button-big button-block button-fill">Вход / регистрация</button>
			</div>
		</form>
	</div>
	<div id="tab-place" class="tab<?= !$placeLink ? '' : ' active' ?>">
		<form id="form-login-place">
			<div class="list-block no-hairlines">
				<ul>
					<li>
						<div class="item-content login">
							<div class="item-media">
								<i class="material-icons">person_outline</i>
							</div>
							<div class="item-inner">
								<div class="item-input">
									<input id="login-field" type="text" class="login-field" name="login" placeholder="Логин" required />
								</div>
								<div class="item-text input-error"></div>
							</div>
						</div>
					</li>
					<li>
						<div class="item-content pass">
							<div class="item-media">
								<i class="material-icons">lock_outline</i>
							</div>
							<div class="item-inner">
								<div class="item-input">
									<input type="password" class="password-field" name="password" placeholder="Пароль" data-toggle="show-hide-password" required />
								</div>
								<div class="item-after show-hide-password">
									<a href="#" class="color-gray" title="Show" data-action="show-hide-password">
										<i class="material-icons">visibility</i>
									</a>
								</div>
								<div class="item-text input-error"></div>
							</div>
						</div>
					</li>
				</ul>
				<!--a href="forgot-password.html">Забыли пароль?</a-->
			</div>
			<div class="content-block">
				<button type="submit" class="button place-sign-in button-big button-block button-fill">Войти</button>
				<!--p class="text-center">Не знаете или забыли пароль? <a href="registration.php" class="close-popup">Восстановить</a></p-->
				<p class="text-center">Нужен доступ в личный кабинет? <a href="tel:<?=getAdminPhone()?>" class="external tooltipstered">Свяжитесь с нами</a></p>
				<p class="text-center">Не зарегистрированы в системе? <a href="/partners" class="item-link close-panel">Станьте нашим партнером</a></p>
			</div>
		</form>
	</div>
</div>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>