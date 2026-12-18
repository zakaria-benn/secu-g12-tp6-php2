<!DOCTYPE html>
<!-- Structure d'un document HTML : doctype, html, head, body (cours HTML, slides 37 à 39 et 129) -->
<html lang="fr">
	<head>
		<!-- Encodage et titre de la page (cours HTML, slide 130) -->
		<meta charset="UTF-8">
		<title>Ajouter une personne</title>
		<!-- Liaison avec le fichier CSS (cours CSS, slide 21) -->
		<link rel="stylesheet" href="style.css">
	</head>

	<body>
		<!-- Conteneur div (cours HTML, slide 123) -->
		<div id="form_container">
			<!-- Formulaire : les données partent vers addPerson.php avec la méthode POST (cours PHP, slides 6 et 92) -->
			<form action="addPerson.php" method="post">
				<!-- Paragraphes p (cours HTML, slide 60) ; l'attribut name sert de clé dans $_POST (cours PHP, slide 92) -->
				<p>
					<label>Nom:</label>
					<input type="text" name="nom">
				</p>
				<p>
					<label>Prénom:</label>
					<input type="text" name="prenom">
				</p>
				<p>
					<label>Points:</label>
					<input type="number" name="points">
				</p>
				<button type="submit" class="btn-form">Ajouter</button>
			</form>
			<!-- Le bouton Annuler retourne simplement vers index.php (cours PHP, slide 6 et énoncé du TP, page 8) -->
			<form action="index.php" method="get">
				<button class="btn-form">Annuler</button>
			</form>
		</div>
	</body>
</html>
