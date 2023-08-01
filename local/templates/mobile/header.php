<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
IncludeTemplateLangFile($_SERVER["DOCUMENT_ROOT"]."/bitrix/templates/".SITE_TEMPLATE_ID."/header.php");
CUtil::InitJSCore();
CJSCore::Init(array("fx"));
$curPage = $APPLICATION->GetCurPage(true);
//$GLOBALS["CURRENT_CITY"] = currentCity();
$GLOBALS["all_actions"] = currentCityActions(); 

/*if ($USER->IsAdmin() || in_array($groupID,$USER->GetUserGroupArray())) {
	$adminPanel = true;
}*/

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?=LANGUAGE_ID?>" lang="<?=LANGUAGE_ID?>">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1" />
	<meta http-equiv="Content-Security-Policy" content="default-src 'self' 'unsafe-eval' data: blob: filesystem: ws: gap: cdvfile: https://ssl.gstatic.com *; style-src * 'unsafe-inline'; script-src * 'unsafe-inline' 'unsafe-eval'; img-src * data: 'unsafe-inline'; connect-src * 'unsafe-inline'; child-src *;" />
	<meta http-equiv="Cache-Control" content="public" />
	
	<?//$APPLICATION->ShowHead();
	echo '<meta http-equiv="Content-Type" content="text/html; charset='.LANG_CHARSET.'"'.(true ? ' /':'').'>'."\n";
	$APPLICATION->ShowMeta("robots", false, true);
	$APPLICATION->ShowMeta("keywords", false, true);
	$APPLICATION->ShowMeta("description", false, true);
	
	CUtil::InitJSCore(Array("ajax"));
	?>
	
	<!-- Begin: Android Meta Tags -->
	<meta name="mobile-web-app-capable" content="yes" />
	<!-- End: Android Meta Tags -->
	
	<!-- Begin: iOS Meta Tags -->
	<meta name="apple-mobile-web-app-capable" content="yes" />
	<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
	<meta name="format-detection" content="telephone=no" /> <!-- Disable automatic detection and formatting of possible phone numbers -->
	<meta name="apple-mobile-web-app-title" content="EATonline" />
	<!-- End: iOS Meta Tags -->
	
	<!-- Begin: Windows Meta Tags -->
	<meta name="application-name" content="EATonline" />
	<meta name="msapplication-tooltip" content="Mobile Web App Kit" />
	<meta name="msapplication-navbutton-color" content="#D32F2F" />
	<meta name="msapplication-config" content="/include/favicon/browserconfig.xml" />
	<!-- End: Windows Meta Tags -->
	
	<!-- Begin: Favicons -->		
	<link rel="apple-touch-icon" sizes="57x57" href="/include/favicon/apple-icon-57x57.png">
	<link rel="apple-touch-icon" sizes="60x60" href="/include/favicon/apple-icon-60x60.png">
	<link rel="apple-touch-icon" sizes="72x72" href="/include/favicon/apple-icon-72x72.png">
	<link rel="apple-touch-icon" sizes="76x76" href="/include/favicon/apple-icon-76x76.png">
	<link rel="apple-touch-icon" sizes="114x114" href="/include/favicon/apple-icon-114x114.png">
	<link rel="apple-touch-icon" sizes="120x120" href="/include/favicon/apple-icon-120x120.png">
	<link rel="apple-touch-icon" sizes="144x144" href="/include/favicon/apple-icon-144x144.png">
	<link rel="apple-touch-icon" sizes="152x152" href="/include/favicon/apple-icon-152x152.png">
	<link rel="apple-touch-icon" sizes="180x180" href="/include/favicon/apple-icon-180x180.png">
	<link rel="icon" type="image/png" sizes="192x192"  href="/include/favicon/android-icon-192x192.png">
	<link rel="icon" type="image/png" sizes="32x32" href="/include/favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="96x96" href="/include/favicon/favicon-96x96.png">
	<link rel="icon" type="image/png" sizes="16x16" href="/include/favicon/favicon-16x16.png">
	<link rel="manifest" href="/include/favicon/manifest.json">
	<meta name="msapplication-TileColor" content="#D32F2F">
	<meta name="msapplication-TileImage" content="/include/favicon/ms-icon-144x144.png">
	<meta name="theme-color" content="#D32F2F">
	<!-- End: Favicons -->
	
	<!-- Begin: Stylesheets -->
	<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/assets/vendor/framework7/css/framework7.material.css" />
	<!--link rel="stylesheet" href="<?//=SITE_TEMPLATE_PATH?>/assets/vendor/framework7/css/framework7.material.colors.css" /-->
	<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/assets/vendor/framework7-plugins/keypad/framework7.keypad.min.css" />
	<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/assets/vendor/framework7-plugins/indexed-list/framework7.indexed-list.min.css" />
	<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/assets/vendor/framework7-plugins/toast/toast.css" />
	<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/assets/vendor/framework7-plugins/tour-guide/tour-guide.css" />
	<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/assets/vendor/font-awesome/css/font-awesome.min.css" />
	<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/assets/vendor/hamburgers/hamburgers.min.css" />
	<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/assets/vendor/material-icons/material-icons.css" />
	<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/assets/vendor/pattern-lock/patternLock.css" />
	<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/assets/vendor/rateyo/jquery.rateyo.min.css" />
	<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/assets/vendor/tooltipster/css/tooltipster.bundle.min.css" />
	<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/assets/vendor/tooltipster/css/plugins/tooltipster/sideTip/themes/tooltipster-sideTip-borderless.min.css" />
	<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/assets/vendor/nectar/nectar.css" />
	<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/assets/custom/css/components.css" />
	<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/assets/custom/css/pages.css" />
	<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/assets/custom/css/suggestions.css" />
	<?$APPLICATION->ShowCSS();?>
	<!-- End: Stylesheets -->

	<title><?$APPLICATION->ShowTitle()?></title>
	<script> 
		(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){ 
		(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o), 
		m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m) 
		})(window,document,'script','https://www.google-analytics.com/analytics.js','ga'); 
		ga('create', 'UA-104407787-1', 'auto');
		ga('send', 'pageview');
	</script>
