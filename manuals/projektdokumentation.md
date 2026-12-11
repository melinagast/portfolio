# Projektdokumentation Portfolio Melina Gast

IM5, HS26, Multimedia Production, FHGR. Live: https://melinagast.ch

Lücken, die nur ich füllen kann, sind mit […] markiert.

## 1. Ausgangslage und Ziel

[…] Warum ich ein Portfolio brauche und für wen (Zielgruppe).
Ziel: Eine Seite, auf der ich meine Projekte zeige und ich die Inhalte selbst im Backend pflegen kann.

## 2. Projektplan

| Phase | Zeitraum | Aufgaben |
|---|---|---|
| Kick-off und Proposal | 19.10.2026 | Idee festlegen, Proposal abgeben |
| Design | […] | Moodboard, Entwürfe, Logo |
| Coaching | bis 04.12.2026 | Feedback holen, Design überarbeiten |
| Umsetzung | […] | Theme bauen, Inhalte erfassen |
| Go-live | […] | Sicherheit, Backup, SEO, Tests |
| Abgabe | 08.01.2027, 23:59 | Repository, Doku, Moodle-Formular |

## 3. Vorgehen

### WordPress kennenlernen
Um mit WordPress anzufangen, habe ich die sieben Videos aus dem Unterricht angeschaut und alles Schritt für Schritt mitgemacht.

### Design
- Ich habe auf Pinterest nach einer Stimmung gesucht, die ich im Kopf hatte. Das war meine Grundlage.
- Mit dieser Idee habe ich mit Claude Design erste Entwürfe der Website erstellt.
- Mein Logo habe ich selbst in Illustrator gezeichnet. Die Icons von Instagram und LinkedIn habe ich dort an meine Farben angepasst.
- Nach dem Coaching mit den Dozenten habe ich mein Design nochmals überarbeitet. […] Was das Feedback war und was ich geändert habe.
- […] Farben, Schriften (Anton, Hanken Grotesk, Playfair Display für das Logo) und warum ich sie gewählt habe.

### Umsetzung
- Ich habe das Starter-Theme als Basis genommen und zu meinem Theme `portfolio` ausgebaut.
- Hochgeladen habe ich die Dateien mit der VS-Code-Erweiterung SFTP. Dort musste ich den Port auf 21 umstellen, sonst ging die Verbindung nicht.
- […] Reihenfolge der Umsetzung (Startseite, Projektseiten, …).

## 4. Aufbau der Seite

Seiten: Startseite, Projekte (Übersicht mit Filter, eine Detailseite pro Projekt), Arbeitsfelder, Über mich, Kontakt, Impressum, Datenschutz.

Inhalte im Backend:
- **Projekt** (Custom Post Type) mit Titel, Einleitung, Aufgaben, Links, Bildern und Videos, Reihenfolge über das Feld «nummer», Zuordnung zu Disziplinen
- **Arbeitsfeld** (Custom Post Type) für die Arbeitsfelder
- **Disziplin** (Taxonomie) als Filter bei den Projekten
- **Module** pro Seite (Hero, Teaser, Zeitleiste, Textblock, Kontaktformular und weitere), die ich im Backend zusammenstelle
- **Globales** für Kontaktdaten und Portrait

Besonderheiten:
- Die Projektseite hat einen Slider für Bilder und Videos mit Pfeilen und Punkten. Hochformat-Videos werden im Hochformat gezeigt. Videos starten per Klick.
- Das Kontaktformular schickt die Nachricht per E-Mail. Es wird nichts in der Datenbank gespeichert. Es hat einen Spamschutz mit Nonce und Begrenzung pro Absender.
- Alle Bilder haben Alt-Texte.

## 5. Starter und Eigenleistung

Vom Starter-Theme stammen die Grundstruktur (`backend/` und `frontend/`), die Initialisierung und die Anleitungen im Ordner `manuals/`. Selbst entwickelt habe ich:
- die Custom Post Types «Projekt» und «Arbeitsfeld» und die Taxonomie «Disziplin»
- die Carbon-Fields-Felder und die Module der Seiten
- das Kontaktformular mit E-Mail-Versand
- die Projektseite mit Slider für Bilder und Videos
- das gesamte Design in CSS und die Skripte in JavaScript
- Alt-Texte, SEO-Einstellungen und die Go-live-Massnahmen
[…] Prüfen und anpassen, was genau von mir ist.

