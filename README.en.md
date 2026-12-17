# Cookie consent banner for O3-Shop

[Deutsche Version](README.md)

Cookie consent with the categories **Necessary**, **Statistics** and **Marketing** for O3-Shop (GDPR/ePrivacy).
Services such as Google Analytics 4, Matomo and the Meta Pixel are loaded only after consent.

Repository: https://github.com/swinde/o3-cookie-consent

## Features

- Banner with "Accept all", "Necessary only" and per-category selection
- Info icon (ⓘ) per category with notes on the services in use
- "Cookie settings" link in the footer service menu to change the choice later
- Google Analytics 4, Matomo and Meta Pixel (with `ViewContent`, `AddToCart`, `Purchase`) configured in the admin
- Test mode: nothing is sent, calls appear in the browser console
- Your own scripts can be blocked until consent with a simple attribute
- YouTube videos and Google Maps (iframes, e.g. in category descriptions) are replaced by a placeholder until consent
- Uses the theme's primary colour (`sPrimaryColor`)
- German and English

## Requirements

- O3-Shop (based on OXID eShop 6.x) with the default theme
- PHP 8.0 or newer

## Installation

In the shop root (where the shop's `composer.json` is):

```bash
composer require swinde/o3-cookie-consent
```

The shop's Composer plugin copies the module to `source/modules/swinde/o3-cookie-consent/`.
Then install and activate it:

```bash
vendor/bin/oe-console oe:module:install-configuration source/modules/swinde/o3-cookie-consent
vendor/bin/oe-console oe:module:activate swinde_cookie_consent
rm -rf source/tmp/*
```

Alternatively activate it in the admin under *Extensions > Modules*. Then open the module's *Settings* and set the
URLs of your privacy policy and imprint.

## Updating

```bash
composer update swinde/o3-cookie-consent
vendor/bin/oe-console oe:module:deactivate swinde_cookie_consent
vendor/bin/oe-console oe:module:activate swinde_cookie_consent
rm -rf source/tmp/*
```

Re-activation is needed so that new settings and template blocks are registered.

## Uninstalling

```bash
vendor/bin/oe-console oe:module:deactivate swinde_cookie_consent
composer remove swinde/o3-cookie-consent
rm -rf source/tmp/*
```

## Settings

In the admin under *Extensions > Modules > Cookie consent banner > Settings*.

| Group | Setting | Meaning |
|---|---|---|
| General | Cookie banner active | Turns the whole module on or off |
| General | Consent lifetime | Days, at most 395 (default 180) |
| General | Privacy policy URL, imprint URL | Links shown in the banner |
| Categories | Offer "Statistics" / "Marketing" / "External media" | Which categories appear in the banner |
| Menu | Show link in service menu | "Cookie settings" link in the footer |
| Tracking | GA4 measurement ID | `G-XXXXXXXXXX`, loads after "Statistics" consent |
| Tracking | GA4: anonymize IP address | Has no effect in GA4 because Google does not store IPs there (kept for compatibility) |
| Tracking | Matomo URL, Matomo site ID | https address of your installation and site ID, loads after "Statistics" consent |
| Tracking | Meta Pixel ID | Digits only, loads after "Marketing" consent |
| Tracking | Product ID sent to Meta | Shop ID (OXID) or article number; must match your Meta catalog |
| Tracking | Purchase value | Order total, or goods value after discounts excluding shipping and fees |
| Tracking | Test mode | See below |

Invalid IDs and URLs are ignored. If a category is disabled, its services are not output. Remove tracking scripts
that are hard-coded in your theme or other modules, otherwise they keep loading without consent.

## Services

**Google Analytics 4:** Enter the measurement ID, nothing more is needed.

**Matomo:** Page views and link tracking are included, but no e-commerce events. The URL must use `https://`.

**Meta Pixel:** Besides `PageView` the module sends `ViewContent` (product page), `AddToCart` and `Purchase`
(order confirmation), each only with marketing consent. `Purchase` is sent once per order. `AddToCart` appears on
the next page load after "Add to cart".

## Test mode

With "Test mode" on, GA4, Matomo and the Meta Pixel are not loaded and nothing is sent to Google, Matomo or Meta.
Replacement functions write the calls to the browser console (filters: `GA4 TEST`, `Matomo TEST`,
`Meta Pixel TEST`). Placeholder IDs must be entered for this (e.g. `G-TEST12345` for GA4, any string of digits for
the Meta Pixel, an https URL and a number for Matomo). Switch it off and enter the real IDs before going live.

## External media (YouTube, Google Maps)

With the "External media" category active, the module replaces every `<iframe>` from YouTube (also
`youtube-nocookie.com`) and Google Maps in the rendered page with a placeholder that has a notice and a
"Load content" button. Editors do not have to change CMS pages or product or category descriptions. A visitor can
load a single item or release the category with "Always load external media"; anyone who allowed it in the banner
sees the content right away. The original iframe is kept inside the placeholder and inserted only after release.

Maps loaded through the JavaScript API and other providers are not covered. Block such scripts with
`data-o3-consent="media"` as described below. If the category is switched off in the settings, all iframes stay
unchanged.

## Blocking your own scripts

Instead of `<script src="...">` in a template:

```html
<script type="text/plain" data-o3-consent="statistics" src="https://example.com/analytics.js"></script>
<script type="text/plain" data-o3-consent="marketing">
    // inline code, runs only after marketing consent
</script>
```

## Link to reopen the banner

The service menu link is added automatically. For another place:

```html
<a href="#" data-o3-cookie-settings>Cookie settings</a>
```

## JavaScript API

```js
O3Consent.has('statistics');  // true/false
O3Consent.open();             // open the banner
document.addEventListener('o3-consent-changed', function (e) { console.log(e.detail); });
```

## Theme adaptation

The module hooks into two template blocks of the default theme, see `metadata.php`:

- `base_js` in `layout/base.tpl`: banner, scripts and tracking
- `footer_services_items` in `widget/footer/services.tpl`: link in the service menu

In addition the module extends the class `OxidEsales\Eshop\Core\Output` to replace YouTube and Google Maps iframes
in the rendered page. This does not depend on the theme.

If a custom theme lacks these templates or blocks, adjust `template` and `block` in `metadata.php`.

## Privacy

- The module stores its own cookie `o3_cookie_consent` (choice, time, version). It is necessary and contains no
  tracking.
- Draft texts for your privacy policy are in `docs/datenschutz/` (`cookie-consent.md` for the banner, always needed; `ga4.md`, `meta-pixel.md`, `matomo.md`, `youtube-maps.md`). They are
  written in German for German law, are not legal advice and must be adapted to your business.
- Proof of consent is kept only in the browser cookie; nothing is logged on the server.
- Ask your data protection advisor whether the setup is legally sufficient for you.

## Known limitations

- The Meta Pixel events were checked in test mode against the browser console, not against a real Meta account.
  Verify them in Events Manager under "Test events" before use.
- One product is recorded per "Add to cart". Several products at once (`aproducts`) and quantity changes in the
  basket are not reported.
- If a theme fills the basket via AJAX, `AddToCart` appears only on the next full page load.
- Events on the page where consent is first given are missing; tracking applies from the next page load.
- External media: only `<iframe>` embeds from YouTube and Google Maps are replaced. Iframes created later by
  JavaScript and other providers (Vimeo, OpenStreetMap, etc.) are not covered. The replacement has not been checked in
  every theme; if the filter finds something unexpected, the page stays unchanged.

## How this module was made

This module was developed with the help of the AI Claude (Anthropic). Source code, texts and documentation were
created in a dialogue between the author and the AI. The author installed, tested and adjusted the module in an
O3-Shop. It may still contain errors. Please check it yourself before production use, especially the tracking
events and the privacy texts. The licence is not affected by this.

## Contributing

Please report bugs and requests as an issue in the GitHub repository. For Meta Pixel feedback it helps to include
your theme, O3-Shop version and the block from the console (test mode).

## Licence

Copyright (C) 2026 Steffen Winde

This module is licensed under the GNU General Public License, version 3 or (at your option) any later version.
The full text is in the file `LICENSE`.