</head>



<?
$curCityName = cityNameMob($GLOBALS["CURRENT_CITY"]);


global $USER;
$notAuthorised = !$USER->IsAuthorized();
$isAdmin = in_array(1, $USER->GetUserGroupArray());
$isOperator = in_array(6, $USER->GetUserGroupArray());
$isClient = in_array(5, $USER->GetUserGroupArray());
$isPlace = in_array(8, $USER->GetUserGroupArray());
$userInfo = getUserInfo();

if ($_REQUEST["src"]) {
	$_SESSION['SOURCE'] = $_REQUEST["src"];
	$APPLICATION->set_cookie("SOURCE", $_REQUEST["src"], time()+60*60*24*30*12*2, "", $_SERVER['HTTP_HOST']);
}

$menuAuth["link"] = "/mob/auth.php";
$menuAuth["icon"] = '<i class="material-icons">person</i>';
$menuAuth["title"] = GetMessage("RM_LOGIN");

$menuCity["link"] = "/mob/cities.php";
$menuCity["icon"] = '<img src="/include/img_mob/im_city.png" width="24"/>';
$menuCity["title"] = ($curCityName["child"]) ? $curCityName["child"] : $curCityName["parent"];

$menuStatus["link"] = "/status/";
$menuStatus["icon"] = '<img src="/include/img_mob/im_order.png" width="24"/>';
$menuStatus["title"] = GetMessage("RM_STATUS");

$menuPhones["link"] = "/mob/telephones.php";
$menuPhones["icon"] = '<img src="/include/img_mob/im_quality.png" width="24"/>';
$menuPhones["title"] = GetMessage("RM_TELEPHONES");

$menuOperatorOrders["link"] = "/mob/operator_orders.php";
$menuOperatorOrders["icon"] = '<img src="/include/img_mob/im_order.png" width="24"/>';
$menuOperatorOrders["title"] = GetMessage("RM_ODERS");

$menuPlaceOrders["link"] = "/mob/place_orders.php";
$menuPlaceOrders["icon"] = '<img src="/include/img_mob/im_order.png" width="24"/>';
$menuPlaceOrders["title"] = GetMessage("RM_ODERS");

$menuPlaceZones["link"] = "/mob/place_zones.php";
$menuPlaceZones["icon"] = '<img src="/include/img_mob/im_zones.png" width="24"/>';
$menuPlaceZones["title"] = GetMessage("RM_ZONES");

$menuClientOrders["link"] = "/mob/client_orders.php";
$menuClientOrders["icon"] = '<img src="/include/img_mob/im_order.png" width="24"/>';
$menuClientOrders["title"] = GetMessage("RM_MY_ODERS");