## 6. Inhalte und Datenschutz

- Impressum und Datenschutzerklärung sind vorhanden. Es gibt keinen Cookie-Banner, weil ich keine Tracking-Dienste einsetze. […] Bestätigen, ob das stimmt.
- Vertrauliche Projektunterlagen (zum Beispiel interne Dokumente von Auftraggebern) habe ich nicht veröffentlicht. Namen von Teammitgliedern und externen Personen habe ich weggelassen. […]

## 7. Go-live: SEO, Sicherheit, Betrieb

- **SEO:** Yoast SEO ist eingerichtet, die Sitemap ist erreichbar. […] llms.txt
- **Sicherheit:** HTTPS, All-In-One Security, nur ein Admin-Benutzer plus Bewertungszugang, nicht benötigte Plugins und Themes gelöscht. […] Genaue AIOS-Einstellungen
- **Backup:** UpdraftPlus. […] Wohin gesichert wird
- **Updates:** […] Wie oft ich aktualisiere
- **Performance:** […] Lighthouse-Werte
- Die Checkliste dazu liegt in `manuals/go-live-checkliste.md`.

## 8. Einsatz von KI

Nach den Regeln der FHGR lege ich offen, wo ich KI eingesetzt habe:
- **Claude Design:** erste Entwürfe der Website nach meinem Pinterest-Moodboard.
- **Claude (Chat und Browser-Erweiterung):** Unterstützung beim Code des Themes (Fehlersuche, CSS, PHP), beim Überblick über die Aufgaben und bei Texten. Mit meiner Freigabe hat Claude auch Eingaben im WordPress-Backend gemacht, zum Beispiel Alt-Texte und Galerien. Ich habe die Ergebnisse jeweils auf der Seite angeschaut und freigegeben. […] Ergänzen, was ich selbst geschrieben und geändert habe.
- Logo und Icons habe ich selbst gemacht (Illustrator).

## 9. Learnings

- Ich weiss jetzt, wie ein WordPress-Theme aufgebaut ist und wie ich mit Carbon Fields eigene Felder baue. So pflege ich Projekte im Backend, ohne Code zu ändern.
- `overflow-x: hidden` sperrt das vertikale Scrollen nicht. Erst `overflow: hidden` hat es im Slider verhindert.
- Videos muss ich vor dem Hochladen umrechnen. Hochformat 720×1280 mit rund 3 MB pro Reel ist scharf und lädt schnell.
- Alt-Texte brauchen Zeit, sind aber wichtig für Barrierefreiheit und SEO.
- Vor dem Go-live gibt es viel zu prüfen. Den Schalter «Suchmaschinen davon abhalten» schalte ich erst ganz am Schluss aus.
- Aufräumen gehört zum Projekt: ungenutzte Felder, Schriften und CSS-Regeln habe ich am Ende gelöscht.
- KI hilft mir beim Coden und beim Überblick. Entscheiden, prüfen und testen muss ich selbst. […] Eigene Erfahrung ergänzen

## 10. Schwierigkeiten

- **SFTP-Port:** Ich musste ihn auf 21 umstellen, sonst ging der Upload nicht. Es hat eine Weile gedauert, bis ich das herausgefunden hatte.
- **Slider:** Das Bild hat vertikal gescrollt. Die Punkte sassen teils im Bild und teils auf leerer Fläche. Jetzt sind sie überall unter dem Bild.
- **Videos:** Die Reels waren oben und unten abgeschnitten und in schlechter Qualität (540×960). Ich habe sie aus den Originalen neu umgerechnet und die Darstellung in CSS angepasst.
- **Go-live:** Basic-Auth und ein fehlerhaftes `robots.txt` mussten vor der Abgabe behoben werden.
- […] Weitere

## 11. Ressourcen

- WordPress-Videos und Unterlagen aus dem IM5-Unterricht (Moodle)
- Carbon Fields: https://docs.carbonfields.net
- Pinterest, Adobe Illustrator, VS Code mit SFTP-Erweiterung, Claude Design, Claude
- […]
