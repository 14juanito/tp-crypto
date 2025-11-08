<?php
/**
 * -------------------------------------------------------
 *  Programme : Chiffre à répertoire (Cryptographie classique)
 *  Description : Ce script chiffre et déchiffre un message 
 *                à l’aide d’un dictionnaire numérique (répertoire).
 * -------------------------------------------------------
 */

// === Répertoire (Dictionnaire de correspondance) ===
$repertoire = [
    'A' => '11', 'B' => '12', 'C' => '13', 'D' => '14', 'E' => '15',
    'F' => '16', 'G' => '17', 'H' => '18', 'I' => '19', 'J' => '20',
    'K' => '21', 'L' => '22', 'M' => '23', 'N' => '24', 'O' => '25',
    'P' => '26', 'Q' => '27', 'R' => '28', 'S' => '29', 'T' => '30',
    'U' => '31', 'V' => '32', 'W' => '33', 'X' => '34', 'Y' => '35', 'Z' => '36',
    ' ' => '00' // on représente l’espace par 00
];

// === Fonction de chiffrement ===
function chiffrerMessage($message, $repertoire) {
    $message = strtoupper($message);
    $chiffre = '';

    for ($i = 0; $i < strlen($message); $i++) {
        $lettre = $message[$i];
        if (isset($repertoire[$lettre])) {
            $chiffre .= $repertoire[$lettre] . ' ';
        } else {
            // Si caractère non reconnu, on le laisse tel quel
            $chiffre .= '?? ';
        }
    }

    return trim($chiffre);
}

// === Fonction de déchiffrement ===
function dechiffrerMessage($texteChiffre, $repertoire) {
    // On inverse le répertoire pour retrouver les lettres à partir des codes
    $inverse = array_flip($repertoire);
    $codes = explode(' ', trim($texteChiffre));
    $message = '';

    foreach ($codes as $code) {
        if (isset($inverse[$code])) {
            $message .= $inverse[$code];
        } else {
            $message .= '?';
        }
    }

    return $message;
}

// === Exemple d'utilisation ===
$message_original = "BONJOUR LE MONDE";
echo "Message original : " . $message_original . PHP_EOL;

$chiffre = chiffrerMessage($message_original, $repertoire);
echo "Texte chiffré    : " . $chiffre . PHP_EOL;

$dechiffre = dechiffrerMessage($chiffre, $repertoire);
echo "Texte déchiffré  : " . $dechiffre . PHP_EOL;

?>
