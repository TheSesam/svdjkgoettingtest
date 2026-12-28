# Beispielseite für WordPress

Responsives Beispiel-Theme ohne externe Frameworks oder JavaScript-Bibliotheken.

## Enthaltene Templates

- `front-page.php`: Startseite mit Hero-, Feature-, Beitrags- und Kontaktbereich
- `index.php`: Beitragsübersicht und Archive
- `single.php`: Einzelbeitrag
- `page.php`: WordPress-Seiten
- `header.php` und `footer.php`: gemeinsames Layout

## Installation

1. Den Theme-Ordner nach `wp-content/themes/beispielseite` kopieren oder das Repository als ZIP herunterladen und entpacken.
2. In WordPress unter **Design > Themes** das Theme **Beispielseite** aktivieren.
3. Beim Aktivieren werden die Seiten **Über uns** und **Kontakt** angelegt, sofern sie nicht bereits vorhanden sind.
4. Unter **Design > Menüs** ein Hauptmenü zuweisen. Ohne Hauptmenü werden die WordPress-Seiten automatisch gelistet.

Das Theme benötigt WordPress 6.0 oder neuer und PHP 7.4 oder neuer.

## Anpassung

- Farben, Abstände und responsive Layouts in `style.css`
- Startseiteninhalte in `front-page.php`
- Beispielseiten und Theme-Funktionen in `functions.php`

## Prüfung

```sh
tests/smoke.sh
```

Das Skript prüft die Theme-Dateien und wichtigen WordPress-Hooks. Falls PHP installiert ist, führt es zusätzlich `php -l` für alle PHP-Dateien aus.
