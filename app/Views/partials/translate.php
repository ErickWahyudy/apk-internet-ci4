<style>
.google-translate-bar {
    position: fixed !important;
    top: 18px !important;
    right: 20px !important;
    left: auto !important;
    width: auto !important;
    height: auto !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    margin: 0 !important;
    padding: 0 !important;
    z-index: 999999 !important;
    font-family: inherit
}

#page-topbar .google-translate-bar {
    position: relative !important;
    top: auto !important;
    right: auto !important;
    left: auto !important;
    width: auto !important;
    height: auto !important;
    margin: 0 6px 0 8px !important;
    padding: 0 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    z-index: 1000 !important
}

.language-toggle {
    position: relative !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 7px !important;
    width: auto !important;
    min-width: 105px !important;
    height: 40px !important;
    padding: 0 13px !important;
    margin: 0 !important;
    border: 1px solid var(--vz-border-color) !important;
    border-radius: 11px !important;
    background: var(--vz-card-bg) !important;
    color: var(--vz-body-color) !important;
    font-family: inherit !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    line-height: 1 !important;
    cursor: pointer !important;
    box-shadow: 0 6px 20px rgba(0, 0, 0, .10) !important;
    backdrop-filter: blur(12px) !important;
    -webkit-backdrop-filter: blur(12px) !important;
    transition: transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease, border-color .2s ease !important
}

.language-toggle:hover,
.language-toggle.active {
    background: var(--vz-secondary-bg) !important;
    color: var(--vz-body-color) !important
}

.language-toggle:hover {
    transform: translateY(-1px) !important;
    box-shadow: 0 10px 25px rgba(0, 0, 0, .14) !important
}

.language-toggle-flag {
    width: 20px !important;
    min-width: 20px !important;
    height: 20px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    overflow: hidden !important;
    line-height: 1 !important
}

.language-toggle-flag img {
    display: block !important;
    width: 20px !important;
    height: 14px !important;
    max-width: 20px !important;
    object-fit: cover !important;
    border-radius: 2px !important
}

.language-toggle-flag-jawa img {
    width: 20px !important;
    height: 16px !important;
    object-fit: cover !important;
    border-radius: 3px !important
}

.language-label {
    display: inline-block !important;
    white-space: nowrap !important;
    color: inherit !important
}

.language-arrow {
    font-size: 16px !important;
    line-height: 1 !important;
    color: inherit !important;
    transition: transform .2s ease !important
}

.language-toggle.active .language-arrow {
    transform: rotate(180deg) !important
}

.language-menu {
    position: absolute !important;
    top: calc(100% + 8px) !important;
    right: 0 !important;
    left: auto !important;
    width: 230px !important;
    max-height: 430px !important;
    padding: 7px !important;
    overflow-y: auto !important;
    background: var(--vz-card-bg) !important;
    color: var(--vz-body-color) !important;
    border: 1px solid var(--vz-border-color) !important;
    border-radius: 14px !important;
    box-shadow: 0 18px 50px rgba(0, 0, 0, .16) !important;
    backdrop-filter: blur(15px) !important;
    -webkit-backdrop-filter: blur(15px) !important;
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important;
    transform: translateY(-8px) scale(.98) !important;
    transform-origin: top right !important;
    transition: opacity .18s ease, visibility .18s ease, transform .18s ease !important
}

.language-menu.show {
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
    transform: translateY(0) scale(1) !important
}

.language-option {
    width: 100% !important;
    min-height: 40px !important;
    display: flex !important;
    align-items: center !important;
    gap: 11px !important;
    padding: 9px 10px !important;
    margin: 0 !important;
    border: 0 !important;
    border-radius: 9px !important;
    background: transparent !important;
    color: var(--vz-body-color) !important;
    font-family: inherit !important;
    font-size: 13px !important;
    font-weight: 500 !important;
    line-height: 1.2 !important;
    text-align: left !important;
    cursor: pointer !important;
    transition: background .15s ease, color .15s ease !important
}

.language-option:hover {
    background: var(--vz-secondary-bg) !important;
    color: var(--vz-body-color) !important
}

.language-option.active {
    background: rgba(var(--vz-primary-rgb), .10) !important;
    color: var(--vz-primary) !important;
    font-weight: 600 !important
}

