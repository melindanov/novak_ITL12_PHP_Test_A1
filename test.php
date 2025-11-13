<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Testseite – Novak ITL12 A1</title>
</head>
<body>
<h1>PHP Test – Benzinkostenberechnung</h1>

<?php

    // Teil 1: Variablen definieren
    $liter1 = 40.5; // Erste Tankfüllung in Litern
    $liter2 = 35.7; // Zweite Tankfüllung in Litern
    $preis = 1.499; // Preis pro Liter in Euro

    // Teil 2: Berechnungen durchführen
    $gesamtLiter = $liter1 + $liter2; // Addiert beide Literwerte
    $kosten = $gesamtLiter * $preis; // Multipliziert Gesamtmenge mit Literpreis

    // Teil 3: Ergebnistext zusammensetzen
    $ausgabe = "Die Benzinkosten betragen für " . $gesamtLiter . " Liter " . $kosten . " €";
    // Obiger String verbindet Text und Variablen zu der Ausgabe

    // Teil 4: Ausgabe in HTML anzeigen
    echo "<p>" . $ausgabe . "</p>"; // Gibt Ergebnis im Absatz (<p>) aus

    //phpinfo(); // Zeigt komplette PHP-Systemkonfiguration

    ?>

</body>
</html>
