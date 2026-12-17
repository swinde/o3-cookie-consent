# Datenschutz-Baustein: Cookie-Banner (Einwilligungsverwaltung)

> Entwurf und keine Rechtsberatung. Bitte mit der Datenschutzberatung abstimmen und die Platzhalter in
> `[eckigen Klammern]` ersetzen. Dieser Baustein gehört in jede Datenschutzerklärung, die das Modul einsetzt,
> zusätzlich zu den Bausteinen für die tatsächlich genutzten Dienste (GA4, Meta Pixel, Matomo).

## Cookie-Einwilligung (Cookie-Banner)

Beim ersten Besuch unseres Shops fragen wir über ein Banner ab, welche Cookies und ähnlichen Technologien Sie
zulassen. Sie können alle akzeptieren, nur notwendige zulassen oder die Kategorien einzeln auswählen. Dienste für
Statistik und Marketing werden erst geladen, nachdem Sie eingewilligt haben.

**Welche Daten werden verarbeitet?** Ihre Auswahl speichern wir in einem Cookie mit dem Namen
`o3_cookie_consent`. Es enthält Ihre Entscheidung je Kategorie, den Zeitpunkt der Entscheidung und eine
Versionsnummer des Banners. Personenbezogene Daten wie Ihren Namen oder Ihre IP-Adresse enthält es nicht.

**Technisch notwendige Cookies:** Unabhängig von Ihrer Auswahl setzen wir Cookies, die für den Betrieb des Shops
erforderlich sind, zum Beispiel für den Warenkorb, die Anmeldung und die Sicherheit: [Liste der technisch
notwendigen Cookies Ihres Shops mit Zweck und Laufzeit].

**Speicherdauer:** Das Cookie `o3_cookie_consent` bleibt für [180] Tage gespeichert. Danach fragen wir Sie erneut.
Ändert sich das Banner so, dass eine neue Einwilligung nötig ist, fragen wir Sie ebenfalls erneut.

**Rechtsgrundlage:** Das Cookie ist für den Betrieb des Banners erforderlich und dient dazu, Ihre Entscheidung zu
respektieren und nachweisen zu können (§ 25 Abs. 2 Nr. 2 TDDDG, Art. 6 Abs. 1 lit. f DSGVO, unser berechtigtes
Interesse). Für Dienste, die Sie über das Banner freigeben, gilt Ihre Einwilligung (§ 25 Abs. 1 TDDDG,
Art. 6 Abs. 1 lit. a DSGVO); diese ist bei den jeweiligen Diensten genannt.

**Einwilligung ändern oder widerrufen:** Sie können Ihre Auswahl jederzeit mit Wirkung für die Zukunft ändern,
indem Sie im Servicemenü am Ende jeder Seite auf „Cookie-Einstellungen“ klicken. Die Rechtmäßigkeit der bis zum
Widerruf erfolgten Verarbeitung bleibt unberührt. Bereits gesetzte Cookies können Sie zusätzlich in Ihrem Browser
löschen.

---

## Hinweise zur Anpassung (nicht veröffentlichen)

- **Speicherdauer:** Muss zur Einstellung „Gültigkeit der Einwilligung“ im Modul passen (Standard 180 Tage,
  höchstens 395).
- **Notwendige Cookies:** Prüfen Sie im Browser (Entwicklertools, Reiter „Anwendung/Speicher“), welche Cookies Ihr
  Shop tatsächlich setzt, und tragen Sie sie hier ein. Das Modul kennt Ihre Liste nicht.
- **Nachweis der Einwilligung:** Das Modul speichert Ihre Entscheidung nur im Browser des Besuchers, nicht auf dem
  Server. Sie können die Einwilligung daher nicht im Einzelfall belegen. Wenn Sie das benötigen, sprechen Sie mit
  Ihrer Datenschutzberatung über ein serverseitiges Protokoll. Das wäre ein eigener Ausbau mit eigenen
  Datenschutzfragen und gehört dann ebenfalls in diesen Text.
- **Rechtsgrundlage:** Ob für das Consent-Cookie § 25 Abs. 2 Nr. 2 TDDDG greift und Art. 6 Abs. 1 lit. f DSGVO die
  richtige Grundlage ist, bewerten Datenschutzjuristen unterschiedlich. Klären Sie das mit Ihrer Beratung.
- **Banner-Texte:** Die Texte im Banner stehen in `translations/<Sprache>/cookie_lang.php` des Moduls. Sie sollten
  zu dieser Erklärung passen.
