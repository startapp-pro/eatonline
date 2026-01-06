<?
$MESS["R52_PWA_OPTIONS_TAB_NAME"] = "Settings for the site";
$MESS["R52_PWA_INSTRUCTIONS_TAB_NAME"] = "Instructions for setting up and installing";

$MESS["R52_PWA_MAIN_NOTE"] = "<h2>How to configure the module:</h2> <b>1)</b> Fill in the area <span>Webmanifest file settings</span> <br><b>2)</b> Edit the file <span>offline .html</span>. It stores contact <br> information that is displayed when <br> a user tries to access <br> your resource without the Internet <br> <b>3)</b> <span>Turn on</span> module <br > <b>4)</b> <span>Apply</span> settings";

$MESS["R52_PWA_OPTIONS_MAIN"] = "Basic settings:";
$MESS["R52_PWA_OPTIONS_WEBMANIFEST_SETTINGS"] = "Webmanifest file settings:";
$MESS["R52_PWA_OPTIONS_ADDITIONAL_SETTINGS"] = "Additional settings:";

$MESS["R52_PWA_OPTIONS_SWITCH_ON"] = "Turn on:";
$MESS["R52_PWA_OPTIONS_WM_S_NAME"] = "Web application name:";
$MESS["R52_PWA_OPTIONS_WM_S_SHORT_NAME"] = "Short name of the web application:";
$MESS["R52_PWA_OPTIONS_WM_S_DESCRIPTION"] = "Description of the web application:";
$MESS["R52_PWA_OPTIONS_WM_S_ICON"] = "Web application icon";
$MESS["R52_PWA_OPTIONS_WM_S_ICON_DESC"] = "Recommended file type - <b>512x512 png</b>";
$MESS["R52_PWA_OPTIONS_WM_S_THEME_COLOR"] = "Brand color:";
$MESS["R52_PWA_OPTIONS_WM_S_BACKGROUND_COLOR"] = "Background color:";
$MESS["R52_PWA_OPTIONS_OFFLINE_PAGE"] = "Link to edit offline.html page:";
$MESS["R52_PWA_OPTIONS_STATIC_CACHE_NAME"] = "Name of the cache variable:";
$MESS["R52_PWA_OPTIONS_STATIC_CACHE_NAME_DESC"] = "After changing the offline.html page again and again, change the value from static-cache-v1 to static-cache-v2 then static-cache-v2 to static-cache-v3 and so on.";

$MESS["R52_PWA_OPTIONS_EDIT"] = "Edit";
$MESS["R52_PWA_OPTIONS_INPUT_APPLY"]   = "Apply";
$MESS["R52_PWA_OPTIONS_INPUT_DEFAULT"] = "Default";
$MESS["R52_PWA_OPTIONS_UP"] = "Up";

$MESS["R52_PWA_OPTIONS_NAME_DEF"] = "Detailed site name";
$MESS["R52_PWA_OPTIONS_SHORT_NAME_DEF"] = "Site short name";
$MESS["R52_PWA_OPTIONS_DESC_DEF"] = "Description of the site";

$MESS["R52_PWA_OPTIONS_THIS_IS_PX"] = "Value in <b>px</b>";

