<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
setPageTitle("Последние заказы");
$APPLICATION->SetPageProperty("nav_title", "Заказы");
$APPLICATION->SetPageProperty("content_class", "orders pull-to-refresh-content infinite-scroll");
$APPLICATION->SetPageProperty("data_page", "orders");
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_after.php");?>

<?global $USER;
if ($USER->IsAdmin() || in_array(6, $USER->GetUserGroupArray())) {?>
	<div class="pull-to-refresh-layer">
		<div class="preloader"></div>
		<div class="pull-to-refresh-arrow"></div>
	</div>
    <div class="notification"></div>
	<div class="list-block accordion-list orders-list operator">
		<ul id="ordersList">
		</ul>
	</div>
	<div class="infinite-scroll-preloader">
		<div class="preloader"></div>
	</div>
<?} else {?>
	<div class="content-block">
		<div class="alert alert-failure">
			<div class="alert-media">
				<i class="fa fa-fw fa-lg fa-times"></i>
			</div>
			<div class="alert-text">Доступ запрещен</div>
		</div>
	</div>
<?}?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>