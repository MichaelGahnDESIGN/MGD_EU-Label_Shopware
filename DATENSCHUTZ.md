# Datenschutz: MGD EU Label (Shopware 6)

**Entwurf, bitte anwaltlich prüfen lassen.** Grundlage ist nur der Programmcode. Was auf den Gegenstellen (Servern) passiert, wurde nicht geprüft.

## Kurz gesagt

- Das Plugin zeigt Hinweise zur Garantie an. Besucher- und Kundendaten werden laut Code nicht an andere Stellen gesendet.
- Links zu Seiten der EU öffnet der Besucher nur, wenn er sie selbst anklickt.
- Automatische Updates sind **ab Werk aus**. Erst wenn du sie einschaltest, meldet sich das Plugin bei theme.michael-gahn.de.

## Welche Daten werden gespeichert?

| Daten | Wo |
|---|---|
| Einstellungen für die Hinweise | Shopware-Konfiguration |
| Zufällige Installations-ID, Schlüssel, Zwischenspeicher | Shopware-Konfiguration |
| Sicherungen bei einer vorbereiteten Aktualisierung (nur Plugin-Dateien) | auf dem Server |
| Bilder für die Liste „Weitere Plugins“ | Ordner `var/mgd-kit` |

Eigene Kundentabellen wurden im Code nicht gefunden.

## Was passiert beim Deinstallieren?

- Der Eintrag auf der Plattform wird gelöscht (wenn sie erreichbar ist).
- Ohne „Daten behalten“ entfernt das Plugin die Einträge des gemeinsamen Grundbausteins. Die übrigen Einstellungen verwaltet Shopware (nicht in einem Shop geprüft).

## Was geht wohin?

Die Verbindungen in dieser Tabelle startet der Server deines Shops. Die Gegenstelle sieht dabei technisch bedingt die IP-Adresse des Servers und eine Programmkennung.

| Zweck und Zeitpunkt | Ziel-Adresse | Gesendete Angaben |
|---|---|---|
| Automatische Updates, nur wenn du sie einschaltest: beim Einschalten, Installieren, Aktivieren, Aktualisieren, dann höchstens 1x am Tag | `https://theme.michael-gahn.de/api/v1/updates/mgd-eu-label-shopware.json` | Installations-ID, Shopsystem, Shop-Domain, Plugin-Version, später zusätzlich der vergebene Schlüssel |
| Abmelden: Schalter aus oder Deinstallation | `https://theme.michael-gahn.de/api/v1/installs` | Produktname, Installations-ID, Schlüssel |
| Klick auf „Jetzt prüfen“ (geht auch mit ausgeschaltetem Schalter) | `https://theme.michael-gahn.de/plugin-updates/mgd-eu-label-shopware.json` | keine Shopdaten |
| Zweiter Update-Weg: auf Klick oder stündlich, wenn die Automatik eingeschaltet ist (ab Werk aus) | `https://api.github.com/repos/…/releases/latest` und Download von GitHub | keine Shopdaten |
| Liste „Weitere Plugins“ samt Bildern | `https://theme.michael-gahn.de/api/v1/recommendations/shopware6.json` | keine Shopdaten |
| Konto verbinden: Statusabfrage, Verbinden und Trennen | `https://theme.michael-gahn.de/api/connect/…` | Produktname, Installations-ID, Schlüssel. Beim Verbinden ruft die Plattform zur Bestätigung deinen Shop auf. |

- Links zu `europa.eu`, `eur-lex.europa.eu` und `commission.europa.eu`: Erst beim Anklicken sieht die Zielseite die IP-Adresse des Besuchers.
- Lizenzprüfung: in diesem Plugin ausgeschaltet.
- Eine Feedback-Funktion wurde im Code nicht gefunden.

**Abschalten:** In der Verwaltung des Plugins den Schalter „Automatische Updates“ ausschalten.

## Cookies und Browser-Speicher

- Shop-Besucher: Im Plugin-Code wurden keine Cookies und kein Browser-Speicher gefunden.

## Textbaustein für die Datenschutzerklärung

> **Garantiehinweise**
> Verantwortlich ist [Name und Anschrift]. Wir zeigen in unserem Shop Hinweise zur gesetzlichen und gewerblichen Garantie an. Diese Anzeige verarbeitet keine zusätzlichen Daten von Ihnen. Einige Hinweise enthalten Links zu Seiten der Europäischen Union. Erst wenn Sie einen solchen Link anklicken, verarbeitet der Betreiber der Zielseite Ihre Daten nach seinen eigenen Regeln.

## Nicht geprüft

- Speicherdauer, Protokolle und Empfänger auf theme.michael-gahn.de, GitHub und den EU-Seiten.
- Die Wiki-Seite [docs/wiki/Sicherheit-Datenschutz-und-Rueckfall.md](docs/wiki/Sicherheit-Datenschutz-und-Rueckfall.md) nennt die Verbindungen zu theme.michael-gahn.de nicht und sollte ergänzt werden.