.language-flag {
    width: 25px !important;
    min-width: 25px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    line-height: 1 !important
}

.language-flag img {
    display: block !important;
    width: 20px !important;
    height: 14px !important;
    object-fit: cover !important;
    border-radius: 2px !important
}

.language-name {
    flex: 1 !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    white-space: nowrap !important;
    color: inherit !important
}

.language-menu::-webkit-scrollbar {
    width: 5px !important
}

.language-menu::-webkit-scrollbar-track {
    background: transparent !important
}

.language-menu::-webkit-scrollbar-thumb {
    background: var(--vz-border-color) !important;
    border-radius: 10px !important
}

#google_translate_element,
.goog-te-gadget,
.goog-te-gadget-simple,
.goog-te-combo {
    position: absolute !important;
    left: -10000px !important;
    top: -10000px !important;
    width: 1px !important;
    height: 1px !important;
    overflow: hidden !important;
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important
}

.goog-te-banner-frame,
.goog-te-banner-frame.skiptranslate,
iframe.goog-te-banner-frame,
iframe.goog-te-banner-frame.skiptranslate,
iframe.goog-te-balloon-frame,
iframe.goog-te-menu-frame,
.goog-logo-link,
.goog-te-gadget-icon,
.goog-te-ftab,
.goog-te-ftab-float,
.goog-te-ftab-float-container,
.goog-tooltip,
#goog-gt-tt,
.goog-te-menu2 {
    display: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
    pointer-events: none !important;
    width: 0 !important;
    height: 0 !important;
    max-height: 0 !important;
    border: 0 !important
}

.goog-text-highlight {
    background: transparent !important;
    box-shadow: none !important
}

body>.skiptranslate {
    position: absolute !important;
    left: -10000px !important;
    top: -10000px !important;
    width: 1px !important;
    height: 1px !important;
    overflow: hidden !important;
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important
}

#page-topbar .language-toggle {
    min-width: 96px !important;
    height: 40px !important;
    padding: 0 11px !important;
    border-radius: 10px !important;
    box-shadow: 0 4px 14px rgba(0, 0, 0, .07) !important
}

#page-topbar .language-toggle-flag {
    width: 19px !important;
    min-width: 19px !important;
    height: 19px !important
}

#page-topbar .language-toggle-flag img {
    width: 19px !important;
    max-width: 19px !important;
    height: 13px !important
}

#page-topbar .language-menu {
    top: calc(100% + 7px) !important;
    right: 0 !important;
    width: 220px !important;
    max-height: 420px !important;
    border-radius: 12px !important;
    box-shadow: 0 15px 40px rgba(0, 0, 0, .15) !important
}

#page-topbar .language-option {
    min-height: 38px !important;
    padding: 8px 9px !important;
    font-size: 12px !important
}

@media(max-width:1199px) {
    #page-topbar .google-translate-bar {
        margin: 0 3px !important
    }

    #page-topbar .language-toggle {
        min-width: 40px !important;
        width: 40px !important;
        height: 40px !important;
        padding: 0 !important;
        gap: 0 !important
    }

    #page-topbar .language-label,
    #page-topbar .language-arrow {
        display: none !important
    }
}

