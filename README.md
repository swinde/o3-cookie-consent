# Cookie-Consent-Banner für O3-Shop

[English version](README.en.md)

Cookie-Abfrage mit den Kategorien **Notwendig**, **Statistik** und **Marketing** für O3-Shop (DSGVO/TDDDG).
Dienste wie Google Analytics 4, Matomo und das Meta Pixel werden erst nach Einwilligung geladen.

Repository: https://github.com/swinde/o3-cookie-consent

## Funktionen

- Banner mit „Alle akzeptieren“, „Nur notwendige“ und Einzelauswahl der Kategorien
- Info-Symbol (ⓘ) je Kategorie mit Hinweisen zu den eingesetzten Diensten
- Link „Cookie-Einstellungen“ im Servicemenü des Footers, um die Auswahl nachträglich zu ändern
- Google Analytics 4, Matomo und Meta Pixel (mit `ViewContent`, `AddToCart`, `Purchase`) direkt über den Admin
- Testmodus: nichts wird gesendet, die Aufrufe erscheinen in der Browser-Konsole
- Eigene Skripte lassen sich per Attribut bis zur Einwilligung sperren
- Übernimmt die Primärfarbe des Themes (`sPrimaryColor`)
- Deutsch und Englisch

## Voraussetzungen

- O3-Shop (basiert auf OXID eShop 6.x) mit dem Standardtheme
- PHP 8.0 oder neuer

## Installation

Im Shop-Root (dort, wo die `composer.json` des Shops liegt):

```bash
composer require swinde/o3-cookie-consent
```

Der Composer-Plugin des Shops kopiert das Modul nach `source/modules/swinde/o3-cookie-consent/`.

Danach das Modul installieren und aktivieren:

```bash
vendor/bin/oe-console oe:module:install-configuration source/modules/swinde/o3-cookie-consent
vendor/bin/oe-console oe:module:activate swinde_cookie_consent
rm -rf source/tmp/*
```

Alternativ im Admin unter *Erweiterungen > Module* aktivieren. Anschließend unter *Einstellungen* des Moduls
die URLs zu Datenschutzerklärung und Impressum anpassen.

## Aktualisieren

```bash
composer update swinde/o3-cookie-consent
vendor/bin/oe-console oe:module:deactivate swinde_cookie_consent
vendor/bin/oe-console oe:module:activate swinde_cookie_consent
rm -rf source/tmp/*
```

Die Neuaktivierung ist nötig, damit neue Einstellungen und Template-Blöcke registriert werden.

## Deinstallieren

```bash
vendor/bin/oe-console oe:module:deactivate swinde_cookie_consent
composer remove swinde/o3-cookie-consent
rm -rf source/tmp/*
```

## Einstellungen

Im Admin unter *Erweiterungen > Module > Cookie-Consent-Banner > Einstellungen*.

| Gruppe | Einstellung | Bedeutung |
|---|---|---|
| Allgemein | Cookie-Banner aktiv | Schaltet das gesamte Modul ein oder aus |
| Allgemein | Gültigkeit der Einwilligung | Tage, höchstens 395 (Standard 180) |
| Allgemein | URL Datenschutzerklärung, URL Impressum | Links im Banner |
| Kategorien | „Statistik“, „Marketing“ anbieten | Welche Kategorien im Banner erscheinen |
| Menü | Link im Servicemenü anzeigen | Link „Cookie-Einstellungen“ im Footer |
| Tracking | GA4 Measurement-ID | `G-XXXXXXXXXX`, lädt nach Einwilligung „Statistik“ |
| Tracking | GA4: IP-Adresse anonymisieren | In GA4 ohne Wirkung, da Google IP-Adressen dort nicht speichert (bleibt aus Kompatibilitätsgründen) |
| Tracking | Matomo-URL, Matomo Site-ID | https-Adresse der Installation und Site-ID, lädt nach Einwilligung „Statistik“ |
| Tracking | Meta Pixel ID | Nur Ziffern, lädt nach Einwilligung „Marketing“ |
| Tracking | Artikel-ID für Meta | Shop-ID (OXID) oder Artikelnummer; muss zum Produktkatalog bei Meta passen |
| Tracking | Wert bei Kauf | Bestellsumme oder Warenwert nach Rabatt ohne Versand und Gebühren |
| Tracking | Testmodus | Siehe unten |

Ungültige IDs und URLs werden ignoriert. Ist eine Kategorie deaktiviert, wird der zugehörige Dienst nicht
ausgegeben. Bereits fest im Theme oder in anderen Modulen eingebaute Tracking-Skripte vorher entfernen,
sonst laden sie weiterhin ohne Einwilligung.

## Dienste

**Google Analytics 4:** Measurement-ID eintragen, mehr ist nicht nötig.

