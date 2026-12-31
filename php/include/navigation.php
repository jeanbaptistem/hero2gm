

<nav class="navbar navbar-expand-xl navbar-custom fixed-top">
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggler collapsed" data-bs-toggle="collapse" data-bs-target="#navbar-main-collapse">
                <i class="fa fa-bars"></i>
            </button>
            <a class="navbar-brand page-scroll" href="#page-top">
                <i class="fa fa-leaf fa-lg"></i>   <span class="light">Le site dont vous êtes le héros</span>
            </a>
        </div>

		<?php /* Collect the nav links, forms, and other content for toggling */ ?>
		<div class="navbar-collapse collapse" id="navbar-main-collapse">
			<ul class="nav navbar-nav navbar-right">
				<?php /* Hidden li permet de remonter en haut de la page */ ?>
				<li class="d-none"><a href="#page-top"></a></li>
				<?php /* Lien pour revenir soit au jeu soit à la page d'accueil si on est connecté */ ?>
				<?php if (isset($_SESSION['connect'])) {
					if ($_SESSION['page']=='Accueil') {
						echo '<li>';
						//echo (isset($_SESSION['question']) and ($_SESSION['question']==200))?'<a href="histoire.php">':'<a href="jeu.php">';
						echo '<a href="histoire.php">';
						echo '<i class="fa fa-heart fa-lg"> </i> jeu</a></li>';
					}
					else {
						echo '<li><a href="index.php"><i class="fa fa-home fa-lg"> </i> accueil</a></li>';
					}
				} ?>
				<li><a <?php if ($_SESSION['page']=='Accueil') {echo 'class="page-scroll"';} ?> href="index.php#about">qu'est-ce&nbsp;?</a></li>
				<li><a <?php if ($_SESSION['page']=='Accueil') {echo 'class="page-scroll"';} ?> href="index.php#apropos">à propos</a></li>
				<?php /* Outils proposés */ ?>
				<li class="dropdown">
					<a href="#" class="dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-wrench fa-lg"></i> outils<b class="caret"></b></a>
					<ul class="dropdown-menu dropdown-menu-end">
						<li><a href="docs/CarnetdeBord.pdf" target="_blank"><i class="fa fa-download"></i>
 carnet de bord</a></li>
						<li class="divider"></li>
						<?php if (isset($_SESSION['connect']) and ($_SESSION['page']=='Jeu')) { ?>
						<li><a href="histoire.php"><i class="fa fa-download"></i> rappel de mon histoire</a></li>
						<?php } ?>
						<?php if (isset($_SESSION['connect']) and $_SESSION['page']=='Histoire' and $joueur['question']<200) {?>
						<li><a href='jeu.php'><i class="fa fa-play"></i> poursuivre la partie</a></li>
						<?php } ?>
						
						<?php if (isset($_SESSION['connect'])) 
							// menu déroulant si le joueur est connecté 
							{ ?>
							<li><a href='reinit.php'><i class="fa fa-refresh"></i> recommencer une partie</a></li>
							<li><a href='deconnexion.php'><i class="fa fa-stop"></i> quitter le jeu</a></li>
						<?php }
						else // simple bouton si le joueur n'est pas connecté 
						{ ?>
							<li><a class="page-scroll" href="index.php#connect"><i class="fa fa-power-off"></i> connexion</a></li>
						<?php 
						} ?>	
					</ul>
				</li>
				<?php /* Lien pour se déconnecter avec identifiant du joueur */ ?>
				<?php if (isset($_SESSION['connect'])) {
					echo '<li class="navbar-user"><a href="deconnexion.php" alt="Quitter le jeu ?"><i class="fa fa-power-off fa-lg"></i> '.e($_SESSION['identifiant']).'</a></li>';
				} ?>
			</ul>
		</div>
    <?php /* /.navbar-collapse */ ?>
    </div>
    <?php /* /.container */ ?>
</nav>