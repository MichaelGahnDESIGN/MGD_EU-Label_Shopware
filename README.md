<!-- MGD-HEADER -->
<p align="center"><a href="https://Michael-Gahn.de"><img src="assets/mgd-logo.png" alt="Michael Gahn DESIGN" width="48"></a></p>
<p align="center"><img src="assets/banner.svg" alt="MGD EU Label Plugin für Shopware" width="100%"></p>
<p align="center">
  <a href="https://github.com/MichaelGahnDESIGN/MGD_EU-Label_Shopware/releases/latest"><img alt="Release" src="https://img.shields.io/github/v/release/MichaelGahnDESIGN/MGD_EU-Label_Shopware?label=Release"></a>
  <img alt="Shopware 6.7" src="https://img.shields.io/badge/Shopware-6.7-222222">
  <img alt="PHP ab 8.2" src="https://img.shields.io/badge/PHP-ab%208.2-444444">
  <img alt="GPL-2.0-or-later" src="https://img.shields.io/badge/Lizenz-GPL--2.0--or--later-222222">
  <a href="https://Michael-Gahn.de"><img alt="Michael Gahn DESIGN" src="https://img.shields.io/badge/by-Michael%20Gahn%20DESIGN-ce1517"></a>
</p>
<!-- /MGD-HEADER -->

# MGD EU Label Plugin

Der offizielle EU-Gewährleistungshinweis als wiederverwendbares Shopware-Plugin: lokales Originalmotiv, Footer-Link mit Lightbox, zusätzliche Anzeigeorte und verkaufskanalbezogene Einstellungen. Ohne Änderungen an Shopware-Core-Dateien und ohne Abhängigkeit von einem bestimmten Kunden-Theme.

