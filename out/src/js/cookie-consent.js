/**
 * O3 Cookie Consent
 *
 * API:
 *   O3Consent.has('statistics')   -> bool
 *   O3Consent.open()              -> Banner erneut öffnen
 *   document.addEventListener('o3-consent-changed', e => e.detail)
 *
 * Skripte erst nach Einwilligung laden:
 *   <script type="text/plain" data-o3-consent="statistics" src="..."></script>
 *   <script type="text/plain" data-o3-consent="marketing">...inline...</script>
 *
 * Link zum erneuten Öffnen:
 *   <a href="#" data-o3-cookie-settings>Cookie-Einstellungen</a>
 */
(function () {
    'use strict';

    var cfg = window.O3_CC_CONFIG || {};
    var COOKIE = 'o3_cookie_consent';
    var banner = document.getElementById('o3-cc');
    if (!banner) { return; }

    function readCookie() {
        var m = document.cookie.match(new RegExp('(?:^|; )' + COOKIE + '=([^;]*)'));
        if (!m) { return null; }
        try {
            var data = JSON.parse(decodeURIComponent(m[1]));
            return data && data.v === cfg.version ? data : null;
        } catch (e) { return null; }
    }

    function writeCookie(cats) {
        var data = {
            v: cfg.version,
            necessary: true,
            statistics: !!cats.statistics,
            marketing: !!cats.marketing,
            media: !!cats.media,
            ts: Math.floor(Date.now() / 1000)
        };
        var maxAge = (cfg.lifetimeDays || 180) * 86400;
        var secure = location.protocol === 'https:' ? '; Secure' : '';
        document.cookie = COOKIE + '=' + encodeURIComponent(JSON.stringify(data)) +
            '; Max-Age=' + maxAge + '; Path=/; SameSite=Lax' + secure;
        return data;
    }

    function deleteCookie(name) {
        var host = location.hostname;
        var parts = host.split('.');
        var domains = ['', host];
        for (var i = 1; i < parts.length - 1; i++) {
            domains.push('.' + parts.slice(i).join('.'));
        }
        domains.forEach(function (d) {
            document.cookie = name + '=; Max-Age=0; Path=/' + (d ? '; Domain=' + d : '');
        });
    }

    function activateScripts(consent) {
        var nodes = document.querySelectorAll('script[type="text/plain"][data-o3-consent]');
        Array.prototype.forEach.call(nodes, function (old) {
            var cat = old.getAttribute('data-o3-consent');
            if (!consent[cat] || old.getAttribute('data-o3-done')) { return; }
            var s = document.createElement('script');
            Array.prototype.forEach.call(old.attributes, function (a) {
                if (a.name !== 'type' && a.name !== 'data-o3-consent') {
                    s.setAttribute(a.name, a.value);
                }
            });
            s.text = old.text;
            old.setAttribute('data-o3-done', '1');
            old.parentNode.insertBefore(s, old.nextSibling);
        });
    }

    // Eingebettete Inhalte (YouTube, Google Maps): Platzhalter durch das Original-iframe ersetzen
    function decodeBase64(value) {
        var bytes = Uint8Array.from(atob(value), function (c) { return c.charCodeAt(0); });
        return new TextDecoder('utf-8').decode(bytes);
    }

    function loadEmbed(box) {
        var html;
        try { html = decodeBase64(box.getAttribute('data-o3-embed-html')); } catch (e) { return; }
        var tpl = document.createElement('template');
        tpl.innerHTML = html.trim();
        var node = tpl.content.firstElementChild;
        if (!node || node.tagName !== 'IFRAME' || !box.parentNode) { return; }
        box.parentNode.replaceChild(node, box);
    }

    function loadAllEmbeds() {
        Array.prototype.forEach.call(document.querySelectorAll('.o3-cc-embed'), loadEmbed);
    }

    function apply(consent, previous) {
        activateScripts(consent);
        if (consent.media) { loadAllEmbeds(); }
        // Bei Widerruf: Hinweis, dass bereits geladene Skripte einen Reload brauchen
        var revoked = previous && (
            (previous.statistics && !consent.statistics) ||
            (previous.marketing && !consent.marketing) ||
            (previous.media && !consent.media)
        );
        document.dispatchEvent(new CustomEvent('o3-consent-changed', { detail: consent }));
        if (revoked) { location.reload(); }
    }

    function show() {
        var current = readCookie() || {};
        Array.prototype.forEach.call(banner.querySelectorAll('[data-o3-cat]'), function (el) {
            el.checked = !!current[el.getAttribute('data-o3-cat')];
        });
        banner.hidden = false;
        var first = banner.querySelector('.o3-cc__btn--primary');
        if (first) { first.focus(); }
    }

    function hide() { banner.hidden = true; }

    function save(cats) {
        var previous = readCookie();
        var consent = writeCookie(cats);
        hide();
        apply(consent, previous);
    }

    function selected() {
        var cats = {};
        Array.prototype.forEach.call(banner.querySelectorAll('[data-o3-cat]'), function (el) {
            cats[el.getAttribute('data-o3-cat')] = el.checked;
        });
        return cats;
    }

    banner.addEventListener('click', function (e) {
        var info = e.target.closest('[data-o3-info]');
        if (info) {
            var panel = document.getElementById(info.getAttribute('data-o3-info'));
            if (panel) {
                var open = panel.hidden;
                panel.hidden = !open;
                info.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
            return;
        }
        var btn = e.target.closest('[data-o3-action]');
        if (!btn) { return; }
        switch (btn.getAttribute('data-o3-action')) {
            case 'all':
                save({ statistics: !!cfg.statistics, marketing: !!cfg.marketing, media: !!cfg.media });
                break;
            case 'necessary':
                save({ statistics: false, marketing: false, media: false });
                break;
            case 'save':
                save(selected());
                break;
            case 'toggle':
                var d = document.getElementById('o3-cc-details');
                var saveBtn = banner.querySelector('[data-o3-action="save"]');
                d.hidden = !d.hidden;
                saveBtn.hidden = d.hidden;
                break;
        }
    });

    document.addEventListener('click', function (e) {
        if (e.target.closest('[data-o3-cookie-settings]')) {
            e.preventDefault();
            show();
        }
    });

    document.addEventListener('click', function (e) {
        var button = e.target.closest('[data-o3-embed-load]');
        if (!button) { return; }
        var box = button.closest('.o3-cc-embed');
        if (!box) { return; }
        var always = box.querySelector('[data-o3-embed-always]');
        if (always && always.checked) {
            var current = readCookie() || {};
            var consent = writeCookie({
                statistics: !!current.statistics,
                marketing: !!current.marketing,
                media: true
            });
            apply(consent, current);
        } else {
            loadEmbed(box);
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !banner.hidden && readCookie()) { hide(); }
    });

    window.O3Consent = {
        has: function (cat) {
            var c = readCookie();
            return cat === 'necessary' || !!(c && c[cat]);
        },
        open: show
    };

    var existing = readCookie();
    if (existing) {
        apply(existing, null);
    } else {
        show();
    }
})();
