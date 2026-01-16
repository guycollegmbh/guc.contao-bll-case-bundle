# ContaoBllCaseBundle - Entwicklungsnotizen

## Projektübersicht

**Bundle:** ContaoBllCaseBundle
**Zweck:** Business Legal Logistics Case Management System für Arbeitsvisa und Arbeitsbewilligungen
**Kompatibilität:** Contao 4.13+
**Namespace:** `guycollegmbh\ContaoBllCaseBundle`

## Durchgeführte Änderungen (Januar 2026)

### 1. Contao 4.13 Kompatibilität - CSS Laden

**Problem:** Das Custom CSS wurde nicht geladen, da `TL_MODE` in Contao 4.13 deprecated ist.

**Lösung:** CSS wird jetzt direkt über `$GLOBALS['TL_CSS']` in der config.php geladen:

```php
// src/Resources/contao/config/config.php (Zeile 115)
$GLOBALS['TL_CSS'][] = 'bundles/contaobllcase/css/backend.css|static';
```

**Verworfene Ansätze:**
- EventListener mit ScopeMatcher (Service wurde nicht korrekt registriert)
- `initializeSystem` Hook
- `outputBackendTemplate` Hook

### 2. Assets in Bundle verschoben

**Problem:** Dateien unter `files/assets/` führten zu Redirect auf `login-session-expired.html` (Symlink/Server-Problem).

**Lösung:** Alle Assets wurden ins Bundle verschoben:

```
src/Resources/public/
├── css/
│   └── backend.css
└── images/
    ├── logo_blue-lake-legal.svg
    ├── logo_pazpertout.svg
    ├── logo_pazpertout_grey.svg
    └── summer.jpg
```

Die Assets sind nach `bin/console assets:install` verfügbar unter:
```
web/bundles/contaobllcase/css/backend.css
web/bundles/contaobllcase/images/...
```

### 3. CSS Optimierungen

**Änderungen in `backend.css`:**

- CSS-Variablen eingeführt:
```css
:root {
    --color-primary: #0073a2;
    --color-secondary: #337ab7;
    --color-text: #555;
    --color-white: #fff;
    --color-border: #ccc;
    --color-focus: #66afe9;
    --shadow-inset: inset 0 1px 1px rgba(0,0,0,.075);
    --shadow-focus: 0 0 8px rgba(102,175,233,.6);
}
```

- Veraltete Vendor-Prefixes entfernt (`-webkit-`, `-moz-`, `-ms-`)
- Leere Regeln entfernt
- Redundanten Code konsolidiert

### 4. Layout-Änderung: 3-Spalten

**Änderung:** Formular-Layout von 2 Spalten auf 3 Spalten umgestellt.

```css
/* backend.css - Zeile 155-165 */
#container #tl_bllcase #pal_legend_personal_data,
#container #tl_bllcase #pal_legend_employment_data,
#container #tl_bllcase #pal_legend_project_data,
#container #tl_bllcase #pal_legend_request_data,
#container #tl_bllcase #pal_legend_application_data,
#container #tl_bllcase #pal_legend_comments,
#container #tl_bllcase #pal_legend_internal_data,
#container #tl_bllcase #pal_legend_files {
    width: 33.33%;
    border: 0 !important;
}
```

**Dynamische Höhe:** `align-items: flex-start` für automatische Block-Höhen.

### 5. PHP Warnings behoben

**Problem:** `Undefined array key "tl_bllcase"` Warnings in `tl_bllcase.php`.

**Lösung:** isset-Prüfungen in der `checkPermission()` Methode hinzugefügt:

```php
// tl_bllcase.php - checkPermission() Methode

// Prüfung am Anfang (ca. Zeile 1749-1752)
if (!isset($GLOBALS['TL_DCA']['tl_bllcase']['config'])) {
    return;
}

// Bei fields-Zugriff (ca. Zeile 1786)
if (isset($GLOBALS['TL_DCA']['tl_bllcase']['fields']) && is_array($GLOBALS['TL_DCA']['tl_bllcase']['fields'])) {
    // ...
}
```

### 6. Bereinigung

- `.DS_Store` Dateien entfernt
- `.gitignore` aktualisiert (`.DS_Store` hinzugefügt)
- Nicht benötigter EventListener entfernt (`BackendAssetsListener.php`)

## Dateistruktur

```
contao-bll-case-bundle/
├── src/
│   ├── ContaoManager/
│   │   └── Plugin.php                 # Bundle-Registrierung
│   ├── ContaoBllCaseBundle.php        # Bundle-Klasse
│   ├── EventListener/                 # (leer - EventListener entfernt)
│   ├── Resources/
│   │   ├── config/
│   │   │   └── services.yml           # Service-Konfiguration
│   │   ├── contao/
│   │   │   ├── config/
│   │   │   │   └── config.php         # Backend-Module, CSS-Loading
│   │   │   ├── dca/
│   │   │   │   ├── tl_bllcase.php     # Haupt-DCA (Fälle)
│   │   │   │   ├── tl_bllcompany.php
│   │   │   │   ├── tl_bllrequest.php
│   │   │   │   └── ...
│   │   │   ├── languages/
│   │   │   │   └── de/                # Deutsche Übersetzungen
│   │   │   └── templates/
│   │   │       └── be_main.html5      # Backend-Template
│   │   └── public/
│   │       ├── css/
│   │       │   └── backend.css        # Custom Backend CSS
│   │       └── images/
│   │           ├── logo_blue-lake-legal.svg
│   │           ├── logo_pazpertout.svg
│   │           ├── logo_pazpertout_grey.svg
│   │           └── summer.jpg
│   └── Widget/
│       ├── CustomFileTree.php
│       └── FileLink.php
├── composer.json
├── .gitignore
└── CLAUDE.md                          # Diese Datei
```

## Backend-Module

Definiert in `config.php`:

| Modul | Tabelle | Beschreibung |
|-------|---------|--------------|
| bllcase | tl_bllcase | Hauptfälle/Anträge |
| bllcompany | tl_bllcompany | Firmen |
| request | tl_bllrequest | Anfragen |
| permittype | tl_bllpermittype | Bewilligungstypen |
| servicetobeprovided | tl_bllservicetobeprovided | Dienstleistungen |
| billingentity | tl_bllbillingentity | Rechnungseinheiten |
| projectgroupname | tl_bllprojectgroupname | Projektgruppen |

## Custom Widgets

- **FileLink** (`BE_FFL['filelink']`): Widget für Dateilinks
- **CustomFileTree** (`BE_FFL['customfiletree']`): Erweiterter Dateibaum

## Wichtige Hinweise

### Nach Bundle-Installation ausführen:
```bash
bin/console assets:install --symlink
bin/console cache:clear
```

### CSS-Pfad im Template:
Die Bilder im CSS werden relativ referenziert:
```css
background-image: url(../images/summer.jpg);
```

### Formular-Fieldsets:
Die 3-Spalten-Anordnung gilt für diese Paletten:
- `pal_legend_personal_data`
- `pal_legend_employment_data`
- `pal_legend_project_data`
- `pal_legend_request_data`
- `pal_legend_application_data`
- `pal_legend_comments`
- `pal_legend_internal_data`
- `pal_legend_files`

## Git Commits

```
776df1c Contao 4.13 Kompatibilität (Zusammenfassung)
983ac15 PHP Warnings behoben (isset-Prüfungen)
c2d8427 clean CSS
e7d32ed Clean und CSS
60de4b0 backend CSS
...
```

## Kontakt

Bundle entwickelt für: Guy Colle GmbH / Blue Lake Legal
