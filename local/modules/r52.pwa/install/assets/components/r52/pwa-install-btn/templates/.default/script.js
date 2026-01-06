document.addEventListener('DOMContentLoaded', () => {
    setDisplay('none');
});

window.addEventListener('load', () => {
    setDisplay('inline-flex');
});

function setDisplay(value) {
    const installButtons = document.querySelectorAll('.r52-install-like-app');
    
    if (installButtons.length > 0) {
        installButtons.forEach(btn => {
            btn.style.display = value;
        });
    }
}