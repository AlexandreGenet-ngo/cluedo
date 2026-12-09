<?php

session_start();
$db = new PDO('sqlite:cluedo.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$personnages = $db->query("SELECT * FROM personnages")->fetchAll(PDO::FETCH_ASSOC);
$armes = $db->query("SELECT * FROM armes")->fetchAll(PDO::FETCH_ASSOC);
$pieces = $db->query("SELECT * FROM pieces inner join portes on pieces.id = portes.id")->fetchAll(PDO::FETCH_ASSOC);
if (isset($_GET['nouvelle_partie'])) {
    unset($_SESSION['crime']);
    header('Location: cluedo.php');
    exit;
}
if (!isset($_SESSION['crime'])) {
    $person_coupable = $personnages[random_int(0, count($personnages) - 1)];
    $arme_coupable   = $armes[random_int(0, count($armes) - 1)];
    $piece_coupable  = $pieces[random_int(0, count($pieces) - 1)];
    $_SESSION['crime'] = [
        $person_coupable['nom_personnage'],
        $arme_coupable['nom_arme'],
        $piece_coupable['nom_piece']
    ];
}
if (!isset($_SESSION['pieces_actuel'])) {
    $_SESSION['pieces_actuel'] = $pieces[0];
}
if (!isset($_GET['deplacer']) && in_array($_GET['deplacer'],$pieces,true)){
    $_SESSION['pieces_actuel'] = $_GET['deplacer'];
}
$deplacement = $_SESSION['deplacer'];
$crime = $_SESSION['crime'];
$enquete = [];
echo "<!DOCTYPE html>\n";		
echo "<html lang=\"fr\"><head><meta charset=\"UTF-8\">\n";
echo '<link rel="stylesheet" href="color.css">'."\n";
echo "<title>Pièces adjacentes à $pieces</title>\n";
echo "</head>\n";
	
echo "<body>\n";
    echo "$person_coupable";
    echo "$arme_coupable";
    echo "$piece_coupable";
echo "</body>\n";
echo "</html>\n";
?>
