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
    <link href="https://fonts.googleapis.com/css?family=Lora:400,700,400italic,700italic" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css">
	
</head>

<body id="page-top">
<?php $_SESSION['page']='Histoire';?>
<?php // Récupération des données liées au joueur 
$query = "SELECT * FROM joueur WHERE identifiant=?"; 
$query_params = array($_SESSION['identifiant']); 
try { 
	$req = $db->prepare($query); 
    $req->execute($query_params); 
} 
catch(PDOException $ex){ die("Failed to run query joueur_jeu: " . $ex->getMessage()); } 
$joueur = $req->fetch();
$req-> closeCursor(); ?>

<?php if ($joueur['question']==1) {
	// la page Histoire ne s'affiche pas si le joueur n'a pas dépassé la question 1
	header( 'location: jeu.php');
}
else { ?>

<?php /* Barre de navigation */ ?>
<?php include("include/navigation.php"); ?>

<?php /* En-tête de page */ ?>
<?php include("include/header.php") ; ?>


<?php /* Corps de la page */ ?>
<div class="container">
	<div class="row">
		<div class="col-lg-3">
			<?php echo ($joueur['portrait'])? '<img class="img-thumbnail" alt="'.$joueur['nom_hero'].'" src="img/portraits/'.$joueur['portrait'].'">':'';?>
		</div>
		<div class="col-lg-9">
			<div class=" media well">
				<div class="media-body">
					<h3 class="media-heading">Fiche d'identité</h3>
					<h4>(dernière mise à jour : Août 1939)</h4>
					<table class="table">
						<?php echo ($joueur['nom_hero'])?'<tr><td><h4>Nom</h4></td><td><p>'.$joueur['nom_hero'].'</p></td></tr>':''; ?>
						<?php if ($joueur['date']>0) {
								echo '<tr><td><h4>Date de naissance</h4></td><td><p>';
								echo IntlDateFormatter::formatObject(new DateTime($joueur['date']), 'd MMMM y', 'fr_FR');
								echo '</p></td></tr>'; 
						} ?>
						<?php echo ($joueur['lieu'])?'<tr><td><h4>Lieu de résidence</h4></td><td><p>'.$joueur['lieu'].'</p></td></tr>':''; ?>
						<?php echo ($joueur['prof_hero'])?'<tr><td><h4>Situation professionnelle ou scolaire</h4></td><td>'.$joueur['prof_hero'].'</td></tr>':''; ?>
						<?php echo ($joueur['prof_parents'])?'<tr><td><h4>Professions des parents</h4></td><td>'.$joueur['prof_parents'].'</td></tr>':''; ?>
						<?php echo ($joueur['preoccupation'])?"<tr><td><h4>
						Préoccupations personnelles et centre d'intérêt</h4></td><td>".$joueur['preoccupation'].'</td></tr>':''; ?>
					</table>
				</div>
			</div>
		</div>
	</div>
	
	<div class="row">
		<div class="col-lg-12">
		<?php echo ($joueur['decision39'])?'<h2>Décision prise en 1939</h2>'.$joueur['decision39']:''?>
		<?php echo ($joueur['decision40'])?'<h2>Décision prise en 1940</h2>'.$joueur['decision40']:''?>
		<?php echo ($joueur['decision41'])?'<h2>Décision prise en 1941</h2>'.$joueur['decision41']:''?>
		<?php echo ($joueur['decision42'])?'<h2>Décision prise en 1942</h2>'.$joueur['decision42']:''?>
		<?php echo ($joueur['decision43'])?'<h2>Décision prise en 1943</h2>'.$joueur['decision43']:''?>
		<?php echo ($joueur['decision44'])?'<h2>Décision prise en 1944</h2>'.$joueur['decision44']:''?>
		<?php echo ($joueur['decision45'])?'<h2>Décision prise en 1945</h2>'.$joueur['decision45']:''?>
		</div>
	</div>
	<?php /* affichage d'une alerte si l'histoire n'est pas finie */ ?>
	<?php if ($joueur['question']<200) { ?>
	<div class="row">
		<article class="col-lg-10 offset-lg-1 jumbotron choix ">
			<h3>Mais ton histoire n'est pas finie...</h3>
		</article>
	</div>
	<?php }?>
</div>
<?php /* Boutons de redirection */ ?>
<section id="connect" class="content-section text-center ">
    <div class="connect-section">
        <div class="container ">
			<div class="row">
				<legend>Que veux-tu faire ?</legend>
				<?php /* le joueur veut poursuivre la partie */ ?>
				<?php if ($joueur['question']<200) { ?>
					<div class="col-lg-4">	
						<p>Poursuivre mon histoire</p>
						<a type="button" class="btn btn-primary btn-lg" href="jeu.php"><i class="fa fa-play"></i></a>
					</div>
					<div class="col-lg-4">
						<p>Recommencer une nouvelle partie</p>
						<a type="button" class="btn btn-primary btn-lg" href="reinit.php"><i class="fa fa-refresh"></i></a>
					</div>
					<?php } 
					else {?>
					<div class="col-lg-6">
						<p>Commencer une nouvelle partie</p>
						<a type="button" class="btn btn-primary btn-lg" href="reinit.php"><i class="fa fa-refresh"></i></a>
					</div>
					<?php } ?>
				<div class="<?php echo ($joueur['question']<200)?'col-lg-4':'col-lg-6'; ?>">
					<p>Quitter le jeu</p>
					<a type="button" class="btn btn-primary btn-lg" href="deconnexion.php">
					<i class="fa fa-stop"></i>
					</a>
				</div>	 
			</div>
        </div>
    </div>
</section>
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

<?php } // fermeture du else ligne 43
?>
</body>
</html>