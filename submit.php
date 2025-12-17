<?php
date_default_timezone_set("Europe/Kiev");

$data = [
    "name" => $_POST['name'],
    "email" => $_POST['email'],
    "genre" => $_POST['genre'],
    "hours" => $_POST['hours'],
    "artist" => $_POST['artist'],
    "time" => date("d.m.Y H:i:s")
];

if (!file_exists("survey")) {
    mkdir("survey");
}

$file = "survey/survey_" . time() . ".json";
file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "<h3>Дякуємо! Дані успішно надіслані.</h3>";
?>