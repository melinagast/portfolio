# Portfolio Melina Gast

Mein Portfolio für das Modul Interaktive Medien 5 (IM5, HS26), Multimedia Production, FHGR.
Live: https://melinagast.ch
Ausführliche Dokumentation: [`manuals/projektdokumentation.md`](manuals/projektdokumentation.md)

## Kurzbeschreibung

Ich habe ein eigenes WordPress-Theme für mein Portfolio gebaut. Es basiert auf dem IM5-Starter-Theme mit Carbon Fields. Die Seite zeigt meine Projekte, meine Arbeitsfelder und mich selbst. Die Inhalte pflege ich im WordPress-Backend. Dazu gibt es ein Kontaktformular, ein Impressum und eine Datenschutzerklärung.

**Technik:** WordPress, PHP, Carbon Fields, eigenes CSS und JavaScript ohne Framework, Hosting bei Infomaniak. Plugins: Yoast SEO, Carbon Fields, UpdraftPlus, All-In-One Security.

## Projektidee

Ich wollte eine Seite, auf der ich meine Arbeiten aus dem Studium und der Praxis zeige. Dabei sollte ich Inhalte selbst im Backend pflegen können.

## Screenshots

**Startseite**

![Startseite](manuals/screenshots/startseite.png)

**Über mich**

![Über mich](manuals/screenshots/ueber-mich.png)

**Projektübersicht mit Filter**

![Projektübersicht](manuals/screenshots/projekte.png)

**Projektseite mit Slider**

![Projektseite mit Slider](manuals/screenshots/projektseite.png)

**Arbeitsfelder**

![Arbeitsfelder](manuals/screenshots/arbeitsfelder.png)

**Kontakt**

![Kontaktseite](manuals/screenshots/kontakt.png)

## Setup

1. WordPress installieren (getestet mit WordPress 7.2 und PHP 8.4).
2. Den Ordner `portfolio` nach `wp-content/themes/` hochladen und das Theme aktivieren.
3. Das Plugin Carbon Fields installieren und aktivieren (das Theme braucht es für die Felder).
4. Seiten anlegen (Startseite, Projekte, Arbeitsfelder, Über mich, Kontakt, Impressum, Datenschutz) und Module im Backend zusammenstellen.
5. Projekte und Arbeitsfelder als Beiträge erfassen und Disziplinen zuweisen.
6. Kontaktadresse und Portrait unter «Globales» eintragen.

Zugangsdaten und die Datei `.vscode/sftp.json` gehören nicht ins Repository.

## Aufbau des Themes

- `backend/` – Funktionen (Custom Post Types, Taxonomie, Carbon-Fields-Felder, Kontaktformular)
- `frontend/` – Templates, Styles, Skripte, Schriften, Icons
- `manuals/` – Anleitungen aus dem Unterricht, Go-live-Checkliste und meine Projektdokumentation

## Learnings

- Ich weiss jetzt, wie ein WordPress-Theme aufgebaut ist und wie ich mit Carbon Fields eigene Felder für Inhalte baue. So kann ich Projekte im Backend pflegen, ohne den Code anzufassen.
- Beim Slider habe ich gelernt, dass `overflow-x: hidden` den vertikalen Überlauf nicht sperrt. Erst `overflow: hidden` hat das Scrollen im Bild verhindert.
- Videos für das Web muss ich vorher umrechnen. Mit Hochformat 720×1280 und rund 3 MB pro Reel sind sie scharf und laden trotzdem schnell.
- Alt-Texte brauchen Zeit, sind aber wichtig für Barrierefreiheit und SEO. Ich habe sie für alle Bilder mit Inhalt geschrieben.
- Vor dem Go-live gibt es viel zu prüfen: Sicherheit, Backup, Sitemap, Rechtliches und der Suchmaschinen-Schalter, den ich zuletzt ausschalte.
- KI hilft mir beim Coden und beim Überblick. Entscheiden, prüfen und testen muss ich selbst.

## Schwierigkeiten

- In der `sftp.json` musste ich den Port auf 21 umstellen, sonst ging der Upload nicht. Es hat eine Weile gedauert, bis ich das herausgefunden hatte.
- Der Slider hat im Bild vertikal gescrollt, und die Videos waren oben und unten abgeschnitten. Ausserdem war die Qualität der Reels schlecht. Ich habe CSS und Videoformat angepasst, bis es stimmte.
- Die Punkte des Sliders sassen teils im Bild und teils auf leerer Fläche. Ich habe sie überall unter das Bild gesetzt.
- Nach dem Go-live ging das Kontaktformular nicht: Ein verstecktes Feld namens «action» hat im Skript die Adresse des Formulars überdeckt. Ich habe das Skript angepasst und getestet.
- Unbenutzte Felder, Schriften und CSS-Regeln aus früheren Versionen habe ich am Ende aufgeräumt.

## Ressourcen

- WordPress-Videos und Unterlagen aus dem IM5-Unterricht (Moodle)
- IM5-Starter-Theme (HS26)
- Carbon Fields: https://docs.carbonfields.net
- Schriften: Anton, Hanken Grotesk, Playfair Display (alle OFL)
- Pinterest (Moodboard), Adobe Illustrator (Logo, Icons)
- Claude Design und Claude (Entwürfe, Code, Texte), Details in der Projektdokumentation
