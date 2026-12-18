<?php
// Traitement de la suppression d'une personne.
// On rouvre la session pour pouvoir modifier le tableau persons (cours PHP, slide 125).
session_start();

// isset() vérifie que le tableau et le champ id existent (cours PHP, slide 130).
// $_POST est la variable superglobale qui contient les données envoyées (cours PHP, slide 92).
if (isset($_SESSION["persons"]) && isset($_POST["id"]) && trim($_POST["id"]) != "") {
	// (int) convertit l'id reçu (du texte) en entier (cours PHP, slide 62).
	$numeroLigne = (int) $_POST["id"];

	// Validation côté serveur : le numéro doit exister dans le tableau.
	// count() donne le nombre d'éléments (cours PHP, slide 65) ;
	// opérateurs logiques et de comparaison (cours PHP, slide 66).
	if ($numeroLigne > 0 && $numeroLigne <= count($_SESSION["persons"])) {
		// Le numéro affiché commence à 1 mais les indices du tableau commencent à 0,
		// donc on retire 1. array_splice supprime l'élément et réorganise le tableau (cours PHP, slide 65).
		array_splice($_SESSION["persons"], $numeroLigne - 1, 1);
	}
}

// Redirection vers la page principale avec header (voir l'énoncé du TP, page 9).
header('Location: index.php');
?>
