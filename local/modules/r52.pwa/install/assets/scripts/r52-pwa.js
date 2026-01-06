window.addEventListener('load', () => {
    if ('serviceWorker' in navigator) {
        try {
            navigator.serviceWorker.register('/r52-sw.js');
        } catch (e) {
            console.log('Service worker register fail');
        }
    }
});

window.addEventListener('beforeinstallprompt', (e) => {
    let deferredPrompt = e;

    if (getCookie('installPWA') !== undefined && getCookie('installPWA') === "1") {
        e.preventDefault();
    } else {
        const r52_pwa_params = JSON.parse(document.getElementById('r52-pwa-params').dataset.params);
    
        if (r52_pwa_params.install_btn === "Y") {
            e.preventDefault();

            const installBtn = document.createElement('button');
            installBtn.id = "installLikeApp";
            if (getCookie('installPWA') === undefined || getCookie('installPWA') === "0") installBtn.classList.add('active');
            installBtn.textContent = document.querySelector("html").lang === "ru" ? "Установить как приложение" : "Install as app";
            document.querySelector("body").append(installBtn);
        
            installBtn.addEventListener('click', () => {
                installBtn.classList.remove('active');

                deferredPrompt.prompt();
                deferredPrompt.userChoice
                    .then(choiceResult => {
                        if (choiceResult.outcome === 'accepted') {
                            console.log('User accepted the A2HS prompt');
                            setCookie('installPWA', '1', {expires: 3600});
                        } else {
                            setCookie('installPWA', '0', {expires: 3600});
                        }
                        deferredPrompt = null;
                    });
            });
        }
    }
});

window.onappinstalled = function() {
    if (getCookie('installPWA') === undefined || getCookie('installPWA') === "0") {
        setCookie('installPWA', '1', {expires: 3600});
    }
};

function setCookie(name, value, options = {}) {
    options = {
      path: '/',
      ...options
    };
  
    if (options.expires instanceof Date) {
      options.expires = options.expires.toUTCString();
    }
  
    let updatedCookie = encodeURIComponent(name) + "=" + encodeURIComponent(value);
  
    for (let optionKey in options) {
      updatedCookie += "; " + optionKey;
      let optionValue = options[optionKey];
      if (optionValue !== true) {
        updatedCookie += "=" + optionValue;
      }
    }
  
    document.cookie = updatedCookie;
}

function getCookie(name) {
    let matches = document.cookie.match(new RegExp(
        "(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"
    ));
    
    return matches ? decodeURIComponent(matches[1]) : undefined;
}

function deleteCookie(name) {
    setCookie(name, "", {
        'max-age': -1
    });
}