**Matomo:** Eingebaut sind Seitenaufruf und Link-Tracking, keine E-Commerce-Ereignisse. Die URL muss `https://`
verwenden.

**Meta Pixel:** Neben `PageView` sendet das Modul `ViewContent` (Artikelseite), `AddToCart` und `Purchase`
(Bestellabschluss), jeweils nur mit Marketing-Einwilligung. `Purchase` wird pro Bestellung einmal gesendet.
`AddToCart` erscheint beim nächsten Seitenaufruf nach „In den Warenkorb“.

## Testmodus

Mit dem Schalter „Testmodus“ werden GA4, Matomo und Meta Pixel nicht geladen, und es geht nichts an Google,
Matomo oder Meta. Ersatzfunktionen schreiben die Aufrufe in die Browser-Konsole (Filter: `GA4 TEST`,
`Matomo TEST`, `Meta Pixel TEST`). Dafür müssen Platzhalter-IDs eingetragen sein (GA4 z. B. `G-TEST12345`,
Meta Pixel eine beliebige Ziffernfolge, Matomo eine https-URL und eine Zahl). Vor dem Livegang ausschalten und
die echten IDs eintragen.

## Eigene Skripte sperren

Statt `<script src="...">` im Template:

```html
<script type="text/plain" data-o3-consent="statistics" src="https://example.com/analytics.js"></script>
<script type="text/plain" data-o3-consent="marketing">
    // Inline-Code, läuft erst nach Marketing-Einwilligung
</script>
```

## Link zum erneuten Öffnen

Im Servicemenü steht der Link automatisch. Für eine andere Stelle:

```html
<a href="#" data-o3-cookie-settings>Cookie-Einstellungen</a>
```

## JavaScript-API

```js
O3Consent.has('statistics');  // true/false
O3Consent.open();             // Banner öffnen
document.addEventListener('o3-consent-changed', function (e) { console.log(e.detail); });
```

## Anpassung an das Theme

Das Modul hängt sich an zwei Template-Blöcke des Standardthemes, siehe `metadata.php`:

- `base_js` in `layout/base.tpl`: Banner, Skripte und Tracking
- `footer_services_items` in `widget/footer/services.tpl`: Link im Servicemenü

Hat ein eigenes Theme diese Templates oder Blöcke nicht, `template` und `block` in `metadata.php` anpassen.

## Datenschutz

- Das Modul speichert ein eigenes Cookie `o3_cookie_consent` (Auswahl, Zeitpunkt, Version). Es ist notwendig
  und enthält kein Tracking.
- Textentwürfe für die Datenschutzerklärung liegen in `docs/datenschutz/`: `ga4.md`, `meta-pixel.md` und
  `matomo.md`. Sie sind keine Rechtsberatung und müssen an den eigenen Betrieb angepasst werden.
- Der Nachweis der Einwilligung liegt nur im Cookie im Browser, auf dem Server wird nichts protokolliert.
- Ob die Einbindung rechtlich ausreicht, mit der Datenschutzberatung klären.

## Bekannte Grenzen

- Die Meta-Pixel-Ereignisse wurden im Testmodus gegen die Browser-Konsole geprüft, nicht gegen ein echtes
  Meta-Konto. Vor dem Einsatz im Events Manager unter „Test-Ereignisse“ prüfen.
- Pro „In den Warenkorb“ wird ein Artikel erfasst. Mehrere Artikel gleichzeitig (`aproducts`) und
  Mengenänderungen im Warenkorb werden nicht gemeldet.
- Füllt ein Theme den Warenkorb per AJAX, erscheint `AddToCart` erst beim nächsten vollständigen Seitenaufruf.
- Ereignisse für die Seite, auf der die Einwilligung erst erteilt wird, fehlen. Sie gelten ab dem nächsten
  Seitenaufruf.

## Hinweis zur Entstehung

Dieses Modul wurde mit Unterstützung der KI Claude (Anthropic) entwickelt. Quelltext, Texte und Dokumentation
sind im Dialog zwischen dem Autor und der KI entstanden. Der Autor hat das Modul in einem O3-Shop installiert,
getestet und angepasst. Es kann trotzdem Fehler enthalten. Vor dem produktiven Einsatz bitte selbst prüfen,
besonders die Tracking-Ereignisse und die Datenschutztexte. Die Lizenz bleibt davon unberührt.

## Mitwirken

Fehler und Wünsche bitte als Issue im GitHub-Repository melden. Für Rückmeldungen zum Meta Pixel ist es hilfreich,
Theme, O3-Shop-Version und den Block aus der Konsole (Testmodus) anzugeben.

## Lizenz

Copyright (C) 2026 Steffen Winde

Dieses Modul steht unter der GNU General Public License, Version 3 oder (nach Wahl) jeder späteren Version.
Den vollständigen Text enthält die Datei `LICENSE`.