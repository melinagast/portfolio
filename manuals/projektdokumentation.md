# Projektdokumentation Portfolio Melina Gast

IM5, HS26, Multimedia Production, FHGR
Live: https://melinagast.ch

## 1. Ausgangslage und Ziel

Ich wollte schon lange eine eigene Portfolio-Website haben. Bei Bewerbungen oder als Freelancerin ist es ein Vorteil, wenn ich meine Arbeiten auf einer eigenen Seite zeigen kann. Das IM5-Projekt war dafür die passende Gelegenheit.

Zielgruppe sind Personen, die mich kennenlernen oder anfragen wollen: Arbeitgeber:innen, Auftraggeber:innen und Kolleg:innen.

Ziel: Eine Seite, auf der ich meine Projekte zeige und deren Inhalte ich selbst im Backend pflegen kann. Ich habe bewusst WordPress gewählt, um etwas Neues zu lernen und ein neues Tool auszuprobieren.

## 2. Projektplan

| Phase | Zeitraum | Was ich gemacht habe |
|---|---|---|
| Kick-off | 19.10.2026 | Idee festlegen, Proposal abgeben |
| Erstes Design | erste Woche nach dem Kick-off | Design in Claude Design, rund 6 Versionen, dann eine ausgewählt |
| WordPress lernen | danach | WordPress-Videos anschauen, Seiten aufsetzen, Inhalte erfassen |
| Coaching | bis 04.12.2026 | Feedback der Dozenten zum Design |
| Überarbeitung | nach dem Coaching | rund 5 weitere Design-Versionen bis zum heutigen Stand |
| Ausbau | Dezember 2026 | Dokumente zum Durchklicken statt einzelner Bilder, ein zusätzliches Projekt |
| Go-live | Dezember 2026 | Sicherheit, SEO, Rechtliches, Tests |
| Abgabe | 08.01.2027, 23:59 | Repository, Doku, Moodle-Formular |

## 3. Vorgehen

**WordPress kennenlernen.** Ich habe mit WordPress noch nie gearbeitet. Deshalb habe ich die WordPress-Videos aus dem Unterricht angeschaut und Schritt für Schritt mitgemacht. Danach habe ich damit die Seiten aufgesetzt und die Inhalte erfasst.

**Design.** Ich habe auf Pinterest nach einer Stimmung gesucht, die ich im Kopf hatte. Dazu kam mein bestehendes Portfolio-PDF als Orientierung. Mit dieser Grundlage habe ich in Claude Design erste Entwürfe erstellt und sie mit Prompts weiter angepasst. Von rund 6 Versionen habe ich eine ausgewählt. Die Seite sollte zu mir passen und mich vertreten. Ich mag Rosa und Braun und die gewählten Schriften (Anton, Hanken Grotesk, Playfair Display für das Logo). Mir ist wichtig, dass mir die Seite selbst gefällt. Das Logo habe ich selbst in Illustrator gezeichnet. Die Icons von Instagram und LinkedIn habe ich dort an meine Farben angepasst.

**Überarbeitung nach dem Coaching.** Im Coaching bekam ich dieses Feedback:
- Schriften und Farben waren zu prägnant.
- Man muss viel scrollen.
- Die Seite war noch nicht spannend genug.

Die Dozenten haben mir übersichtlichere Seiten empfohlen, mehr Fokus auf den Inhalt statt langes Scrollen und klare, fette Titel. Ich habe das Design danach in rund 5 weiteren Versionen überarbeitet, bis ich beim heutigen Stand war. Weil die Inhalte schon vorhanden waren, musste ich vor allem das Design anpassen.

**Umsetzung.** Ich habe das Starter-Theme als Basis genommen und zu meinem Theme `portfolio` ausgebaut. Hochgeladen habe ich die Dateien mit der VS-Code-Erweiterung SFTP. Dort musste ich den Port auf 21 umstellen, sonst ging die Verbindung nicht. Statt einzelner Bilder habe ich bei Projekten ganze Dokumente (Seiten zum Durchklicken) in den Slider geladen. Ausserdem habe ich ein zusätzliches Projekt hinzugefügt.

## 4. Aufbau der Seite

Seiten: Startseite, Über mich, Projekte (Übersicht mit Filter, eine Detailseite pro Projekt), Arbeitsfelder, Kontakt, Impressum, Datenschutz.

Inhalte im Backend:
- **Projekt** (Custom Post Type) mit Titel, Einleitung, Aufgaben, Links, Bildern und Videos. Die Reihenfolge steuert das Feld «nummer». Jedes Projekt gehört zu einer oder mehreren Disziplinen.
- **Arbeitsfeld** (Custom Post Type) für die Arbeitsfelder.
- **Disziplin** (Taxonomie) als Filter bei den Projekten.
- **Module** pro Seite (Hero, Teaser, Zeitleiste, Textblock, Kontaktformular und weitere), die ich im Backend zusammenstelle.
- **Globales** für Kontaktdaten und Portrait.

Besonderheiten:
- Die Projektseite hat einen Slider für Bilder, Dokumentseiten und Videos mit Pfeilen und Punkten. Hochformat-Videos werden im Hochformat gezeigt. Videos starten per Klick.
- Das Kontaktformular schickt die Nachricht per E-Mail. Es wird nichts in der Datenbank gespeichert. Ein Nonce und eine Begrenzung pro Absender schützen vor Spam.
- Alle Bilder mit Inhalt haben Alt-Texte.

## 5. Starter und Eigenleistung

Vom Starter-Theme stammen die Grundstruktur (`backend/` und `frontend/`), die Initialisierung und die Anleitungen in `manuals/`.

