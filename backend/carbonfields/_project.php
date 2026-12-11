<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

Container::make('post_meta', 'Projekt')
    ->where('post_type', '=', 'project')
    ->add_fields([
        Field::make('text', 'nummer', 'Nummer (Gestaltungselement)')
            ->set_attribute('placeholder', '03')
            ->set_width(25)
            ->set_help_text('z. B. 03, steht neben dem Titel und ist nicht Teil davon.'),
        Field::make('text', 'schriftzug', 'Schriftzug')
            ->set_width(75),
        Field::make('text', 'kartentext', 'Text auf der Karte (ein kurzer Satz)'),
        Field::make('textarea', 'kurzbeschreibung', 'Kurzbeschreibung')
            ->set_required(),
        Field::make('text', 'rolle', 'Rolle')
            ->set_width(50),
        Field::make('text', 'mitarbeit', 'Mitarbeit')
            ->set_width(50),
        Field::make('image', 'vorschaubild', 'Vorschaubild')
            ->set_required(),
        Field::make('rich_text', 'einleitung', 'Einleitung'),

        Field::make('complex', 'aufgaben', 'Aufgaben')
            ->set_layout('grid')
            ->set_collapsed(true)
            ->set_header_template('<% if ( aufgabe ) { %> <%- aufgabe %><% } %>')
            ->add_fields([
                Field::make('text', 'aufgabe', 'Aufgabe'),
            ]),

        Field::make('complex', 'links', 'Links')
            ->set_layout('tabbed-horizontal')
            ->set_collapsed(true)
            ->set_header_template('<% if ( titel ) { %> <%- titel %><% } %>')
            ->add_fields([
                Field::make('text', 'titel', 'Beschriftung')->set_width(40),
                Field::make('text', 'url', 'URL')->set_attribute('type', 'url')->set_width(60),
                Field::make('image', 'standbild', 'Standbild (nur bei YouTube-Filmen, wird statt dem schwarzen Player gezeigt)'),
                Field::make('media_gallery', 'konzept', 'Konzept zum Film (Seiten, aufklappbar unter dem Film)')->set_type(['image']),
            ]),

        Field::make('file', 'pdf', 'Projekt als PDF (Button «PDF ansehen»)')->set_type(['application/pdf'])->set_value_type('url'),
        Field::make('checkbox', 'pdf_ausblenden', 'PDF-Button ausblenden (wenn das ganze Dokument schon in der Galerie ist)'),

        Field::make('image', 'ergebnis_bild', 'Ergebnis-Bild (erstes Bild oben rechts)'),
        Field::make('media_gallery', 'galerie', 'Weitere Bilder und Videos (Galerie mit Pfeilen)')
            ->set_type(['image', 'video']),
        Field::make('complex', 'ergebnis_karten', 'Ergebnis-Karten')
            ->set_layout('grid')
            ->set_collapsed(true)
            ->set_header_template('<% if ( title ) { %> <%- title %><% } %>')
            ->add_fields([
                Field::make('text', 'title', 'Titel'),
                Field::make('textarea', 'text', 'Text'),
            ]),

        Field::make('image', 'prozess_bild', 'Prozess-Bild'),
        Field::make('textarea', 'prozess_text', 'Prozess-Einleitung'),
        Field::make('complex', 'prozess_schritte', 'Prozess-Schritte')
            ->set_layout('grid')
            ->set_collapsed(true)
            ->set_header_template('<% if ( schritt ) { %> <%- schritt %><% } %>')
            ->add_fields([
                Field::make('text', 'schritt', 'Schritt'),
            ]),
    ]);