@media(max-width:576px) {
    .google-translate-bar {
        top: 12px !important;
        right: 12px !important
    }

    .language-toggle {
        width: 42px !important;
        min-width: 42px !important;
        height: 40px !important;
        padding: 0 !important;
        border-radius: 11px !important;
        gap: 0 !important
    }

    .language-label,
    .language-arrow {
        display: none !important
    }

    .language-menu {
        width: 215px !important;
        max-height: 370px !important
    }

    #page-topbar .google-translate-bar {
        top: auto !important;
        right: auto !important;
        margin: 0 2px !important
    }

    #page-topbar .language-toggle {
        width: 38px !important;
        min-width: 38px !important;
        height: 38px !important;
        border-radius: 10px !important
    }

    #page-topbar .language-menu {
        right: -5px !important;
        width: 210px !important
    }
}
</style>
<div id="google_translate_bar" class="google-translate-bar">
    <button type="button" id="languageToggle" class="language-toggle" aria-label="Pilih bahasa" aria-expanded="false">
        <span id="languageToggleFlag" class="language-toggle-flag"><img src="/assets/images/flags/id.svg"
                alt="Indonesia"></span>
        <span id="languageToggleLabel" class="language-label">Indonesia</span>
        <i class="ri-arrow-down-s-line language-arrow"></i>
    </button>
    <div id="languageMenu" class="language-menu" aria-hidden="true">
        <button type="button" class="language-option" data-lang="id"><span class="language-flag"><img
                    src="/assets/images/flags/id.svg" alt="Indonesia"></span><span
                class="language-name">Indonesia</span></button>
        <button type="button" class="language-option" data-lang="en"><span class="language-flag"><img
                    src="/assets/images/flags/us.svg" alt="English"></span><span
                class="language-name">English</span></button>
        <button type="button" class="language-option" data-lang="jw"><span class="language-flag"><img
                    src="/assets/images/flags/jawa.ico" alt="Jawa"></span><span
                class="language-name">Jawa</span></button>
        <button type="button" class="language-option" data-lang="ms"><span class="language-flag"><img
                    src="/assets/images/flags/my.svg" alt="Melayu"></span><span
                class="language-name">Melayu</span></button>
        <button type="button" class="language-option" data-lang="th"><span class="language-flag"><img
                    src="/assets/images/flags/th.svg" alt="Thai"></span><span class="language-name">ไทย</span></button>
        <button type="button" class="language-option" data-lang="vi"><span class="language-flag"><img
                    src="/assets/images/flags/vn.svg" alt="Vietnamese"></span><span class="language-name">Tiếng
                Việt</span></button>
        <button type="button" class="language-option" data-lang="ja"><span class="language-flag"><img
                    src="/assets/images/flags/jp.svg" alt="Japanese"></span><span
                class="language-name">日本語</span></button>
        <button type="button" class="language-option" data-lang="ko"><span class="language-flag"><img
                    src="/assets/images/flags/kr.svg" alt="Korean"></span><span
                class="language-name">한국어</span></button>
        <button type="button" class="language-option" data-lang="zh-CN"><span class="language-flag"><img
                    src="/assets/images/flags/cn.svg" alt="Chinese"></span><span
                class="language-name">简体中文</span></button>
        <button type="button" class="language-option" data-lang="zh-TW"><span class="language-flag"><img
                    src="/assets/images/flags/tw.svg" alt="Traditional Chinese"></span><span
                class="language-name">繁體中文</span></button>
        <button type="button" class="language-option" data-lang="ar"><span class="language-flag"><img
                    src="/assets/images/flags/sa.svg" alt="Arabic"></span><span
                class="language-name">العربية</span></button>
        <button type="button" class="language-option" data-lang="fr"><span class="language-flag"><img
                    src="/assets/images/flags/fr.svg" alt="French"></span><span
                class="language-name">Français</span></button>
    </div>
    <div id="google_translate_element" aria-hidden="true"></div>
</div>
<script>
function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'id',
        includedLanguages: 'id,en,jw,ms,th,vi,ja,ko,zh-CN,zh-TW,ar,fr',
        autoDisplay: false,
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE
    }, 'google_translate_element');
}
const languageData = {
    id: {
        name: 'Indonesia',
        flag: '/assets/images/flags/id.svg'
    },
    en: {
        name: 'English',
        flag: '/assets/images/flags/us.svg'
    },
    jw: {
        name: 'Jawa',
        flag: '/assets/images/flags/jawa.ico'
    },
    ms: {
        name: 'Melayu',
        flag: '/assets/images/flags/my.svg'
    },
    th: {
        name: 'ไทย',
        flag: '/assets/images/flags/th.svg'
    },
    vi: {
        name: 'Tiếng Việt',
        flag: '/assets/images/flags/vn.svg'
    },
    ja: {
        name: '日本語',
        flag: '/assets/images/flags/jp.svg'
    },
    ko: {
        name: '한국어',
        flag: '/assets/images/flags/kr.svg'
    },
    'zh-CN': {
        name: '简体中文',
        flag: '/assets/images/flags/cn.svg'
    },
    'zh-TW': {
        name: '繁體中文',
        flag: '/assets/images/flags/tw.svg'
    },
    ar: {
        name: 'العربية',
        flag: '/assets/images/flags/sa.svg'
    },
    fr: {
        name: 'Français',
        flag: '/assets/images/flags/fr.svg'
    }
};

