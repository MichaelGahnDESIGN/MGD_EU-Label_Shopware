# Änderungen

## [2.6.5] - 2026-12-30

- Der Knopf „Jetzt aktualisieren“ bringt das Update jetzt sicher zu Ende, auch wenn automatische Updates aus sind (Baukasten 1.37.1).

## [2.6.4] - 2026-12-30

- Baukasten 1.37.0: Updates kommen jetzt direkt von theme.michael-gahn.de. Automatische Updates sind aus, bis du sie mit deinem Konto einschaltest. Von Hand aktualisieren geht immer ohne Konto.

## [2.6.3] - 2026-12-26

- Baukasten 1.34.0: Updates tragen jetzt ein digitales Wasserzeichen, damit Originaldateien erkennbar bleiben. Dein Plugin läuft wie bisher ohne Konto weiter.

## [2.6.2] - 2026-12-24

- Baukasten 1.33.0: Die freiwillige Integritätsmeldung sendet nur noch einen Gesamt-Wert der Programmdateien (keine Dateinamen). Neu: Hinweise zu Lizenz und Diensten (MGD-HINWEISE.md). Dein Plugin läuft wie bisher ohne Konto weiter.

## [2.6.1] - 2026-12-18

- Der EU-PDF-Anhang wird auch ergänzt, wenn eine andere Erweiterung bereits Anhänge im selben Mail-Datenpaket hinterlegt hat.

## [2.6.0] - 2026-12-18

- Die Bestellbestätigung kann pro Verkaufskanal den offiziellen farbigen EU-Hinweis als PDF in Deutsch oder Englisch enthalten. Ein Hinweis im HTML- und Klartextteil kündigt den Anhang an. Die Option ist bei bestehenden und neuen Installationen zunächst ausgeschaltet.

## [2.5.9] - 2026-12-16

- Neu: Einmal am Tag wird geprüft, ob die Dateien des Plugins noch dem Original entsprechen. Weicht etwas ab, bekommst du einen Hinweis im Admin und eine E-Mail. Es wird nichts abgeschaltet. Baukasten 1.32.0.

## [2.5.8] - 2026-12-13

- Neuer Baukasten 1.25.0: Wenn der Lizenzserver mal nicht erreichbar ist, bleibt Pro jetzt 7 Tage lang an (vorher 2 Tage). Danach läuft das Plugin mit den Free-Funktionen weiter.
- Klarere Hinweise im Lizenzmenü, zum Beispiel bei zu vielen Domains.

## [2.5.7] - 2026-12-13

- Neues Design für MGD Tools: übersichtliche Lizenz-Karte mit Dein Stand, Free-Lizenz einklappbar. Baukasten 1.24.0. Dein Shop (das, was Kunden sehen) ändert sich nicht.

## [2.5.6] - 2026-12-12

- Gemeinsamer MGD-Baukasten 1.23.0: kleine Verbesserungen bei der Konto-Verbindung und bei Link-Farben im Admin. Dein Shop (das, was Kunden sehen) ändert sich nicht.

## [2.5.5] - 2026-12-03

- Icon, Banner und Hinweisfenster nur noch in Schwarz, Weiß und Rot.
- Neuer MGD-Baukasten 1.22.1: einheitliche Seite mit neutralen Farben und besser sichtbarem Fokus.

## [2.5.4] - 2026-12-03

- Ruhigeres MGD-Design ohne KI-Look, eigene Primärfarbe auf Knöpfen und Links hell und dunkel lesbar (Baukasten 1.21.9).

## [2.5.3] - 2026-12-03

- Dunkel-Modus: Fokusrahmen im Katalog gut sichtbar (Baukasten 1.21.6).

## [2.5.2] - 2026-12-03

- Dunkel-Modus: Knöpfe auch unter der Maus gut lesbar (Baukasten 1.21.4).

## [2.5.1] - 2026-12-03

- Dunkel-Modus: alle Knöpfe und Schilder gut lesbar, Umschalter größer (Baukasten 1.21.2).

## [2.5.0] - 2026-12-03

- Einheitliches MGD-Design mit Hell/Dunkel und Umschalter, Konto-Karte ganz oben (Baukasten 1.21.1).

## [2.4.0] - 2026-12-02

