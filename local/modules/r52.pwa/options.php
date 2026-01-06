<?
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\HttpApplication;
use Bitrix\Main\Loader;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Application;
use Bitrix\Main\IO\Directory;

CJSCore::init('color_picker');

Loc::loadMessages(__FILE__);

$request = HttpApplication::getInstance()->getContext()->getRequest();
$module_id = htmlspecialcharsbx($request["mid"] != "" ? $request["mid"] : $request["id"]);

Loader::includeModule($module_id);

$arSites = array();
$rsSites = CSite::GetList($by="sort", $order="desc", array("ACTIVE" => "Y"));
while ($arSite = $rsSites->Fetch()) {
    array_push($arSites, $arSite);
}

$aTabs = array();

foreach ($arSites as $site) {
    $docRoot = strlen($site["DOC_ROOT"]) > 0 ? $site["DOC_ROOT"] : $_SERVER['DOCUMENT_ROOT'];
    $sitePath = $docRoot . $site["DIR"];

    $switch_on = "switch_on_" . $site["ID"];
    $name = "name_" . $site["ID"];
    $short_name = "short_name_" . $site["ID"];
    $description = "description_" . $site["ID"];
    $icon = "CLEVERSCRIPT_IMG_DESCTOP_BTN_" . $site["ID"];
    $theme_color = "theme_color_" . $site["ID"];
    $background_color = "background_color_" . $site["ID"];
    $site_dir = "site_dir_" . $site["ID"];
    
    $tabParams = array(
        "DIV" => "edit_" . $site["ID"],
        "TAB" => Loc::getMessage("R52_PWA_OPTIONS_TAB_NAME") . $site["NAME"],
        "TITLE" => Loc::getMessage("R52_PWA_OPTIONS_TAB_NAME") . $site["NAME"],
        "OPTIONS" => array(
    
            Loc::getMessage("R52_PWA_OPTIONS_MAIN"),
            
            array(
                $switch_on,
                Loc::getMessage("R52_PWA_OPTIONS_SWITCH_ON"),
                Option::get($module_id, $switch_on,  'N'),
                array("checkbox"),
            ),
    
            Loc::getMessage("R52_PWA_OPTIONS_WEBMANIFEST_SETTINGS"),
    
            array(
                $name,
                Loc::getMessage("R52_PWA_OPTIONS_WM_S_NAME"),
                Option::get($module_id, $name, Loc::getMessage("R52_PWA_OPTIONS_NAME_DEF")),
                array("text", "50")
            ),
            array(
                $short_name,
                Loc::getMessage("R52_PWA_OPTIONS_WM_S_SHORT_NAME"),
                Option::get($module_id, $short_name, $site["NAME"]),
                array("text", "50")
            ),
            array(
                $description,
                Loc::getMessage("R52_PWA_OPTIONS_WM_S_DESCRIPTION"),
                Option::get($module_id, $description, Loc::getMessage("R52_PWA_OPTIONS_DESC_DEF")),
                array("textarea", "5", "50")
            ),
            array(
                $icon,
                Loc::getMessage("R52_PWA_OPTIONS_WM_S_ICON"),
                Option::get($module_id, $icon, $_SERVER["DOCUMENT_ROOT"] . "/bitrix/images/" . $module_id . "/icon-256x256.png"),
                array("text", "50"),
                Loc::getMessage("R52_PWA_OPTIONS_WM_S_ICON_DESC"),
            ),
            array(
                $theme_color,
                Loc::getMessage("R52_PWA_OPTIONS_WM_S_THEME_COLOR"),
                Option::get($module_id, $theme_color, '#000000'),
                array("text", "4")
            ),
            array(
                $background_color,
                Loc::getMessage("R52_PWA_OPTIONS_WM_S_BACKGROUND_COLOR"),
                Option::get($module_id, $background_color, '#ffffff'),
                array("text", "4")
            ),           
    
            Loc::getMessage("R52_PWA_OPTIONS_ADDITIONAL_SETTINGS"),
    
            array(
                "offline_page_link_" . $site["ID"],
                Loc::getMessage("R52_PWA_OPTIONS_OFFLINE_PAGE"),
                "<a href='" . $site["DIR"] . "r52-offline.html' target='_blank'>" . Loc::getMessage("R52_PWA_OPTIONS_EDIT") . " r52-offline.html</a>",
                array("statichtml")
            ),
            array(
                $site_dir,
                'Site directory',
                Option::get($module_id, $site_dir, $sitePath),
                array("text", "50")
            ),
        ),
    );

    array_push($aTabs, $tabParams);
};

