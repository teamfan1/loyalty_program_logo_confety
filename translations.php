<?php
header('Content-Type: application/json; charset=utf-8');

$translations = [
  "fr" => [
    "title" => "Félicitations!",
    "headline" => "PROGRAMME DE FIDÉLISATION",
    "subheadline" => "Aujourd'hui vous avez de la chance!",
    "every" => "Tous les",
    "selecting" => "nous sélectionnons 7 utilisateurs pour donner l'opportunité de gagner des prix de nos sponsors. Tournez la roue pour savoir quel prix vous obtiendrez!",
    "device" => "Appareil",
    "country" => "Pays",
    "today" => "Aujourd'hui",
    "yesterday" => "Hier",
    "days" => ["Dimanche","Lundi","Mardi","Mercredi","Jeudi","Vendredi","Samedi"],
    "months" => ["janvier","février","mars","avril","mai","juin","juillet","août","septembre","octobre","novembre","décembre"]
  ],
  "en" => [
    "title" => "Congratulations!",
    "headline" => "LOYALTY PROGRAM",
    "subheadline" => "Today is your lucky day!",
    "every" => "Every",
    "selecting" => "we are selecting 7 users to give them a chance to win prizes from our sponsors. Spin the wheel to see what prize you get!",
    "device" => "Device",
    "country" => "Country",
    "today" => "Today",
    "yesterday" => "Yesterday",
    "days" => ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"],
    "months" => ["January","February","March","April","May","June","July","August","September","October","November","December"]
  ],
  "de" => [
    "title" => "Glückwunsch!",
    "headline" => "TREUEPROGRAMM",
    "subheadline" => "Heute ist dein Glückstag!",
    "every" => "Jeden",
    "selecting" => "wir wählen 7 Nutzer aus, um ihnen die Chance zu geben, Preise unserer Sponsoren zu gewinnen. Drehe das Rad und sieh, welchen Preis du bekommst!",
    "device" => "Gerät",
    "country" => "Land",
    "today" => "Heute",
    "yesterday" => "Gestern",
    "days" => ["Sonntag","Montag","Dienstag","Mittwoch","Donnerstag","Freitag","Samstag"],
    "months" => ["Januar","Februar","März","April","Mai","Juni","Juli","August","September","Oktober","November","Dezember"]
  ]
];

echo json_encode($translations, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
?>