Entwickelt von [Michael Gahn DESIGN](https://Michael-Gahn.de).

## Handbuch und Downloads

- [Installierbares Plugin-ZIP](https://github.com/MichaelGahnDESIGN/MGD_EU-Label_Shopware/releases/latest)
- [GitHub-Wiki](https://github.com/MichaelGahnDESIGN/MGD_EU-Label_Shopware/wiki) und [versionierte Handbuchkopie](docs/wiki/Home.md)
- [Änderungen](CHANGELOG.md), [Sicherheit](SECURITY.md), [Mitarbeit](CONTRIBUTING.md)

Verwende das Release-Asset **MgdEuLabel.zip**, nicht GitHubs automatisch erzeugtes „Source code“-ZIP. Das Release-Paket besitzt die für Shopware vorgesehene Ordnerstruktur.

## Funktionen

- Footer-Eintrag „Gesetzliche Gewährleistung“ mit vollständigem Hinweis in einer Lightbox.
- Unveränderte offizielle farbige SVG-Originaldateien der Europäischen Kommission, Deutsch und Englisch.
- Optionale Links im Kopfbereich und Checkout sowie ein eigener Reiter auf Produktseiten.
- Eigene Linkbeschriftung; das offizielle Motiv selbst ist nicht bearbeitbar.
- Einstellungen pro Verkaufskanal in Shopwares normaler Plugin-Konfiguration.
- Deutsche Standardgrafik; Englisch nur nach ausdrücklicher Auswahl.
- Tastaturbedienung, Escape, Fokus-Rückgabe und funktionierender Link ohne JavaScript.
- Klickbarer Informationslink als Alternative zum QR-Code.
- GitHub-Release-Prüfung und kontrollierte Paketvorbereitung; das eigentliche Update bleibt bei Shopware.
- Keine Kundendatenbank, Tracking-Cookies oder externen Bildabrufe im normalen Shop-Aufruf.

**Noch nicht enthalten:** Produktbezogene GARAN-Labels, Garantiebedingungen pro Artikel, Elektrogeräte-Rückgabe-Labels und weitere Sprachdateien. Die Architektur trennt diese künftigen Module vom allgemeinen Hinweis. Siehe [Erweiterungsmodell](docs/wiki/Erweiterungsmodell.md).

## Rechtliche Einordnung

Gesetzliche Gewährleistung ist nicht gleich freiwillige Herstellergarantie. Das Plugin erfindet keine Garantieansprüche und bewertet nicht, welche Pflichten für einen bestimmten Händler gelten.

Die [EU-Durchführungsverordnung 2025/1960](https://eur-lex.europa.eu/eli/reg_impl/2025/1960/oj/deu) legt Motiv und Inhalt fest. Die [praktischen Leitlinien der Kommission, April 2026](https://commission.europa.eu/publications/practical-guidelines-and-high-resolution-vector-files-eu-notice-and-label-product-guarantees_en), Abschnitt 2.3, zeigen klickbare Anzeigen im Katalog, Kopfbereich und Checkout als Beispiele. Der vollständige Hinweis muss lesbar erscheinen; eine erreichbare Seite allein beweist noch keine hinreichend hervorgehobene Platzierung.

**Ein Footer-Link allein ist keine Zusage rechtlicher Konformität.** Prüfe Platzierung, Lesbarkeit, Sprache und weitere Informationen mit deiner Rechtsberatung. Bestellbestätigung und nationale Vorschriften sind gesondert zu betrachten. Ab Version 2.6.0 kannst du die offizielle Gewährleistungsinformation der Bestellbestätigung als PDF beilegen. Die Leitlinien selbst sind keine verbindliche gerichtliche Auslegung.

Originalgrafiken werden nicht beschnitten, umgefärbt oder mit Werbung überlagert. Online wird nur die farbige Version verwendet. Gestaltungseinstellungen betreffen die Einbindung, nicht den festgelegten Bildinhalt.

## Voraussetzungen

| Voraussetzung | Stand |
| --- | --- |
| Shopware | 6.7.x mit Storefront; andere Versionen nicht freigegeben |
| PHP | ab 8.2, zusätzlich Anforderungen deiner Shopware-Version |
| Erweiterungen | ZIP, cURL, mbstring, JSON und normale Shopware-Anforderungen |
| Theme | Native Footer-/Base-/Meta-Twig-Blöcke oder entsprechende Integration |
| Updatequelle | Öffentliches GitHub-Repository, kein persönlicher Token erforderlich |
| Automatische Prüfung | Verarbeitete Scheduled Tasks und Message Queue |
| Dateirechte | Plugin-Verzeichnis und private Update-Verzeichnisse beschreibbar |

Versionsangaben ersetzen keinen Test mit deinem Theme. Headless-/Store-API-Frontends werden nicht automatisch erweitert.

## Installation im Backend

1. Vor Produktivänderungen Dateien und Datenbank sichern; Wiederherstellung prüfen.
2. `MgdEuLabel.zip` aus dem Release herunterladen.
3. **Erweiterungen → Meine Erweiterungen → Erweiterung hochladen** öffnen.
4. Plugin installieren und aktivieren.
5. Über das Erweiterungsmenü **Konfiguration** öffnen und gegebenenfalls Verkaufskanal auswählen.
6. Cache leeren, öffentliche Plugin-Assets veröffentlichen und aktives Theme neu kompilieren.
7. Footer-Link, Grafik, Tastatur, Mobilansicht und gewünschte weitere Anzeigeorte im echten Shop prüfen.

## Installation per CLI

Ordner `MgdEuLabel` aus dem Paket nach `custom/plugins/` kopieren. Im Shopware-Hauptverzeichnis:

```bash
bin/console plugin:refresh
bin/console plugin:install --activate MgdEuLabel
bin/console assets:install
bin/console cache:clear
bin/console theme:compile
```

Nicht das gesamte Git-Repository oder die ZIP-Datei als Plugin-Ordner ablegen. Weitere Details: [Installation](docs/wiki/Installation-und-Updates.md).

## Einstellungen

Werte liegen unter `MgdEuLabel.config.*`. Die Verkaufskanal-Vererbung folgt Shopwares SystemConfig-Verhalten.

| Schlüssel | Bedeutung | Standard |
| --- | --- | --- |
| `enabled` | Storefront-Hinweis aktiv | an |
| `footerLink` | Footer-Link mit Lightbox | an |
| `headerLink` | Zusätzlicher Link im Kopfbereich | aus |
| `checkoutLink` | Zusätzlicher Link im Checkout | aus |
| `productTab` | Reiter im Element Produktbeschreibung/Bewertungen | aus |
| `language` | `de` (Standard), `en` (explizit), bisheriges `auto` bleibt deutsch | de |
| `linkText` | Eigene Beschriftung, leer für Übersetzung | leer |
| `automaticUpdates` | Regelmäßige GitHub-Prüfung und Paketvorbereitung | aus |

Deutsch bleibt auch in anderssprachigen Verkaufskanälen Standard. Ein vorhandener alter Wert `auto` verhält sich ab 1.1.3 ebenfalls deutsch. Nur `en` zeigt die englische Originaldatei. **Das ersetzt nicht die erforderliche Landessprache.** Vor Freigabe weiterer Sprachmärkte müssen deren offizielle Motive ergänzt werden.

Anzeigeorte nach dem Speichern im Shop prüfen. Proxy-/CDN-/Shopware-Caches können ältere Seiten ausliefern. Die Lightbox öffnet sich nicht ungefragt und blockiert keinen Einkauf.

## PDF für Bestellbestätigungen

Aktiviere in der Plugin-Konfiguration für den gewünschten Verkaufskanal unter **Bestellbestätigung** den Schalter **EU-Gewährleistungsinformation als PDF anhängen**. Er ist standardmäßig aus. Bestellungen über den Shopware-Flow „Bestellung eingegangen“ erhalten mit einer Bestellbestätigungsvorlage den farbigen EU-Hinweis in der eingestellten Grafiksprache (Deutsch oder Englisch). Ein Satz im HTML- und Klartextteil weist auf den Anhang hin. Die gespeicherte Shopware-Vorlage kann weiter normal bearbeitet werden.

Die Shopware-Vorschau rendert die gespeicherte Vorlage und führt den Bestell-Flow nicht aus. Zum Prüfen des Anhangs eignet sich ein isolierter Test mit unterbundenem Mailtransport. Falls du der Vorlage das gleiche PDF bereits manuell zugewiesen hast, prüfe die Anhänge auf eine doppelte Beilage.

[PDF-Originale der Europäischen Kommission](https://commission.europa.eu/publications/practical-guidelines-and-high-resolution-vector-files-eu-notice-and-label-product-guarantees_en)

## GitHub-Updates im Shopware-Backend

Die feste Updatequelle ist dieses öffentliche Repository. Automatische Dateiveränderungen bleiben zunächst aus und müssen bewusst aktiviert werden.

Bei aktivierter Prüfung fragt ein Scheduled Task ungefähr stündlich ein stabiles Release ab. Ein neueres Paket wird nur nach Prüfung von Metadaten, Prüfsumme, Plugin-Identität und ZIP-Struktur vorbereitet. Shopwares Plugin-Liste wird aktualisiert; das Backend bietet dann das native Plugin-Update an. Download ersetzt keine Lifecycle-Schritte oder Migrationen.

Zusätzlich existiert eine authentifizierte Admin-API-Aktion:

```text
POST /api/_action/mgd-eu-label/update/check
Berechtigung: system_config:update
```

Das ist keine öffentliche Shop-URL und kein eigenständiger visueller Update-Assistent. Es braucht eine gültige Admin-Sitzung oder passende Integration. Die regelmäßige Prüfung wird über die normale Backend-Konfiguration aktiviert; das eigentliche Update klickst du in **Meine Erweiterungen** an.

Vor Updates sichern, Wartungsbedarf klären, natives Update ausführen, Cache/Assets/Theme erneuern und Funktionen prüfen. Ein vorbereitetes ZIP ist noch kein abgeschlossenes Shopware-Update.

### Sicherheitsprinzipien

- Feste HTTPS-Quelle, keine frei eingebbaren Download-URLs.
- Größenlimit und SHA-256-Abgleich des GitHub-Asset-Digests.
- Prüfung von Archivpfaden, Symlinks, Plugin-Klasse und Version.
- Geänderte PHP-, Shopware- oder andere Composer-Abhängigkeitsdeklarationen werden vor dem Dateiaustausch abgelehnt; solche Versionswechsel brauchen eine manuelle Installation mit Shopwares Anforderungsprüfung.
- Private Arbeitsverzeichnisse, Prozesssperre und Rückfall bei Austauschfehlern.
- Keine GitHub-Abfrage im normalen Storefront-Aufruf; keine Shopinhalte in Updateanfragen.

Eine Prüfsumme bestätigt das veröffentlichte Asset, nicht die Vertrauenswürdigkeit eines kompromittierten Maintainerkontos. Accounts, Review und Releases absichern. Siehe [Update-System](docs/wiki/GitHub-Update-System.md).

## Entwicklung und Tests

```bash
composer validate --no-check-publish
php tests/run.php
node tests/notice-dialog.test.cjs
find src tests scripts -name '*.php' -exec php -l {} \;
php scripts/build-release.php
```

Der Paketbau schreibt nach `dist/` (Git-ignoriert). Im ZIP liegen nur Laufzeitdateien und notwendige Lizenz-/Quellenhinweise, keine Tests, Zugangsdaten oder Git-Dateien. Der Composer-Versionshinweis ist bei ZIP-Plugins erwartbar; die explizite Version wird für Shopwares Updates benötigt. Daher ohne `--strict` prüfen und den erwarteten Versionshinweis von echten Schemafehlern unterscheiden. [Releaseprozess](docs/wiki/Releaseprozess.md).

Referenztests ersetzen keine Shopware-Installation. Theme, Admin-Lifecycle, Queue und Updatevorbereitung separat prüfen. Keine pauschale WCAG-, Rechts- oder Checkout-Zertifizierung.

Zusätzlich lässt sich `php tests/twig-render.php /pfad/zum/vendor/autoload.php` mit einer vorhandenen Twig-3-Laufzeit ausführen. Der Renderingtest bildet die relevanten nativen CMS-/Checkout-Vererbungsfälle nach; er ist kein vollständiger Shopware-Kerneltest.

Die Erstversion wurde am 29. September 2026 zusätzlich in Shopware 6.7.14.2 installiert und aktiviert. Im echten Chrome geprüft: Startseite, Kategorie, Produktseite, leerer Warenkorb, Deutsch/Englisch, zusätzliche Anzeigeorte, 390/768/1440 Pixel, Enter, Escape, Schließen und Fokus-Rückgabe. Die geschützte Updateprüfung und anonymer Zugriffsschutz wurden über die Administration-API geprüft. Ein vollständiger Bestellablauf, ein späteres echtes Versionsupgrade und die produktive Queue-Ausführung sind damit **nicht** nachgewiesen.

## Datenschutz

Grafik und Lightbox kommen vom eigenen Server. Keine eigenen Cookies, Besucherkennungen, Kundenprofile, Bestell- oder Zahlungsdaten werden benötigt.

Nur bei einer Updateprüfung verbindet sich der Shop-Server mit GitHub. Dabei sieht GitHub technisch bedingt Server-IP und Request-Metadaten. Der EU-Informationslink wird erst beim Anklicken aufgerufen. Diese externen Verbindungen gehören ins Betriebskonzept.

## Erweiterbarkeit und Lizenz

Ein künftiges GARAN-Modul braucht getrennte Produktdaten wie Hersteller, Modellkennung, Dauer und Garantiebedingungen sowie die Prüfung der konkreten Garantie-Voraussetzungen. Eine Zahl am Produkt reicht nicht. Ein Elektrogeräte-Rückgabe-Modul braucht eigenständige Pflichtentexte und Anzeigeorte. Siehe [Architektur](docs/wiki/Entwicklerarchitektur.md).

Eigener Code: **GPL-2.0-or-later**, © 2026 Michael Gahn DESIGN, [LICENSE](LICENSE). EU-Grafiken werden nicht als eigene Gestaltung beansprucht; ihre Herkunft und unveränderte Nutzung sind [gesondert dokumentiert](docs/wiki/Originaldateien-und-Quellen.md). Die Code-Lizenz hebt Vorgaben für amtliche Motive nicht auf.

[Michael-Gahn.de](https://Michael-Gahn.de) · [GitHub](https://github.com/MichaelGahnDESIGN) · [Issues](https://github.com/MichaelGahnDESIGN/MGD_EU-Label_Shopware/issues)

## Plugin-Icon – Version 2.2.0

Eigenes lokales Icon in der Shopware-Erweiterungsverwaltung. Die Grafik ist im Release-Paket enthalten; keine externen Bilddienste und keine neuen gespeicherten Daten. Vorhandene Funktionen und Einstellungen bleiben unverändert.

## Anzeige und Sprache ab Version 1.2.0

Die Plugin-Einstellungen sind für eine deutsche Shopware-Administrationssprache vollständig deutsch. Wer Englisch bevorzugt, kann die Sprache seines Administrationsprofils auf Englisch umstellen. Das ist unabhängig von der Einstellung **Grafiksprache**: Das Label und seine Standardtexte erscheinen standardmäßig auf Deutsch; Englisch lässt sich ausdrücklich auswählen.

**Link im Footer-Service-Menü** zeigt einen kompakten Link. Ein Klick öffnet die vollständige Originalgrafik in einem Modal. Schließen funktioniert über den Schließen-Knopf und Escape; anschließend kehrt der Tastaturfokus zum Link zurück. Ohne JavaScript öffnet der Link die Originalgrafik direkt. Die frühere Ausgabe als großes Bild am Seitenende entfällt, auch wenn `inlineNotice` früher eingeschaltet war.

**Gewährleistung als Reiter auf Produktseiten anzeigen** ist standardmäßig aus. Eingeschaltet ergänzt es das native CMS-Element „Produktbeschreibung und Bewertungen“ um einen Reiter mit Grafik und ergänzender Zusammenfassung. Auf Mobilgeräten verwendet es Shopwares vorhandene Offcanvas-Ansicht. Eigene Produktlayouts müssen dieses Element enthalten; Themes, die die betreffenden Blöcke ersetzen, benötigen gegebenenfalls eine Anpassung. Footer-Link und Reiter lassen sich gemeinsam verwenden.

Nach dem Update Assets installieren und Shopware-/Theme- sowie gegebenenfalls CDN-Cache erneuern. Eine Datenbankmigration ist nicht nötig. Die offiziellen SVG-Dateien werden unverändert übernommen. Die neue Platzierung ist keine rechtliche Konformitätszusage.

## Admin-Seite und Updates (ab 1.3.0)

Im Shopware-Admin gibt es unter **Einstellungen > Erweiterungen > MGD EU Label** eine Seite mit Info, Updates (Knopf „Jetzt aktualisieren“), Weitere Plugins und dem Schalter „Installation melden“. Nach einem Update auf dem Server zuerst `bin/console cache:clear`, dann `bin/console scheduled-task:register`. Der alte GitHub-Updater ist abgemeldet und fliegt in der Endversion raus.

## Fertiges Upload-Paket ab 1.2.1

`MgdEuLabel.zip` enthält sämtliche fertigen JavaScript-, CSS- und Grafikdateien. In Shopware hochladen und den regulären Installations-/Updatevorgang abschließen; ein eigener Administration- oder Theme-Build ist für dieses Plugin nicht erforderlich. Shopwares normaler Updateablauf veröffentlicht die Assets automatisch. Anschließend die geöffnete Administration bzw. Shopseite neu laden.

Der GitHub-Updater verwendet dasselbe vollständige ZIP. Nach der Vorbereitung weiterhin das native Update in Shopware ausführen; das bloße Herunterladen ist noch kein abgeschlossener Updatevorgang. Nur bei serverseitigen Sonderkonfigurationen (z. B. deaktivierter Asset-Veröffentlichung oder vorgeschaltetem CDN) kann ein zusätzlicher betrieblicher Schritt erforderlich sein.

<!-- MGD-RELATED:START -->
## Skill-Empfehlungen

## Verwandte MGD Projekte

<details><summary>Alle MGD-Skills und Werkzeuge anzeigen</summary>

| Projekt | Befehl | Wofür |
|---|---|---|
| [MGD_Todo_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Todo_SKILL) | `/todo` | Aufgabenliste in einer HTML-Datei, dazu /board, /wissen, /fragenkatalog, /prozesse |
| [MGD_DEV_SKILL](https://github.com/MichaelGahnDESIGN/MGD_DEV_SKILL) | `/dev` | Release, Sync, Backup, Cleanup, Tests und Wissensdokumentation |
| [MGD_Autopilot_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Autopilot_SKILL) | `/autopilot` | Projektziele sicher unbeaufsichtigt abarbeiten |
| [MGD_Backup_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Backup_SKILL) | `/backup` | Backups lokal, NAS und Cloud mit Prüfsummen |
| [MGD_AI-Thread](https://github.com/MichaelGahnDESIGN/MGD_AI-Thread) | `/thread` | Ehrliche Übergabe, bevor das Kontextfenster voll ist |
| [MGD_ProjectClean_SKILL](https://github.com/MichaelGahnDESIGN/MGD_ProjectClean_SKILL) | `/projectclean` | Abschluss und Aufräumen: Version, Tests, Commit, Doku, Backup |
| [MGD_Living-Documentation](https://github.com/MichaelGahnDESIGN/MGD_Living-Documentation) | `/doku` | Lebendige Dokumentation: keine Entscheidung geht verloren |
| [MGD_BugReport_SKILL](https://github.com/MichaelGahnDESIGN/MGD_BugReport_SKILL) | `/bugreport` | Handbuch für Bug-Reports, Feedback und QA in Apps |
| [MGD_AI-PlayTest_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-PlayTest_SKILL) | `/playtest` | Test aus Nutzerperspektive für KI-gebaute Funktionen |
| [MGD_AI-Testaccount_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-Testaccount_SKILL) | `/testaccount` | Testkonten per Plus-Adresse mit klaren Sicherheitsregeln |
| [MGD_Software-Updater_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Software-Updater_SKILL) | `/software-updater` | Update-Systeme planen und umsetzen |
| [MGD_Divi5-Dev_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Divi5-Dev_SKILL) | `/divi` | WordPress und Divi 5: Animationen, Plugins, Child-Themes |
| [MGD_JTL-OPC_SKILL](https://github.com/MichaelGahnDESIGN/MGD_JTL-OPC_SKILL) | `/jtl-opc` | JTL-Shop-5-Seiten im OnPage Composer automatisch befüllen |
| [MGD-SEO](https://github.com/MichaelGahnDESIGN/MGD-SEO) | `/seo` | SEO-Skill mit lokalem Prüfkern |
| [MGD-Motion-Graphics-Video-Skill](https://github.com/MichaelGahnDESIGN/MGD-Motion-Graphics-Video-Skill) | `/mgd-video` | Reels, YouTube, Werbefilme und Animationen |
| [MGD-Foundry-VTT_Skill](https://github.com/MichaelGahnDESIGN/MGD-Foundry-VTT_Skill) | `/vttl-notizbuch` | Foundry VTT und D&D-Notizbücher |
| [MGD_AI-Basic-Projektordner_TOOL](https://github.com/MichaelGahnDESIGN/MGD_AI-Basic-Projektordner_TOOL) | `Vorlage` | Projektordner für ChatGPT Codex, Cowork und Claude Code |
| [MGD_Docker_Projektbuilder](https://github.com/MichaelGahnDESIGN/MGD_Docker_Projektbuilder) | `Generator` | Docker-Plattform-Gerüste aus sechs Fragen |
| [MGD_Claude-Codex_MCP](https://github.com/MichaelGahnDESIGN/MGD_Claude-Codex_MCP) | `MCP` | Lokales MCP für Aufgaben, Chat und Übergaben zwischen KI-Agenten |

</details>

Mit `/skill-update` (im Todo-Skill) holst du alle lokal installierten MGD-Skills auf den neuesten Stand.
<!-- MGD-RELATED:END -->

Alle MGD-Plugins für WordPress, Shopware, JTL und Shopify findest du im Katalog: [theme.michael-gahn.de/plugins](https://theme.michael-gahn.de/plugins).

<!-- MGD-USAGE-SUPPORT:START -->
> [!CAUTION]
> **Nutzung auf eigene Gefahr**
>
> Die Nutzung dieses Projekts erfolgt auf eigene Verantwortung. Prüfe Funktionen, Anleitungen und Ergebnisse für deinen konkreten Einsatzzweck und sichere betroffene Daten vor Änderungen. Tests und Beispiele können nicht alle Systemumgebungen und Anwendungsfälle abdecken.

> [!TIP]
> **Support durch Michael Gahn DESIGN**
>
> Unterstützung bei Einrichtung, individuellen Anpassungen und Fehleranalyse erhältst du bei [Michael Gahn DESIGN](https://michael-gahn.de/kontakt/) oder per E-Mail an [Anfrage@Michael-Gahn.de](mailto:Anfrage@Michael-Gahn.de). Der Support kann kostenpflichtig sein; Umfang und Kosten werden vorab abgestimmt.
<!-- MGD-USAGE-SUPPORT:END -->

<!-- MGD-LEGAL -->
---

## Lizenz

Dieses Projekt steht unter der [GPL-2.0-or-later](https://www.gnu.org/licenses/gpl-2.0.html). Den vollständigen Text enthält die Datei [LICENSE](LICENSE).

## Impressum

**Angaben gemäß § 5 DDG (Digitale-Dienste-Gesetz)**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de

Umsatzsteuer-Identifikationsnummer gemäß § 27 a Umsatzsteuergesetz:  
Ust-ID: DE288143343

Wir sind zur Teilnahme an einem Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle weder verpflichtet noch bereit.

**Redaktionell verantwortlich:**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de
<!-- /MGD-LEGAL -->


## Lizenzwechsel und Dienste (Entwurf)

Bis Version 2.6.1: GPL (`LICENSE-GPL-bis-v2.6.1.txt`), diese Versionen bleiben GPL. Ab der nächsten Hauptversion (3.0.0) gilt der **MGD-Lizenzvertrag**: https://theme.michael-gahn.de/lizenzvertrag (ab Veröffentlichung). Kostenlose Nutzung bleibt möglich; keine Weitergabe/kein Weiterverkauf, Hinweise auf Michael Gahn DESIGN bleiben. Updates und Support mit Konto auf https://theme.michael-gahn.de und nur für unveränderte Installationen. Nach dem Update erscheint einmal ein Hinweis-Modal. _Entwurf, anwaltlich zu prüfen._
