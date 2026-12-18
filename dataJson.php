<?php
// Page "Console Tableau" : affiche le contenu du tableau en JSON.
// On rouvre la session pour lire le tableau persons (cours PHP, slide 125).
session_start();

// Par défaut le tableau est vide ; s'il existe dans la session on le récupère
// (isset : cours PHP, slide 130).
$persons = [];
if (isset($_SESSION["persons"])) {
	$persons = $_SESSION["persons"];
}

// Nombre de lignes avec count() (cours PHP, slide 65).
$lignes = count($persons);

// Total des points avec une boucle foreach (cours PHP, slide 69)
// et l'opérateur d'addition (cours PHP, slide 66).
$points = 0;
foreach ($persons as $person) {
	$points = $points + $person["points"];
}
?>
<!DOCTYPE html>
<!-- Structure d'un document HTML : doctype, html, head, body (cours HTML, slides 37 à 39 et 129) -->
<html lang="fr">
	<head>
		<!-- Encodage et titre de la page (cours HTML, slide 130) -->
		<meta charset="UTF-8">
		<title>Console Tableau</title>
		<!-- Liaison avec le fichier CSS (cours CSS, slide 21) -->
		<link rel="stylesheet" href="style.css">
	</head>

	<body>
		<!-- Conteneur div (cours HTML, slide 123) -->
		<div id="json_container">
			<!-- Paragraphe p (cours HTML, slide 60) -->
			<p>
				<?php
				// json_encode transforme les 3 variables en JSON, avec JSON_PRETTY_PRINT (cours PHP, slide 132).
				echo json_encode([
					"data" => $persons,
					"lignes" => $lignes,
					"points" => $points
				], JSON_PRETTY_PRINT);
				?>
			</p>
			<!-- Le bouton Retour revient vers index.php (cours PHP, slide 6 et énoncé du TP, page 10) -->
			<form action="index.php" method="get">
				<button class="btn-form">Retour</button>
			</form>
		</div>
	</body>
</html>