function updateLanguageToggle(language) {
    const label = document.getElementById('languageToggleLabel');
    const flag = document.getElementById('languageToggleFlag');
    if (!label || !flag) return;
    const data = languageData[language] || languageData.id;
    label.textContent = data.name;
    flag.innerHTML = '';
    const img = document.createElement('img');
    img.src = data.flag;
    img.alt = data.name;
    flag.appendChild(img);
    flag.classList.toggle('language-toggle-flag-jawa', language === 'jw');
}

function openLanguageMenu() {
    const toggle = document.getElementById('languageToggle');
    const menu = document.getElementById('languageMenu');
    if (!toggle || !menu) return;
    menu.classList.add('show');
    toggle.classList.add('active');
    toggle.setAttribute('aria-expanded', 'true');
    menu.setAttribute('aria-hidden', 'false');
}

function closeLanguageMenu() {
    const toggle = document.getElementById('languageToggle');
    const menu = document.getElementById('languageMenu');
    if (!toggle || !menu) return;
    menu.classList.remove('show');
    toggle.classList.remove('active');
    toggle.setAttribute('aria-expanded', 'false');
    menu.setAttribute('aria-hidden', 'true');
}

function setActiveLanguage(language) {
    document.querySelectorAll('.language-option').forEach(function(option) {
        option.classList.toggle('active', option.getAttribute('data-lang') === language);
    });
}

function setGoogleTranslateCookie(language) {
    const expire = 'Thu, 01 Jan 1970 00:00:00 GMT';
    document.cookie = 'googtrans=; expires=' + expire + '; path=/';
    document.cookie = 'googtrans=; expires=' + expire + '; path=/login';
    if (language === 'id' || !language) return;
    const value = '/id/' + language;
    document.cookie = 'googtrans=' + value + '; path=/; SameSite=Lax';
    document.cookie = 'googtrans=' + value + '; path=/login; SameSite=Lax';
}


function translatePage(language) {
    setGoogleTranslateCookie(language);
    const targetLanguage = language || 'id';
    if (targetLanguage === 'id') {
        window.location.reload();
        return;
    }
    const select = document.querySelector('.goog-te-combo');
    if (select) {
        const target = targetLanguage;
        const exists = Array.from(select.options).some(function(option) {
            return option.value === target;
        });
        if (exists) {
            select.value = target;
            select.dispatchEvent(new Event('change', {
                bubbles: true
            }));
        }
    }
    setTimeout(function() {
        window.location.reload();
    }, 500);
}


function getCurrentLanguage() {
    try {
        const cookies = document.cookie.split(';').map(function(item) {
            return item.trim();
        });
        const cookie = cookies.find(function(item) {
            return item.indexOf('googtrans=') === 0;
        });
        if (!cookie) return 'id';
        const value = decodeURIComponent(cookie.substring('googtrans='.length));
        const parts = value.split('/');
        if (parts.length >= 3 && parts[2] && languageData[parts[2]]) return parts[2];
    } catch (error) {}
    return 'id';
}

