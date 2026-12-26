# Custom Tags: die Custom-Tag-Bibliothek von Exponential Platform

Exponential Platform 3.2 verwendet die Custom-Tag-Bibliothek von Exponential Platform,
[`se7enxweb/exponential-platform-custom-tags-bundle`](https://github.com/se7enxweb/exponential-platform-custom-tags-bundle) auf ihrem Branch **3.x** (Symfony 5.4,
PHP 7.3 oder neuer). Sie bringt fertige Rich-Text-Custom-Tags mit typisierten Attributen,
Verschachtelungsregeln, übersetzten Beschriftungen (Englisch und Deutsch) und barrierefreien Twig-Templates und
schreibt die Rich-Text- (`ezrichtext`) und Online-Editor-Konfiguration dafür. Redakteure finden die Tags im Hinzufügen-Menü von AlloyEditor.

Dieses Projekt verlangt das Bundle und registriert es; die Einstellungen stehen in `config/packages/exponential_platform_custom_tags.yaml`.

## Die Tags

| Tag | Inline | Was er ist |
| --- | --- | --- |
| `callout` | nein | Ein hervorgehobener Hinweis: info, tip, warning, danger oder success, mit optionalem Titel |
| `collapsible_section` | nein | Ein Abschnitt zum Auf- und Zuklappen (`details`/`summary`); gespeicherter Alias `Ausklappbarer_Textabschnitt` |
| `video_player` | nein | Ein YouTube- oder Vimeo-Video hinter einer Einwilligungsfassade: Vom Videoanbieter lädt nichts, bevor der Besucher zustimmt |

`tag_set: all` bietet jeden Tag der Bibliothek an, `enabled` und `disabled` ändern die Auswahl, und `library_paths`
fügt eigene Tags hinzu. Die Templates sind `@ezdesign/custom_tags/<id>.html.twig` und lassen sich im eigenen Theme
überschreiben.

## Was die Bibliothek prüft

- Werte von Bibliothekstags werden beim Speichern nach Typ geprüft: Zahlen und ihr Bereich, Textlänge, Link-Schemata
  (kein `javascript:`), Optionen, Farben, Datumswerte und Verschachtelung. Meldungen nennen den Tag und die Zeile.
- Gespeicherte Inhalte werden nie umgeschrieben. Ein abgeschalteter Tag wird dort, wo er steht, weiter dargestellt.
- Tags außerhalb der Bibliothek folgen den eigenen Rich-Text-Regeln der Plattform.

## Werkzeuge

```bash
bin/console exponential:custom-tags:list            # die Bibliothek und was der Editor anbietet
bin/console exponential:custom-tags:list --json     # die Bibliothek als Manifest, für die Paritätsprüfung
bin/console exponential:custom-tags:draft --manifest=<datei> --output=var/custom-tags-drafts
bin/console exponential:custom-tags:parity --manifest=<datei>
```

## Der Exponential-6-Kernel

Dieses Produkt ist reines Symfony und enthält keinen Exponential-6-Kernel; das Bundle ist hier die einzige
Custom-Tag-Bibliothek. Die eigene Bibliothek des Kernels (Kernel 6.0.15) betrifft Platform Legacy und Nexus; beide
Bibliotheken teilen Tag-IDs, Attributnamen und Markup.

## Veröffentlichungen

Die Versionen dieser Linie erscheinen vor der Kernel-Version Exponential 6.0.15 und verlangen keine bestimmte
Kernel-Version.

## Mehr

- [Installieren und konfigurieren](https://github.com/se7enxweb/exponential-platform-custom-tags-bundle/blob/3.x/doc/ger-de/index.md), [die Bibliothek](https://github.com/se7enxweb/exponential-platform-custom-tags-bundle/blob/3.x/doc/ger-de/bibliothek.md),
  [Werkzeuge](https://github.com/se7enxweb/exponential-platform-custom-tags-bundle/blob/3.x/doc/ger-de/werkzeuge.md)
- English: [Custom tags](../custom-tags.md)