$menuOperatorPhone["link"] = "tel:".getOperatorPhone();
$menuOperatorPhone["icon"] = '<img src="/include/img_mob/im_hotline.png" width="24"/>';
$menuOperatorPhone["title"] = GetMessage("RM_HOTLINE");

$menuAdminPhone["link"] = "tel:".getAdminPhone();
$menuAdminPhone["icon"] = '<img src="/include/img_mob/im_quality.png" width="24"/>';
$menuAdminPhone["title"] = GetMessage("RM_QUALITY");

$menuContactUs["link"] = "/mob/contact.php";
$menuContactUs["icon"] = '<img src="/include/img_mob/im_chat.png" width="24"/>';
$menuContactUs["title"] = GetMessage("RM_CONTACT_US");

$menuAbout["link"] = "/about";
$menuAbout["icon"] = '<img src="/include/img_mob/im_info.png" width="24"/>';
$menuAbout["title"] = GetMessage("RM_ABOUT");

$menuCashback["link"] = "/cashback";
$menuCashback["icon"] = '<img src="/include/img_mob/im_cash.png" width="24"/>';
$menuCashback["title"] = GetMessage("RM_CASHBACK");

$menuAgreement["link"] = "/agreement";
$menuAgreement["icon"] = '<img src="/include/img_mob/im_agree.png" width="24"/>';
$menuAgreement["title"] = GetMessage("RM_AGREEMENT");

$menuPartnership["link"] = "/partners";
$menuPartnership["icon"] = '<img src="/include/img_mob/im_deal.png" width="24"/>';
$menuPartnership["title"] = GetMessage("RM_PARTNERS");

$menuLogout["link"] = "http://".$_SERVER['SERVER_NAME']."/?logout=yes";
$menuLogout["icon"] = '<i class="material-icons">input</i>';
$menuLogout["title"] = GetMessage("RM_LOGOUT");

?>

<?function printMenuItem($item){?>
<li>
	<a href="<?=$item["link"]?>" class="item-link close-panel">
		<div class="item-content">
			<div class="item-media">
				<?=$item["icon"]?>
			</div>
			<div class="item-inner">
				<div class="item-title"><?=$item["title"]?></div>
			</div>
		</div>
	</a>
</li>
<?}?>

<script>
var CURRENT_CITY = <?=$GLOBALS["CURRENT_CITY"]?>;
</script>
<body class="theme-red" data-oper="<?=$isOperator?>">
	<div class="statusbar-overlay"></div>
	<div class="panel-overlay"></div>
	
	<!-- Begin: Left Side Panel -->
	<div class="panel panel-left panel-reveal">
		<div class="panel-header">
			<div class="logo">
				<a href="/" class="item-link close-panel"><span>eat</span><span>online</span></a>
			</div>
		</div>

		<div class="list-block no-hairlines no-hairlines-between">
			<ul>
			<?if ($isAdmin || $isOperator) {?>
				<?//printMenuItem($menuAuth);?>
				<li class="section-title"><?=$userInfo["NAME"]?></li>
				<?printMenuItem($menuCity);?>
				<li class="section-title"><?=GetMessage("RM_OPERATOR_TITLE")?></li>
				<?printMenuItem($menuPhones);?>
				<?printMenuItem($menuOperatorOrders);?>
			<?} elseif ($isPlace) {?>
				<li class="section-title"><?=$userInfo["WORK_COMPANY"]." - ".GetMessage("RM_CABINET")?></li>
				<?printMenuItem($menuPlaceOrders);?>
				<?//printMenuItem($menuPlaceZones);?>
				<li class="section-title"><?=GetMessage("RMS_CONNECTION")?></li>
				<?printMenuItem($menuOperatorPhone);?>
				<?printMenuItem($menuAdminPhone);?>
				<?printMenuItem($menuContactUs);?>
				<li class="section-title"><?=GetMessage("RMS_INFO")?></li>
				<?printMenuItem($menuAbout);?>
				<?printMenuItem($menuAgreement);?>
				<?printMenuItem($menuPartnership);?>
			<?} else {?>
				<?if ($isClient) {?>
					<li class="section-title"><?=$userInfo["NAME"]." - ".GetMessage("RM_CABINET")?></li>
					<?printMenuItem($menuClientOrders);
				} else {
					printMenuItem($menuAuth);
					printMenuItem($menuStatus);
				}?>
				<?printMenuItem($menuCity);?>
				<li class="section-title"><?=GetMessage("RMS_CONNECTION")?></li>
				<?printMenuItem($menuOperatorPhone);?>
				<?printMenuItem($menuAdminPhone);?>
				<?printMenuItem($menuContactUs);?>
				<li class="section-title"><?=GetMessage("RMS_INFO")?></li>
				<?printMenuItem($menuAbout);?>
				<?printMenuItem($menuCashback);?>
				<?printMenuItem($menuAgreement);?>
				<?printMenuItem($menuPartnership);?>
			<?}?>
				<li class="section-title empty"></li>
			<?if (!$notAuthorised) {?>
				<a href="/?logout=yes" class="item-link close-panel external">
					<div class="item-content">
						<div class="item-media">
							<i class="material-icons">input</i>			
						</div>
						<div class="item-inner">
							<div class="item-title"><?=GetMessage("RM_LOGOUT")?></div>
						</div>
					</div>
				</a>
			<?}?>
			<?if ($notAuthorised || $isClient) {?>
				<li class="apps">
					<a href="https://itunes.apple.com/us/app/eatonine/id982213880" class="item-link external">
						<img src="/include/img_mob/apple_store.png" width="100"/>
					</a>
					<a href="https://play.google.com/store/apps/details?id=biz.ibschool.eatonl" class="item-link external">
						<img src="/include/img_mob/google_play.png" width="100"/>
					</a>
				</li>
			<?}?>
			</ul>
		</div>
	</div>
	<!-- End: Left Side Panel -->

	
