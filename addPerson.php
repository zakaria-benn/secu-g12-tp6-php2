<?php
// Traitement de l'ajout d'une personne.
// On rouvre la session pour pouvoir modifier le tableau persons (cours PHP, slide 125).
session_start();

// Récupération des données envoyées par le formulaire avec la méthode POST,
// via la variable superglobale $_POST (cours PHP, slide 92).
// isset() vérifie que les champs existent (cours PHP, slide 130).
if (isset($_POST["nom"]) && isset($_POST["prenom"]) && isset($_POST["points"])) {
	// trim() enlève les espaces au début et à la fin (cours PHP, slide 130).
	$nomSaisi = trim($_POST["nom"]);
	$prenomSaisi = trim($_POST["prenom"]);
	$pointsSaisis = trim($_POST["points"]);

	// Validation côté serveur : strlen() donne la taille d'une chaîne (cours PHP, slide 130).
	// Les opérateurs logiques && et les comparaisons > sont vus au slide 66.
	if (strlen($nomSaisi) > 0 && strlen($prenomSaisi) > 0 && strlen($pointsSaisis) > 0) {
		// Nouvelle personne = tableau associatif (cours PHP, slide 64).
		// (int) convertit le texte reçu en nombre entier (cours PHP, slide 62).
		$nouvellePersonne = ["nom" => $nomSaisi, "prenom" => $prenomSaisi, "points" => (int) $pointsSaisis];

		// On ajoute à la fin du tableau avec [] (cours PHP, slide 63).
		$_SESSION["persons"][] = $nouvellePersonne;
	}
}

// Redirection vers la page principale avec header (voir l'énoncé du TP, page 8).
header('Location: index.php');
?>