- Neue Karte Konto: Shop mit dem Kundenkonto auf theme.michael-gahn.de verbinden (Baukasten 1.20.0).

## [2.2.0] - 2026-11-28

- Baukasten 1.17.0: Anmeldung auch bei Update und Aktivieren, Farbwähler-Verbesserungen.

## [2.1.1] - 2026-11-25

- Aktueller Baukasten, einheitliche Version.

## 1.3.0 – 2026-11-24 (Brückenversion mit Plugin-Baukasten)

- Neue Seite im Admin unter Einstellungen > Erweiterungen > MGD EU Label: Info, Updates mit Knopf „Jetzt aktualisieren“, Weitere Plugins, Installation melden.
- Produktname für die Update-Datei: `mgd-eu-label-shopware`, Katalog-Kennung `plugin-eu-label-shopware`.
- Beim Deinstallieren meldet sich das Plugin bei theme.michael-gahn.de ab.
- Der alte GitHub-Updater (Update-Controller, Stunden-Task) ist nicht mehr angemeldet, die Dateien bleiben bis zur Endversion liegen.
- Einstellungen und Anzeige im Shop bleiben unverändert.
- Nach dem Update auf dem Server: `bin/console cache:clear`, danach `bin/console scheduled-task:register`.

## 1.2.1 – 2026-10-23

- Release-Build verweigert Pakete ohne fertige JavaScript-, CSS- und Grafikdateien.
- Upload und GitHub-Update ohne eigenen Administration-/Theme-Build dokumentiert.
- Veröffentlichung der Dateien bleibt im nativen Shopware-Updateablauf.


## 1.2.0 – 2026-10-22

- Deutsche und englische Einstellungstexte explizit zugeordnet.
- Footer-Link mit Modal als Standard; alte Direktanzeige am Seitenende entfernt.
- Geschlossene Dialoge gegen allgemeine Theme-Anzeigeregeln geschützt.
- Optionaler Produktreiter mit nativer mobiler Offcanvas-Ansicht.
- Render- und Verhaltenstests für Sprache, Schalter und bestehende Produktinhalte ergänzt.


## 1.1.4 – 2026-10-22

- Plugin-Icon lokal eingebunden und im Release-Paket enthalten.
- Darstellung in der Erweiterungsverwaltung ergänzt beziehungsweise verbessert.
- Keine Änderung an Fachlogik, Einstellungen oder Datenbank.

## 1.1.3 – deutsche Standardsprache und kürzerer Update-Check

- Die amtliche deutsche Grafik ist Standard, auch bei englischem Verkaufskanal; Englisch erscheint nur bei expliziter Auswahl.
- Bisher gespeicherte `auto`-Werte bleiben funktionsfähig und zeigen jetzt Deutsch.
- Optionale GitHub-Release-Prüfung von sechs Stunden auf eine Stunde verkürzt; ein Release löst ohne Polling oder manuelle Admin-Aktion keinen sofortigen Updatehinweis aus.
- Keine geänderten Shopware- oder PHP-Anforderungen.

## 1.1.2 – Schließen über den Hintergrund

- Klick oder Tippen auf den abgedunkelten Bereich außerhalb der Lightbox schließt sie.
- Innenabstände, Grafik, Text und begonnene Wisch-/Ziehgesten innerhalb des Dialogs schließen ihn nicht versehentlich.
- Fokus-Rückgabe, Escape und Schließen-Button bleiben erhalten.
- Ausführbarer JavaScript-Regressionstest für die tatsächliche Ereignislogik.
- Versionssprung von 0.1.0 auf 1.1.2 auf ausdrücklichen Kundenwunsch; keine geänderten Plattformanforderungen.

## 0.1.0 – erste Ausbaustufe

- Eigenständiges Shopware-6.7-Plugin für den harmonisierten EU-Gewährleistungshinweis.
- Footer-Lightbox, optionale zusätzliche Anzeigeorte und Verkaufskanal-Einstellungen.
- Unveränderte lokale EU-Originaldateien in Deutsch und Englisch.
- Kontrollierte GitHub-Release-Vorbereitung mit nativem Shopware-Update.
- Paketbau, Sicherheitstests, deutsche README und ausführliches Handbuch.

GARAN-Produktlabels und Elektrogeräte-Rückgabe sind noch keine Funktionen dieser Version.