function hideGoogleTranslateUI() {
    const selectors = [
        'iframe.goog-te-banner-frame',
        'iframe.goog-te-balloon-frame',
        'iframe.goog-te-menu-frame',
        'iframe[class*="goog-te"]',
        'iframe[src*="translate.google"]',
        'iframe[src*="translate.googleapis"]',
        '.goog-te-banner-frame',
        '.goog-te-balloon-frame',
        '.goog-te-menu-frame',
        '.goog-te-ftab',
        '.goog-te-ftab-float',
        '.goog-te-ftab-float-container',
        '.goog-te-spinner-pos',
        '.goog-te-spinner-animation',
        '.goog-tooltip',
        '.goog-logo-link',
        '.goog-te-gadget-icon',
        '[class*="goog-te-float"]',
        '[id*="goog-te-float"]',
        '[class*="goog-te-ftab"]',
        '[id*="goog-te-ftab"]',
        '[class*="goog-te-balloon"]',
        '[id*="goog-te-balloon"]',
        '#goog-gt-tt',
        '.goog-te-menu2'
    ];
    document.querySelectorAll(selectors.join(',')).forEach(function(element) {
        element.style.setProperty('display', 'none', 'important');
        element.style.setProperty('visibility', 'hidden', 'important');
        element.style.setProperty('opacity', '0', 'important');
        element.style.setProperty('pointer-events', 'none', 'important');
        element.style.setProperty('width', '0', 'important');
        element.style.setProperty('height', '0', 'important');
        element.style.setProperty('max-width', '0', 'important');
        element.style.setProperty('max-height', '0', 'important');
    });
    const translateElement = document.getElementById('google_translate_element');
    if (translateElement) {
        translateElement.style.setProperty('position', 'absolute', 'important');
        translateElement.style.setProperty('left', '-10000px', 'important');
        translateElement.style.setProperty('top', '-10000px', 'important');
        translateElement.style.setProperty('width', '1px', 'important');
        translateElement.style.setProperty('height', '1px', 'important');
        translateElement.style.setProperty('overflow', 'hidden', 'important');
        translateElement.style.setProperty('opacity', '0', 'important');
        translateElement.style.setProperty('visibility', 'hidden', 'important');
        translateElement.style.setProperty('pointer-events', 'none', 'important');
    }
    document.querySelectorAll('body>.skiptranslate').forEach(function(element) {
        element.style.setProperty('position', 'absolute', 'important');
        element.style.setProperty('left', '-10000px', 'important');
        element.style.setProperty('top', '-10000px', 'important');
        element.style.setProperty('width', '1px', 'important');
        element.style.setProperty('height', '1px', 'important');
        element.style.setProperty('overflow', 'hidden', 'important');
        element.style.setProperty('opacity', '0', 'important');
        element.style.setProperty('visibility', 'hidden', 'important');
        element.style.setProperty('pointer-events', 'none', 'important');
    });
}
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('languageToggle');
    const menu = document.getElementById('languageMenu');
    const options = document.querySelectorAll('.language-option');
    if (!toggle || !menu) return;
    toggle.addEventListener('click', function(event) {
        event.preventDefault();
        event.stopPropagation();
        if (menu.classList.contains('show')) {
            closeLanguageMenu();
        } else {
            openLanguageMenu();
        }
    });
    options.forEach(function(option) {
        option.addEventListener('click', function(event) {
            event.preventDefault();
            event.stopPropagation();
            const language = this.getAttribute('data-lang');
            if (!language || !languageData[language]) return;
            setActiveLanguage(language);
            updateLanguageToggle(language);
            closeLanguageMenu();
            translatePage(language);
        });
    });
    document.addEventListener('click', function(event) {
        if (!menu.contains(event.target) && !toggle.contains(event.target)) {
            closeLanguageMenu();
        }
    });
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') closeLanguageMenu();
    });
    const currentLanguage = getCurrentLanguage();
    setActiveLanguage(currentLanguage);
    updateLanguageToggle(currentLanguage);
    [500, 1500, 3000].forEach(function(delay) {
        setTimeout(hideGoogleTranslateUI, delay);
    });
});
(function() {
    hideGoogleTranslateUI();
    [100, 500, 1000, 2000, 3000].forEach(function(delay) {
        setTimeout(hideGoogleTranslateUI, delay);
    });
    if (typeof MutationObserver !== 'undefined') {
        let timer = null;
        const observer = new MutationObserver(function(mutations) {
            const hasTranslateChanges = mutations.some(function(mutation) {
                const target = mutation.target;
                if (target.nodeType !== 1) return false;
                return target.closest && (
                    target.closest('#google_translate_element') ||
                    target.closest('.skiptranslate') ||
                    target.closest('[class*="goog-te"]') ||
                    target.closest('[id*="goog-te"]')
                );
            });
            if (!hasTranslateChanges) return;
            clearTimeout(timer);
            timer = setTimeout(hideGoogleTranslateUI, 100);
        });
        observer.observe(document.documentElement, {
            childList: true,
            subtree: true
        });
    }
})();
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>