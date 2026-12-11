<?php
session_start();

$db = new PDO('sqlite:cluedo.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$personnages = $db->query("SELECT * FROM personnages")->fetchAll(PDO::FETCH_ASSOC);
$armes       = $db->query("SELECT * FROM armes")->fetchAll(PDO::FETCH_ASSOC);
$pieces      = $db->query("SELECT * FROM pieces")->fetchAll(PDO::FETCH_ASSOC);


if (isset($_POST['joueur'])) {
    foreach ($personnages as $personnage) {
        if ($personnage['nom_personnage'] == $_POST['joueur']) {
            $_SESSION['joueur'] = $personnage['nom_personnage'];
        }
    }
}
if (!isset($_SESSION['joueur'])) {

    echo "<!DOCTYPE html>\n";
    echo "<html lang=\"fr\"><head><meta charset=\"UTF-8\">\n";
    echo '<link rel="stylesheet" href="color.css">' . "\n";
    echo "<title>Cluedo</title>\n";
    echo "</head>\n";
    echo "<body>\n";

    echo "<h1>Cluedo</h1>\n";
    echo "<h2>Choose your character</h2>\n";

    echo '<form method="post">' . "\n";
    foreach ($personnages as $personnage) {
        $nom = htmlspecialchars($personnage['nom_personnage']);
        echo '<button class="personnage" type="submit" name="joueur" value="' . $nom . '">' . $nom . "</button>\n";
    }
    echo "</form>\n";

    echo "</body>\n";
    echo "</html>\n";
    exit;
}
// No character chosen yet: show the choice page and stop here
if (!isset($_SESSION['joueur'])) {

    echo "<!DOCTYPE html>\n";
    echo "<html lang=\"fr\"><head><meta charset=\"UTF-8\">\n";
    echo '<link rel="stylesheet" href="color.css">' . "\n";
    echo "<title>Cluedo</title>\n";
    echo "</head>\n";
    echo "<body>\n";

    echo "<h1>Cluedo</h1>\n";
    echo "<h2>Choose your character</h2>\n";

    echo '<form method="post">' . "\n";
    foreach ($personnages as $personnage) {
        $nom = htmlspecialchars($personnage['nom_personnage']);
        echo '<button class="personnage" type="submit" name="joueur" value="' . $nom . '">' . $nom . "</button>\n";
    }
    echo "</form>\n";

    echo "</body>\n";
    echo "</html>\n";
    exit;
}

if (!isset($_SESSION['crime_personnage'])) {

    $numero_personnage = random_int(0, count($personnages) - 1);
    $numero_arme       = random_int(0, count($armes) - 1);
    $numero_piece      = random_int(0, count($pieces) - 1);
    $_SESSION['crime_personnage'] = $personnages[$numero_personnage]['nom_personnage'];
    $_SESSION['crime_arme']       = $armes[$numero_arme]['nom_arme'];
    $_SESSION['crime_piece']      = $pieces[$numero_piece]['nom_piece'];
    $_SESSION['piece_nom'] = $pieces[0]['nom_piece'];
    $_SESSION['carnet'] = [];
    $_SESSION['essais'] = 0;
    $_SESSION['fin'] = "";
}

// A message to show the player (empty by default)
$message = "";


// =====================================================
// STEP 5: Moving to another room (link ?deplacer=ID)
// =====================================================
if (isset($_POST['deplacer']) && $_SESSION['fin'] == "") {

    $nouvelle_piece = $_POST['deplacer'];

    $existe = false;
    foreach ($pieces as $piece) {
        if ($piece['nom_piece'] == $nouvelle_piece) {
            $existe = true;
        }
    }

    if ($existe) {
        $_SESSION['piece_nom'] = $nouvelle_piece;
        $message = "You walk into another room.";
    } else {
        $message = "This room does not exist!";
    }
}
// =====================================================
// STEP 6: The player sends a SUGGESTION (form)
// =====================================================
if (isset($_POST['suggerer']) && $_SESSION['fin'] == "") {

    $personnage_choisi  = $_POST['personnage'];
    $arme_choisie       = $_POST['arme'];
    $nom_piece_actuelle = $_SESSION['piece_nom'];

    // We count how many of the 3 elements are correct
    $corrects = 0;

    if ($personnage_choisi == $_SESSION['crime_personnage']) {
        $corrects = $corrects + 1;
    }
    if ($arme_choisie == $_SESSION['crime_arme']) {
        $corrects = $corrects + 1;
    }
    if ($nom_piece_actuelle == $_SESSION['crime_piece']) {
        $corrects = $corrects + 1;
    }

    // We add a line to the notebook
    $_SESSION['carnet'][] = [
        'personnage' => $personnage_choisi,
        'arme'       => $arme_choisie,
        'piece'      => $nom_piece_actuelle,
        'corrects'   => $corrects
    ];

    $_SESSION['essais'] = $_SESSION['essais'] + 1;
    $message = "Your suggestion has $corrects correct element(s) out of 3.";
} 


if (isset($_POST['accuser']) && $_SESSION['fin'] == "") {
var_dump($_POST);
    $personnage_accuse = $_POST['personnage'];
    $arme_accusee      = $_POST['arme'];
    $piece_accusee     = $_SESSION['piece_nom'];
    if ($personnage_accuse == $_SESSION['crime_personnage']
        && $arme_accusee == $_SESSION['crime_arme']
        && $piece_accusee == $_SESSION['crime_piece']) {
        $_SESSION['fin'] = "gagne";
    } else {
        $_SESSION['fin'] = "perdu";
    }
}

$image = "images/" . $piece_actuelle['id'] . ".jpg";

echo "<!DOCTYPE html>\n";
echo "<html lang=\"fr\"><head><meta charset=\"UTF-8\">\n";
echo '<link rel="stylesheet" href="color.css">' . "\n";
echo "<title>Cluedo</title>\n";
echo "</head>\n";
echo "<body>\n";

echo "<h1>Cluedo</h1>\n";
echo '<p><a href="test.php?nouvelle_partie=1">New game</a></p>' . "\n";

if ($message != "") {
    echo "<p><strong>" . htmlspecialchars($message) . "</strong></p>\n";
}

if ($_SESSION['fin'] != "") {

    if (isset($_POST['suggerer']) && $_SESSION['fin'] == "") {
    $message = "Your suggestion has $corrects correct element(s) out of 3.";
}

    echo "<p>The solution was: ";
    echo htmlspecialchars($_SESSION['crime_personnage']) . " with ";
    echo htmlspecialchars($_SESSION['crime_arme']) . " in ";
    echo htmlspecialchars($_SESSION['crime_piece']) . ".</p>\n";

    echo "</body>\n</html>\n";
    exit;
}


// Current room
$piece_actuelle = $pieces[0];
foreach ($pieces as $piece) {
    if ($piece['nom_piece'] == $_SESSION['piece_nom']) {
        $piece_actuelle = $piece;
    }
}

$adjacentes = [];
foreach ($pieces as $piece) {
    if ($piece['nom_piece'] != $_SESSION['piece_nom']) {
        $adjacentes[] = $piece['nom_piece'];
    }
}
echo "<h2>You are in: " . htmlspecialchars($piece_actuelle['nom_piece']) . "</h2>\n";
if (file_exists($image)) {
    echo '<img src="' . htmlspecialchars($image) . '" alt="room" width="400">' . "\n";
}
echo "<h3>Where do you want to go?</h3>\n";
echo '<form method="post">' . "\n";
foreach ($adjacentes as $nom_voisine) {
    $nom = htmlspecialchars($nom_voisine);
    echo '<button type="submit" name="deplacer" value="' . $nom . '">' . $nom . "</button>\n";
}
echo "</form>\n";
echo "<h3>Make a suggestion (" . $_SESSION['essais'] . " made so far)</h3>\n";

echo '<form method="post">' . "\n";

echo "Suspect: <select name=\"personnage\">\n";
foreach ($personnages as $personnage) {
    $nom = htmlspecialchars($personnage['nom_personnage']);
    echo "<option value=\"$nom\">$nom</option>\n";
}
echo "</select>\n";

echo "Weapon: <select name=\"arme\">\n";
foreach ($armes as $arme) {
    $nom = htmlspecialchars($arme['nom_arme']);
    echo "<option value=\"$nom\">$nom</option>\n";
}
echo "</select>\n";

echo '<button type="submit" name="suggerer">Suggest (in this room)</button>' . "\n";
echo "</form>\n";
echo "</select>\n";

echo "Weapon: <select name=\"arme\">\n";
foreach ($armes as $arme) {
    $nom = htmlspecialchars($arme['nom_arme']);
    echo "<option value=\"$nom\">$nom</option>\n";
}
echo "</select>\n";
echo "Suspect: <select name=\"personnage\">\n";
foreach ($personnages as $personnage) {
    $nom = htmlspecialchars($personnage['nom_personnage']);
    echo "<option value=\"$nom\">$nom</option>\n";
}
echo "</select>\n";


echo '<button type="submit" name="accuser">Accuse!</button>' . "\n";
echo "</form>\n";

echo "</body>\n";
echo "</html>\n";
?>
