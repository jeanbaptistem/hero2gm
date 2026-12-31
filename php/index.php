<?php include('include/asset.php');
ob_start();
include('include/session.php'); ?>
<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Vivre la Seconde Guerre mondiale à travers le destin d'adolescents">
    <meta name="author" content="Gh Mesnil">
	<meta name="author" content="Seb Le Bras">

    <title>Le site dont vous êtes le héros</title>

	<?php /* Fichiers CSS */ ?>
    <link href="<?php echo asset('assets/bootstrap/css/bootstrap.min.css'); ?>" rel="stylesheet">
    <link href="<?php echo asset('css/bootstrap3.css'); ?>" rel="stylesheet">
    <link href="<?php echo asset('css/page_accueil.css'); ?>" rel="stylesheet">

    <?php /* Fonts particulières */ ?>
    <link href="<?php echo asset('assets/font-awesome/css/all.min.css'); ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Lora:400,700,400italic,700italic" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css">
	
	
</head>

<body id="page-top">
<?php $_SESSION['page']='Accueil'; ?>

<?php /* Navigation */ ?>
<?php include('include/navigation.php'); ?>

<?php /* Intro Header */ ?>
<header class="intro">
    <div class="intro-body">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <h1>La France, les Français et la Seconde Guerre mondiale</h1>
                    <p>1939 - 1945</p>
                    <a href="#about" class="btn btn-circle page-scroll">
                        <i class="fa fa-angle-double-down animated"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

    <?php /* Section d'explications */ ?>
<section id="about" class="container content-section text-center">
    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <h2>Vous allez vivre la 2<sup>nde</sup> Guerre mondiale à travers les destins d'adolescents français et immigrés, tous âgés de 16 ans en 1939.</h2>
            <p>Pour jouer à ce jeu dans le cadre de votre cours d'Histoire/Géographie, vous devrez vous munir du <a href="docs/CarnetdeBord.pdf" target="_blank">carnet de bord</a> disponible sur ce site (ou distribué par votre professeur). Ce <a href="docs/CarnetdeBord.pdf" target="_blank">carnet de bord</a> est à remplir au fur et à mesure du déroulement du jeu et vous permettra de présenter à l'oral à la classe votre personnage et son histoire pendant la Seconde Guerre mondiale.</p>
			<h3>Mais avant de commencer, vous devez vous <a href="#connect" class="page-scroll">connecter</a>.</h3>
			<a href="#connect" class="btn btn-circle page-scroll"><i class="fa fa-angle-double-down animated"></i></a>
		</div>
    </div>
</section>
	
    <?php /* Section de connexion au jeu */ ?>
<section id="connect" class="content-section text-center ">
    <div class="connect-section">
        <div class="container ">
			<div class="row">
				<?php if (!isset($_SESSION['connect']))
				// Le joueur n'est pas encore connecté au jeu 
				{ ?>
					<?php /* Déjà inscrit */ ?>
					<div class="col-lg-6">
						<legend> J'ai déjà joué sur ce site</legend>
						<p>Je me connecte avec mon identifiant et mon mot de passe</p>
						<?php include('include/connexion_form.php'); ?>
					</div>
					<?php /* Première inscription */ ?>
					<div class="col-lg-6">
						<legend>C'est la première fois que je joue sur ce site</legend>
						<p>Je m'inscris en créant mon identifiant et mon mot de passe</p>
						<?php include('include/inscription_form.php');?>
					</div>
				<?php } 
				else // le joueur est connecté et revient sur la page d'accueil
				{?>
					<legend>Que veux-tu faire&nbsp;?</legend>
						<div class="col-lg-4">
							<p>Poursuivre mon histoire</p>
							<a type="button" class="btn btn-primary btn-lg" href="histoire.php">
							<i class="fa fa-play"></i></a>
						</div>
						<div class="col-lg-4">
							<p>Recommencer une nouvelle partie</p>
							<a type="button" class="btn btn-primary btn-lg" href="reinit.php"> 
							<i class="fa fa-refresh"></i>
							</a>
						</div>
						<div class="col-lg-4">
							<p>Quitter le jeu</p>
							<a type="button" class="btn btn-primary btn-lg" href="deconnexion.php">
							<i class="fa fa-stop"></i>
							</a>
						</div>	 
				<?php }?>
			</div>
        </div>
    </div>
</section>

    <?php /* Contact Section */ ?>
<section id="apropos" class="container content-section text-center">
    <div class="row">
        <div class="col-lg-10 offset-lg-1">
            <h2>À propos de ce site</h2>
            <p>Ce site a été conçu par deux professeurs du lycée Raymond Queneau (Yvetot - 76).</p>
			<div class="auteur">
			<h3 class="auteur">Sébastien Le Bras</h3> <p>a eu l'idée originale de concevoir un <strong>livret de jeu</strong> permettant d'incarner un héros fictif pendant les années d'occupation en France.</p>
			<h3 class="auteur">Ghislaine Mesnil</h3> <p>a mis ses <strong>compétences en programmation informatique</strong> pour mettre en ligne ce livret.</p>
			<h3 class="auteur">Daniel Bellucci</h3> <p>a mis ses <strong>compétences historiques</strong> pour créer les vidéos.</p>
		</div>  
    </div>
    <div class="row">
		<div class="col-lg-8 offset-lg-2">
			<p>Afin d'obtenir des <strong>informations supplémentaires</strong>, vous pouvez les contacter aux adresses courriel suivantes&nbsp;:</p>
			<ul class="list-inline courriel">
                <li><i class="fa fa-envelope fa-lg"></i> sebastien.le-bras@ac-rouen.fr</li>
                <li><i class="fa fa-envelope fa-lg"></i> ghislaine.mesnil@ac-rouen.fr</li>
            </ul>
		</div>
	</div>
</section>

    <?php /* Footer */ ?>
<footer>
	<?php include('include/footer.php'); ?>
</footer>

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
