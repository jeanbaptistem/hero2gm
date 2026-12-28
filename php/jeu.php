<?php include('admin/config.php');
include('include/asset.php'); ?>

<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>Le site dont vous êtes le héro</title>

	<meta name="description" content="Vivre la Seconde Guerre Mondiale à travers le destin d'adolescents">
	<meta name="author" content="Gh Mesnil">
	<meta name="author" content="Seb Le Bras">
	<?php /* CSS */ ?>
	<link href="<?php echo asset('assets/bootstrap/css/bootstrap.min.css'); ?>" rel="stylesheet">
	<link href="<?php echo asset('css/bootstrap3.css'); ?>" rel="stylesheet">
	<link href="<?php echo asset('css/page_accueil.css'); ?>" rel="stylesheet">
	<?php /* Fonts particulières */ ?>
	<link href="<?php echo asset('assets/font-awesome/css/all.min.css'); ?>" rel="stylesheet" type="text/css">
	<link href="https://fonts.googleapis.com/css?family=Lora:400,700,400italic,700italic" rel="stylesheet"
		  type="text/css">
	<link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css">

</head>

<body id="page-top">
<?php $_SESSION['page'] = 'Jeu';
?>
<?php
// Récupération des données liées au joueur 
$query = "SELECT * FROM joueur WHERE identifiant=?";
$query_params = array($_SESSION['identifiant']);
try {
	$req = $db->prepare($query);
	$req->execute($query_params);
} catch (PDOException $ex) {
	die("Failed to run query joueur_jeu: " . $ex->getMessage());
}
$joueur = $req->fetch();
$req->closeCursor();

$HF = $joueur['hf'];
$question = $joueur['question'];
$nom_hero = $joueur['nom_hero'];

?>
<?php
//Récupération des données liées à la question en cours selon de sexe du joueur
$query = "SELECT * FROM enonce WHERE numero= ?";
$query_params = array($question);
try {
	$req = $db->prepare($query);
	$req->execute($query_params);
} catch (PDOException $ex) {
	die("Failed to run query enonce_jeu: " . $ex->getMessage());
}
while ($enonce = $req->fetch()) {
	if ((!$enonce['hf']) or ($enonce['hf'] == $HF)) {
		//le résultat n'est pas sexué ou correspond au sexe du joueur
		$texte_avant = $enonce['texte_avant'];        //texte qui s'affiche avant les directives du CdB
		$texte_apres = $enonce['texte_apres'];        //texte qui s'affiche après les directives du CdB
		$chap = $enonce['chap'];                        //numéro du chapître en cours
		$num_avant = $enonce['avant'];                //numéro d'un texte commun qui s'affiche avant les directives du CdB
		$num_apres = $enonce['apres'];                //numéro d'un texte commun qui s'ffiche après les directives du CdB
		$num_cdb = $enonce['cdb'];                        //numéro des directives du carnet de bord (CdB)
		if ($question == 88) {                            //question spéciale où on a besoin de personnaliser le texte selon le joueur
			$texte_apres = $texte_apres . $nom_hero . $enonce['sup_88'] . $nom_hero . $enonce['fin_88'];
		}
	}
}
$req->closeCursor();
?>
<?php
//Récupération des données des textes communs ou liés au sexe du joueur
if ($num_avant > 0) {
	$query = "SELECT * FROM commun WHERE numero= ?";
	$query_params = array($num_avant);
	try {
		$req = $db->prepare($query);
		$req->execute($query_params);
	} catch (PDOException $ex) {
		die("Failed to run query commun_jeu1: " . $ex->getMessage());
	}
	while ($avant = $req->fetch()) {
		if ((!$avant['hf']) or ($avant['hf'] == $HF)) {
			$commun_avant = $avant['texte'];            //texte commun qui s'affiche avant les directives du CdB
		}
	}
	$req->closeCursor();
}
if ($num_apres > 0) {
	$query = "SELECT * FROM commun WHERE numero= ?";
	$query_params = array($num_apres);
	try {
		$req = $db->prepare($query);
		$req->execute($query_params);
	} catch (PDOException $ex) {
		die("Failed to run query commun_jeu2: " . $ex->getMessage());
	}
	while ($apres = $req->fetch()) {
		if ((!$apres['hf']) or ($apres['hf'] == $HF)) {
			$commun_apres = $apres['texte'];            //texte commun qui s'affiche après les directives du CdB
		}
	}
	$req->closeCursor();
}
?>
<?php
//Récupération des données du carnet de bord
if ($num_cdb > 0) {
	$query = "SELECT * FROM cdb WHERE numero= ?";
	$query_params = array($num_cdb);
	try {
		$req = $db->prepare($query);
		$req->execute($query_params);
	} catch (PDOException $ex) {
		die("Failed to run query cdb_jeu: " . $ex->getMessage());
	}
	$cdb = $req->fetch();
	$cdb_texte = $cdb['texte'];        //Texte du Carnet de Bord
	$cdb_doc = $cdb['doc'];            //Numéro du document de référence pour effectuer le travail demandé
	$req->closeCursor();
}
?>
<?php
//Récupération des images
$query = "SELECT * FROM images WHERE question=?";
$query_params = array($question);
try {
	$req = $db->prepare($query);
	$req->execute($query_params);
} catch (PDOException $ex) {
	die("Failed to run query joueur_jeu: " . $ex->getMessage());
}
$i = 0;
while ($row = $req->fetch()) {
	$image[$i]['fichier'] = "img/illustrations/" . $row['fichier'];
	$image[$i]['choix'] = $row['choix'];
	$image[$i]['legende'] = $row['legende'];
	$i++;
}
$req->closeCursor();
?>