$tabInstructions = array(
    "DIV" => "instructions",
    "TAB" => Loc::getMessage("R52_PWA_INSTRUCTIONS_TAB_NAME"),
    "TITLE" => Loc::getMessage("R52_PWA_INSTRUCTIONS_TAB_NAME"),
    "OPTIONS" => array(
        array(
            "note" => Loc::getMessage("R52_PWA_INSTRUCTIONS_HTML"),
        ),
    )
);

array_push($aTabs, $tabInstructions);

if ($request->isPost() && check_bitrix_sessid()) {
    if ($request["apply"]) {
        foreach($aTabs as $aTab){
            __AdmSettingsSaveOptions($module_id, $aTab["OPTIONS"]);
        }

        foreach ($arSites as $site) {
            $site_dir = "site_dir_" . $site["ID"];
            $sitePath = Option::get($module_id, $site_dir);

            generateWM($module_id, $site["ID"], $sitePath);
        }
        
    }

   LocalRedirect($APPLICATION->GetCurPage()."?mid=".$module_id . "&lang=".LANG . "&tabControl_active_tab=".$_REQUEST["active_tab"]);
}

$tabControl = new CAdminTabControl("tabControl", $aTabs);
?>
<form id="acceptForm" action="<? echo($APPLICATION->GetCurPage()); ?>?mid=<? echo($module_id); ?>&lang=<? echo(LANG); ?>" method="post" name="acceptForm">
<?
$tabControl->Begin();

    foreach($aTabs as $aTab) {
        $tabControl->BeginNextTab();

        foreach ($aTab["OPTIONS"] as $arOption) {
            if (is_array($arOption)) {
                $val = COption::GetOptionString($module_id, $arOption[0]);
                $type = $arOption[3][0];
                $hint = "";

                if (strlen($arOption[4]) > 0) {
                    $hint = "
                        <img id='hint_$arOption[0]' src='/bitrix/js/main/core/images/hint.gif' style='margin-left: 5px;'>
                        <script type='text/javascript'>BX.hint_replace(BX('hint_$arOption[0]'), \"" . $arOption[4] . "\");</script>
                    ";
                }

                if ($type == "textarea") {
                    $rows = $arOption[3][1];
                    $cols = $arOption[3][2];

                    $renderTR = "<tr>
                                    <td width='50%' class='adm-detail-content-cell-l'>$arOption[1]</td>
                                    <td width='50%' class='adm-detail-content-cell-r'>
                                        <textarea rows='$rows' cols='$cols' name='$arOption[0]'>$val</textarea>
                                    </td>
                                </tr>";
                    echo $renderTR;
                } else if($type == "checkbox") {
                    $val === "Y" ? $checked = "checked" : $checked = "";

                    $renderTR = "<tr>
                                    <td width='50%' class='adm-detail-content-cell-l'>$hint <label for='$arOption[0]'>$arOption[1]</label></td>
                                    <td width='50%' class='adm-detail-content-cell-r'>
                                        <input type='checkbox' id='$arOption[0]' name='$arOption[0]' value='$val' $checked class='adm-designed-checkbox'>
                                        <label class='adm-designed-checkbox-label' for='$arOption[0]'></label>
                                    </td>
                                </tr>";
                    echo $renderTR;
                } else if ($arOption["note"]) {
                    $renderTR = "<tr>
                                    <td colspan='2'><div class='r52-pwa-note'>" . $arOption['note'] . "</div></td>
                                </tr>";
                    echo $renderTR;
                } else if ($type == "statichtml") {
                    $renderTR = "<tr>
                                    <td width='50%' class='adm-detail-content-cell-l'>$arOption[1]</td>
                                    <td width='50%' class='adm-detail-content-cell-r'>$arOption[2]</td>
                                </tr>";
                    echo $renderTR;
                } else if (strpos($arOption[0], "CLEVERSCRIPT_IMG") !== false) {
                    $path_file = COption::GetOptionString($module_id, $arOption[0]);
                    $site_id = strrchr($arOption[0], '_');
                    $site_dir = COption::GetOptionString($module_id, "site_dir" . $site_id);
                    CAdminFileDialog::ShowScript
                    (
                        Array(
                            "event" => "BtnClick" . $site_id,
                            "arResultDest" => array("FORM_NAME" => "acceptForm", "FORM_ELEMENT_NAME" => $arOption[0]),
                            "arPath" => array("PATH" => GetDirPath($path_file)),
                            "select" => 'F',// F - file only, D - folder only
                            "operation" => 'O',// O - open, S - save
                            "showUploadTab" => true,
                            "showAddToMenuTab" => false,
                            "fileFilter" => 'png',
                            "allowAllFiles" => true,
                            "SaveConfig" => true,
                        )
                    );

                    Directory::deleteDirectory($site_dir . "r52-pwa" . $site_id . "/");
                    
                    $image_src = $_SERVER['DOCUMENT_ROOT'] . $path_file;
                    $tmp_image_1 = $site_dir . "r52-pwa" . $site_id . "/icon-192x192.png";
                    $tmp_image_2 = $site_dir . "r52-pwa" . $site_id . "/icon-256x256.png";
                    $tmp_image_3 = $site_dir . "r52-pwa" . $site_id . "/icon-384x384.png";
                    $tmp_image_4 = $site_dir . "r52-pwa" . $site_id . "/icon-512x512.png";

                    CFile::ResizeImageFile($image_src, $tmp_image_1, array('width'=> 192, 'height' => 192), BX_RESIZE_IMAGE_EXACT);
                    CFile::ResizeImageFile($image_src, $tmp_image_2, array('width'=> 256, 'height' => 256), BX_RESIZE_IMAGE_EXACT);
                    CFile::ResizeImageFile($image_src, $tmp_image_3, array('width'=> 384, 'height' => 384), BX_RESIZE_IMAGE_EXACT);
                    CFile::ResizeImageFile($image_src, $tmp_image_4, array('width'=> 512, 'height' => 512), BX_RESIZE_IMAGE_EXACT);

                    $wmLOGO_1 = CFile::ShowImage("/r52-pwa" . $site_id . "/icon-192x192.png", 100, 100, "border=0", "", true);

                    $renderTR = "<tr>
                                    <td width='50%' class='adm-detail-content-cell-l'>$hint $arOption[1]</b></td>
                                    <td width='50%' class='adm-detail-content-cell-r'>
                                        <input type='text' name='$arOption[0]' size='50' maxlength='255' value='$path_file'>
                                        <input type='button' name='browse_0' value='...' onClick='BtnClick$site_id()'>
                                    </td>
                                </tr>
                                <tr>
                                    <td width='50%' class='adm-detail-content-cell-l'>".Loc::getMessage("R52_PWA_OPTIONS_WM_S_ICON").":</td>
                                    <td width='50%' class='adm-detail-content-cell-r'>$wmLOGO_1</td>
                                </tr>";
                    echo $renderTR;
                } else if (strpos($arOption[0], "site_") !== false) {
                    $renderTR = "";
                    echo $renderTR;
                } else {
                    $size = $arOption[3][1];
                    $min = $type == "number" ? "min='0'" : "";
                    
                    $renderTR = "<tr>
                                    <td width='50%' class='adm-detail-content-cell-l'>$hint $arOption[1]</td>
                                    <td width='50%' class='adm-detail-content-cell-r'>
                                        <input class='adm-input' type='$type' $min size='$size' maxlength='255' value='$val' name='$arOption[0]'>
                                    </td>
                                </tr>";
                    echo $renderTR;
                }
            } else {
                $renderTR = "<tr class='heading'><td colspan='2'>$arOption</td></tr>";
                echo $renderTR;
            }
        }
    }
    
    $tabControl->Buttons();
    ?>

    <input type="submit" name="apply" value="<? echo(Loc::GetMessage("R52_PWA_OPTIONS_INPUT_APPLY")); ?>" class="adm-btn-save" />
    <input type="hidden" name="active_tab" id="tabControl_active_tab" value=""/>

    <?=bitrix_sessid_post();?>
<?
$tabControl->End();
?>
</form>

<?
function generateWM($module_id, $site_id, $site_dir) {
    $ico192 = "/r52-pwa_" . $site_id . "/icon-192x192.png";
    $ico256 = "/r52-pwa_" . $site_id . "/icon-256x256.png";
    $ico384 = "/r52-pwa_" . $site_id . "/icon-384x384.png";
    $ico512 = "/r52-pwa_" . $site_id . "/icon-512x512.png";

    $webmanifestArr = array(
        "name" => Option::get($module_id, "name_" . $site_id),
        "short_name" => Option::get($module_id, "short_name_" . $site_id),
        "id" => $site_id,
        "start_url" => "/",
        "scope" => $site_dir,
        "description" => Option::get($module_id, "description_" . $site_id),
        "icons" => array(
            array(
                "src" => $ico192,
                "sizes" => "192x192",
                "type" => "image/png",
                "purpose" => "any",
            ),
            array(
                "src" => $ico256,
                "sizes" => "256x256",
                "type" => "image/png",
                "purpose" => "any",
            ),
            array(
                "src" => $ico384,
                "sizes" => "384x384",
                "type" => "image/png",
                "purpose" => "any",
            ),
            array(
                "src" => $ico512,
                "sizes" => "512x512",
                "type" => "image/png",
                "purpose" => "any",
            ),
        ),
        "theme_color" => Option::get($module_id, "theme_color_" . $site_id),
        "background_color" => Option::get($module_id, "background_color_" . $site_id),
        "display" => "standalone",
    );

    $json = json_encode($webmanifestArr, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    file_put_contents($site_dir . "/site" . $site_id . ".webmanifest", $json);
}
?>

<style>.r52-pwa-instructions{margin: 0 auto;width: 950px;font-family: sans-serif;text-align: center;}.r52-pwa-instructions [id] {scroll-margin-top: 55px;}.r52-pwa-instructions__title {margin: 30px 0 15px;letter-spacing: 1px;text-transform: uppercase;}.r52-pwa-instructions__title--h2 {font-size: 25px;}.r52-pwa-instructions__title + .r52-pwa-instructions__title {margin-top: 15px;}.r52-pwa-instructions__title--h3 {font-size: 20px;}.r52-pwa-instructions__title--h4 {font-size: 16px;}.r52-pwa-instructions__text-flow {font-size: 16px;line-height: 1.5;}.r52-pwa-instructions__text-flow p {margin: 15px auto;width: 550px;}.r52-pwa-instructions__text-flow ol {list-style-position: inside;}.r52-pwa-instructions__text-flow ol li + li {margin-top: 30px;}.r52-pwa-instructions__text-flow b + * {margin-top: 5px;}.r52-pwa-instructions__text-flow img {margin: 15px 0;max-width: 950px;max-height: 750px;box-shadow: 0 0 15px 1px rgb(0 0 0 / 20%);}.r52-pwa-instructions__nav p{margin: 10px 0;}.adm-workarea .adm-input[type="number"] {width: 56px;}</style>

<script>
    BX.ready(() => {
        const colorPickers = document.querySelectorAll("input[name*='color']");
        colorPickers.forEach(input => {
            const picker = new BX.ColorPicker({
                bindElement: input,
                defaultColor: "",
                onColorSelected: function(color, picker) {
                    input.value = color;
                    input.style.backgroundColor = color;
                }
            });

            input.addEventListener('focus', () => {
                picker.open();
            });

            if (input.value != "") {
                input.style.backgroundColor = input.value;
            }
        });


        const acceptForm = document.getElementById("acceptForm");
        if (acceptForm) {
            acceptForm.addEventListener('change', (e) => {
                if (e.target.getAttribute("type") == "checkbox") {
                    if (e.target.checked) {
                        e.target.value = "Y";
                    } else {
                        e.target.value = "N";
                    }
                }
            });
        }


        const tabControlTabs = document.getElementById('tabControl_tabs');
        if (tabControlTabs) {
            const activeTabInput = document.getElementById('tabControl_active_tab');
            const url = new URL(window.location.href);
            const activeTab = url.searchParams.get('tabControl_active_tab');

            activeTabInput.value = activeTab;
        }
    });
</script>