Für meine Seite habe ich ergänzt:
- die Custom Post Types «Projekt» und «Arbeitsfeld» und die Taxonomie «Disziplin»
- die Carbon-Fields-Felder und die Module der Seiten
- das Kontaktformular mit E-Mail-Versand
- die Projektseite mit Slider für Bilder, Dokumente und Videos
- das Design in CSS und die Skripte in JavaScript

Beim Programmieren habe ich Unterstützung von Claude gehabt (siehe Abschnitt 8). Alle Inhalte, also Texte, Projekte, Bilder, Logo und Design-Entscheidungen, stammen von mir.

## 6. Inhalte und Datenschutz

- Impressum und Datenschutzerklärung sind vorhanden. Es gibt keinen Cookie-Banner, weil ich keine Tracking-Dienste, keine eingebetteten Videos und keine externen Schriften einsetze.
- Vertrauliche Unterlagen von Auftraggeber:innen habe ich nicht veröffentlicht. Auf Namen von Teammitgliedern und externen Personen habe ich verzichtet.

## 7. Go-live: SEO, Sicherheit, Betrieb

- **SEO:** Yoast SEO ist eingerichtet, die Sitemap ist erreichbar, ein Favicon ist gesetzt. Die Suchmaschinen-Sperre schalte ich erst am Schluss aus.
- **Sicherheit:** HTTPS, All-In-One Security, nicht benötigte Plugins und Themes sind gelöscht. Für die Bewertung gibt es einen eigenen Admin-Zugang.
- **Rechtliches:** Impressum und Datenschutzerklärung.
- Die Checkliste dazu liegt in `manuals/go-live-checkliste.md`.

<!-- Noch eintragen, sobald erledigt: Backup (UpdraftPlus), Update-Rhythmus, Lighthouse-Werte -->

## 8. Einsatz von KI

Nach den Regeln der FHGR lege ich offen, wo ich KI eingesetzt habe.

**Claude Design** habe ich für die ersten Entwürfe der Website nach meinem Pinterest-Moodboard genutzt. Die Auswahl der Designs und die Anpassungen mit Prompts habe ich selbst gemacht.

**Claude** hat mir bei Fragen, beim Coden (Fehlersuche, CSS, PHP), beim Überblick über offene Aufgaben und beim Formulieren geholfen. Die Alt-Texte hat Claude mit meiner Freigabe im Backend gemacht und zum Teil einzelne Texte angepasst. Die Inhalte selbst stammen von mir.

**Von mir** sind alle Inhalte (Projekte, Texte, Bilder), die Auswahl des Designs, Logo und Icons (Illustrator) und das Erfassen der meisten Inhalte in WordPress.

## 9. Learnings

Ich weiss jetzt, wie ein WordPress-Theme aufgebaut ist und wie ich mit Carbon Fields eigene Felder baue. So pflege ich Projekte im Backend, ohne Code zu ändern.

Beim Design habe ich gelernt, wie wichtig früh eingeholtes Feedback ist. Nach dem Coaching hat sich die Seite deutlich verändert. Weniger Scrollen und klare Titel machen sie übersichtlicher als viel Text mit feinen Schriften.

Technisch habe ich diese Dinge mitgenommen:
- `overflow-x: hidden` sperrt das vertikale Scrollen nicht. Erst `overflow: hidden` hat es im Slider verhindert.
- Videos muss ich vor dem Hochladen umrechnen. Hochformat 720×1280 mit rund 3 MB pro Reel ist scharf und lädt schnell.
- Alt-Texte brauchen Zeit, sind aber wichtig für Barrierefreiheit und SEO.

Vor dem Go-live gibt es viel zu prüfen. Den Schalter «Suchmaschinen davon abhalten» schalte ich erst ganz am Schluss aus. Aufräumen gehört auch dazu: Ungenutzte Felder, Schriften und CSS-Regeln habe ich am Ende gelöscht.

KI hilft mir beim Coden und beim Überblick. Entscheiden, prüfen und testen muss ich aber selbst.

## 10. Schwierigkeiten

- **SFTP-Port:** Ich musste ihn auf 21 umstellen, sonst ging der Upload nicht. Es hat eine Weile gedauert, bis ich das herausgefunden hatte.
- **Bilder:** Am Anfang hatten sie weisse Ränder.
- **Videos:** Sie waren verzogen, oben und unten abgeschnitten und in schlechter Qualität (540×960). Ich habe sie aus den Originalen neu umgerechnet und die Darstellung in CSS angepasst.
- **Slider:** Das Bild hat vertikal gescrollt. Die Punkte sassen teils im Bild und teils auf leerer Fläche. Jetzt sind sie überall unter dem Bild.
- **Design:** Nach dem Coaching musste ich das Design in mehreren Runden überarbeiten.

## 11. Ressourcen

- WordPress-Kurs (YouTube-Playlist aus dem Unterricht): https://www.youtube.com/playlist?list=PLumVnsoPrKKUys7QIs72mltQZezsYPQ4G
- WordPress-Video: https://www.youtube.com/watch?v=bciKU3UrTI8&list=PLC1B9URNMXU0&index=6
- Carbon Fields: https://docs.carbonfields.net
- Dashicons (Icons in WordPress): https://developer.wordpress.org/resource/dashicons/#products
- Go-live-Checkliste: `manuals/go-live-checkliste.md`
- Weitere Unterlagen aus dem IM5-Unterricht (Moodle)
- Pinterest, Adobe Illustrator, VS Code mit SFTP-Erweiterung, Claude Design, Claude