<?php /* Barre de navigation */ ?>
<?php include("include/navigation.php"); ?>

<?php /* En-tête de page */ ?>
<?php include("include/header.php"); ?>

<?php /* Corps de la page */ ?>
<div class="container ">
	<div class="row">
		<?php /* choix du format d'affichage en fonction de l'avancée du jeu */ ?>
		<?php if ($question > 18) {
			echo '<div class="col-lg-9">';
		} else {
			echo '<div class="col-lg-10 offset-lg-1">';
		} ?>
		<?php /* fin du choix d'affichage */ ?>
		<section class="row">
			<div class="col-lg-12">

				<?php /* énoncé principal de la page AVANT */ ?>
				<p><?php echo $question; ?></p>
				<?php if (isset($texte_avant) or isset($commun_avant)) { ?>
					<article class="enonce text-justify">
						<?php echo isset($commun_avant) ? $commun_avant : '';
						echo isset($texte_avant) ? $texte_avant : ''; ?>
					</article>
				<?php } ?>
				<?php /* insertion d'une image s'il n'y en a qu'une
                s'il y en a deux, elles seront insérées plus bas dans la page */ ?>
				<?php if (isset($image)) {
					if ((count($image) == 1) and !($image[0]['choix'])) {
						$img = $image[0];
						echo '<figure class="image"><img class="rounded img-fluid d-block " src="' . $img['fichier'] . '"><figcaption>' . $img['legende'] . '</figcaption></figure>';
					}
				} ?>
				<?php /* fin insertion image */ ?>
				<?php /* insertion du portrait du personnage pour certaines questions */ ?>
				<?php if (($question > 12) and ($question < 19)) {
					echo '<img class="rounded img-fluid d-block portrait" src="img/portraits/' . $joueur['portrait'] . '">';
				} ?>
				<?php /* instructions du carnet de bord */ ?>
				<?php if (isset($cdb_texte)) {
					echo '<article class="cdb text-justify jumbotron">';
					echo '<h3><i class="fa fa-book fa-lg"></i> Carnet de bord</h3>';
					echo $cdb_texte;
					echo '</article>';
				}
				?>

			</div>
		</section>
		<?php /* insertion d'une image s'il n'y en a plusieurs */ ?>
		<?php if (isset($image)) {
			if ((count($image) > 1)) {
				foreach ($image as $img) {
					echo (!$img['choix']) ? '<figure class="image"><img class="rounded img-fluid d-block " src="' . $img['fichier'] . '"><figcaption>' . $img['legende'] . '</figcaption></figure>' : '';
				}
			}
		} ?>

		<?php if (isset($texte_apres) or isset($commun_apres)) { ?>
			<?php /* énoncé principal de la page APRES et mise à jour de la variable session decision */ ?>
			<section class="row">
				<div class="col-md-10 offset-lg-1">
					<article class="enonce text-justify ">
						<?php
						echo (isset($commun_apres)) ? $commun_apres : '';
						echo (isset($texte_apres)) ? $texte_apres : '';
						?>
					</article>
				</div>
			</section>
		<?php } ?>
		<?php /* Choix de vie */ ?>
		<?php include('include/choix_form.php'); ?>
	</div>

	<?php /* Partie à droite */ ?>
	<aside class="col-lg-3">
		<?php include("include/aside.php"); ?>
	</aside>
	<?php /* fin Partie à droite */ ?>
</div>
<?php /* Fin Corps de la page */ ?>

<?php /* Pied de page */ ?>
<?php include("include/footer.php"); ?>

<?php /* fin pied de page */ ?>

<?php /* jQuery */ ?>
<script src="<?php echo asset('assets/jquery/jquery.min.js'); ?>"></script>

<?php /* Bootstrap Core JavaScript */ ?>
<script src="<?php echo asset('assets/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>

<?php /* Plugin JavaScript */ ?>
<script src="<?php echo asset('js/jquery.easing.min.js'); ?>"></script>

<?php /* Custom Theme JavaScript */ ?>
<script src="<?php echo asset('js/grayscale.js'); ?>"></script>

</body>
</html>