<?php

$etudiants = [
    [
        "nom" => "Ali Ben",
        "email" => "ali.ben@example.com",
        "note" => [12, 14, 15]
    ],
    [
        "nom" => "Sara El",
        "email" => "sara.el@example.com",
        "note" => [16, 13, 17]
    ],
    [
        "nom" => "Youssef Am",
        "email" => "youssef.am@example.com",
        "note" => [10, 11, 9]
    ]
];

$fichier = "etudiant.txt";

$handle = fopen($fichier, "w");

if ($handle) {
    foreach ($etudiants as $etudiant) {
        $line = $etudiant["nom"] . " " . $etudiant["email"]." moyen : " . array_sum($etudiant["note"])/count($etudiant["note"]);
        fwrite($handle, $line);
    }
    fclose($handle);
    echo "donne are append succes";
}
else{
    die("impossible d ouvrire le fichier");

}

$handle = fopen($fichier, "r");
if ($handle) {
    echo "<h3>Contenu du fichier :</h3>";
    while (($ligne = fgets($handle)) !== false) {
        echo nl2br($ligne);
    }
    fclose($handle);
} else {
    die("Impossible d'ouvrir le fichier en lecture.");
}


