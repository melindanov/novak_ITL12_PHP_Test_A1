# PHP Projekt erstellen:

in `/xampp/htdocs` ein neues Verzeichnis erstellen: `/xampp/htdocs/novak_ITL12_A1`

IntelliJ neues Projekt erstellen (PHP Empty Project) 
Speicherort: `/xampp/htdocs/novak_ITL12_A1`

Man braucht das PHP Plugin um in IntelliJ PHP zu nutzen:

![plugin](img/plugin.png)

PHP Interpreter `/xampp/php/php.exe` hinzufügen

File > Settings > Languages & Frameowkrs > PHP


Test: Datei index.php erstellen.

```php
<?php
echo "Hello, World!";
?>
```

![index File](img/phpfile.png)

Im Browser aufrufen:

http://localhost/url/

---------------------------------------------------------

# DB verbinden:

phpMyAdmin > Neue Datenbank erstellen (`php_db_novak`)

**IntelliJ verbindung herstellen:**

View > Tool Windows > Database

"+" > MySQL > 

Host: "localhost" 

User: "root"

Passwort: ""

Database: "php_db_novak"

---------------------------------------------------------

# Fragen:

## Sicherheitsrisiken von Webanwendungen


**Phishing**

- Täuschung von Nutzern durch gefälschte Webseiten oder E-Mails
- *Ziel:* Zugangsdaten oder persönliche Infos stehlen

**Datendiebstahl**

- Unbefugter Zugriff auf sensible Daten (z.B. Kundendaten, Passwörter)
- *Ursache:* ungesicherte Datenbanken oder schwache Authentifizierung

**SQL-Injection**

- Einschleusen von SQL-Befehlen über Eingabefelder
- *Folge:* Datenbank-Manipulation oder -Auslesen
- *Schutz:* Prepared Statements, Eingabevalidierung

**Cross-Site-Scripting (XSS)**

- Einschleusen von JavaScript-Code in Webseiten
- Angreifer kann Cookies oder Sitzungsdaten stehlen
- *Schutz:* Eingaben escapen und validieren

**Session-Hijacking**

- Übernahme einer aktiven Benutzersitzung
- *Methoden:* Cookie-Diebstahl, unverschlüsselte Verbindungen
- *Schutz:* HTTPS, sichere Session-IDs

**Denial of Service (DoS / DDoS)**

- Serverüberlastung durch zu viele Anfragen
- *Folge:* Website nicht mehr erreichbar
- *Schutz:* Firewalls, Rate-Limiting, Content Delivery Networks

**Unsichere Passwörter**

- Schwache oder wiederverwendete Passwörter
- *Schutz:* Passwortregeln, Hashing (bcrypt, Argon2)

**Fehlende Updates**

- Veraltete Software mit bekannten Sicherheitslücken
- *Schutz:* Regelmäßige Updates, Sicherheits-Patches

---------------------------------------------------------

Ausgabe:
http://localhost/novak_ITL12_A1/novak_ITL12_PHP_Test_A1/test.html

```php
$liter1 = 40.5;
$liter2 = 35.7;
$preis = 1.499;
```
- `$` → kennzeichnet eine Variable in PHP
- `=` → Zuweisungsoperator (weist rechten Wert der Variablen links zu)
- `;` → Statement-Ende (jede Anweisung endet mit Semikolon)
- `//` → Kommentar (wird von PHP ignoriert)

```php
$gesamtLiter = $liter1 + $liter2;
$kosten = $gesamtLiter * $preis;
```
- `+` → Addition zweier Werte
- `*` → Multiplikation
- Ergebnis wird jeweils einer neuen Variablen zugewiesen
- Variablenwerte können direkt in Berechnungen verwendet werden

![ausgabe](img/ausgabe1.png)

---------------------------------------------------------

# Grundlagen – Dateneingabemöglichkeiten
## HTML-Formular

- `<form>` → Container für Eingabefelder
- `action` → Ziel-Datei (wohin die Daten gesendet werden)
- `method` → Übertragungsmethode (GET oder POST)
- `<input>` → Eingabefeld
- `<button>` → Sendet Formular

## GET-Methode

- Daten werden in der URL sichtbar übertragen
- Beispiel: `test.php?liter1=40.5&liter2=35.7&preis=1.499`
- Zugriff in PHP über `$_GET["variablenname"]`
- Gut für nicht vertrauliche Daten / Debugging

## POST-Methode

- Daten werden unsichtbar im HTTP-Body übertragen
- Zugriff in PHP über `$_POST["variablenname"]`
- Sicherer (z. B. Passwörter, Formulareingaben)
- Häufig bei Formularen verwendet


<!-- ![alttxt](https://) -->