<!DOCTYPE html>
<!-- Structure d'un document HTML : doctype, html, head, body (cours HTML, slides 37 à 39 et 129) -->
<html lang="fr">
	<head>
		<!-- Encodage et titre de la page (cours HTML, slide 130) -->
		<meta charset="UTF-8">
		<title>Supprimer une personne</title>
		<!-- Liaison avec le fichier CSS (cours CSS, slide 21) -->
		<link rel="stylesheet" href="style.css">
	</head>

	<body>
		<!-- Conteneur div (cours HTML, slide 123) -->
		<div id="form_container">
			<!-- L'id (numéro de la ligne) part vers deletePerson.php avec la méthode POST (cours PHP, slides 6 et 92) -->
			<form action="deletePerson.php" method="post">
				<!-- Paragraphe p (cours HTML, slide 60) ; name="id" sera la clé dans $_POST (cours PHP, slide 92) -->
				<p>
					<label>ID:</label>
					<input type="number" name="id">
				</p>
				<button type="submit" class="btn-form">Supprimer</button>
			</form>
			<!-- Le bouton Annuler retourne simplement vers index.php (cours PHP, slide 6 et énoncé du TP, page 9) -->
			<form action="index.php" method="get">
				<button class="btn-form">Annuler</button>
			</form>
		</div>
	</body>
</html>
