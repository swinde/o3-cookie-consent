# Datenschutz-Baustein: YouTube und Google Maps (Kategorie „Externe Medien“)

> Entwurf und keine Rechtsberatung. Bitte mit der Datenschutzberatung abstimmen und die Platzhalter in
> `[eckigen Klammern]` ersetzen. Nur verwenden, wenn Sie YouTube-Videos und/oder Google-Maps-Karten einbetten und die
> Kategorie „Externe Medien“ im Modul aktiv ist. Löschen Sie den Teil, der nicht zutrifft.

## Eingebettete Inhalte (Kategorie „Externe Medien“)

Auf einigen Seiten betten wir Videos von YouTube und Karten von Google Maps ein. Diese Inhalte laden wir erst,
nachdem Sie im Cookie-Banner in die Kategorie „Externe Medien“ eingewilligt oder auf der jeweiligen Seite auf
„Inhalt laden“ geklickt haben. Bis dahin sehen Sie einen Platzhalter, und es werden keine Daten an den Anbieter
übertragen. Mit der Option „Externe Medien immer laden“ speichern Sie Ihre Einwilligung für alle weiteren
eingebetteten Inhalte.

**Anbieter:** YouTube und Google Maps werden von Google Ireland Limited, Gordon House, Barrow Street, Dublin 4,
Irland („Google“) betrieben.

**Welche Daten werden verarbeitet?** Sobald ein Inhalt geladen wird, übermittelt Ihr Browser Daten an Google, zum
Beispiel Ihre IP-Adresse, Browser- und Geräteinformationen, die aufgerufene Seite und den Zeitpunkt. Google kann
Cookies setzen oder auslesen und Ihr Nutzungsverhalten erfassen. Sind Sie bei einem Google-Konto angemeldet, kann
Google die Nutzung Ihrem Konto zuordnen.

**Wofür?** Wir nutzen die Einbettungen, um Ihnen Videos und Kartenmaterial direkt auf unserer Seite zu zeigen
[z. B. unseren Standort].

**Rechtsgrundlage:** § 25 Abs. 1 TDDDG und Art. 6 Abs. 1 lit. a DSGVO (Ihre Einwilligung).

**Drittlandübermittlung:** Daten können an Google LLC in den USA übermittelt werden. Google LLC ist unter dem
EU-US Data Privacy Framework zertifiziert; Grundlage ist der Angemessenheitsbeschluss der EU-Kommission vom
10. Juli 2023.

**Widerruf:** Sie können Ihre Einwilligung jederzeit mit Wirkung für die Zukunft widerrufen, indem Sie im
Servicemenü am Ende jeder Seite auf „Cookie-Einstellungen“ klicken und die Kategorie „Externe Medien“ abwählen.
Danach laden wir die Seite neu, damit bereits geladene Inhalte verschwinden.

Weitere Informationen: [Link zur Datenschutzerklärung von Google]

---

## Hinweise zur Anpassung (nicht veröffentlichen)

- **Nur iframes:** Das Modul ersetzt eingebettete `<iframe>`-Elemente von YouTube (auch `youtube-nocookie.com`) und
  Google Maps in der fertigen Seite. Karten, die per JavaScript-API geladen werden, und andere Anbieter (Vimeo,
  OpenStreetMap usw.) erfasst es nicht.
- **`youtube-nocookie.com`:** Der erweiterte Datenschutzmodus ersetzt keine Einwilligung. Auch dabei werden Daten
  übertragen. Das Modul sperrt deshalb beide Adressen.
- **Eingebettet über Vorschaubilder:** Das Modul lädt keine Vorschaubilder von YouTube vor, der Platzhalter ist
  absichtlich neutral.
- **Data Privacy Framework:** Zertifizierung auf dataprivacyframework.gov prüfen. Fällt der
  Angemessenheitsbeschluss, muss der Absatz zur Drittlandübermittlung angepasst werden.
- **Banner-Texte:** Die Texte im Banner und im Platzhalter stehen in `translations/<Sprache>/cookie_lang.php`
  (`CC_INFO_MEDIA`, `CC_EMBED_...`). Sie sollten zu dieser Erklärung passen.