$MESS["R52_PWA_INSTRUCTIONS_HTML"] = '
    <section class="r52-pwa-instructions">
        <nav class="r52-pwa-instructions__nav">
            <h2 id="toTop" class="r52-pwa-instructions__title r52-pwa-instructions__title--h2">File navigation:</h2>

            <h4 class="r52-pwa-instructions__title r52-pwa-instructions__title--h4">STAGE 1. MODULE CONFIGURATION</h4>
            <p><a href="#instructions-1-1">1.1 COMPLETE THE "WEBMANIFEST FILE SETTINGS" AREA</a></p>
            <p><a href="#instructions-1-1-1">Web application name</a></p>
            <p><a href="#instructions-1-1-2">Short name of the web application</a></p>
            <p><a href="#instructions-1-1-3">Description of the web application</a></p>
            <p><a href="#instructions-1-1-4">Web application icon</a></p>
            <p><a href="#instructions-1-1-5">Corporate color</a></p>
            <p><a href="#instructions-1-1-6">Background color</a></p>
            <p><a href="#instructions-1-2">1.2 EDIT THE OFFLINE.HTML FILE</a></p>
            <p><a href="#instructions-1-4">1.3 TURN ON THE MODULE, APPLY SETTINGS</a></p>
            
            <h4 class="r52-pwa-instructions__title r52-pwa-instructions__title--h4">STEP 2. INSTALL PWA ON YOUR DEVICE</h4>
            <p><a href="#instructions-2-1">2.1 CHROME PHONE</a></p>
            <p><a href="#instructions-2-2">2.2 IOS PHONE</a></p>
            <p><a href="#instructions-2-3">2.3 CHROME PC</a></p>
            <p><a href="#instructions-2-4">2.4 EDGE PC</a></p>
            <p><a href="#instructions-2-5">2.5 YANDEX PC</a></p>

            <h4 class="r52-pwa-instructions__title r52-pwa-instructions__title--h4"><a href="#instructions-3">3. Additional module features</a></h4>
            <p><a href="#instructions-3-1">3.1 "PWA Install Button" component</a></p>

            <h4 class="r52-pwa-instructions__title r52-pwa-instructions__title--h4"><a href="#instructions-4">4. Technical requirements</a></h4>
        </nav>
            
        <h2 class="r52-pwa-instructions__title r52-pwa-instructions__title--h2">Stage 1. Setting up the module</h2>

        <h3 id="instructions-1-1" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">1.1 Fill in the "webmanifest file settings" area</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>On the <b>"Module settings"</b> tab, fill in the <b>"Webmanifest file settings"</b> area. Webmanifest defines the basic settings for your web application.</p>
            <ol>
                <li id="instructions-1-1-1">
                    <b>Web application name:</b>
                    <p>Option, sets the name of your web application, displayed during installation of the web application</p>
                    <img src="/bitrix/images/r52.pwa/option-name.webp" alt="">
                </li>

                <li id="instructions-1-1-2">
                    <b>Short name of the web application:</b>
                    <p>Option, sets the abbreviated name of your web application, is displayed where the full name of the web application does not fit</p>
                </li>
                <li id="instructions-1-1-3">
                    <b>Description of the web application:</b>
                    <p>This option specifies a description for your web application. In some browsers, it is displayed at the time of installing the web application</p>
                </li>
                <li id="instructions-1-1-4">
                    <b>Web application icon:</b>
                    <p>Option, sets the icon for your web application</p>

                    <img src="/bitrix/images/r52.pwa/option-icon.webp" alt="">
                    
                    <p>To add an icon, click the ellipsis button</p>
                    
                    <img src="/bitrix/images/r52.pwa/option-icon-1.webp" alt="">
                    
                    <p>Then, you can select an icon from the site structure (if it was loaded beforehand)</p>
                    
                    <img src="/bitrix/images/r52.pwa/option-icon-2.webp" alt="">
                    
                    <p>Or upload an icon from your PC. To do this, click <br> <b>"Upload file"</b>. Select the section where the icon will be uploaded (usually the upload folder in the root of the site)</p>
                    
                    <img src="/bitrix/images/r52.pwa/option-icon-3.webp" alt="">
                    
                    <p>Click the button <b>"Choose File"</b></p>
                    
                    <img src="/bitrix/images/r52.pwa/option-icon-4.webp" alt="">
                    
                    <p>In the file manager that opens, select the icon. <br> Click <b>"Open"</b></p>
                    
                    <img src="/bitrix/images/r52.pwa/option-icon-5.webp" alt="">
                    
                    <p>Click <b>"Download"</b></p>
                    
                    <img src="/bitrix/images/r52.pwa/option-icon-6.webp" alt="">
                </li>
                <li id="instructions-1-1-5">
                    <b>Corporate color:</b>
                    <p>Option, sets the color of the top bar of the browser</p>

                    <img src="/bitrix/images/r52.pwa/option-theme-color.webp" alt="">
                </li>
                <li id="instructions-1-1-6">
                    <b>Background color:</b>
                    <p>Option, sets the background color of the web application loading screen when the web application is launched on the users device</p>

                    <img src="/bitrix/images/r52.pwa/option-bg-color.webp" alt="">
                </li>
            </ol>
        </div>
        
        <h3 id="instructions-1-2" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">1.2 Edit the offline.html file</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>In file <b>offline.html</b> contact information is stored, which is displayed when a user tries to access <br>your resource without the Internet</p>
            <p>To edit the <b>r52-offline.html</b> page, go to the <b>Content/Site structure/Files and folders/</b> path in the administrative part, then find the file <b>r52- offline.html</b></p>
            
            <p>Edit the file to suit your needs</p>

            <img src="/bitrix/images/r52.pwa/offline-2.webp" alt="">

            <p>After editing, do not forget <b>Save</b> file</p>

            <img src="/bitrix/images/r52.pwa/offline-3.webp" alt="">
        </div>
        
        <h3 id="instructions-1-4" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">1.3 Turn on the module, apply the settings</h3>
        <div class="r52-pwa-instructions__text-flow">
            <img src="/bitrix/images/r52.pwa/set-on-apply.webp" alt="">
        </div>
        
        <h2 class="r52-pwa-instructions__title r52-pwa-instructions__title--h2">Stage 2. Install PWA on the device</h2>
        
        <h3 id="instructions-2-1" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">2.1 Chrome phone</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>From the public part of the site, run the installation through the browser settings, as shown in the image below</p>

            <img src="/bitrix/images/r52.pwa/install-chrome-1.webp" alt="">

            <p>After a dialog box appears, click <b>Install</b></p>

            <img src="/bitrix/images/r52.pwa/install-chrome-2.webp" alt="">

            <p>The web application is installed!) Launch the app from the device\'s home screen.</p>
        </div>
        
        <h3 id="instructions-2-2" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">2.2 iOS phone</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>1. In the My Commands list in the Shortcuts app on your iOS or iPadOS device, tap on a shortcut to open it, then tap to open the Details screen.</p>
            <p>2. Tap Add to Home Screen.</p>
            <p>3. Touch Add. The shortcut will be added to the Home screen.</p>
            <p><a href="https://support.apple.com/ru-ru/guide/shortcuts/apd735880972/ios" target="_blank" rel="noopener noreferrer">Detailed description of installation on ios</a></p>
        </div>
        
        <h3 id="instructions-2-3" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">2.3 Chrome PC</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>From the public part of the site, start the installation of the web application, through the installation button in the address bar, on the right</p>

            <img src="/bitrix/images/r52.pwa/install-chrome-pc-1.webp" alt="">

            <p>Or run the installation through your browser settings, as <br>shown in the image below</p>

            <img src="/bitrix/images/r52.pwa/install-chrome-pc-2.webp" alt="">

            <p>After a dialog box appears, click <b>"Install"</b></p>

            <img src="/bitrix/images/r52.pwa/install-chrome-pc-3.webp" alt="">

            <p>The web application is installed!) Run the application <br >on the desktop of the device.</p>
        </div>
        
        <h3 id="instructions-2-4" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">2.4 Edge PC</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>From the public part of the site, start the installation of the web application, through the installation button in the address bar, on the right.</p>

            <img src="/bitrix/images/r52.pwa/install-edge-pc-1.webp" alt="">

            <p>Or run the installation through your browser settings as shown in the image below</p>

            <img src="/bitrix/images/r52.pwa/install-edge-pc-2.webp" alt="">

            <p>After a dialog box appears, click <b>"Install"</b></p>

            <img src="/bitrix/images/r52.pwa/install-edge-pc-3.webp" alt="">

            <p>The web application is installed!) Run the application on the desktop of the device.</p>
        </div>
        
        <h3 id="instructions-2-5" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">2.5 Yandex PC</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>From the public part of the site, start the installation of the web application, through the installation button in the address bar, on the right</p>

            <img src="/bitrix/images/r52.pwa/install-yandex-pc-1.webp" alt="">

            <p>After, a dialog box will appear, select the type of launch of the web application</p>

            <img src="/bitrix/images/r52.pwa/install-yandex-pc-2.webp" alt="">

            <p>The web application is installed!) Run the application on the desktop of the device.</p>
        </div>
        
        <h2 id="instructions-3" class="r52-pwa-instructions__title r52-pwa-instructions__title--h2">3. Additional module features</h2>
        <div class="r52-pwa-instructions__text-flow">
            <p>Several components are installed along with the module. The <b>"PWA Install Button" component</b> and the <b>"User Subscription Block" component</b></p>

            <p>To place a component on a site page:</p>
            <ol>
                <li>Login as administrator</li>
                <li>Go to the page where you want to place the component</li>
                <li>
                    On the administration panel, click <b>Edit Page</b>
                    <img src="/bitrix/images/r52.pwa/edit-page.webp" alt="">
                </li>
                <li>
                    In the page edit window, expand the window with the components if it is not expanded
                    <img src="/bitrix/images/r52.pwa/open-components.webp" alt="">
                    <img src="/bitrix/images/r52.pwa/opened-components.webp" alt="">
                </li>
                <li>
                    Click on <b>R52 PWA Components</b>
                    <img src="/bitrix/images/r52.pwa/r52-pwa-components.webp" alt="">
                </li>
                <li>
                    Choose the required component
                    <img src="/bitrix/images/r52.pwa/r52-pwa-components-choose-one.webp" alt="">
                </li>
                <li>
                    Save Changes
                    <img src="/bitrix/images/r52.pwa/edit-page-save-page.webp" alt="">
                </li>
            </ol>
        </div>

        <h3 id="instructions-3-1" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">3.1 "PWA Install Button" Component</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>The component adds a button to the site page, install as PWA</p>
            <img src="/bitrix/images/r52.pwa/r52-install-btn.webp" alt="">
            <p>When the user clicks the button, the process of installing the site as a PWA starts</p>
        </div>

        <h3 id="instructions-4" class="r52-pwa-instructions__title r52-pwa-instructions__title--h3">4. Technical requirements</h3>
        <div class="r52-pwa-instructions__text-flow">
            <p>Works only on sites with https <br> <a href="https://developer.mozilla.org/ru/docs/Web/Manifest#%D0%BF%D0%BE%D0%B4%D0%B4%D0%B5%D1%80%D0%B6%D0%BA%D0%B0_%D0%B1%D1%80%D0%B0%D1%83%D0%B7%D0%B5%D1%80%D0%B0%D0%BC%D0%B8" target="_blank" rel="noopener noreferrer">Check out pwa browser support</a></p>
        </div>
    </section>';
?>