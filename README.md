# Cookie-Consent-Banner für O3-Shop

## Installation
1. Modul nach `source/modules/swinde/o3-cookie-consent/` kopieren (oder per Composer/path-Repository).
2. Im Admin unter *Erweiterungen > Module* aktivieren, oder:
   `vendor/bin/oe-console oe:module:activate swinde_cookie_consent`
3. `source/tmp/` leeren.
4. Unter *Einstellungen* des Moduls die URLs zu Datenschutz und Impressum anpassen.

## Google Analytics 4 und Meta Pixel
Im Admin unter den Moduleinstellungen (Gruppe "Tracking") eintragen:
- **GA4 Measurement-ID** (`G-XXXXXXXXXX`) – lädt erst nach Einwilligung "Statistik"
- **Meta Pixel ID** (nur Ziffern) – lädt erst nach Einwilligung "Marketing"

Ungültige IDs werden ignoriert. Ist die jeweilige Kategorie deaktiviert, wird nichts ausgegeben.
Bestehende, fest eingebaute GA-/Pixel-Snippets (Theme, andere Module) vorher entfernen,
sonst laden sie weiterhin ohne Einwilligung.

### Meta-Pixel-Ereignisse
Das Modul sendet `ViewContent` (Artikelseite), `AddToCart` und `Purchase` (Bestellabschluss),
jeweils nur mit Marketing-Einwilligung. `Purchase` wird pro Bestellung einmal gesendet.
Zwei Einstellungen (Gruppe "Tracking") passen die Daten an deinen Meta-Katalog an:
- **Artikel-ID für Meta:** Shop-ID (OXID) oder Artikelnummer. Sie muss zur ID in deinem Produktkatalog bei Meta passen.
- **Wert bei Kauf:** Bestellsumme (inkl. Versand und Gebühren) oder Warenwert nach Rabatt ohne Versand und Gebühren.

Hinweis: Die Ereignisse wurden gegen die Browser-Konsole (Testmodus) geprüft, nicht gegen ein echtes
Meta-Konto. Prüfe sie vor dem Einsatz im Events Manager (Test-Ereignisse).

### Matomo
Im Admin (Gruppe "Tracking") die **Matomo-URL** (nur https, z. B. `https://matomo.example.org/`) und die
**Site-ID** eintragen. Matomo lädt wie GA4 erst nach Einwilligung "Statistik". Eingebaut sind Seitenaufruf und
Link-Tracking, keine E-Commerce-Ereignisse. Ungültige Eingaben werden ignoriert.

### Testmodus (GA4, Matomo, Meta Pixel)
Mit dem Schalter "Testmodus" werden die Dienste nicht geladen und nichts wird an Google, Matomo oder Meta gesendet.
Stattdessen schreiben Ersatzfunktionen die Aufrufe in die Browser-Konsole (Filter: `GA4 TEST`, `Matomo TEST`,
`Meta Pixel TEST`). Dafür müssen Platzhalter-IDs eingetragen sein (GA4 z. B. `G-TEST12345`, Meta Pixel eine
beliebige Ziffernfolge, Matomo eine https-URL und eine Zahl). Vor dem Livegang ausschalten und echte IDs eintragen.

## Weitere Skripte erst nach Einwilligung laden
Statt `<script src="...">` im Template:

    <script type="text/plain" data-o3-consent="statistics" src="https://example.com/analytics.js"></script>
    <script type="text/plain" data-o3-consent="marketing">
        // Inline-Code, läuft erst nach Marketing-Einwilligung
    </script>

## Link im Servicemenü
Der Link "Cookie-Einstellungen" steht in `widget/footer/services.tpl` (Standardtheme) als erster Eintrag
im Block `footer_services_items`; danach folgt der Original-Inhalt des Blocks.
Im Admin (Gruppe "Menü") lässt er sich abschalten. Hat dein Theme dieses Template oder den Block nicht,
passe `block`/`template` in `metadata.php` an oder setze den Link von Hand (siehe unten).

## Link zum erneuten Öffnen (z. B. im Footer)

    <a href="#" data-o3-cookie-settings>Cookie-Einstellungen</a>

## JavaScript-API
    O3Consent.has('statistics');  // true/false
    O3Consent.open();             // Banner öffnen
    document.addEventListener('o3-consent-changed', function (e) { console.log(e.detail); });

## Hinweise
- Das Modul speichert nur ein eigenes Cookie `o3_cookie_consent` (notwendig, kein Tracking).
- Ob Ihre Einbindung rechtlich ausreicht, klären Sie bitte mit Ihrer Datenschutzberatung.
- Template-Block `base_js` in `layout/base.tpl` existiert in den Standard-Themes (Flow/Wave).
  Bei eigenem Theme ggf. in `metadata.php` anpassen.

## Datenschutz-Bausteine
Im Ordner `docs/datenschutz/` liegen Textentwürfe für die Datenschutzerklärung: `ga4.md`, `meta-pixel.md`
und `matomo.md`. Sie sind keine Rechtsberatung und müssen an den eigenen Betrieb angepasst werden.

## Lizenz
Copyright (C) 2026 Steffen Winde

Dieses Modul steht unter der GNU General Public License, Version 3 oder (nach Ihrer Wahl) jeder späteren Version.
Den vollständigen Text finden Sie in der Datei `LICENSE`.

Das Modul wurde mit KI Claude programmiert.
