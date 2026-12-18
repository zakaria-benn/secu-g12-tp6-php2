<?php
// Page principale : tableau des personnes.
// On démarre la session AVANT toute balise HTML (cours PHP, slide 125).
session_start();

// isset() vérifie si la variable existe déjà (cours PHP, slide 130).
// Au premier chargement de la page, le tableau n'existe pas encore dans la session.
if (!isset($_SESSION["persons"])) {
	// Tableau de personnes ; chaque personne est un tableau associatif
	// clé => valeur (cours PHP, slide 64).
	$_SESSION["persons"] = [
		["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
		["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
		["nom" => "nom3", "prenom" => "prenom3", "points" => 15]
	];
}

// On récupère le tableau stocké dans la session dans la variable $persons.
$persons = $_SESSION["persons"];

// count() donne le nombre de lignes du tableau (cours PHP, slide 65).
$lignes = count($persons);

// Calcul du total des points avec une boucle foreach (cours PHP, slide 69)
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
		<title>TP6 PHP part 2</title>
		<!-- Liaison avec le fichier CSS (cours CSS, slide 21) -->
		<link rel="stylesheet" href="style.css">
	</head>

	<body>
		<!-- Conteneur div (cours HTML, slide 123) -->
		<div id="table_container">
			<!-- Tableau : table, tr, th (entête), td (cours HTML, slides 112 à 117) -->
			<table>
				<tr>
					<th class="col_number">N°</th>
					<th class="col_text">Nom</th>
					<th class="col_text">Prénom</th>
					<th class="col_number">Points</th>
					<th class="col_chkbox">Select</th>
				</tr>
				<?php
				// PHP mélangé avec du HTML (cours PHP, slide 27).
				// Une ligne par personne grâce à la boucle for (cours PHP, slide 69).
				for ($i = 0; $i < $lignes; $i++) {
				?>
				<tr class="row">
					<!-- Le numéro est calculé dynamiquement : indice + 1 (cours PHP, slide 66) -->
					<td class="col_number"><?php echo $i + 1; ?></td>
					<!-- Accès aux valeurs d'un tableau associatif (cours PHP, slide 64) -->
					<td class="col_text"><?php echo $persons[$i]["nom"]; ?></td>
					<td class="col_text"><?php echo $persons[$i]["prenom"]; ?></td>
					<td class="col_number"><?php echo $persons[$i]["points"]; ?></td>
					<td class="col_chkbox"><input type="checkbox"></td>
				</tr>
				<?php
				}
				?>
			</table>

			<!-- Espace résumé : nombre de lignes (p1) et total des points (p3) -->
			<div id="container_summary">
				<p id="p1"><?php echo $lignes; ?> ligne(s)</p>
				<p id="p3">Total point(s)= <?php echo $points; ?></p>
			</div>

			<!-- Chaque bouton est un petit formulaire qui envoie vers une autre page (cours PHP, slide 6) -->
			<div id="container_btn">
				<form action="dataJson.php" method="get">
					<button class="btn-consol">Console Tableau</button>
				</form>
				<form action="formDelete.php" method="get">
					<button class="btn-del">Supprimer</button>
				</form>
				<form action="formAdd.php" method="get">
					<button class="btn-add">Ajouter</button>
				</form>
			</div>
		</div>
	</body>
</html>