<div class="views">
<div class="view view-main" data-page="<?=$APPLICATION->GetPageProperty("data_page")?>">
<div class="pages navbar-fixed">
					
	<div data-page="<?=$APPLICATION->GetPageProperty("data_page")?>" class="page page-on-center">
		
		<?if (!$APPLICATION->GetPageProperty("hide_navbar")) {?>
		<!-- Begin: Navbar -->
		<div class="navbar">
			<div class="navbar-inner">
				<div class="left">
					<?if ($APPLICATION->GetPageProperty("main_page")) {?>
					<a href="#" data-panel="left" class="link open-panel">
						<i class="hamburger hamburger--squeeze">
							<span class="hamburger-box">
								<span class="hamburger-inner"></span>
							</span>
						</i>
					</a>
					<?} else {?>
					<a href="/mob/" class="link icon-only back">
						<i class="icon icon-back"></i>
					</a>
					<?}?>
				</div>
				
				<div class="center"><?=$APPLICATION->GetPageProperty("nav_title");?></div>
				
				<div class="right">
					<?if ($APPLICATION->GetPageProperty("address_entering")) {?>
					<a class="link icon-only tooltipstered location-icon clear">
						<i class="material-icons">room</i>
					</a>
					<?}?>
					<?if ($APPLICATION->GetPageProperty("show_basket")) {?>
					<?$basketCount = currentBasketCount();?>
					<a href="<?echo ($basketCount == 0) ? "" : "/mob/basket.php"?>" class="link icon-only tooltipstered basket-icon<?if ($basketCount == 0) echo " empty";?>">
						<i class="material-icons">shopping_cart</i>
						<div class="count"><?=$basketCount?></div>
					</a>
					<?}?>
					<?if ($APPLICATION->GetPageProperty("show_clear_basket")) {?>
					<a class="link icon-only tooltipstered basket-icon clear">
						<i class="material-icons">remove_shopping_cart</i>
					</a>
					<?}?>
				</div>
			</div>
		</div>
		<!-- End: Navbar -->
		<?}?>
		
		<?if ($APPLICATION->GetPageProperty("toolbar")) {?>
		<!-- Begin: Toolbar -->
		<div class="toolbar tabbar tabbar-scrollable tabs-<?=count($APPLICATION->GetPageProperty("toolbar"))?>">
			<div class="toolbar-inner">
				<?$first = true;?>
				<?foreach($APPLICATION->GetPageProperty("toolbar") as $tab) {?>
				<a href="#<?=$tab["link"]?>" class="tab-link<?if ($first) echo " active"?>"><?=$tab["title"]?></a>
				<?$first = false;?>
				<?}?>
			</div>
		</div>
		<!-- End: Toolbar -->
		<?}?>

		<!-- Begin: Page Content -->
		<div class="page-content<?echo ($APPLICATION->GetPageProperty("background_image")) ? " background-image" : "";
								  echo ($APPLICATION->GetPageProperty("content_class")) ? " ".$APPLICATION->GetPageProperty("content_class") : "";?>">