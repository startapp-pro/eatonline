<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
setPageTitle("Связаться с нами");
$APPLICATION->SetPageProperty("nav_title", "Связаться с нами");
$APPLICATION->SetPageProperty("background_image", true);
$APPLICATION->SetPageProperty("data_page", "contact-us");
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_after.php");?>


<div class="content-block">
	<b>Здесь Вы можете задать нам любой вопрос, либо оставить пожелание по работе сервиса</b>
</div>

<form id="wrote-us-form" name="feedback" action="#" method="POST" enctype="multipart/form-data">
	<div class="list-block no-hairlines inputs-list">
		<ul>
			<li class="align-top">
				<div class="item-content">
					<div class="item-inner">
						<div class="item-title label">Телефон / e-mail для обратной связи</div>
						<div class="item-input item-input-field">
							<input id="contact-field" type="text" name="contact" required="" aria-required="true" class="" required>
						</div>
						<div class="item-text input-error"></div>
					</div>
				</div>
				<div class="item-content">
					<div class="item-inner">
						<div class="item-title label">Сообщение</div>
						<div class="item-input item-input-field">
							<textarea id="text-field" class="resizable" name="text" required="" aria-required="true" style="height: 37px;" required></textarea>
						</div>
						<div class="item-text input-error"></div>
					</div>
				</div>
			</li>
		</ul>
	</div>
	<div class="content-block">
		<button id="sendSubmit" type="submit" class="button button-big button-block button-fill">Отправить</button>
	</div>
</form>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>