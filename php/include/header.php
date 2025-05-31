<header class="entete">
    <div class="entete-body">
        <div class="container">
            <div class="row">
				<div class="col-md-10 col-md-offset-1">	
					<h1><small>La France, les français et la Seconde Guerre Mondiale</small></h1>
					<?php //message d'alerte en cas de réinitialisation du jeu
						if (isset($_SESSION['reinit']) and $_SESSION['reinit']) {
							echo '<h2 class="alert alert-danger">Nouvelle partie</h2>';
							$_SESSION['reinit']=false;
							} ?>
					<h1 class="header"><?php echo (isset($chap))?$chap:"Ton histoire dans l'Histoire"; ?></h1>
				</div>
			</div>
			<?php if ($_SESSION['page']=='Histoire') { ?>
				<div class='row'>
					<div class='col-md-12'>
						<?php if ($joueur['question']==200) {?>
						<p>Ton histoire est terminée. Voici ton parcours.</p>
						<?php 
						} else {?>
						<p>Tu n'as pas fini ton histoire.</p>
						<p>Avant de continuer, relis ton parcours.</p>
						<?php } ?>
					</div>
				</div>
			<?php } ?>
		</div>
	</div>
</header>