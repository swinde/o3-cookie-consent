[{$smarty.block.parent}]
[{if $oViewConf->isCookieConsentActive()}]
    [{assign var="ccCfg" value=$oViewConf->getCookieConsentConfig()}]
    <link rel="stylesheet" href="[{$oViewConf->getModuleUrl('swinde_cookie_consent', 'out/src/css/cookie-consent.css')}]">

    <div id="o3-cc" class="o3-cc" style="--o3-cc-primary: [{$oViewConf->getCookieConsentPrimaryColor()}]; --o3-cc-on-primary: [{$oViewConf->getCookieConsentPrimaryTextColor()}];" role="dialog" aria-modal="true" aria-labelledby="o3-cc-title" hidden>
        <div class="o3-cc__box">
            <h2 id="o3-cc-title" class="o3-cc__title">[{oxmultilang ident="CC_TITLE"}]</h2>
            <p class="o3-cc__text">[{oxmultilang ident="CC_TEXT"}]</p>

            <div class="o3-cc__details" id="o3-cc-details" hidden>
                <div class="o3-cc__catwrap">
                    <label class="o3-cc__cat">
                        <input type="checkbox" checked disabled>
                        <span><strong>[{oxmultilang ident="CC_CAT_NECESSARY"}]</strong><br>[{oxmultilang ident="CC_CAT_NECESSARY_DESC"}]</span>
                    </label>
                    <button type="button" class="o3-cc__info" data-o3-info="o3-cc-info-necessary" aria-expanded="false" aria-controls="o3-cc-info-necessary" aria-label="[{oxmultilang ident="CC_INFO_LABEL"}]"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 11v6M12 7.5v.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
                    <div class="o3-cc__infotext" id="o3-cc-info-necessary" hidden>
                        [{oxmultilang ident="CC_INFO_NECESSARY"}]
                        [{oxmultilang ident="CC_INFO_DAYS" args=$ccCfg.lifetimeDays}]
                    </div>
                </div>
                [{if $ccCfg.statistics}]
                <div class="o3-cc__catwrap">
                    <label class="o3-cc__cat">
                        <input type="checkbox" data-o3-cat="statistics">
                        <span><strong>[{oxmultilang ident="CC_CAT_STATISTICS"}]</strong><br>[{oxmultilang ident="CC_CAT_STATISTICS_DESC"}]</span>
                    </label>
                    <button type="button" class="o3-cc__info" data-o3-info="o3-cc-info-statistics" aria-expanded="false" aria-controls="o3-cc-info-statistics" aria-label="[{oxmultilang ident="CC_INFO_LABEL"}]"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 11v6M12 7.5v.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
                    <div class="o3-cc__infotext" id="o3-cc-info-statistics" hidden>
                        [{if $oViewConf->getCookieConsentGa4Id()}]
                            [{oxmultilang ident="CC_INFO_GA4"}]
                        [{/if}]
                        [{if $oViewConf->isCookieConsentMatomoActive()}]
                            [{oxmultilang ident="CC_INFO_MATOMO"}]
                        [{/if}]
                        [{if !$oViewConf->getCookieConsentGa4Id() && !$oViewConf->isCookieConsentMatomoActive()}]
                            [{oxmultilang ident="CC_INFO_STATISTICS"}]
                        [{/if}]
                        <a href="[{$ccCfg.privacyUrl|escape}]">[{oxmultilang ident="CC_INFO_MORE"}]</a>
                    </div>
                </div>
                [{/if}]
                [{if $ccCfg.marketing}]
                <div class="o3-cc__catwrap">
                    <label class="o3-cc__cat">
                        <input type="checkbox" data-o3-cat="marketing">
                        <span><strong>[{oxmultilang ident="CC_CAT_MARKETING"}]</strong><br>[{oxmultilang ident="CC_CAT_MARKETING_DESC"}]</span>
                    </label>
                    <button type="button" class="o3-cc__info" data-o3-info="o3-cc-info-marketing" aria-expanded="false" aria-controls="o3-cc-info-marketing" aria-label="[{oxmultilang ident="CC_INFO_LABEL"}]"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 11v6M12 7.5v.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
                    <div class="o3-cc__infotext" id="o3-cc-info-marketing" hidden>
                        [{if $oViewConf->getCookieConsentMetaPixelId()}]
                            [{oxmultilang ident="CC_INFO_META"}]
                        [{else}]
                            [{oxmultilang ident="CC_INFO_MARKETING"}]
                        [{/if}]
                        <a href="[{$ccCfg.privacyUrl|escape}]">[{oxmultilang ident="CC_INFO_MORE"}]</a>
                    </div>
                </div>
                [{/if}]
                [{if $ccCfg.media}]
                <div class="o3-cc__catwrap">
                    <label class="o3-cc__cat">
                        <input type="checkbox" data-o3-cat="media">
                        <span><strong>[{oxmultilang ident="CC_CAT_MEDIA"}]</strong><br>[{oxmultilang ident="CC_CAT_MEDIA_DESC"}]</span>
                    </label>
                    <button type="button" class="o3-cc__info" data-o3-info="o3-cc-info-media" aria-expanded="false" aria-controls="o3-cc-info-media" aria-label="[{oxmultilang ident="CC_INFO_LABEL"}]"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 11v6M12 7.5v.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
                    <div class="o3-cc__infotext" id="o3-cc-info-media" hidden>
                        [{oxmultilang ident="CC_INFO_MEDIA"}]
                        <a href="[{$ccCfg.privacyUrl|escape}]">[{oxmultilang ident="CC_INFO_MORE"}]</a>
                    </div>
                </div>
                [{/if}]
            </div>

            <div class="o3-cc__buttons">
                <button type="button" class="o3-cc__btn" data-o3-action="necessary">[{oxmultilang ident="CC_BTN_NECESSARY"}]</button>
                <button type="button" class="o3-cc__btn" data-o3-action="toggle">[{oxmultilang ident="CC_BTN_SETTINGS"}]</button>
                <button type="button" class="o3-cc__btn" data-o3-action="save" hidden>[{oxmultilang ident="CC_BTN_SAVE"}]</button>
                <button type="button" class="o3-cc__btn o3-cc__btn--primary" data-o3-action="all">[{oxmultilang ident="CC_BTN_ALL"}]</button>
            </div>

            <p class="o3-cc__links">
                <a href="[{$ccCfg.privacyUrl|escape}]">[{oxmultilang ident="CC_PRIVACY"}]</a>
                &middot;
                <a href="[{$ccCfg.imprintUrl|escape}]">[{oxmultilang ident="CC_IMPRINT"}]</a>
            </p>
        </div>
    </div>

    <script>window.O3_CC_CONFIG = [{$oViewConf->getCookieConsentJson() nofilter}];</script>
    <script src="[{$oViewConf->getModuleUrl('swinde_cookie_consent', 'out/src/js/cookie-consent.js')}]"></script>

    [{* Google Analytics 4: lädt erst nach Einwilligung "Statistik" *}]
    [{assign var="ccGa4" value=$oViewConf->getCookieConsentGa4Id()}]
    [{if $ccGa4}]
        [{if $oViewConf->isCookieConsentTestMode()}]
        <script type="text/plain" data-o3-consent="statistics">
            /* TESTMODUS: Es wird nichts an Google gesendet, Aufrufe erscheinen nur in der Konsole. */
            window.dataLayer = window.dataLayer || [];
            window.gtag = function () {
                console.log('[GA4 TEST]', Array.prototype.slice.call(arguments));
            };
            console.info('[GA4 TEST] Testmodus aktiv, keine Daten an Google.');
            gtag('js', new Date());
            gtag('config', '[{$ccGa4}]'[{if $oViewConf->isCookieConsentGa4Anonymize()}], { 'anonymize_ip': true }[{/if}]);
        </script>
        [{else}]
        <script type="text/plain" data-o3-consent="statistics" async src="https://www.googletagmanager.com/gtag/js?id=[{$ccGa4}]"></script>
        <script type="text/plain" data-o3-consent="statistics">
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '[{$ccGa4}]'[{if $oViewConf->isCookieConsentGa4Anonymize()}], { 'anonymize_ip': true }[{/if}]);
        </script>
        [{/if}]
    [{/if}]

    [{* Matomo: lädt erst nach Einwilligung "Statistik" *}]
    [{if $oViewConf->isCookieConsentMatomoActive()}]
        [{if $oViewConf->isCookieConsentTestMode()}]
        <script type="text/plain" data-o3-consent="statistics">
            /* TESTMODUS: Es wird nichts an Matomo gesendet, Aufrufe erscheinen nur in der Konsole. */
            (function (cfg) {
                window._paq = { push: function (c) { console.log('[Matomo TEST]', c); } };
                console.info('[Matomo TEST] Testmodus aktiv, keine Daten an Matomo.');
                _paq.push(['setTrackerUrl', cfg.url + 'matomo.php']);
                _paq.push(['setSiteId', cfg.siteId]);
                _paq.push(['trackPageView']);
                _paq.push(['enableLinkTracking']);
            })([{$oViewConf->getCookieConsentMatomoJson() nofilter}]);
        </script>
        [{else}]
        <script type="text/plain" data-o3-consent="statistics">
            (function (cfg) {
                var _paq = window._paq = window._paq || [];
                _paq.push(['trackPageView']);
                _paq.push(['enableLinkTracking']);
                _paq.push(['setTrackerUrl', cfg.url + 'matomo.php']);
                _paq.push(['setSiteId', cfg.siteId]);
                var g = document.createElement('script'), s = document.getElementsByTagName('script')[0];
                g.async = true;
                g.src = cfg.url + 'matomo.js';
                s.parentNode.insertBefore(g, s);
            })([{$oViewConf->getCookieConsentMatomoJson() nofilter}]);
        </script>
        [{/if}]
    [{/if}]

    [{* Meta Pixel: lädt erst nach Einwilligung "Marketing" *}]
    [{assign var="ccPixel" value=$oViewConf->getCookieConsentMetaPixelId()}]
    [{if $ccPixel}]
        [{if $oViewConf->isCookieConsentTestMode()}]
        <script type="text/plain" data-o3-consent="marketing">
            /* TESTMODUS: Es wird nichts an Meta gesendet, Ereignisse erscheinen nur in der Konsole. */
            window.fbq = function () {
                console.log('[Meta Pixel TEST]', Array.prototype.slice.call(arguments));
            };
            console.info('[Meta Pixel TEST] Testmodus aktiv, keine Daten an Meta.');
            fbq('init', '[{$ccPixel}]');
            fbq('track', 'PageView');
        </script>
        [{else}]
        <script type="text/plain" data-o3-consent="marketing">
            !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
            n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
            document,'script','https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '[{$ccPixel}]');
            fbq('track', 'PageView');
        </script>
        [{/if}]
        [{* Ereignisse dieser Seite: ViewContent, AddToCart, Purchase (nur mit Marketing-Einwilligung) *}]
        [{assign var="ccEvents" value=$oViewConf->getCookieConsentPixelEventsJson()}]
        [{if $ccEvents != '[]'}]
            <script type="text/plain" data-o3-consent="marketing">
                (function (events) {
                    events.forEach(function (e) { fbq('track', e.name, e.params); });
                })([{$ccEvents nofilter}]);
            </script>
        [{/if}]
    [{/if}]
[{/if}]
